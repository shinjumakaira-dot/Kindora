const express = require('express');
const { body, param, validationResult } = require('express-validator');

const pengajuanController = require('../controllers/pengajuan.controller');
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

const idPengajuan = [
    param('id')
        .isInt()
        .withMessage('id harus berupa angka.')
        .toInt()
];

// POST /api/pengajuan
router.post(
    '/',
    authenticate,
    [
        body('id_donasi')
            .isInt()
            .withMessage('id_donasi harus berupa angka.')
            .toInt(),

        body('alasan')
            .trim()
            .notEmpty()
            .withMessage('Alasan membutuhkan barang wajib diisi.')
            .isLength({ max: 500 })
            .withMessage('Alasan maksimal 500 karakter.'),

        body('nama_penerima')
            .trim()
            .notEmpty()
            .withMessage('Nama penerima wajib diisi.')
            .isLength({ max: 100 })
            .withMessage('Nama penerima maksimal 100 karakter.'),

        body('nomor_hp')
            .trim()
            .notEmpty()
            .withMessage('Nomor HP wajib diisi.')
            .isLength({ max: 20 })
            .withMessage('Nomor HP maksimal 20 karakter.'),

        body('alamat_lengkap')
            .trim()
            .notEmpty()
            .withMessage('Alamat lengkap wajib diisi.')
            .isLength({ max: 500 })
            .withMessage('Alamat lengkap maksimal 500 karakter.'),

        body('rt_rw')
            .trim()
            .notEmpty()
            .withMessage('RT/RW wajib diisi.')
            .isLength({ max: 20 })
            .withMessage('RT/RW maksimal 20 karakter.'),

        body('desa_kelurahan')
            .trim()
            .notEmpty()
            .withMessage('Desa atau kelurahan wajib diisi.')
            .isLength({ max: 100 })
            .withMessage('Desa atau kelurahan maksimal 100 karakter.'),

        body('kecamatan')
            .trim()
            .notEmpty()
            .withMessage('Kecamatan wajib diisi.')
            .isLength({ max: 100 })
            .withMessage('Kecamatan maksimal 100 karakter.'),

        body('kota_kabupaten')
            .trim()
            .notEmpty()
            .withMessage('Kota atau kabupaten wajib diisi.')
            .isLength({ max: 100 })
            .withMessage('Kota atau kabupaten maksimal 100 karakter.'),

        body('kode_pos')
            .trim()
            .notEmpty()
            .withMessage('Kode pos wajib diisi.')
            .isLength({ min: 5, max: 5 })
            .withMessage('Kode pos harus 5 karakter.')
            .isNumeric()
            .withMessage('Kode pos harus berupa angka.')
    ],
    validateRequest,
    pengajuanController.createPengajuan
);

// GET /api/pengajuan/saya
router.get('/saya', authenticate, pengajuanController.getRiwayatSaya);

// GET /api/pengajuan/saya/:id
router.get('/saya/:id', authenticate, idPengajuan, validateRequest, pengajuanController.getRiwayatSayaDetail);

// GET /api/pengajuan/masuk
router.get('/masuk', authenticate, pengajuanController.getPengajuanMasuk);

// GET /api/pengajuan/masuk/:id
router.get('/masuk/:id', authenticate, idPengajuan, validateRequest, pengajuanController.getPengajuanMasukDetail);

// PUT /api/pengajuan/:id/terima
router.put('/:id/terima', authenticate, idPengajuan, validateRequest, pengajuanController.terimaPengajuan);

// PUT /api/pengajuan/:id/tolak
router.put('/:id/tolak', authenticate, idPengajuan, validateRequest, pengajuanController.tolakPengajuan);

module.exports = router;
