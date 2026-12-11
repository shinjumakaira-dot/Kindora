const express = require('express');
const { body, param, query, validationResult } = require('express-validator');

const chatController = require('../controllers/chat.controller');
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

const idPercakapan = [
    param('id')
        .isInt()
        .withMessage('id harus berupa angka.')
        .toInt()
];

// POST /api/chat/percakapan
router.post(
    '/percakapan',
    authenticate,
    [
        body('id_penerima')
            .isUUID()
            .withMessage('id_penerima harus berupa UUID.')
    ],
    validateRequest,
    chatController.buatPercakapan
);

// GET /api/chat/percakapan
router.get('/percakapan', authenticate, chatController.daftarPercakapan);

// GET /api/chat/percakapan/:id/pesan
router.get(
    '/percakapan/:id/pesan',
    authenticate,
    [
        ...idPercakapan,
        query('limit')
            .optional()
            .isInt({ min: 1, max: 100 })
            .withMessage('limit harus antara 1 sampai 100.')
            .toInt(),

        query('page')
            .optional()
            .isInt({ min: 1 })
            .withMessage('page harus berupa angka minimal 1.')
            .toInt()
    ],
    validateRequest,
    chatController.riwayatPesan
);

// POST /api/chat/percakapan/:id/pesan
router.post(
    '/percakapan/:id/pesan',
    authenticate,
    [
        ...idPercakapan,
        body('isi_pesan')
            .trim()
            .notEmpty()
            .withMessage('Pesan tidak boleh kosong.')
            .isLength({ max: 1000 })
            .withMessage('Pesan maksimal 1000 karakter.')
    ],
    validateRequest,
    chatController.kirimPesan
);

module.exports = router;
