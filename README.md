# AgendaPro

Aluno: Emanuel Santos da Silva
Número: 13º

Aplicação web para organizar contatos pessoais e profissionais em uma agenda simples e visual. Cada contato pode ter telefone, e-mail, categoria, observações e foto.

> **Escopo:** o AgendaPro gerencia contatos; não é um calendário de compromissos ou agendamentos.

## Recursos

- Cadastro e acesso de usuários.
- Agenda de contatos com criação, consulta, edição e exclusão.
- Busca de contatos por nome ou e-mail.
- Categorias de contato: **Pessoal**, **Trabalho** e **Outros**.
- Foto e observações opcionais para cada contato.
- Painel com resumo dos contatos por categoria.
- Área administrativa para acompanhar usuários e ativar ou desativar contas.
- Edição de perfil, alteração de senha e recuperação de senha.

## Tecnologias

- PHP 8.3 ou superior
- Laravel 13
- SQLite como banco de dados padrão
- Composer
- Node.js e npm
- Blade, Vite e Tailwind CSS

## Requisitos

Antes de começar, instale:

- [PHP](https://www.php.net/) 8.3 ou superior, com as extensões exigidas pelo Laravel e pelo driver SQLite (`pdo_sqlite` e `sqlite3`).
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) e npm
- Git

## Instalação passo a passo

### 1. Clone o repositório

```bash
git clone https://github.com/luizemanuel064-lgtm/Agenda_pro.git
cd Agenda_pro
```

### 2. Prepare o ambiente e o banco SQLite

Copie o arquivo de configuração de exemplo:

```bash
cp .env.example .env
```

Crie o arquivo do banco de dados SQLite, caso ele ainda não exista:

```bash
touch database/database.sqlite
```

No Windows PowerShell, os comandos equivalentes são:

```powershell
Copy-Item .env.example .env
New-Item -ItemType File -Path database/database.sqlite -Force
```

Confira no `.env` se o banco está configurado para SQLite:

```dotenv
DB_CONNECTION=sqlite
```

### 3. Instale as dependências e configure a aplicação

O script `setup` deste projeto instala as dependências PHP e JavaScript, gera a chave da aplicação, executa as migrations e compila os arquivos de frontend:

```bash
composer run setup
```

### 4. Crie o link para as fotos

As fotos dos contatos são armazenadas no disco público do Laravel. Crie o link simbólico para que possam ser exibidas:

```bash
php artisan storage:link
```

### 5. Crie o usuário administrador de demonstração

```bash
php artisan db:seed
```

O seeder cria ou atualiza esta conta:

| E-mail | Senha |
|---|---|
| `admin@admin.com` | `admin123` |

**Importante:** essas credenciais são somente para desenvolvimento local. Troque a senha antes de disponibilizar a aplicação e não execute esse seeder em produção sem antes alterar as credenciais em `database/seeders/AdminSeeder.php` — executar o seeder novamente redefine a senha para o valor configurado nele.

### 6. Inicie a aplicação

```bash
composer run dev
```

O comando inicia os processos de desenvolvimento configurados pelo projeto. Acesse o endereço local exibido no terminal.

## Primeiro acesso

1. Entre com a conta de demonstração de administrador informada acima.
2. No painel, acesse **Gestão de Usuários** para ativar ou desativar contas.
3. Crie uma conta pela tela de cadastro para testar o fluxo de usuário.
4. Contas recém-cadastradas ficam inativas até serem ativadas por um administrador.
5. Depois da ativação, entre com a conta do usuário e use o painel para adicionar contatos à agenda.

Para cada contato, o nome, o telefone e a categoria são obrigatórios. E-mail, observações e foto são opcionais; fotos podem ter até 2 MB. A busca considera nome e e-mail.

## Comandos úteis

Executar os testes automatizados:

```bash
php artisan test
```

Compilar os arquivos de frontend:

```bash
npm run build
```

Executar as migrations pendentes:

```bash
php artisan migrate
```

Limpar o cache de configuração:

```bash
php artisan config:clear
```

## Estrutura do projeto

```text
app/
  Http/Controllers/   Controladores da aplicação
  Http/Middleware/    Middleware de acesso e status da conta
  Models/             Modelos User e Contact
database/
  migrations/         Estrutura do banco de dados
  seeders/            Dados iniciais, incluindo o administrador local
resources/
  views/              Telas Blade
  css/                Estilos
  js/                 JavaScript do frontend
routes/
  web.php             Rotas web
  auth.php            Rotas de autenticação
tests/                Testes automatizados
```

## Configuração adicional

As opções de ambiente ficam no arquivo `.env`, que não deve ser enviado ao Git. O projeto usa SQLite por padrão. Para configurar outro banco de dados ou um serviço de e-mail, ajuste as variáveis correspondentes no `.env` e consulte a documentação do Laravel.

## Contribuições

Contribuições são bem-vindas. Abra uma *issue* para relatar problemas ou sugerir melhorias; para contribuir com código, envie um *pull request* descrevendo as alterações.
