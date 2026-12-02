# AgendaPro

- **Nome completo:** Ana Giulia de Brito Brasil (nº 2)

## Descrição do Projeto

O AgendaPro é um sistema web de gerenciamento de contatos, desenvolvido para facilitar a organização e o armazenamento de informações pessoais e profissionais.

### Funcionalidades implementadas

- Cadastro de usuários e autenticação.
- Cadastro, edição e exclusão de contatos.
- Listagem e pesquisa de contatos por nome ou e-mail.
- Armazenamento de telefone, e-mail, tipo e observações.
- Upload e exibição de fotos dos contatos.
- Exportação da agenda de contatos em PDF.
- Atualização das informações do perfil.
- Alteração de senha.
- Gerenciamento da conta do usuário.

## Tecnologias Utilizadas

- PHP
- Laravel
- MySQL
- HTML
- CSS
- Tailwind CSS
- JavaScript
- Blade

## Como Executar o Projeto

### Pré-requisitos

- PHP 8.3 ou superior.
- Composer.
- MySQL.
- Node.js e NPM.
- Git.

### Instalação

**Clonar o repositório:**

```bash
git clone https://github.com/gbrsillws/agendapro.git
```

**Entrar na pasta do projeto:**

```bash
cd agendapro
```

**Instalar as dependências:**

```bash
composer install
```

**Criar o arquivo de configuração:**

```bash
cp .env.example .env
```

**Gerar a chave da aplicação:**

```bash
php artisan key:generate
```

**Configurar o banco de dados MySQL no arquivo `.env`:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agendapro
DB_USERNAME=root
DB_PASSWORD=
```

- Criar previamente um banco de dados chamado `agendapro`.

**Executar as migrações:**

```bash
php artisan migrate
```

**Criar o link de armazenamento:**

```bash
php artisan storage:link
```

**Instalar as dependências do frontend:**

```bash
npm install
```

**Compilar os arquivos:**

```bash
npm run build
```

**Iniciar o servidor:**

```bash
php artisan serve
```

Acessar pelo navegador:

```text
http://127.0.0.1:8000
```

## Considerações Finais

O AgendaPro foi desenvolvido com o objetivo de aplicar conhecimentos de desenvolvimento web, banco de dados, programação em PHP e utilização do framework Laravel, criando uma aplicação funcional para gerenciamento de contatos.
