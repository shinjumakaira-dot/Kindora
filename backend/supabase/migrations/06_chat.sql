-- US-15: percakapan antar dua pengguna dan pesan di dalamnya.
-- Satu pasangan pengguna hanya punya satu percakapan, urutan id tidak penting.
CREATE TABLE IF NOT EXISTS public.percakapan (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_pengguna_1 UUID NOT NULL REFERENCES public.profil_pengguna(id) ON DELETE CASCADE,
    id_pengguna_2 UUID NOT NULL REFERENCES public.profil_pengguna(id) ON DELETE CASCADE,
    tanggal_dibuat TIMESTAMPTZ NOT NULL DEFAULT now(),
    CHECK (id_pengguna_1 <> id_pengguna_2)
);

CREATE UNIQUE INDEX IF NOT EXISTS idx_percakapan_pasangan_unik
ON public.percakapan (LEAST(id_pengguna_1, id_pengguna_2), GREATEST(id_pengguna_1, id_pengguna_2));

CREATE INDEX IF NOT EXISTS idx_percakapan_id_pengguna_1
ON public.percakapan(id_pengguna_1);

CREATE INDEX IF NOT EXISTS idx_percakapan_id_pengguna_2
ON public.percakapan(id_pengguna_2);

CREATE TABLE IF NOT EXISTS public.pesan (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_percakapan BIGINT NOT NULL REFERENCES public.percakapan(id) ON DELETE CASCADE,
    id_pengirim UUID NOT NULL REFERENCES public.profil_pengguna(id) ON DELETE CASCADE,
    isi_pesan TEXT NOT NULL,
    tanggal_kirim TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX IF NOT EXISTS idx_pesan_id_percakapan
ON public.pesan(id_percakapan);

CREATE INDEX IF NOT EXISTS idx_pesan_tanggal_kirim
ON public.pesan(tanggal_kirim);

ALTER TABLE public.percakapan
ENABLE ROW LEVEL SECURITY;

ALTER TABLE public.pesan
ENABLE ROW LEVEL SECURITY;
