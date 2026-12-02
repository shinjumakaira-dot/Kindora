const Donation = require('../models/donation.model');
const Category = require('../models/category.model');

// GET /api/beranda
exports.getBeranda = async (req, res) => {
    try {
        const [categories, totalDonasi, terbaru] = await Promise.all([
            Category.findAll(),
            Donation.countAvailable(),
            Donation.findLatest(6)
        ]);

        const names = new Map(categories.map(c => [c.id, c.nama_kategori]));

        return res.status(200).json({
            success: true,
            message: 'Ringkasan beranda berhasil diambil.',
            data: {
                total_donasi_tersedia: totalDonasi,
                total_kategori: categories.length,
                kategori: categories,
                donasi_terbaru: terbaru.map(d => ({
                    ...d,
                    nama_kategori: names.get(d.id_kategori) || null
                }))
            }
        });

    } catch (error) {
        console.error('Gagal beranda:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil ringkasan beranda.'
        });
    }
};
