# NexoraDesk CRM

A modern self-hosted CRM platform built with Laravel 12, Vue 3, and MySQL.

NexoraDesk CRM is designed to help businesses organize customer and company information through a clean and intuitive interface.

## Features

### Available Modules

- **Dashboard** – Overview of CRM data and activities.
- **Contacts Management** – Create, manage, and organize contacts.
- **Companies Management** – Manage company information and associated contacts.

Additional features are under development and will be verified in future releases.

## Screenshots

### Dashboard

![NexoraDesk CRM - Dashboard](crm-1.jpg)

### Contacts

![NexoraDesk CRM - Contacts](crm-2.jpg)

### Companies

![NexoraDesk CRM - Companies](crm-3.jpg)

### CRM Interface

![NexoraDesk CRM - Interface](crm-4.jpg)

## Demo

Explore the project demo:

**[NexoraDesk CRM – Live Demo](https://pablorrr.github.io/nexoradesk-crm/)**

## Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Vue 3
- **State Management:** Pinia
- **Routing:** Vue Router
- **Database:** MySQL
- **Authentication:** Laravel Sanctum
- **Build Tool:** Vite
- **Styling:** Tailwind CSS

## Requirements

- PHP 8.2 or higher
- MySQL 8.0 or higher
- Composer
- Node.js and npm
- Apache or Nginx web server

## Installation

NexoraDesk CRM currently requires manual installation.

### 1. Download the project

Clone the repository:

```bash
git clone https://github.com/pablorrr/nexoradesk-crm.git
cd nexoradesk-crm
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure the environment

Copy the example environment file:

```bash
cp .env.example .env
```

Configure your database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexoradesk
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Populate the database

```bash
php artisan db:seed
```

### 7. Install frontend dependencies

```bash
npm install
```

If npm reports vulnerabilities and recommends running `npm audit fix`, execute:

```bash
npm audit fix
```

### 8. Start the frontend development server

```bash
npm run dev
```

### 9. Start the application

Open a new terminal window and run:

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

### Login Information

To log in, use any email address listed in the `users` database table.

The default test password is:

```text
password
```

Alternatively, you can use the **Create Account** link on the login page to register a new account.

## Project Status

**Early Development Version**

NexoraDesk CRM is currently under active development.

This repository contains an early version of the application. Features and functionality may change between releases.

Some modules and functionalities are still being developed and tested.

## License

NexoraDesk CRM is proprietary software.

All rights reserved. Unauthorized copying, modification, distribution, or commercial use of this software is prohibited without prior written permission from the copyright holder.

Third-party components are distributed under their respective licenses.

## Support

Support information and documentation will be provided in future releases.