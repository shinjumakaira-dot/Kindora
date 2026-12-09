const express = require('express');
const { query, validationResult } = require('express-validator');
const { param } = require('express-validator');
const { body } = require('express-validator');
const multer = require('multer');

const donationController = require('../controllers/donation.controller');
const authenticate = require('../middleware/auth.middleware');

const router = express.Router();

const validateRequest = (req, res, next) => {
    const errors = validationResult(req);

    if (!errors.isEmpty()) {
        return res.status(422).json({
            success: false,
            message: 'Validasi gagal.',
            errors: errors.array().map(error => ({
                field: error.path,
                message: error.msg
            }))
        });
    }

    next();
};

// Upload gambar: hanya JPG, PNG, WebP, dan GIF, maksimal 5 MB, disimpan di memori.
// SVG ditolak karena bisa berisi script.
const gambarDiizinkan = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

const upload = multer({
    storage: multer.memoryStorage(),
    limits: { fileSize: 5 * 1024 * 1024 },
    fileFilter: (req, file, cb) => {
        if (gambarDiizinkan.includes(file.mimetype)) {
            return cb(null, true);
        }

        cb(new Error('File harus berupa gambar JPG, PNG, WebP, atau GIF.'));
    }
});

// Membungkus upload multer supaya error dikembalikan sebagai JSON 422
const uploadGambar = (req, res, next) => {
    upload.single('gambar')(req, res, (error) => {
        if (!error) {
            return next();
        }

        const message = error.code === 'LIMIT_FILE_SIZE'
            ? 'Ukuran gambar maksimal 5 MB.'
            : error.message;

        return res.status(422).json({
            success: false,
            message: 'Validasi gagal.',
            errors: [{ field: 'gambar', message }]
        });
    });
};

// GET /api/donasi?q=&kategori_id=&limit=&page=&sort=
router.get(
    '/',
    [
        query('q')
            .optional()
            .trim()
            .isLength({ max: 100 })
            .withMessage('Kata kunci pencarian maksimal 100 karakter.'),

        query('kategori_id')
            .optional()
            .isInt()
            .withMessage('kategori_id harus berupa angka.'),

        query('limit')
            .optional()
            .isInt({ min: 1, max: 100 })
            .withMessage('limit harus antara 1 sampai 100.')
            .toInt(),

        query('page')
            .optional()
            .isInt({ min: 1 })
            .withMessage('page harus berupa angka minimal 1.')
            .toInt(),

        query('sort')
            .optional()
            .isIn(['terbaru', 'terlama'])
            .withMessage('sort harus terbaru atau terlama.')
    ],
    validateRequest,
    donationController.getCatalog
);

// GET /api/donasi/saya
router.get('/saya', authenticate, donationController.getMyDonations);

// POST /api/donasi
router.post(
    '/',
    authenticate,
    uploadGambar,
    [
        body('nama_barang')
            .trim()
            .notEmpty()
            .withMessage('Nama barang wajib diisi.')
            .isLength({ max: 200 })
            .withMessage('Nama barang maksimal 200 karakter.'),

        body('id_kategori')
            .isInt()
            .withMessage('id_kategori harus berupa angka.')
            .toInt(),

        body('kondisi_barang')
            .isIn(['baru', 'baik', 'layak_pakai'])
            .withMessage('kondisi_barang harus baru, baik, atau layak_pakai.'),

        body('lokasi_barang')
            .trim()
            .notEmpty()
            .withMessage('Lokasi barang wajib diisi.'),

        body('deskripsi_barang')
            .optional()
            .trim()
            .isLength({ max: 1000 })
            .withMessage('Deskripsi maksimal 1000 karakter.')
    ],
    validateRequest,
    donationController.createDonation
);

// GET /api/donasi/saya/:id
router.get(
    '/saya/:id',
    authenticate,
    [
        param('id')
            .isInt()
            .withMessage('id harus berupa angka.')
            .toInt()
    ],
    validateRequest,
    donationController.getMyDonationDetail
);

// GET /api/donasi/:id
router.get(
    '/:id',
    [
        param('id')
            .isInt()
            .withMessage('id harus berupa angka.')
            .toInt()
    ],
    validateRequest,
    donationController.getDetail
);

// PUT /api/donasi/:id
router.put(
    '/:id',
    authenticate,
    uploadGambar,
    [
        param('id')
            .isInt()
            .withMessage('id harus berupa angka.')
            .toInt(),

        body('nama_barang')
            .optional()
            .trim()
            .notEmpty()
            .withMessage('Nama barang tidak boleh kosong.')
            .isLength({ max: 200 })
            .withMessage('Nama barang maksimal 200 karakter.'),

        body('id_kategori')
            .optional()
            .isInt()
            .withMessage('id_kategori harus berupa angka.')
            .toInt(),

        body('kondisi_barang')
            .optional()
            .isIn(['baru', 'baik', 'layak_pakai'])
            .withMessage('kondisi_barang harus baru, baik, atau layak_pakai.'),

        body('lokasi_barang')
            .optional()
            .trim()
            .notEmpty()
            .withMessage('Lokasi barang tidak boleh kosong.'),

        body('deskripsi_barang')
            .optional()
            .trim()
            .isLength({ max: 1000 })
            .withMessage('Deskripsi maksimal 1000 karakter.')
    ],
    validateRequest,
    donationController.updateDonation
);

// DELETE /api/donasi/:id
router.delete(
    '/:id',
    authenticate,
    [
        param('id')
            .isInt()
            .withMessage('id harus berupa angka.')
            .toInt()
    ],
    validateRequest,
    donationController.deleteDonation
);

module.exports = router;
