const Donation = require('../models/donation.model');
const DonationRequest = require('../models/donation-request.model');
const { Conversation, Message } = require('../models/chat.model');

// Setelah pengajuan terkirim, buka percakapan dengan donatur dan kirim
// pesan pembuka otomatis. Kegagalan di sini tidak menggagalkan pengajuan.
const kirimPesanOtomatis = async (idPemohon, donation, alasan) => {
    try {
        let percakapan = await Conversation.findByParticipants(idPemohon, donation.id_donatur);

        if (!percakapan) {
            percakapan = await Conversation.create(idPemohon, donation.id_donatur);
        }

        await Message.create({
            id_percakapan: percakapan.id,
            id_pengirim: idPemohon,
            isi_pesan: `Halo, saya baru saja mengajukan barang "${donation.nama_barang}". Alasan saya: ${alasan}`
        });
    } catch (error) {
        console.error('Gagal mengirim pesan otomatis:', error);
    }
};

// POST /api/pengajuan
exports.createPengajuan = async (req, res) => {
    try {
        const donation = await Donation.findById(req.body.id_donasi);

        if (!donation) {
            return res.status(404).json({
                success: false,
                message: 'Barang tidak ditemukan.'
            });
        }

        if (donation.id_donatur === req.user.id) {
            return res.status(403).json({
                success: false,
                message: 'Tidak dapat mengajukan barang milik sendiri.'
            });
        }

        if (donation.status_donasi !== 'tersedia') {
            return res.status(409).json({
                success: false,
                message: 'Barang sudah tidak tersedia.'
            });
        }

        const pengajuan = await DonationRequest.create({
            id_donasi: req.body.id_donasi,
            id_pemohon: req.user.id,
            alasan: req.body.alasan,
            nama_penerima: req.body.nama_penerima,
            nomor_hp: req.body.nomor_hp,
            alamat_lengkap: req.body.alamat_lengkap,
            rt_rw: req.body.rt_rw,
            desa_kelurahan: req.body.desa_kelurahan,
            kecamatan: req.body.kecamatan,
            kota_kabupaten: req.body.kota_kabupaten,
            kode_pos: req.body.kode_pos
        });

        await kirimPesanOtomatis(req.user.id, donation, req.body.alasan);

        return res.status(201).json({
            success: true,
            message: 'Pengajuan berhasil dikirim.',
            data: pengajuan
        });

    } catch (error) {
        // Satu pengguna hanya bisa mengajukan satu barang sekali
        if (error.code === '23505') {
            return res.status(409).json({
                success: false,
                message: 'Pengajuan untuk barang ini sudah dikirim.'
            });
        }

        console.error('Gagal pengajuan:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengirim pengajuan.'
        });
    }
};

// GET /api/pengajuan/saya
exports.getRiwayatSaya = async (req, res) => {
    try {
        const rows = await DonationRequest.findByUserWithDonation(req.user.id);

        return res.status(200).json({
            success: true,
            message: 'Riwayat pengajuan berhasil diambil.',
            data: rows
        });

    } catch (error) {
        console.error('Gagal pengajuan:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil riwayat pengajuan.'
        });
    }
};

// GET /api/pengajuan/saya/:id
exports.getRiwayatSayaDetail = async (req, res) => {
    try {
        const pengajuan = await DonationRequest.findByIdWithDetail(req.params.id);

        if (!pengajuan) {
            return res.status(404).json({
                success: false,
                message: 'Pengajuan tidak ditemukan.'
            });
        }

        if (pengajuan.id_pemohon !== req.user.id) {
            return res.status(403).json({
                success: false,
                message: 'Pengajuan ini bukan milik Anda.'
            });
        }

        return res.status(200).json({
            success: true,
            message: 'Detail pengajuan berhasil diambil.',
            data: pengajuan
        });

    } catch (error) {
        console.error('Gagal pengajuan:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil detail pengajuan.'
        });
    }
};

// GET /api/pengajuan/masuk
exports.getPengajuanMasuk = async (req, res) => {
    try {
        const rows = await DonationRequest.findByOwner(req.user.id);

        return res.status(200).json({
            success: true,
            message: 'Daftar pengajuan masuk berhasil diambil.',
            data: rows
        });

    } catch (error) {
        console.error('Gagal pengajuan:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil daftar pengajuan masuk.'
        });
    }
};

// GET /api/pengajuan/masuk/:id
exports.getPengajuanMasukDetail = async (req, res) => {
    try {
        const pengajuan = await DonationRequest.findByIdWithDetail(req.params.id);

        if (!pengajuan) {
            return res.status(404).json({
                success: false,
                message: 'Pengajuan tidak ditemukan.'
            });
        }

        if (!pengajuan.donasi_barang || pengajuan.donasi_barang.id_donatur !== req.user.id) {
            return res.status(403).json({
                success: false,
                message: 'Pengajuan ini bukan untuk barang Anda.'
            });
        }

        return res.status(200).json({
            success: true,
            message: 'Detail pengajuan berhasil diambil.',
            data: pengajuan
        });

    } catch (error) {
        console.error('Gagal pengajuan:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil detail pengajuan.'
        });
    }
};

// Memeriksa pengajuan dan kepemilikan barang sebelum direspons
const periksaRespons = async (req, res) => {
    const pengajuan = await DonationRequest.findById(req.params.id);

    if (!pengajuan) {
        res.status(404).json({
            success: false,
            message: 'Pengajuan tidak ditemukan.'
        });
        return null;
    }

    const donation = await Donation.findById(pengajuan.id_donasi);

    if (!donation || donation.id_donatur !== req.user.id) {
        res.status(403).json({
            success: false,
            message: 'Pengajuan ini bukan untuk barang Anda.'
        });
        return null;
    }

    if (pengajuan.status_pengajuan !== 'menunggu') {
        res.status(409).json({
            success: false,
            message: 'Pengajuan sudah direspons.'
        });
        return null;
    }

    return { pengajuan, donation };
};

// PUT /api/pengajuan/:id/terima
exports.terimaPengajuan = async (req, res) => {
    try {
        const diperiksa = await periksaRespons(req, res);

        if (!diperiksa) return;

        const { pengajuan, donation } = diperiksa;

        if (donation.status_donasi !== 'tersedia') {
            return res.status(409).json({
                success: false,
                message: 'Barang sudah tidak tersedia.'
            });
        }

        await DonationRequest.updateStatus(pengajuan.id, 'disetujui');

        // Barang dialokasikan ke pemohon, tidak bisa diajukan pengguna lain
        await Donation.updateStatus(donation.id, 'dalam_proses');

        return res.status(200).json({
            success: true,
            message: 'Pengajuan diterima.',
            data: { id: pengajuan.id, status_pengajuan: 'disetujui' }
        });

    } catch (error) {
        console.error('Gagal pengajuan:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal menerima pengajuan.'
        });
    }
};

// PUT /api/pengajuan/:id/tolak
exports.tolakPengajuan = async (req, res) => {
    try {
        const diperiksa = await periksaRespons(req, res);

        if (!diperiksa) return;

        const { pengajuan } = diperiksa;

        await DonationRequest.updateStatus(pengajuan.id, 'ditolak');

        return res.status(200).json({
            success: true,
            message: 'Pengajuan ditolak.',
            data: { id: pengajuan.id, status_pengajuan: 'ditolak' }
        });

    } catch (error) {
        console.error('Gagal pengajuan:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal menolak pengajuan.'
        });
    }
};
