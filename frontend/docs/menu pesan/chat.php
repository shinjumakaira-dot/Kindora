<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Kindora</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f8;
            color: #333;
        }

        .container {
            max-width: 600px;
            height: 100vh;
            margin: auto;
            background: white;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        /* HEADER */
        .header {
            display: flex;
            align-items: center;
            padding: 15px 18px;
            background: white;
            border-bottom: 1px solid #eee;
            gap: 13px;
        }

        .back {
            text-decoration: none;
            color: #333;
            font-size: 25px;
        }

        .avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #e9f4ec;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .header-info h3 {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .header-info p {
            font-size: 12px;
            color: #888;
        }

        /* AREA CHAT */
        .chat-area {
            flex: 1;
            overflow-y: auto;
            padding: 20px 15px;
            background: #f8faf9;
        }

        .tanggal {
            text-align: center;
            margin-bottom: 20px;
        }

        .tanggal span {
            background: #e8eeea;
            color: #777;
            font-size: 11px;
            padding: 6px 13px;
            border-radius: 20px;
        }

        .pesan {
            display: flex;
            margin-bottom: 15px;
        }

        .pesan.saya {
            justify-content: flex-end;
        }

        .pesan.mereka {
            justify-content: flex-start;
        }

        .bubble {
            max-width: 78%;
            padding: 11px 13px;
            border-radius: 13px;
            font-size: 13px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .mereka .bubble {
            background: white;
            border: 1px solid #eee;
            border-top-left-radius: 3px;
        }

        .saya .bubble {
            background: #2e8b57;
            color: white;
            border-top-right-radius: 3px;
        }

        .waktu {
            display: block;
            font-size: 10px;
            margin-top: 5px;
            text-align: right;
            opacity: 0.7;
        }

        /* INPUT PESAN */
        .input-area {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            background: white;
            border-top: 1px solid #eee;
        }

        .input-area input {
            flex: 1;
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 25px;
            outline: none;
            font-size: 13px;
        }

        .input-area input:focus {
            border-color: #2e8b57;
        }

        .input-area button {
            width: 43px;
            height: 43px;
            border: none;
            border-radius: 50%;
            background: #2e8b57;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .input-area button:hover {
            background: #246f45;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <a href="pesan.php" class="back">‹</a>

        <div class="avatar">👤</div>

        <div class="header-info">
            <h3 id="namaLawan">Percakapan</h3>
            <p>Kindora</p>
        </div>

    </div>

    <!-- ISI CHAT -->
    <div class="chat-area" id="chatArea">
        <p id="pesanStatus">Memuat pesan...</p>
    </div>
    <form id="formChat" class="input-area">

        <input
            type="text"
            name="pesan" id="inputPesan"
            placeholder="Ketik pesan..."
            autocomplete="off"
            required
        >

        <button type="submit" title="Kirim">
            ➤
        </button>

    </form>

</div>

<script>

const API_BASE = "https://kindora-tau.vercel.app/api";

function ambilToken() {
    return localStorage.getItem("kindora_token");
}

function escapeHtml(teks) {
    return String(teks ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}

function pesanError(result) {
    if (result && result.errors) {
        return result.errors.map(e => e.message).join(" ");
    }
    return (result && result.message) || "Terjadi kesalahan. Coba lagi.";
}

function formatTanggal(tanggal) {
    if (!tanggal) return "-";
    const d = new Date(tanggal);
    if (isNaN(d)) return "-";
    return d.toLocaleDateString("id-ID", {
        day: "numeric", month: "long", year: "numeric"
    });
}

async function apiFetch(path, options = {}) {
    const token = ambilToken();
    const headers = Object.assign({}, options.headers || {});
    if (token) headers["Authorization"] = "Bearer " + token;
    const response = await fetch(API_BASE + path, Object.assign({}, options, { headers }));
    const result = await response.json().catch(() => ({}));
    return { response, result };
}

const parameter = new URLSearchParams(window.location.search);
const idPercakapan = parameter.get("id");
const namaLawan = parameter.get("nama");
if (namaLawan) {
    document.getElementById("namaLawan").textContent = namaLawan;
}

let idSaya = null;
try {
    const tersimpan = JSON.parse(localStorage.getItem("kindora_user") || "null");
    if (tersimpan) idSaya = tersimpan.id;
} catch (error) { /* abaikan */ }

let jumlahPesanTerakhir = -1;

function formatJam(tanggal) {
    const d = new Date(tanggal);
    if (isNaN(d)) return "";
    return d.toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit" }).replace(".", ":");
}

function gelembungPesan(item) {
    const pengirim = item.id_pengirim === idSaya ? "saya" : "mereka";
    return `
        <div class="pesan ${pengirim}">
            <div class="bubble">
                ${escapeHtml(item.isi_pesan).replaceAll("\n", "<br>")}
                <span class="waktu">${formatJam(item.tanggal_kirim)}</span>
            </div>
        </div>
    `;
}

async function muatPesan(gulirKeBawah) {
    const area = document.getElementById("chatArea");
    const status = document.getElementById("pesanStatus");

    if (!idPercakapan) {
        if (status) status.textContent = "Percakapan tidak ditemukan.";
        return;
    }
    if (!ambilToken()) {
        if (status) status.innerHTML = "Silakan login dulu untuk melihat halaman ini. <a href='../login/login.php'>Ke halaman login</a>";
        return;
    }

    try {
        const { response, result } = await apiFetch(`/chat/percakapan/${idPercakapan}/pesan?limit=50`);
        if (!response.ok || !result.success) {
            if (status) status.textContent = pesanError(result);
            return;
        }
        const daftar = (result.data || []).slice().reverse();
        if (daftar.length === jumlahPesanTerakhir && !gulirKeBawah) return;
        jumlahPesanTerakhir = daftar.length;

        area.innerHTML = daftar.length
            ? daftar.map(gelembungPesan).join("")
            : '<p id="pesanStatus">Belum ada pesan. Mulai percakapan dengan mengirim pesan.</p>';
        area.scrollTop = area.scrollHeight;
    } catch (error) {
        if (status) status.textContent = "Tidak bisa terhubung ke backend. Coba lagi nanti.";
    }
}

document.getElementById("formChat").addEventListener("submit", async function (event) {
    event.preventDefault();
    const input = document.getElementById("inputPesan");
    const isi = input.value.trim();
    if (!isi || !idPercakapan) return;

    if (!ambilToken()) {
        alert("Silakan login dulu untuk mengirim pesan.");
        window.location.href = "../login/login.php";
        return;
    }

    input.disabled = true;
    try {
        const { response, result } = await apiFetch(`/chat/percakapan/${idPercakapan}/pesan`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ isi_pesan: isi })
        });
        if (!response.ok || !result.success) {
            alert(pesanError(result));
        } else {
            input.value = "";
            jumlahPesanTerakhir = -1;
            await muatPesan(true);
        }
    } catch (error) {
        alert("Tidak bisa terhubung ke backend. Coba lagi nanti.");
    }
    input.disabled = false;
    input.focus();
});

muatPesan(true);
setInterval(() => muatPesan(false), 5000);
</script>

</body>
</html>
