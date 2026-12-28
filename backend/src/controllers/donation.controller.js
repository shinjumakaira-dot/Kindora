const Donation = require('../models/donation.model');
const DonationRequest = require('../models/donation-request.model');
const Category = require('../models/category.model');
const User = require('../models/user.model');
const supabase = require('../config/supabase');

// Menempelkan nama kategori ke tiap barang dari daftar kategori
const withCategoryName = (donations, categories) => {
    const names = new Map(categories.map(c => [c.id, c.nama_kategori]));

    return donations.map(d => ({
        ...d,
        nama_kategori: names.get(d.id_kategori) || null
    }));
};

// GET /api/donasi?q=&kategori_id=&limit=&page=&sort=
exports.getCatalog = async (req, res) => {
    try {
        // Query param yang diisi lebih dari satu kali ditolak, kalau tidak
        // nilainya jadi array dan Number() menghasilkan NaN.
        const duplikat = ['q', 'kategori_id', 'limit', 'page', 'sort']
            .find(k => Array.isArray(req.query[k]));

        if (duplikat) {
            return res.status(422).json({
                success: false,
                message: 'Validasi gagal.',
                errors: [{ field: duplikat, message: 'Parameter tidak boleh diisi lebih dari satu kali.' }]
            });
        }

        // Koma dan kurung diganti spasi karena koma memisahkan filter di
        // Supabase .or(). Tanda % dan _ di-escape supaya dicari harfiah,
        // bukan sebagai wildcard ilike.
        const q = (req.query.q || '')
            .replace(/[,()]/g, ' ')
            .trim()
            .replace(/\\/g, '\\\\')
            .replace(/%/g, '\\%')
            .replace(/_/g, '\\_');
        const kategori_id = req.query.kategori_id
            ? Number(req.query.kategori_id)
            : null;
        const limit = req.query.limit ? Number(req.query.limit) : 20;
        const page = req.query.page ? Number(req.query.page) : 1;
        const sort = req.query.sort || 'terbaru';

        if (kategori_id !== null) {
            const category = await Category.findById(kategori_id);

            if (!category) {
                return res.status(422).json({
                    success: false,
                    message: 'Validasi gagal.',
                    errors: [{ field: 'kategori_id', message: 'Kategori tidak ditemukan.' }]
                });
            }
        }

        const { rows, total } = await Donation.findCatalog({
            q: q || null,
            kategori_id,
            limit,
            page,
            sort
        });

        const categories = await Category.findAll();

        return res.status(200).json({
            success: true,
            message: 'Katalog donasi berhasil diambil.',
            data: withCategoryName(rows, categories),
            total,
            pagination: {
                total,
                page,
                limit,
                total_pages: total ? Math.ceil(total / limit) : 0
            }
        });

    } catch (error) {
        console.error('Gagal donation:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil katalog donasi.'
        });
    }
};

// GET /api/donasi/:id
exports.getDetail = async (req, res) => {
    try {
        const donation = await Donation.findById(req.params.id);

        if (!donation) {
            return res.status(404).json({
                success: false,
                message: 'Barang tidak ditemukan.'
            });
        }

        const categories = await Category.findAll();
        const owner = await User.findById(donation.id_donatur);
        const [detail] = withCategoryName([donation], categories);

        return res.status(200).json({
            success: true,
            message: 'Detail barang berhasil diambil.',
            data: {
                ...detail,
                pemilik: owner
                    ? { id: owner.id, nama_lengkap: owner.nama_lengkap, email: owner.email, nomor_telepon: owner.nomor_telepon }
                    : null
            }
        });

    } catch (error) {
        console.error('Gagal donation:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil detail barang.'
        });
    }
};

// Mengunggah gambar ke Supabase Storage bucket donasi, mengembalikan URL publik
const uploadGambar = async (file) => {
    const parts = file.originalname.split('.');
    const ext = parts.length > 1
        ? parts.pop().toLowerCase()
        : (file.mimetype.split('/')[1] || 'jpg');
    const namaFile = `${Date.now()}-${Math.round(Math.random() * 1e9)}.${ext}`;

    const { error } = await supabase.storage
        .from('donasi')
        .upload(namaFile, file.buffer, { contentType: file.mimetype });

    if (error) throw error;

    return supabase.storage.from('donasi').getPublicUrl(namaFile).data.publicUrl;
};

// POST /api/donasi
exports.createDonation = async (req, res) => {
    try {
        const category = await Category.findById(req.body.id_kategori);

        if (!category) {
            return res.status(422).json({
                success: false,
                message: 'Validasi gagal.',
                errors: [{ field: 'id_kategori', message: 'Kategori tidak ditemukan.' }]
            });
        }

        const gambar_barang = req.file ? await uploadGambar(req.file) : null;

        const donation = await Donation.create({
            id_donatur: req.user.id,
            id_kategori: req.body.id_kategori,
            nama_barang: req.body.nama_barang,
            deskripsi_barang: req.body.deskripsi_barang || null,
            kondisi_barang: req.body.kondisi_barang,
            gambar_barang,
            lokasi_barang: req.body.lokasi_barang
        });

        return res.status(201).json({
            success: true,
            message: 'Donasi berhasil ditambahkan.',
            data: donation
        });

    } catch (error) {
        console.error('Gagal donation:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal menambahkan donasi.'
        });
    }
};

// GET /api/donasi/saya
exports.getMyDonations = async (req, res) => {
    try {
        const rows = await Donation.findByDonor(req.user.id);
        const categories = await Category.findAll();

        return res.status(200).json({
            success: true,
            message: 'Daftar donasi saya berhasil diambil.',
            data: withCategoryName(rows, categories)
        });

    } catch (error) {
        console.error('Gagal donation:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil daftar donasi saya.'
        });
    }
};

// GET /api/donasi/saya/:id
exports.getMyDonationDetail = async (req, res) => {
    try {
        const donation = await Donation.findById(req.params.id);

        if (!donation) {
            return res.status(404).json({
                success: false,
                message: 'Barang tidak ditemukan.'
            });
        }

        if (donation.id_donatur !== req.user.id) {
            return res.status(403).json({
                success: false,
                message: 'Barang ini bukan milik Anda.'
            });
        }

        const categories = await Category.findAll();
        const [detail] = withCategoryName([donation], categories);

        return res.status(200).json({
            success: true,
            message: 'Detail donasi saya berhasil diambil.',
            data: detail
        });

    } catch (error) {
        console.error('Gagal donation:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil detail donasi saya.'
        });
    }
};

// PUT /api/donasi/:id
exports.updateDonation = async (req, res) => {
    try {
        const donation = await Donation.findById(req.params.id);

        if (!donation) {
            return res.status(404).json({
                success: false,
                message: 'Barang tidak ditemukan.'
            });
        }

        if (donation.id_donatur !== req.user.id) {
            return res.status(403).json({
                success: false,
                message: 'Barang ini bukan milik Anda.'
            });
        }

        if (donation.status_donasi !== 'tersedia') {
            return res.status(409).json({
                success: false,
                message: 'Barang hanya bisa diubah saat status masih tersedia.'
            });
        }

        if (req.body.id_kategori !== undefined) {
            const category = await Category.findById(req.body.id_kategori);

            if (!category) {
                return res.status(422).json({
                    success: false,
                    message: 'Validasi gagal.',
                    errors: [{ field: 'id_kategori', message: 'Kategori tidak ditemukan.' }]
                });
            }
        }

        const updates = {};

        if (req.body.nama_barang !== undefined) updates.nama_barang = req.body.nama_barang;
        if (req.body.deskripsi_barang !== undefined) updates.deskripsi_barang = req.body.deskripsi_barang;
        if (req.body.kondisi_barang !== undefined) updates.kondisi_barang = req.body.kondisi_barang;
        if (req.body.id_kategori !== undefined) updates.id_kategori = req.body.id_kategori;
        if (req.body.lokasi_barang !== undefined) updates.lokasi_barang = req.body.lokasi_barang;
        if (req.file) updates.gambar_barang = await uploadGambar(req.file);

        if (Object.keys(updates).length === 0) {
            return res.status(422).json({
                success: false,
                message: 'Validasi gagal.',
                errors: [{ field: 'body', message: 'Tidak ada data yang diubah.' }]
            });
        }

        const updated = await Donation.update(req.params.id, updates);

        return res.status(200).json({
            success: true,
            message: 'Donasi berhasil diubah.',
            data: updated
        });

    } catch (error) {
        console.error('Gagal donation:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengubah donasi.'
        });
    }
};

// DELETE /api/donasi/:id
exports.deleteDonation = async (req, res) => {
    try {
        const donation = await Donation.findById(req.params.id);

        if (!donation) {
            return res.status(404).json({
                success: false,
                message: 'Barang tidak ditemukan.'
            });
        }

        if (donation.id_donatur !== req.user.id) {
            return res.status(403).json({
                success: false,
                message: 'Barang ini bukan milik Anda.'
            });
        }

        if (donation.status_donasi !== 'tersedia') {
            return res.status(409).json({
                success: false,
                message: 'Barang hanya bisa dihapus saat status masih tersedia.'
            });
        }

        const requests = await DonationRequest.findByDonation(req.params.id);

        if (requests.some(r => r.status_pengajuan === 'menunggu')) {
            return res.status(409).json({
                success: false,
                message: 'Barang tidak bisa dihapus karena ada pengajuan yang masih menunggu.'
            });
        }

        await Donation.remove(req.params.id);

        return res.status(200).json({
            success: true,
            message: 'Donasi berhasil dihapus.'
        });

    } catch (error) {
        console.error('Gagal donation:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal menghapus donasi.'
        });
    }
};
