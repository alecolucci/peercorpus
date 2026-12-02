# PeerCorpus — Plataforma Colaborativa de Revisão Sistemática da Literatura

[Português (BR)](#português-br) | [English](#english)

---

## Português (BR)

### 📖 Resumo

O **PeerCorpus** é uma aplicação web desenvolvida em **Laravel** e **Vue.js (Inertia.js)** projetada para apoiar pesquisadores e equipes acadêmicas na condução de **Revisões Sistemáticas da Literatura (RSL)** e revisões de escopo, com foco especial nas Ciências Sociais e Humanidades.

O sistema foi arquitetado para oferecer uma experiência fluida, ergonômica e colaborativa, mantendo alta performance e compatibilidade até mesmo em ambientes de hospedagem compartilhada.

---

### ✨ Funcionalidades Principais

* **Gestão de Projetos:** Criação, edição, visualização e exclusão de revisões sistemáticas com métricas de progresso em tempo real.
* **Importação em Lotes (.RIS) e Deduplicação:** Leitura e importação de referências bibliográficas no formato `.ris` orientadas em lotes para evitar sobrecarga de memória, com detecção automática de duplicatas via DOI e título.
* **Controle de Equipe e Permissões:**
  * **Proprietário (Owner):** Controle total do projeto, gestão de membros e exclusão da revisão.
  * **Administrador (Admin):** Gestão de membros, edição do projeto e resolução de conflitos de triagem.
  * **Colaborador (Collaborator):** Foco operacional na importação, triagem cega e codificação qualitativa.
* **Sistema de Convites por E-mail:** Envio de notificações transacionais via SMTP. Usuários já cadastrados são vinculados imediatamente; novos usuários recebem convite para registro com vínculo automático ao projeto após o cadastro.
* **Triagem Cega (Blind Screening) e Resolução de Conflitos:**
  * Interface ergonômica ("modo esteira") com atalhos de teclado (`←` Rejeitar / `→` Aceitar) para leitura rápida de títulos e resumos.
  * Avaliação independente por pesquisador (os votos dos colegas permanecem ocultos até que o usuário vote).
  * Detecção automática de divergências entre avaliadores e painel exclusivo para veredito final (desempate) por administradores.
* **Codificação Qualitativa (Codebook):** Interface em "Modo Foco" (um artigo por vez) para criação dinâmica de códigos temáticos personalizados (tags com cores) e associação rápida aos artigos aprovados.

---

### 🛠️ Stack Tecnológica

* **Backend:** PHP 8.2+, Laravel 11
* **Frontend:** Vue 3 (Composition API), Inertia.js, Tailwind CSS
* **Autenticação:** Laravel Breeze
* **Banco de Dados:** MySQL / MariaDB (compatível com PostgreSQL e SQLite)

---

### 🚀 Passos para Instalação

#### 1. Pré-requisitos
Certifique-se de ter instalados em seu ambiente:
* PHP >= 8.2 (com extensões `pdo_mysql`, `mbstring`, `xml`, `ctype`, `json`, `bcmath`)
* Composer
* Node.js (>= 18.x) e NPM
* MySQL ou MariaDB

#### 2. Clonar o Repositório e Instalar Dependências
```bash
git clone https://github.com/seu-usuario/peercorpus.git
cd peercorpus

# Instalar dependências do PHP
composer install

# Instalar dependências do Frontend
npm install
```

#### 3. Configurar o Ambiente
Copie o arquivo de exemplo `.env` e gere a chave da aplicação:
```bash
cp .env.example .env
php artisan key:generate
```

Abra o arquivo `.env` e configure os dados do banco de dados e do servidor SMTP para envio de convites:
```env
APP_NAME="PeerCorpus"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peercorpus
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

MAIL_MAILER=smtp
MAIL_HOST=seu_host_smtp
MAIL_PORT=465
MAIL_USERNAME="convites@seudominio.com"
MAIL_PASSWORD="sua_senha_smtp"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="convites@seudominio.com"
MAIL_FROM_NAME="${APP_NAME}"
```
*(Para desenvolvimento local sem disparo real de e-mails, utilize `MAIL_MAILER=log`).*

#### 4. Executar as Migrations e Compilar Assets
```bash
# Criar as tabelas no banco de dados
php artisan migrate

# Compilar os arquivos do Vue/Tailwind para produção
npm run build
```

#### 5. Iniciar o Servidor Local
```bash
php artisan serve
```
Acesse `http://localhost:8000` no navegador, crie sua conta e inicie sua primeira revisão sistemática.

---
---

## English

### 📖 Overview

**PeerCorpus** is a web application built with **Laravel** and **Vue.js (Inertia.js)** designed to support researchers and academic teams in conducting **Systematic Literature Reviews (SLR)** and scoping reviews, with a special focus on the Social Sciences and Humanities.

The platform is engineered to provide a fast, ergonomic, and collaborative workflow while maintaining lightweight performance suitable even for shared hosting environments.

---

### ✨ Key Features

* **Project Management:** Create, edit, view, and delete systematic review projects with real-time progress metrics.
* **Batch .RIS Import & Deduplication:** Client-driven batch processing for `.ris` bibliographic files to prevent memory timeouts, featuring automatic duplicate detection via DOI and Title.
* **Team Management & Role-Based Access Control (RBAC):**
  * **Owner:** Full project control, member management, and project deletion.
  * **Admin:** Member management, project editing, and screening conflict resolution.
  * **Collaborator:** Operational focus on reference importing, blind screening, and qualitative coding.
* **Automated Email Invitation System:** Transactional SMTP email notifications. Existing users are added immediately; unregistered users receive an invitation link that automatically links them to the project upon registration.
* **Blind Screening & Conflict Resolution:**
  * Ergonomic queue interface with keyboard shortcuts (`←` Exclude / `→` Include) for rapid title and abstract screening.
  * Independent reviewer queues (peer votes remain hidden until the current user casts their vote).
  * Automatic conflict detection when reviewers disagree, with a dedicated resolution panel for Admins/Owners to cast the tie-breaking verdict.
* **Qualitative Coding (Codebook):** Distraction-free "Focus Mode" (one article at a time) to dynamically create color-coded thematic tags and toggle them onto included studies.

---

### 🛠️ Tech Stack

* **Backend:** PHP 8.2+, Laravel 11
* **Frontend:** Vue 3 (Composition API), Inertia.js, Tailwind CSS
* **Authentication:** Laravel Breeze
* **Database:** MySQL / MariaDB (compatible with PostgreSQL and SQLite)

---

### 🚀 Installation Steps

#### 1. Prerequisites
Ensure your environment meets the following requirements:
* PHP >= 8.2 (with `pdo_mysql`, `mbstring`, `xml`, `ctype`, `json`, `bcmath` extensions)
* Composer
* Node.js (>= 18.x) & NPM
* MySQL or MariaDB

#### 2. Clone Repository & Install Dependencies
```bash
git clone https://github.com/your-username/peercorpus.git
cd peercorpus

# Install PHP dependencies
composer install

# Install Frontend dependencies
npm install
```

#### 3. Environment Configuration
Copy the example `.env` file and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```

Edit the `.env` file with your database and SMTP credentials:
```env
APP_NAME="PeerCorpus"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peercorpus
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=465
MAIL_USERNAME="invites@yourdomain.com"
MAIL_PASSWORD="your_smtp_password"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="invites@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```
*(For local testing without sending real emails, set `MAIL_MAILER=log`).*

#### 4. Run Database Migrations & Build Assets
```bash
# Run database migrations
php artisan migrate

# Build Vue/Tailwind assets for production
npm run build
```

#### 5. Start the Development Server
```bash
php artisan serve
```
Visit `http://localhost:8000` in your browser, register an account, and create your first systematic review.