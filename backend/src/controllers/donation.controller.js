const Donation = require('../models/donation.model');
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

// GET /api/donasi?q=&kategori_id=&limit=
exports.getCatalog = async (req, res) => {
    try {
        const q = (req.query.q || '').replace(/[%_,]/g, '').trim();
        const kategori_id = req.query.kategori_id
            ? Number(req.query.kategori_id)
            : null;
        const limit = req.query.limit ? Number(req.query.limit) : 20;

        const { rows, total } = await Donation.findCatalog({
            q: q || null,
            kategori_id,
            limit
        });

        const categories = await Category.findAll();

        return res.status(200).json({
            success: true,
            message: 'Katalog donasi berhasil diambil.',
            data: withCategoryName(rows, categories),
            total
        });

    } catch (error) {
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
                    ? { id: owner.id, nama_lengkap: owner.nama_lengkap, email: owner.email }
                    : null
            }
        });

    } catch (error) {
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil detail barang.'
        });
    }
};

// Mengunggah gambar ke Supabase Storage bucket donasi, mengembalikan URL publik
const uploadGambar = async (file) => {
    const ext = file.originalname.split('.').pop().toLowerCase();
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
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil daftar donasi saya.'
        });
    }
};
