-- Schema do boletim-app (PostgreSQL / Supabase)
-- Autenticação própria (não usa Supabase Auth): login e senha ficam em "users".

-- ---------------------------------------------------------------------
-- Função utilitária para manter "updated_at" sempre atualizado
-- ---------------------------------------------------------------------
create or replace function set_updated_at()
returns trigger as $$
begin
    new.updated_at = now();
    return new;
end;
$$ language plpgsql;

-- ---------------------------------------------------------------------
-- users: obrigatório só login e senha
-- ---------------------------------------------------------------------
create table users (
    id bigserial primary key,
    email text not null unique,
    password_hash text not null,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create trigger trg_users_updated_at
before update on users
for each row execute function set_updated_at();

-- ---------------------------------------------------------------------
-- profiles: perfil pessoal opcional (1:1 com users)
-- ---------------------------------------------------------------------
create table profiles (
    id bigserial primary key,
    user_id bigint not null unique references users(id) on delete cascade,
    nome text,
    foto_path text,
    instituicao text,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create trigger trg_profiles_updated_at
before update on profiles
for each row execute function set_updated_at();

-- ---------------------------------------------------------------------
-- periodos: períodos/semestres do aluno (ex: "1º Período de Biomedicina")
-- ---------------------------------------------------------------------
create table periodos (
    id bigserial primary key,
    user_id bigint not null references users(id) on delete cascade,
    nome text not null,
    curso text,
    data_inicio date,
    data_fim date,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create index idx_periodos_user_id on periodos(user_id);

create trigger trg_periodos_updated_at
before update on periodos
for each row execute function set_updated_at();

-- ---------------------------------------------------------------------
-- disciplinas: disciplinas de um período
--   usa_peso            -> liga/desliga a regra de peso por avaliação
--   nota_minima          -> nota necessária pra aprovação (padrão 6.00)
--   qtd_avaliacoes_previstas / peso_previsto_total -> usados (opcionalmente)
--   para calcular quanto falta pra passar nas avaliações restantes
-- ---------------------------------------------------------------------
create table disciplinas (
    id bigserial primary key,
    periodo_id bigint not null references periodos(id) on delete cascade,
    nome text not null,
    carga_horaria integer,
    usa_peso boolean not null default false,
    nota_minima numeric(4,2) not null default 6.00,
    qtd_avaliacoes_previstas integer,
    peso_previsto_total numeric(6,2),
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create index idx_disciplinas_periodo_id on disciplinas(periodo_id);

create trigger trg_disciplinas_updated_at
before update on disciplinas
for each row execute function set_updated_at();

-- ---------------------------------------------------------------------
-- avaliacoes: notas lançadas dentro de uma disciplina
--   peso é ignorado na média quando disciplinas.usa_peso = false
--   (a aplicação trata peso = 1 pra todas as avaliações nesse caso)
-- ---------------------------------------------------------------------
create table avaliacoes (
    id bigserial primary key,
    disciplina_id bigint not null references disciplinas(id) on delete cascade,
    nome text not null,
    nota numeric(4,2) not null,
    peso numeric(6,2) not null default 1,
    data_avaliacao date,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create index idx_avaliacoes_disciplina_id on avaliacoes(disciplina_id);

create trigger trg_avaliacoes_updated_at
before update on avaliacoes
for each row execute function set_updated_at();

-- ---------------------------------------------------------------------
-- cursos_livres: cursos extracurriculares do aluno
-- ---------------------------------------------------------------------
create table cursos_livres (
    id bigserial primary key,
    user_id bigint not null references users(id) on delete cascade,
    periodo_id bigint references periodos(id) on delete set null,
    nome_curso text not null,
    disciplina_relacionada text,
    carga_horaria integer,
    data_realizacao date,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create index idx_cursos_livres_user_id on cursos_livres(user_id);

create trigger trg_cursos_livres_updated_at
before update on cursos_livres
for each row execute function set_updated_at();
