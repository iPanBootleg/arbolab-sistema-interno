# Guia de Configuração - Arbolist

## Requisitos do Sistema

- **PHP**: 8.4+
- **PostgreSQL**: 15+
- **Node.js**: 18+ e npm
- **Git**: 2.0+

## Instalação Rápida

### 1. Clonar o Repositório
```bash
git clone <repo-url> arbolist
cd arbolist
```

### 2. Instalar Dependências PHP
```bash
composer install
```

### 3. Instalar Dependências Node.js
```bash
npm install
```

### 4. Compilar Assets
```bash
npm run build
```

### 5. Configurar Variáveis de Ambiente
```bash
cp .env.example .env
```

Editar `.env` e preencher:
```
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=arbolist
DB_USERNAME=seu_usuario_postgres
DB_PASSWORD=sua_senha
```

### 6. Gerar Chave da Aplicação
```bash
php artisan key:generate
```

### 7. Executar Migrações e Seeds
```bash
php artisan migrate:fresh --seed
```

### 8. Iniciar o Servidor
```bash
php artisan serve
```

Acesse: **http://127.0.0.1:8000**

## Credenciais Padrão

- **Email**: admin@arbolab.com
- **Senha**: Admin@123456

## Estrutura do Projeto

```
├── app/
│   ├── Http/Controllers/     # Controladores CRUD
│   ├── Models/               # 6 modelos com relacionamentos
│   └── Http/Requests/        # Form Requests com validação
├── database/
│   ├── migrations/           # 9 migrações
│   └── seeders/              # 8 seeders com dados realistas
├── resources/views/          # Templates Blade + Tailwind
├── routes/web.php            # Rotas autenticadas
└── config/                   # Configurações Laravel
```

## Funcionalidades

✅ **Dashboard**: 4 KPIs + 5 gráficos interativos
✅ **Alunos**: CRUD completo com busca por nome/CPF
✅ **Matrículas**: Gerenciar, trancar, cancelar, reativar
✅ **Pagamentos**: CRUD com filtros de status e período
✅ **Certificados**: Visualização com status de validade
✅ **Autenticação**: Login seguro com sessions

## Comandos Úteis

```bash
# Iniciar servidor
php artisan serve

# Compilar assets em watch mode
npm run dev

# Resetar banco de dados com seeds
php artisan migrate:fresh --seed

# Tinker (shell interativo)
php artisan tinker

# Limpar cache
php artisan cache:clear
```

## Banco de Dados

**Tabelas Principais:**
- `alunos` - Registro de alunos
- `cursos` - Cursos disponíveis
- `turmas` - Turmas por curso
- `matriculas` - Relacionamento aluno-curso
- `pagamentos` - Pagamentos de matrículas
- `certificados` - Certificados emitidos

Todas as tabelas suportam **soft deletes** para auditoria.

## Suporte

Para dúvidas ou problemas, abra uma issue no repositório.

---
**Versão**: 1.0.0
**Última atualização**: Fevereiro/2026
