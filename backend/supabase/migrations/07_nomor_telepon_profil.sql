-- Nomor telepon pengguna, ditampilkan di profil dan informasi donatur
ALTER TABLE public.profil_pengguna
ADD COLUMN IF NOT EXISTS nomor_telepon TEXT;
