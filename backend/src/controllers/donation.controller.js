const Donation = require('../models/donation.model');
const Category = require('../models/category.model');
const User = require('../models/user.model');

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
