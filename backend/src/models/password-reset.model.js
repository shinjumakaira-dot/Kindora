
const supabase = require('../config/supabase');

const PasswordReset = {
    // Menyimpan token reset
    async create(data) {
        const { data: result, error } = await supabase
            .from('token_reset_password')
            .insert(data)
            .select()
            .single();

        if (error) throw error;

        return result;
    },

    // Mencari token yang belum kedaluwarsa
    async findByTokenHash(tokenHash) {
        const { data, error } = await supabase
            .from('token_reset_password')
            .select('*')
            .eq('token_hash', tokenHash)
            .gt('expires_at', new Date().toISOString())
            .maybeSingle();

        if (error) throw error;

        return data;
    },

    // Menghapus token berdasarkan ID
    async deleteById(id) {
        const { error } = await supabase
            .from('token_reset_password')
            .delete()
            .eq('id', id);

        if (error) throw error;
    },

    // Menghapus token lama milik pengguna
    async deleteByUserId(userId) {
        const { error } = await supabase
            .from('token_reset_password')
            .delete()
            .eq('user_id', userId);

        if (error) throw error;
    }
};

module.exports = PasswordReset;