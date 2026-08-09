create or replace function set_updated_at()
returns trigger as $$
begin
    new.updated_at = now();
    return new;
end;
$$ language plpgsql;

drop table if exists avaliacoes cascade;
drop table if exists disciplinas cascade;
drop table if exists cursos_livres cascade;
drop table if exists periodos cascade;
drop table if exists cursos cascade;
drop table if exists profiles cascade;

create table if not exists users (
    id bigserial primary key,
    email text not null unique,
    password_hash text not null,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create or replace trigger trg_users_updated_at
before update on users
for each row execute function set_updated_at();

-- Contadores de rate limiting (login/registro). Fica de fora do drop-and-recreate
-- de propósito: não guarda dado de usuário, só chave + janela + contagem.
create table if not exists rate_limits (
    chave text not null,
    bucket bigint not null,
    tentativas integer not null default 1,
    primary key (chave, bucket)
);

create table profiles (
    id bigserial primary key,
    user_id bigint not null unique references users(id) on delete cascade,
    nome text,
    foto_path text,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create or replace trigger trg_profiles_updated_at
before update on profiles
for each row execute function set_updated_at();

create table cursos (
    id bigserial primary key,
    user_id bigint not null unique references users(id) on delete cascade,
    nome_instituicao text,
    nome_curso text not null,
    qtd_periodos integer not null check (qtd_periodos > 0),
    periodo_atual integer not null default 1 check (periodo_atual > 0),
    nota_minima_padrao numeric(4,2) not null default 6.00 check (nota_minima_padrao > 0 and nota_minima_padrao <= 10),
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now(),
    constraint chk_periodo_atual_dentro_do_curso check (periodo_atual <= qtd_periodos)
);

create or replace trigger trg_cursos_updated_at
before update on cursos
for each row execute function set_updated_at();

create table periodos (
    id bigserial primary key,
    curso_id bigint not null references cursos(id) on delete cascade,
    numero integer not null check (numero > 0),
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now(),
    unique (curso_id, numero)
);

create index idx_periodos_curso_id on periodos(curso_id);

create or replace trigger trg_periodos_updated_at
before update on periodos
for each row execute function set_updated_at();

create table disciplinas (
    id bigserial primary key,
    periodo_id bigint not null references periodos(id) on delete cascade,
    nome text not null,
    carga_horaria integer,
    usa_peso boolean not null default false,
    nota_minima numeric(4,2) not null default 6.00,
    qtd_avaliacoes_previstas integer,
    peso_previsto_total numeric(6,2),
    nota_final_piso numeric(4,2),
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create index idx_disciplinas_periodo_id on disciplinas(periodo_id);

create or replace trigger trg_disciplinas_updated_at
before update on disciplinas
for each row execute function set_updated_at();

create table avaliacoes (
    id bigserial primary key,
    disciplina_id bigint not null references disciplinas(id) on delete cascade,
    nome text not null,
    nota numeric(4,2),
    peso numeric(6,2) not null default 1,
    data_avaliacao date,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create index idx_avaliacoes_disciplina_id on avaliacoes(disciplina_id);

create or replace trigger trg_avaliacoes_updated_at
before update on avaliacoes
for each row execute function set_updated_at();

create table cursos_livres (
    id bigserial primary key,
    user_id bigint not null references users(id) on delete cascade,
    periodo_id bigint references periodos(id) on delete set null,
    nome_curso text not null,
    disciplina_relacionada text,
    carga_horaria integer,
    data_realizacao date,
    certificado_path text,
    created_at timestamptz not null default now(),
    updated_at timestamptz not null default now()
);

create index idx_cursos_livres_user_id on cursos_livres(user_id);

create or replace trigger trg_cursos_livres_updated_at
before update on cursos_livres
for each row execute function set_updated_at();
