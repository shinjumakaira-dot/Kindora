const supabase = require('../config/supabase');

const conversationColumns = 'id, id_pengguna_1, id_pengguna_2, tanggal_dibuat';
const messageColumns = 'id, id_percakapan, id_pengirim, isi_pesan, tanggal_kirim';

const Conversation = {
    // Percakapan antara dua pengguna, urutan id tidak penting
    async findByParticipants(a, b) {
        const { data, error } = await supabase
            .from('percakapan')
            .select(conversationColumns)
            .or(`and(id_pengguna_1.eq.${a},id_pengguna_2.eq.${b}),and(id_pengguna_1.eq.${b},id_pengguna_2.eq.${a})`)
            .maybeSingle();

        if (error) throw error;

        return data;
    },

    async findById(id) {
        const { data, error } = await supabase
            .from('percakapan')
            .select(conversationColumns)
            .eq('id', id)
            .maybeSingle();

        if (error) throw error;

        return data;
    },

    async findByUser(id_pengguna) {
        const { data, error } = await supabase
            .from('percakapan')
            .select(conversationColumns)
            .or(`id_pengguna_1.eq.${id_pengguna},id_pengguna_2.eq.${id_pengguna}`)
            .order('tanggal_dibuat', { ascending: false });

        if (error) throw error;

        return data;
    },

    async create(id_pengguna_1, id_pengguna_2) {
        const { data, error } = await supabase
            .from('percakapan')
            .insert({ id_pengguna_1, id_pengguna_2 })
            .select(conversationColumns)
            .single();

        if (error) throw error;

        return data;
    }
};

const Message = {
    async create(data) {
        const { data: message, error } = await supabase
            .from('pesan')
            .insert({
                id_percakapan: data.id_percakapan,
                id_pengirim: data.id_pengirim,
                isi_pesan: data.isi_pesan
            })
            .select(messageColumns)
            .single();

        if (error) throw error;

        return message;
    },

    // Pesan terbaru dari tiap percakapan, untuk daftar percakapan
    async findLatestByConversations(id_percakapan) {
        if (!id_percakapan.length) return [];

        const { data, error } = await supabase
            .from('pesan')
            .select(messageColumns)
            .in('id_percakapan', id_percakapan)
            .order('tanggal_kirim', { ascending: false })
            .limit(100);

        if (error) throw error;

        return data;
    },

    // Riwayat pesan satu percakapan, terbaru dulu, dengan pagination
    async findByConversation(id_percakapan, { page, limit }) {
        const offset = (page - 1) * limit;

        const { data, error, count } = await supabase
            .from('pesan')
            .select(messageColumns, { count: 'exact' })
            .eq('id_percakapan', id_percakapan)
            .order('tanggal_kirim', { ascending: false })
            .range(offset, offset + limit - 1);

        if (error) throw error;

        return { rows: data, total: count };
    }
};

module.exports = { Conversation, Message };
