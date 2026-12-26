const supabase = require('../config/supabase');

const columns = 'id, id_donasi, id_pemohon, status_pengajuan, tanggal_pengajuan, alasan, nama_penerima, nomor_hp, alamat_lengkap, rt_rw, desa_kelurahan, kecamatan, kota_kabupaten, kode_pos';

// Pengajuan beserta info barang dan pemohon
const withDetail = '*, donasi_barang(nama_barang, gambar_barang, id_donatur, status_donasi, kondisi_barang, lokasi_barang), profil_pengguna(nama_lengkap, email)';

const DonationRequest = {
    async create(data) {
        const { data: request, error } = await supabase
            .from('pengajuan_donasi')
            .insert({
                id_donasi: data.id_donasi,
                id_pemohon: data.id_pemohon,
                alasan: data.alasan,
                nama_penerima: data.nama_penerima,
                nomor_hp: data.nomor_hp,
                alamat_lengkap: data.alamat_lengkap,
                rt_rw: data.rt_rw,
                desa_kelurahan: data.desa_kelurahan,
                kecamatan: data.kecamatan,
                kota_kabupaten: data.kota_kabupaten,
                kode_pos: data.kode_pos
            })
            .select(columns)
            .single();

        if (error) throw error;

        return request;
    },

    async findById(id) {
        const { data, error } = await supabase
            .from('pengajuan_donasi')
            .select(columns)
            .eq('id', id)
            .maybeSingle();

        if (error) throw error;

        return data;
    },

    // Detail pengajuan beserta barang dan pemohon, untuk cek kepemilikan
    async findByIdWithDetail(id) {
        const { data, error } = await supabase
            .from('pengajuan_donasi')
            .select(withDetail)
            .eq('id', id)
            .maybeSingle();

        if (error) throw error;

        return data;
    },

    async findByDonation(id_donasi) {
        const { data, error } = await supabase
            .from('pengajuan_donasi')
            .select(columns)
            .eq('id_donasi', id_donasi)
            .order('tanggal_pengajuan', { ascending: false });

        if (error) throw error;

        return data;
    },

    async findByUser(id_pemohon) {
        const { data, error } = await supabase
            .from('pengajuan_donasi')
            .select(columns)
            .eq('id_pemohon', id_pemohon)
            .order('tanggal_pengajuan', { ascending: false });

        if (error) throw error;

        return data;
    },

    // Riwayat pengajuan milik pengguna beserta info barangnya
    async findByUserWithDonation(id_pemohon) {
        const { data, error } = await supabase
            .from('pengajuan_donasi')
            .select('*, donasi_barang(nama_barang, gambar_barang)')
            .eq('id_pemohon', id_pemohon)
            .order('tanggal_pengajuan', { ascending: false });

        if (error) throw error;

        return data;
    },

    // Pengajuan yang masuk untuk barang milik pengguna, beserta info barang dan pemohon
    async findByOwner(id_pemilik) {
        const { data, error } = await supabase
            .from('pengajuan_donasi')
            .select('*, donasi_barang!inner(nama_barang, gambar_barang, id_donatur), profil_pengguna(nama_lengkap, email)')
            .eq('donasi_barang.id_donatur', id_pemilik)
            .order('tanggal_pengajuan', { ascending: false });

        if (error) throw error;

        return data;
    },

    async updateStatus(id, status_pengajuan) {
        const { data, error } = await supabase
            .from('pengajuan_donasi')
            .update({ status_pengajuan })
            .eq('id', id)
            .select('id, status_pengajuan')
            .single();

        if (error) throw error;

        return data;
    }
};

module.exports = DonationRequest;
