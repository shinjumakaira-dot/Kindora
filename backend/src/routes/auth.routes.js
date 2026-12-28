const express = require('express');
const { body, validationResult } = require('express-validator');

const authController = require('../controllers/auth.controller');
const authenticate = require('../middleware/auth.middleware');
const rateLimit = require('../middleware/rate-limit.middleware');

const router = express.Router();

// Batas percobaan per IP dalam 15 menit. Forgot password lebih
// ketat karena tiap percobaan bisa mengirim email.
const authLimit = rateLimit({ windowMs: 15 * 60 * 1000, max: 30 });
const forgotLimit = rateLimit({ windowMs: 15 * 60 * 1000, max: 10 });

// Memeriksa hasil validasi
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

// POST /api/auth/register
router.post(
    '/register',
    authLimit,
    [
        body('nama_lengkap')
            .trim()
            .notEmpty()
            .withMessage('Nama lengkap wajib diisi.')
            .isLength({ max: 100 })
            .withMessage('Nama maksimal 100 karakter.'),

        body('email')
            .trim()
            .isEmail()
            .withMessage('Format email tidak valid.')
            .normalizeEmail(),

body('nomor_telepon')
            .optional({ values: 'falsy' })
            .trim()
            .isLength({ min: 9, max: 15 })
            .withMessage('Nomor HP harus 9 sampai 15 karakter.')
            .matches(/^[0-9+\- ]+$/)
            .withMessage('Nomor HP hanya boleh angka, +, -, dan spasi.'),

        body('password')
            .isString()
            .isLength({ min: 8 })
            .withMessage('Password minimal 8 karakter.')
            .custom(value => Buffer.byteLength(value, 'utf8') <= 72)
            .withMessage('Password maksimal 72 byte.')
    ],
    validateRequest,
    authController.register
);

// POST /api/auth/login
router.post(
    '/login',
    authLimit,
    [
        body('email')
            .trim()
            .isEmail()
            .withMessage('Format email tidak valid.')
            .normalizeEmail(),

        body('password')
            .isString()
            .withMessage('Password harus berupa teks.')
            .notEmpty()
            .withMessage('Password wajib diisi.')
    ],
    validateRequest,
    authController.login
);

// POST /api/auth/logout
router.post(
    '/logout',
    authenticate,
    authController.logout
);

// POST /api/auth/forgot-password
router.post(
    '/forgot-password',
    forgotLimit,
    [
        body('email')
            .trim()
            .isEmail()
            .withMessage('Format email tidak valid.')
            .normalizeEmail()
    ],
    validateRequest,
    authController.forgotPassword
);

// POST /api/auth/reset-password
router.post(
    '/reset-password',
    authLimit,
    [
        body('token')
            .isString()
            .withMessage('Token harus berupa teks.')
            .trim()
            .notEmpty()
            .withMessage('Token reset wajib diisi.'),

        body('password_baru')
            .isString()
            .isLength({ min: 8 })
            .withMessage('Password minimal 8 karakter.')
            .custom(value =>
                Buffer.byteLength(value, 'utf8') <= 72
            )
            .withMessage('Password maksimal 72 byte.')
    ],
    validateRequest,
    authController.resetPassword
);

module.exports = router;