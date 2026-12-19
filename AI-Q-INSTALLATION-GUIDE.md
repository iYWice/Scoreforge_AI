# AI-Q Installation Guide

**Version 1.0**  
**Last Updated:** December 2026

This guide explains how to install and run AI-Q on a development or classroom computer. AI-Q is a Laravel web application for managing exams and student performance analytics.

## Table of Contents

1. [Verify System Requirements](#1-verify-system-requirements)
2. [Prepare the Computer](#2-prepare-the-computer)
3. [Access AI-Q](#3-access-ai-q)
4. [Install the Application](#4-install-the-application)
5. [Configure the Environment](#5-configure-the-environment)
6. [Keep AI-Q Running](#6-keep-ai-q-running)
7. [Configure Optional Features](#7-configure-optional-features)
8. [Share AI-Q](#8-share-ai-q)
9. [Confirm Successful Installation](#9-confirm-successful-installation)

## 1. Verify System Requirements

### 1.1 Installation Computer

- Windows 10/11, macOS, or Linux
- Git
- PHP 8.3 or newer with Composer-compatible extensions
- Composer 2
- Node.js 22.12 or newer and npm
- MySQL Server, XAMPP, Laragon, or another compatible MySQL installation
- PDO MySQL PHP extension
- A modern web browser
- A Gemini API key only when AI-assisted features are needed

For the automated test suite, PDO SQLite is also required.

Verify the main tools in a terminal:

```sh
git --version
php -v
composer --version
node -v
npm -v
```

MySQL must be running before the database is created.

### 1.2 Teachers and Students

- A computer or mobile device with a modern web browser
- A stable local or internet connection
- No additional application installation is required for browser users

## 2. Prepare the Computer

1. Install Git, PHP, Composer, Node.js, and MySQL.
2. On Windows, enable the required PHP extensions in `php.ini`, including `pdo_mysql`.
3. Start the MySQL service or XAMPP/MySQL server.
4. Choose a project location that does not require restricted access.
5. Create or open a database management tool such as phpMyAdmin if MySQL will be managed through a browser.

Confirm PHP database support:

```sh
php -m | findstr PDO
```

On macOS or Linux, use `php -m | grep PDO` instead.

## 3. Access AI-Q

Choose one supported transfer method.

### Option A: Clone from GitHub

```powershell
cd C:\Users\YourName\Desktop
git clone https://github.com/iYWice/Scoreforge_AI.git
cd Scoreforge_AI
```

### Option B: Use a ZIP or USB Copy

1. Extract or copy the complete project folder.
2. Open the folder in VS Code or another terminal.
3. Do not copy another computer's `vendor` or `node_modules` folder. Dependencies must be installed on the target computer.

## 4. Install the Application

### Step 1: Install PHP dependencies

```sh
composer install
```

If Composer reports a missing PHP extension, install or enable that extension before continuing.

### Step 2: Install frontend dependencies

```sh
npm ci
```

Use `npm install` only if `package-lock.json` is missing or incompatible.

### Step 3: Create the environment file

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Command Prompt:

```cmd
copy .env.example .env
```

macOS or Linux:

```sh
cp .env.example .env
```

### Step 4: Generate the application key

```sh
php artisan key:generate
```

### Step 5: Create the database

Create an empty MySQL database named `scoreforge_ai`:

```sql
CREATE DATABASE scoreforge_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

In phpMyAdmin, select **Databases**, enter `scoreforge_ai`, and click **Create**.

### Step 6: Create the database tables

```sh
php artisan migrate
```

Do not use `php artisan migrate:fresh` on a database containing data that must be preserved. It deletes existing tables and records.

## 5. Configure the Environment

Open `.env` and configure the local application and database values.

```dotenv
APP_NAME="Ai-Q"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=scoreforge_ai
DB_USERNAME=root
DB_PASSWORD=
```

Use the actual MySQL username and password for the installation computer. XAMPP commonly uses `root` with an empty password, but this may vary.

After changing environment settings:

```sh
php artisan optimize:clear
```

### Moving Existing AI-Q Data

For a completely new installation, skip this section.

To transfer existing users, classes, exams, questions, attempts, and analytics:

1. On the old computer, open phpMyAdmin and select `scoreforge_ai`.
2. Choose **Export**, select SQL format, and save the `.sql` file.
3. On the new computer, create/select `scoreforge_ai`.
4. Choose **Import**, select the exported file, and start the import.
5. Run `php artisan migrate`.

Do not import over a database that contains the same data until you have confirmed a backup is available.

## 6. Keep AI-Q Running

The recommended development command starts the web server and Vite asset server:

```sh
composer run dev
```

Open the URL printed in the terminal, normally:

```text
http://127.0.0.1:8000
```

Keep the terminal running while AI-Q is in use.

### Run Services Separately

Terminal 1:

```sh
php artisan serve
```

Terminal 2:

```sh
npm run dev
```

To test only the compiled production frontend:

```sh
npm run build
```

## 7. Configure Optional Features

### Gemini AI

Gemini is optional. Examinations and local analytics can run without it. Add the API configuration to `.env`:

```dotenv
GEMINI_API_KEY=your_gemini_api_key
GEMINI_MODEL=gemini-3.5-flash-lite
```

Use a model available to the API account. After saving `.env`, clear Laravel configuration:

```sh
php artisan config:clear
```

Never commit an actual API key or `.env` file to GitHub.

## 8. Share AI-Q

For use on the installation computer only, open `http://127.0.0.1:8000`.

To allow another device on the same local network to open AI-Q:

```sh
php artisan serve --host=0.0.0.0 --port=8000
```

Then open `http://SERVER-COMPUTER-IP:8000` on the other device, for example:

```text
http://192.168.1.50:8000
```

Both devices must be connected to the same network. Allow PHP/port `8000` through the server computer's firewall if connections are blocked. Public internet deployment requires a host, HTTPS, secure environment settings, and database access controls.

## 9. Confirm Successful Installation

Check that:

- AI-Q loads at `http://127.0.0.1:8000`
- A teacher account can register or log in
- The Teacher Command Center opens
- A class and subject can be created
- An exam can be created and questions can be added
- An exam can be published
- A student account can join the class or enter an exam code
- An exam submission is saved
- Teacher analytics and results open after submission
- Gemini-based insights work if Gemini was configured
- `composer run dev` starts both the Laravel server and Vite services

## Troubleshooting

### Database connection failed

- Confirm MySQL is running.
- Confirm `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` match MySQL.
- Run `php artisan optimize:clear` after editing `.env`.

### Missing PHP extension

- Run `php -m` and verify that `pdo_mysql` is listed.
- Enable the named extension in `php.ini` and restart the terminal/MySQL service.

### Vite or asset errors

- Run `npm ci`.
- Run `npm run build` or `npm run dev`.
- Confirm both dependencies and the Laravel server are running.

### Migration errors

- Confirm the `scoreforge_ai` database exists.
- Confirm the database user has permission to create and alter tables.
- Run `php artisan migrate` rather than `migrate:fresh` when existing data must be preserved.

## Updating an Existing Installation

In the AI-Q project folder:

```sh
git pull
composer install
npm ci
php artisan migrate
php artisan optimize:clear
composer run dev
```

If `package-lock.json` changed, `npm ci` uses the dependency versions recorded by the project.

## Testing

Run the complete test suite:

```sh
php artisan test --compact
```

Run one test file:

```sh
php artisan test --compact tests/Feature/ExampleTest.php
```
