# Personal Portfolio with an Admin Dashboard

A personal portfolio website built with Laravel, Vue.js, and Inertia.js. The project is designed to showcase personal information, skills, education, and projects, with an admin dashboard for managing portfolio projects.

## Project Information

- **Project Title:** Personal Portfolio with an Admin Dashboard
- **Developer:** Cherry-mae Layson
- **Course:** Bachelor of Science in Information Systems
- **University:** Caraga State University

## Technologies Used

- Laravel
- Vue.js
- Inertia.js
- TypeScript
- Tailwind CSS
- PHP
- MySQL / SQLite
- Vite

## Features

- Personal profile and introduction
- Skills and education sections
- Portfolio project showcase
- Responsive layout for desktop and mobile devices
- User authentication
- Owner authorization for project management
- Project management functionality

## Installation and Setup

### Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL or SQLite

### 1. Clone the Repository

```bash
git clone https://github.com/cherrymaelayson-boop/layson-portfolio-final.git
```

### 2. Open the Project Folder

```bash
cd layson-portfolio-final
```

### 3. Install Dependencies

```bash
composer install
npm install
```

### 4. Configure Environment

```bash
copy .env.example .env
php artisan key:generate
```

Configure your database settings in the `.env` file.

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Start the Development Server

```bash
composer run dev
```

Open the application in your browser at:

`http://127.0.0.1:8000`

## Demo Owner Account

- **Owner Email:** cherrymaeisawesom@gmail.com
- **Password:** Create or configure the demo password locally.

Only the authorized portfolio owner should have access to project management functions.

## Browser Testing

The following checks should be performed before submission:

- [ ] Portfolio displays correctly on desktop.
- [ ] Portfolio displays correctly on mobile.
- [ ] Navigation links go to the correct sections.
- [ ] Owner can sign in.
- [ ] Signed-out visitors cannot access project management.
- [ ] Non-owner accounts cannot manage projects.
- [ ] Owner can add, edit, and delete projects.
- [ ] Project changes appear on the public portfolio.
- [ ] Invalid project submissions display validation errors.

## Screenshots and Demonstration

Screenshots of the portfolio, admin dashboard, and project management functions will be added here.

A video demonstration will also be provided to show the implementation and functionality of the system.

## Repository

GitHub: https://github.com/cherrymaelayson-boop/layson-portfolio-final

---

Developed by **Cherry-mae Layson**  
Caraga State University
