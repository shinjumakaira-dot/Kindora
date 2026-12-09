const Category = require('../models/category.model');

// GET /api/kategori
exports.getCategories = async (req, res) => {
    try {
        const categories = await Category.findAll();

        return res.status(200).json({
            success: true,
            message: 'Daftar kategori berhasil diambil.',
            data: categories
        });

    } catch (error) {
        console.error('Gagal kategori:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil daftar kategori.'
        });
    }
};
