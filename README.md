# Personal Portfolio with an Admin Dashboard

A personal portfolio website built using Laravel, Vue.js, and Inertia.js. It showcases personal information, skills, education, and projects, with an admin dashboard that allows the authorized portfolio owner to manage projects.

## Project Information

- **Project Title:** Personal Portfolio with an Admin Dashboard
- **Developer:** Cherry-mae Layson
- **Course:** Bachelor of Science in Information Systems
- **University:** Caraga State University

## Technologies Used

- Laravel 13
- Vue.js 3
- Inertia.js
- TypeScript
- Tailwind CSS
- FormKit
- PHP
- MySQL / SQLite
- Vite

## Features

- Personal profile and introduction
- Skills and education sections
- Dynamic portfolio project showcase
- Responsive desktop and mobile layout
- User authentication
- Owner-only authorization for project management
- Add, edit, and delete portfolio projects
- Database-connected project records
- FormKit client-side form validation
- Laravel Form Requests for server-side validation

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

Create or configure the authorized portfolio owner account before accessing project management.

### 6. Start the Development Server

```bash
composer run dev
```

Open the application in your browser:

`http://127.0.0.1:8000`

## Demo Owner Account

- **Owner Email:** cherrymaeisawesome@gmail.com
- **Password:** Configure the demo password locally.

For security, the demo password is not published in this repository.

Only the authorized portfolio owner can access project management functions.

## Browser Testing

The following functionality has been tested:

- [x] Portfolio displays correctly on desktop.
- [x] Portfolio displays correctly on mobile.
- [x] Navigation links navigate to the correct sections.
- [x] Owner can sign in.
- [x] Signed-out visitors are redirected to sign in.
- [x] Non-owner accounts are denied access to project management.
- [x] Owner can add, edit, and delete projects.
- [x] Project changes appear on the public portfolio.
- [x] Invalid project submissions display validation errors.
- [x] FormKit is integrated into the Create and Edit project forms.

## Screenshots and Demonstration

Screenshots of the following features will be included:

- Public portfolio homepage
- About, Skills, and Education sections
- Manage Projects dashboard
- Add Project form
- Edit Project form
- Project validation

A video demonstration will also be provided, showing the implementation of a feature from backend to frontend and a walkthrough of the completed application.

**Video Demonstration:** [Insert video link]

## Repository

GitHub: https://github.com/cherrymaelayson-boop/layson-portfolio-final

---

Developed by **Cherry-mae Layson**  
Caraga State University
