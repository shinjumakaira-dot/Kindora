const express = require('express');
const { query, validationResult } = require('express-validator');
const { param } = require('express-validator');

const donationController = require('../controllers/donation.controller');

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

// GET /api/donasi?q=&kategori_id=&limit=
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
            .toInt()
    ],
    validateRequest,
    donationController.getCatalog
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

module.exports = router;
