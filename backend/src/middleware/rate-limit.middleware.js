// Pembatas jumlah percobaan per IP, disimpan di memori proses.
// Di Vercel tiap instance punya hitungan sendiri, jadi ini rem
// tambahan untuk memperlambat penyalahgunaan, bukan batas global
// yang ketat.
const attempts = new Map();

function rateLimit({ windowMs, max }) {
    return (req, res, next) => {
        const now = Date.now();
        const key = `${req.ip}:${req.baseUrl}${req.path}`;

        let entry = attempts.get(key);
        if (!entry || entry.resetAt <= now) {
            entry = { count: 0, resetAt: now + windowMs };
            attempts.set(key, entry);
        }

        entry.count += 1;

        if (attempts.size > 1000) {
            for (const [k, v] of attempts) {
                if (v.resetAt <= now) attempts.delete(k);
            }
        }

        if (entry.count > max) {
            return res.status(429).json({
                success: false,
                message: 'Terlalu banyak percobaan. Coba lagi nanti.'
            });
        }

        next();
    };
}

module.exports = rateLimit;
