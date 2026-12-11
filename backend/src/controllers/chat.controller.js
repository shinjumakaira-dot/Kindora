const { Conversation, Message } = require('../models/chat.model');
const User = require('../models/user.model');

// Memeriksa percakapan ada dan pengguna ikut di dalamnya
const periksaPercakapan = async (req, res) => {
    const percakapan = await Conversation.findById(req.params.id);

    if (!percakapan) {
        res.status(404).json({
            success: false,
            message: 'Percakapan tidak ditemukan.'
        });
        return null;
    }

    if (percakapan.id_pengguna_1 !== req.user.id && percakapan.id_pengguna_2 !== req.user.id) {
        res.status(403).json({
            success: false,
            message: 'Percakapan ini bukan milik Anda.'
        });
        return null;
    }

    return percakapan;
};

// POST /api/chat/percakapan
exports.buatPercakapan = async (req, res) => {
    try {
        const penerima = await User.findById(req.body.id_penerima);

        if (!penerima) {
            return res.status(404).json({
                success: false,
                message: 'Pengguna tidak ditemukan.'
            });
        }

        if (req.body.id_penerima === req.user.id) {
            return res.status(422).json({
                success: false,
                message: 'Validasi gagal.',
                errors: [{ field: 'id_penerima', message: 'Tidak dapat memulai percakapan dengan diri sendiri.' }]
            });
        }

        const sudahAda = await Conversation.findByParticipants(req.user.id, req.body.id_penerima);

        if (sudahAda) {
            return res.status(200).json({
                success: true,
                message: 'Percakapan sudah ada.',
                data: sudahAda
            });
        }

        const percakapan = await Conversation.create(req.user.id, req.body.id_penerima);

        return res.status(201).json({
            success: true,
            message: 'Percakapan berhasil dibuat.',
            data: percakapan
        });

    } catch (error) {
        console.error('Gagal chat:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal membuat percakapan.'
        });
    }
};

// GET /api/chat/percakapan
exports.daftarPercakapan = async (req, res) => {
    try {
        const rows = await Conversation.findByUser(req.user.id);

        if (!rows.length) {
            return res.status(200).json({
                success: true,
                message: 'Daftar percakapan berhasil diambil.',
                data: []
            });
        }

        const idLawan = rows.map(r =>
            r.id_pengguna_1 === req.user.id ? r.id_pengguna_2 : r.id_pengguna_1
        );

        const lawan = await User.findByIds([...new Set(idLawan)]);
        const namaLawan = new Map(lawan.map(u => [u.id, u.nama_lengkap]));

        const pesanTerakhir = await Message.findLatestByConversations(rows.map(r => r.id));
        const terakhirPerPercakapan = new Map();

        for (const pesan of pesanTerakhir) {
            if (!terakhirPerPercakapan.has(pesan.id_percakapan)) {
                terakhirPerPercakapan.set(pesan.id_percakapan, pesan);
            }
        }

        const data = rows
            .map(r => {
                const lawanId = r.id_pengguna_1 === req.user.id ? r.id_pengguna_2 : r.id_pengguna_1;
                const terakhir = terakhirPerPercakapan.get(r.id) || null;

                return {
                    id: r.id,
                    lawan: { id: lawanId, nama_lengkap: namaLawan.get(lawanId) || null },
                    pesan_terakhir: terakhir
                        ? { isi_pesan: terakhir.isi_pesan, tanggal_kirim: terakhir.tanggal_kirim, id_pengirim: terakhir.id_pengirim }
                        : null,
                    tanggal_dibuat: r.tanggal_dibuat,
                    _urut: terakhir ? terakhir.tanggal_kirim : r.tanggal_dibuat
                };
            })
            .sort((a, b) => new Date(b._urut) - new Date(a._urut))
            .map(({ _urut, ...rest }) => rest);

        return res.status(200).json({
            success: true,
            message: 'Daftar percakapan berhasil diambil.',
            data
        });

    } catch (error) {
        console.error('Gagal chat:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil daftar percakapan.'
        });
    }
};

// GET /api/chat/percakapan/:id/pesan
exports.riwayatPesan = async (req, res) => {
    try {
        const percakapan = await periksaPercakapan(req, res);

        if (!percakapan) return;

        const duplikat = ['limit', 'page']
            .find(k => Array.isArray(req.query[k]));

        if (duplikat) {
            return res.status(422).json({
                success: false,
                message: 'Validasi gagal.',
                errors: [{ field: duplikat, message: 'Parameter tidak boleh diisi lebih dari satu kali.' }]
            });
        }

        const limit = req.query.limit ? Number(req.query.limit) : 20;
        const page = req.query.page ? Number(req.query.page) : 1;

        const { rows, total } = await Message.findByConversation(percakapan.id, { page, limit });

        return res.status(200).json({
            success: true,
            message: 'Riwayat pesan berhasil diambil.',
            data: rows,
            total,
            pagination: {
                total,
                page,
                limit,
                total_pages: total ? Math.ceil(total / limit) : 0
            }
        });

    } catch (error) {
        console.error('Gagal chat:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengambil riwayat pesan.'
        });
    }
};

// POST /api/chat/percakapan/:id/pesan
exports.kirimPesan = async (req, res) => {
    try {
        const percakapan = await periksaPercakapan(req, res);

        if (!percakapan) return;

        const pesan = await Message.create({
            id_percakapan: percakapan.id,
            id_pengirim: req.user.id,
            isi_pesan: req.body.isi_pesan
        });

        return res.status(201).json({
            success: true,
            message: 'Pesan berhasil dikirim.',
            data: pesan
        });

    } catch (error) {
        console.error('Gagal chat:', error);
        return res.status(500).json({
            success: false,
            message: 'Gagal mengirim pesan.'
        });
    }
};
