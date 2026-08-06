# Boletim

Controle pessoal de vida acadêmica: períodos, disciplinas, notas e cursos
livres, com a pergunta que importa sempre visível — **quanto falta pra
passar**.

## O problema

Planilha resolve, mas não escala: toda disciplina nova é uma cópia de
fórmula, todo período é uma aba nova, e "quanto preciso tirar na próxima
prova" é uma conta manual toda vez. O Boletim existe pra isso ser automático:
você cadastra a disciplina uma vez (com a regra de nota dela), lança as notas
conforme elas saem, e o app calcula sozinho a média e o quanto falta.

## Escopo do MVP

O que a v1 cobre, e só isso — sem funcionalidade especulativa:

- **Conta pessoal.** Cadastro exige só e-mail e senha. Nome, foto e
  instituição são opcionais, porque a única coisa que o app realmente
  precisa de você é uma forma de identificar seus dados.
- **Períodos.** Um período representa um semestre/módulo/ciclo do seu curso
  (ex: "1º Período de Biomedicina"). Tem nome, curso e datas — tudo exceto o
  nome é opcional.
- **Disciplinas dentro de um período**, cada uma com sua própria regra de
  nota:
  - **Nota mínima pra aprovação** (padrão 6.00, mas configurável por
    disciplina — cada curso/instituição tem seu próprio critério).
  - **Peso ligado ou desligado.** Desligado, a média é a soma das notas
    dividida pela quantidade de avaliações. Ligado, cada avaliação tem um
    peso próprio e a média é ponderada (`Σ(nota × peso) / Σ(peso)`). Isso
    cobre tanto o caso "quatro provas, todas valendo igual" quanto o caso
    "prova vale 7, trabalho vale 3".
  - **Previsão do total de avaliações** (quantidade, se não usa peso; soma
    dos pesos previstos, se usa peso). Com isso o app calcula a nota que
    falta tirar nas avaliações restantes pra bater a média mínima. Sem essa
    previsão preenchida, ele mostra só a média atual — não força o usuário a
    prever o semestre inteiro de cara.
- **Lançamento de notas** por avaliação (nome, nota, peso opcional, data),
  com exclusão individual.
- **Cursos livres**: registro de cursos extracurriculares (nome, disciplina
  relacionada, carga horária, quando foi feito, e opcionalmente em qual
  período do curso principal isso se encaixa).

O que fica de fora de propósito, pra v1 não virar escopo infinito:
relatório/PDF do boletim, múltiplos cursos simultâneos como entidade própria,
notificações, compartilhamento entre usuários, edição de senha/recuperação de
conta.

## Stack e por que essa escolha

| Camada | Escolha | Motivo |
|---|---|---|
| Linguagem | PHP 8.1+, sem framework | Projeto de estudo — o objetivo é entender o que um framework faria por baixo, não abstrair isso |
| Banco | PostgreSQL via Supabase | Supabase dá um Postgres gerenciado de graça pra esse porte de projeto; o app fala direto com o Postgres via PDO, sem depender da API REST do Supabase |
| Autenticação | Própria (sessão PHP + `password_hash`) | Não usa Supabase Auth — login/senha são gerenciados pela própria aplicação |
| Frontend | HTML/CSS/JS simples, mobile-first | Uso previsto é celular; PWA-like sem exigir build step ou JS framework |
| Dependências | Composer só para autoload PSR-4 e `vlucas/phpdotenv` | Sem framework, mas sem reinventar autoload/env |

## Arquitetura

MVC bem enxuto, sem ORM — todo acesso a dado é SQL explícito via PDO
(`PDO::ATTR_EMULATE_PREPARES => false`, então os `?`/`:named` viram
prepared statements de verdade no Postgres).

```
config/database.php     Lê o .env e monta a config de conexão
database/schema.sql      Schema completo: tabelas, índices, triggers de updated_at
database/migrate.php     Aplica schema.sql no banco configurado (php database/migrate.php)

src/Core/
  Router.php              Roteador com parâmetros de path ({id}) e validação
                           automática de CSRF em toda rota POST
  Database.php             Conexão PDO singleton
  Auth.php                 Sessão: login/logout/checagem/exigir-login
  Csrf.php                 Geração e validação de token CSRF
  View.php                 Renderiza uma view dentro do layout
  Flash.php                Mensagens de uma exibição só (erro/sucesso)

src/Controllers/           Um controller por recurso (Auth, Perfil, Periodo,
                            Disciplina, Avaliacao, CursoLivre) — recebem a
                            request, chamam o Model/Service certo, redirecionam

src/Models/                Uma classe por tabela, métodos estáticos, SQL puro.
                            Toda query já sai filtrada por user_id (ou por
                            join até o dono), então um usuário nunca alcança
                            dado de outro mesmo adivinhando um ID na URL

src/Services/Boletim.php   A regra de negócio central: dado o registro da
                            disciplina + suas avaliações, calcula média,
                            situação (sem_notas / em_dia / em_andamento /
                            risco / aprovado / reprovado) e quanto falta

views/                     Templates PHP puro. layout.php é o shell (topbar +
                            navbar mobile), partials/flash.php mostra as
                            mensagens, cada recurso tem sua pasta

public/                    Front controller (index.php), .htaccess (Apache),
                            assets estáticos e uploads de foto de perfil
```

### Fluxo de uma request

`public/index.php` monta o `Router`, registra as rotas (cada uma
opcionalmente envolvida por um middleware `$protegido` que exige sessão
ativa) e despacha. Toda rota `POST` passa primeiro pela checagem de CSRF
(`Csrf::valido`) antes de chegar no controller — isso é automático no
`Router::post()`, nenhum controller precisa lembrar de validar token.

### Modelo de dados

```
users (1) ──── (0..1) profiles
  │
  └── (0..N) periodos ──── (0..N) disciplinas ──── (0..N) avaliacoes
  │
  └── (0..N) cursos_livres ──── (0..1) periodos   [opcional, on delete set null]
```

Todas as tabelas de dado do usuário referenciam `users(id)` (direta ou
indiretamente) com `on delete cascade` — apagar a conta apaga tudo que é
dela, sem lixo órfão no banco.

## Regra de negócio: cálculo de andamento

Fica em `src/Services/Boletim.php`, é usada tanto na listagem de disciplinas
quanto na tela de detalhe, e é a parte do app que realmente importa:

1. **Média.** `peso = 1` pra toda avaliação se `usa_peso = false` (vira
   média simples); senão usa o peso lançado em cada avaliação.
2. **Quanto falta.** Só é calculado se a disciplina informou quantas
   avaliações/peso total ela vai ter. A partir disso:
   `nota_necessária = (nota_mínima × total_previsto − soma_atual) / (total_previsto − feito_até_agora)`
3. **Classificação** (usada nos badges de cor):
   - `sem_notas` — nenhuma avaliação lançada ainda
   - `aprovado` / `reprovado` — todas as avaliações previstas já foram
     lançadas
   - `em_dia` — média atual já bate a mínima, ainda tem avaliação pra vir
   - `em_andamento` — abaixo da mínima, mas ainda dá pra recuperar
   - `risco` — a nota necessária nas restantes passaria de 10 (matematicamente
     impossível)

## Segurança

- Senhas com `password_hash` (bcrypt) + `password_verify`, nunca texto puro.
- CSRF: token por sessão, validado em toda `POST` (ver `Router::post`).
- Toda query de leitura/escrita de dado de usuário é escopada por `user_id`
  no próprio SQL — não existe endpoint que confie só no ID da URL.
- Upload de foto de perfil valida mime real (`mime_content_type`, não a
  extensão do arquivo), limita tamanho (3 MB) e usa nome de arquivo
  determinístico (`perfil-{user_id}.ext`) — não usa o nome enviado pelo
  usuário.
- `.env` fora do controle de versão (`.gitignore`); credenciais do Supabase
  nunca ficam no código.

## Setup local

Pré-requisitos: PHP 8.1+, extensão `pdo_pgsql`, Composer, uma conta Supabase
(camada free resolve).

```bash
# 1. instalar a extensão do Postgres pro PHP (uma vez, no sistema)
sudo apt install php8.3-pgsql   # ajuste a versão conforme seu PHP

# 2. dependências
composer install

# 3. variáveis de ambiente
cp .env.example .env
# preencher DB_HOST / DB_PORT / DB_USER / DB_PASS com os dados de
# Project Settings → Database → Connection string no painel do Supabase

# 4. aplicar o schema no banco
php database/migrate.php

# 5. subir localmente
php -S localhost:8000 -t public public/index.php
```

Acesse `http://localhost:8000` — a primeira tela redireciona pro login/registro.

## Deploy

O app não roda em plataformas serverless (Vercel e afins) — depende de
sessão de arquivo e não tem PHP nativo lá. Precisa de um host que rode um
container/processo PHP contínuo. O `Dockerfile` na raiz cobre isso (PHP 8.3 +
Apache + `pdo_pgsql`, servindo `public/` como document root).

**Render** (recomendado, tier free sem cartão de crédito):

1. New → Web Service → conecta o repositório no GitHub.
2. Runtime: Docker (o Render detecta o `Dockerfile` sozinho).
3. Em Environment, adiciona as mesmas variáveis do `.env.example`:
   `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Deploy. O serviço free "dorme" após 15 min sem acesso e leva ~1 min pra
   acordar no próximo request — normal, não é erro.

Funciona do mesmo jeito em qualquer host que suba a partir de um
`Dockerfile` (Railway, Fly.io, um VPS com Docker, etc.) — só variam os passos
de configurar as variáveis de ambiente na interface de cada um.

> Sessão de login funciona normalmente (é um único container rodando o
> tempo todo, não serverless). O que **não** persiste entre reinícios/redeploys
> é a foto de perfil, que hoje é salva em `public/uploads/` — arquivo
> local sem disco persistente. Ver "Limitações conhecidas" no fim deste
> documento.

## Rotas

| Método | Rota | Descrição |
|---|---|---|
| GET/POST | `/login`, `/registro`, `/logout` | Autenticação |
| GET/POST | `/perfil` | Perfil opcional (nome, foto, instituição) |
| GET | `/periodos` | Lista de períodos do usuário |
| GET/POST | `/periodos/novo`, `/periodos` | Criar período |
| GET | `/periodos/{id}` | Detalhe do período (disciplinas) |
| GET/POST | `/periodos/{id}/editar` | Editar/excluir período |
| GET/POST | `/periodos/{periodoId}/disciplinas/novo`, `/periodos/{periodoId}/disciplinas` | Criar disciplina |
| GET | `/disciplinas/{id}` | Detalhe da disciplina (notas, média, quanto falta) |
| GET/POST | `/disciplinas/{id}/editar` | Editar/excluir disciplina |
| POST | `/disciplinas/{id}/avaliacoes` | Lançar nota |
| POST | `/avaliacoes/{id}/excluir` | Excluir nota |
| GET | `/cursos-livres` | Lista de cursos livres |
| GET/POST | `/cursos-livres/novo`, `/cursos-livres/{id}/editar` | Criar/editar/excluir curso livre |

## Limitações conhecidas / próximos passos

- Sem recuperação de senha (só cadastro/login/logout).
- Sem exportação/PDF do boletim.
- Um usuário só enxerga um "curso" por período (não existe entidade curso
  separada) — suficiente pro uso pessoal previsto, mas limitaria alguém
  cursando duas graduações em paralelo.
- Testado manualmente ponta a ponta contra um banco Supabase real; não há
  suíte de testes automatizados ainda.
- Foto de perfil é salva em disco local (`public/uploads/`). Em hosts sem
  disco persistente (a maioria dos tiers free), ela some no próximo
  redeploy/reinício. Solução planejada: mover pra Supabase Storage, já que o
  projeto já depende do Supabase pro banco.
