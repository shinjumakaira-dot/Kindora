-- US-13: token reset password, disimpan sebagai hash, berlaku 15 menit.
CREATE TABLE IF NOT EXISTS public.token_reset_password (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id UUID NOT NULL REFERENCES public.profil_pengguna(id) ON DELETE CASCADE,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TIMESTAMPTZ NOT NULL,
    dibuat_pada TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX IF NOT EXISTS idx_token_reset_user_id
ON public.token_reset_password(user_id);

CREATE INDEX IF NOT EXISTS idx_token_reset_token_hash
ON public.token_reset_password(token_hash);

ALTER TABLE public.token_reset_password
ENABLE ROW LEVEL SECURITY;
