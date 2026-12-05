const express = require('express');

const homeController = require('../controllers/home.controller');

const router = express.Router();

// GET /api/beranda
router.get('/', homeController.getBeranda);

module.exports = router;
