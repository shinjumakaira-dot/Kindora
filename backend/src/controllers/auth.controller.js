const PasswordReset = require('../models/password-reset.model');
const { kirimEmailReset } = require('../config/mailer');
const User = require('../models/user.model');
const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
const crypto = require('crypto');
const supabase = require('../config/supabase');

// Membuat token JWT
function createToken(user) {
    return jwt.sign(
        {},
        process.env.JWT_SECRET,
        {
            subject: user.id,
            expiresIn: process.env.JWT_EXPIRES_IN || '1d'
        }
    );
}

// REGISTRASI
exports.register = async (req, res) => {
    try {
        const nama_lengkap = req.body.nama_lengkap.trim();
        const email = req.body.email.trim().toLowerCase();
        const password = req.body.password;
        const nomor_telepon = (req.body.nomor_telepon || '').trim() || null;

        // Memeriksa email yang sudah digunakan
        const existingUser = await User.findByEmail(email);

        if (existingUser) {
            return res.status(409).json({
                success: false,
                message: 'Email sudah digunakan.'
            });
        }

        // Hash password
        const password_hash = await bcrypt.hash(password, 12);

        // Menyimpan pengguna
        const user = await User.create({
            nama_lengkap,
            email,
            nomor_telepon,
            password_hash
        });

        return res.status(201).json({
            success: true,
            message: 'Registrasi berhasil.',
            data: user
        });

    } catch (error) {
        // Menangani email duplikat jika ada request bersamaan
        if (error.code === '23505') {
            return res.status(409).json({
                success: false,
                message: 'Email sudah digunakan.'
            });
        }

        return res.status(500).json({
            success: false,
            message: 'Terjadi kesalahan pada server.'
        });
    }
};

// LOGIN
exports.login = async (req, res) => {
    try {
        const email = req.body.email.trim().toLowerCase();
        const password = req.body.password;

        // Mencari pengguna
        const user = await User.findByEmail(email);

        if (!user) {
            return res.status(401).json({
                success: false,
                message: 'Email atau password salah.'
            });
        }

        // Memverifikasi password
        const passwordValid = await bcrypt.compare(
            password,
            user.password_hash
        );

        if (!passwordValid) {
            return res.status(401).json({
                success: false,
                message: 'Email atau password salah.'
            });
        }

        // Membuat JWT
        const token = createToken(user);

        return res.status(200).json({
            success: true,
            message: 'Login berhasil.',
            data: {
                user: {
                    id: user.id,
                    nama_lengkap: user.nama_lengkap,
                    email: user.email
                },
                token
            }
        });

    } catch (error) {
        return res.status(500).json({
            success: false,
            message: 'Terjadi kesalahan pada server.'
        });
    }
};

// LOGOUT
exports.logout = async (req, res) => {
    try {
        // Hash token sebelum disimpan
        const tokenHash = crypto
            .createHash('sha256')
            .update(req.token)
            .digest('hex');

        // Mengambil waktu kedaluwarsa dari JWT
        const decoded = jwt.decode(req.token);

        const expiresAt = new Date(decoded.exp * 1000).toISOString();

        // Memasukkan token ke daftar blokir
        const { error } = await supabase
            .from('token_diblokir')
            .insert({
                token_hash: tokenHash,
                expires_at: expiresAt
            });

        if (error) throw error;

        return res.status(200).json({
            success: true,
            message: 'Logout berhasil.'
        });

    } catch (error) {
        return res.status(500).json({
            success: false,
            message: 'Logout gagal. Silakan coba kembali.'
        });
    }
};

// FORGOT PASSWORD
exports.forgotPassword = async (req, res) => {
    try {
        if (!process.env.FRONTEND_RESET_URL) {
            return res.status(500).json({
                success: false,
                message: 'Reset password belum dikonfigurasi.'
            });
        }

        const email = req.body.email.trim().toLowerCase();

        // Mencari pengguna berdasarkan email
        const user = await User.findByEmail(email);

        // Tidak membocorkan status email
        if (!user) {
            return res.status(200).json({
                success: true,
                message: 'Jika email terdaftar, tautan reset password akan dikirim.'
            });
        }

        // Menghapus token reset sebelumnya
        await PasswordReset.deleteByUserId(user.id);

        // Membuat token acak
        const token = crypto.randomBytes(32).toString('hex');

        // Mengubah token menjadi hash
        const tokenHash = crypto
            .createHash('sha256')
            .update(token)
            .digest('hex');

        // Masa berlaku 15 menit
        const expiresAt = new Date(
            Date.now() + 15 * 60 * 1000
        ).toISOString();

        // Menyimpan token ke Supabase
        await PasswordReset.create({
            user_id: user.id,
            token_hash: tokenHash,
            expires_at: expiresAt
        });

        // Membuat tautan reset
        const linkReset =
            `${process.env.FRONTEND_RESET_URL}?token=${token}`;

        // Mengirim email
        try {
            await kirimEmailReset(user.email, linkReset);
        } catch (emailError) {
            await PasswordReset.deleteByUserId(user.id);
            throw emailError;
        }

        return res.status(200).json({
            success: true,
            message: 'Jika email terdaftar, tautan reset password akan dikirim.'
        });

    } catch (error) {
        console.error('Forgot password error:', error);

        return res.status(500).json({
            success: false,
            message: 'Terjadi kesalahan pada server.'
        });
    }
};

// RESET PASSWORD
exports.resetPassword = async (req, res) => {
    try {
        const token = req.body.token.trim();
        const password_baru = req.body.password_baru;

        // Mengubah token menjadi hash
        const tokenHash = crypto
            .createHash('sha256')
            .update(token)
            .digest('hex');

        // Memeriksa token di database
        const resetData =
            await PasswordReset.findByTokenHash(tokenHash);

        if (!resetData) {
            return res.status(400).json({
                success: false,
                message: 'Token tidak valid atau sudah kedaluwarsa.'
            });
        }

        // Hash password baru
        const passwordHash = await bcrypt.hash(password_baru, 12);

        // Memperbarui password di Supabase.
        // Token dihapus juga kalau update gagal, supaya tidak bisa dipakai lagi.
        try {
            await User.updatePassword(
                resetData.user_id,
                passwordHash
            );
        } finally {
            await PasswordReset.deleteById(resetData.id);
        }

        return res.status(200).json({
            success: true,
            message: 'Password berhasil diperbarui. Silakan login kembali.'
        });

    } catch (error) {
        console.error('Reset password error:', error);

        return res.status(500).json({
            success: false,
            message: 'Terjadi kesalahan pada server.'
        });
    }
};