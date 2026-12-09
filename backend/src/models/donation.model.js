const supabase = require('../config/supabase');

const columns = 'id, id_donatur, id_kategori, nama_barang, deskripsi_barang, kondisi_barang, gambar_barang, lokasi_barang, status_donasi, tanggal_dibuat';

const Donation = {
    async create(data) {
        const { data: donation, error } = await supabase
            .from('donasi_barang')
            .insert({
                id_donatur: data.id_donatur,
                id_kategori: data.id_kategori,
                nama_barang: data.nama_barang,
                deskripsi_barang: data.deskripsi_barang || null,
                kondisi_barang: data.kondisi_barang,
                gambar_barang: data.gambar_barang || null,
                lokasi_barang: data.lokasi_barang
            })
            .select('id, nama_barang, status_donasi')
            .single();

        if (error) throw error;

        return donation;
    },

    async findById(id) {
        const { data, error } = await supabase
            .from('donasi_barang')
            .select(columns)
            .eq('id', id)
            .maybeSingle();

        if (error) throw error;

        return data;
    },

    async findAvailable() {
        const { data, error } = await supabase
            .from('donasi_barang')
            .select(columns)
            .eq('status_donasi', 'tersedia')
            .order('tanggal_dibuat', { ascending: false });

        if (error) throw error;

        return data;
    },

    // Katalog: hanya barang tersedia, bisa cari kata kunci dan filter kategori
    async findCatalog({ q, kategori_id, limit, page, sort }) {
        const offset = (page - 1) * limit;

        let query = supabase
            .from('donasi_barang')
            .select(columns, { count: 'exact' })
            .eq('status_donasi', 'tersedia');

        if (kategori_id !== null && kategori_id !== undefined) {
            query = query.eq('id_kategori', kategori_id);
        }

        if (q) {
            query = query.or(`nama_barang.ilike.%${q}%,deskripsi_barang.ilike.%${q}%`);
        }

        const { data, error, count } = await query
            .order('tanggal_dibuat', { ascending: sort === 'terlama' })
            .range(offset, offset + limit - 1);

        // Supabase balas 416 (PGRST103) kalau offset melewati jumlah data,
        // itu bukan error server, tapi halaman kosong.
        if (error && error.code === 'PGRST103') {
            let countQuery = supabase
                .from('donasi_barang')
                .select('id', { count: 'exact', head: true })
                .eq('status_donasi', 'tersedia');

            if (kategori_id !== null && kategori_id !== undefined) {
                countQuery = countQuery.eq('id_kategori', kategori_id);
            }

            if (q) {
                countQuery = countQuery.or(`nama_barang.ilike.%${q}%,deskripsi_barang.ilike.%${q}%`);
            }

            const counted = await countQuery;

            if (counted.error) throw counted.error;

            return { rows: [], total: counted.count };
        }

        if (error) throw error;

        return { rows: data, total: count };
    },

    async countAvailable() {
        const { count, error } = await supabase
            .from('donasi_barang')
            .select('id', { count: 'exact', head: true })
            .eq('status_donasi', 'tersedia');

        if (error) throw error;

        return count;
    },

    async findLatest(limit) {
        const { data, error } = await supabase
            .from('donasi_barang')
            .select(columns)
            .eq('status_donasi', 'tersedia')
            .order('tanggal_dibuat', { ascending: false })
            .limit(limit);

        if (error) throw error;

        return data;
    },

    async findByDonor(id_donatur) {
        const { data, error } = await supabase
            .from('donasi_barang')
            .select(columns)
            .eq('id_donatur', id_donatur)
            .order('tanggal_dibuat', { ascending: false });

        if (error) throw error;

        return data;
    },

    async updateStatus(id, status_donasi) {
        const { data, error } = await supabase
            .from('donasi_barang')
            .update({ status_donasi })
            .eq('id', id)
            .select('id, status_donasi')
            .single();

        if (error) throw error;

        return data;
    },

    async update(id, data) {
        const { data: donation, error } = await supabase
            .from('donasi_barang')
            .update(data)
            .eq('id', id)
            .select(columns)
            .single();

        if (error) throw error;

        return donation;
    },

    async remove(id) {
        const { data, error } = await supabase
            .from('donasi_barang')
            .delete()
            .eq('id', id)
            .select('id')
            .single();

        if (error) throw error;

        return data;
    }
};

module.exports = Donation;
