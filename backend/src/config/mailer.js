
const nodemailer = require('nodemailer');

const transporter = nodemailer.createTransport({
    host: process.env.SMTP_HOST,
    port: Number(process.env.SMTP_PORT || 587),
    secure: process.env.SMTP_SECURE === 'true',
    auth: {
        user: process.env.SMTP_USER,
        pass: process.env.SMTP_PASS
    }
});

async function kirimEmailReset(email, linkReset) {
    return transporter.sendMail({
        from: process.env.EMAIL_FROM,
        to: email,
        subject: 'Reset Password Kindora',
        html: `
            <h2>Reset Password Kindora</h2>
            <p>Kami menerima permintaan untuk mengatur ulang password akun Kindora.</p>

            <p>
                <a href="${linkReset}">
                    Klik di sini untuk reset password
                </a>
            </p>

            <p>Tautan berlaku selama 15 menit.</p>
            <p>Jika bukan kamu yang meminta, abaikan email ini.</p>
        `
    });
}

module.exports = { kirimEmailReset };