# Arbolist - Sistema Interno da Arbolab

Sistema de gestão administrativa para controle de alunos, cursos, matrículas, pagamentos e certificados.

## Requisitos

- PHP 8.4+
- PostgreSQL 15+
- Node.js 18+
- Composer

## Instalação Rápida

1. **Clone o repositório**
```bash
git clone <seu-repo>
cd sistema-interno
```

2. **Instale dependências**
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

3. **Configure PostgreSQL**

Crie o banco:
```bash
createdb arbolist -U seu_usuario
```

Atualize `.env`:
```
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=arbolist
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

4. **Execute migrations**
```bash
php artisan migrate:fresh --seed
```

5. **Compile assets**
```bash
npm run build
```

## Iniciar

```bash
php artisan serve
```

Acesse: `http://localhost:8000`

**Login padrão:** admin@arbolab.com / Admin@123456

## Estrutura

- `app/Models` - Modelos Eloquent com scopes e métodos de negócio
- `app/Http/Controllers` - Controllers com eager loading otimizado
- `app/Http/Requests` - Validação de formulários
- `database/migrations` - Schema do banco de dados
- `database/seeders` - Dados iniciais
- `resources/views` - Templates Blade
- `routes/web.php` - Rotas da aplicação

## Funcionalidades

- ✅ Autenticação de admin
- ✅ CRUD de alunos com busca
- ✅ Gestão de matrículas (regular/cancelada/trancada)
- ✅ Controle de pagamentos (em dia/pendente) independente da matrícula
- ✅ Emissão de certificados com status (valido/vencendo/vencido)
- ✅ Dashboard com 4 KPIs + 5 gráficos Chart.js
- ✅ Soft deletes para auditoria completa
- ✅ Indexes em todas as tabelas para performance
- ✅ Constraint UNIQUE(aluno_id, curso_id) para evitar duplicação

## Banco de Dados

**Tabelas principais:**
- `alunos` - Participantes
- `cursos` - Definição de cursos
- `turmas` - Ofertas específicas
- `matriculas` - Matrícula do aluno em curso (UNIQUE por aluno+curso)
- `pagamentos` - Controle financeiro (independente de matrícula)
- `certificados` - Certificados emitidos

**Garantias de integridade:**
- Foreign keys com CASCADE delete
- Soft deletes em todas as tabelas
- Indexes em FK, status, datas
- Validação em Form Requests

## API de Rotas

**Autenticadas:**
- `GET /dashboard` - Dashboard com gráficos
- `CRUD /alunos` - Gestão de alunos
- `CRUD /matriculas` - Gestão de matrículas
- `POST /matriculas/{id}/cancelar` - Cancelar matrícula
- `POST /matriculas/{id}/trancar` - Trancar matrícula
- `POST /matriculas/{id}/reativar` - Reativar matrícula
- `CRUD /pagamentos` - Gestão de pagamentos
- `GET /certificados` - Visualizar certificados

**Públicas:**
- `GET /login` - Página de login
- `POST /logout` - Logout

## Desenvolvimento

```bash
# Novo seeder
php artisan make:seeder NovoSeeder

# Nova migration
php artisan make:migration create_tabela

# Novo model
php artisan make:model Modelo -m

# Limpar cache
php artisan cache:clear
```

## Troubleshooting

**Conexão PostgreSQL recusada:**
- Verifique se PostgreSQL está rodando: `psql -U seu_usuario`
- Valide credenciais no `.env`

**Assets não carregam:**
```bash
npm run build
php artisan cache:clear
```

**Permissões de arquivo:**
```bash
chmod -R 755 storage bootstrap/cache
```

## Tecnologias

- Laravel 12
- PostgreSQL 18
- Tailwind CSS 4
- Chart.js 4
- PHP 8.4

## License

Arbolab © 2026
