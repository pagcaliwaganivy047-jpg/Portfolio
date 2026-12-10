# Ivy Pagcaliwagan — Portfolio with Admin Dashboard
IT 110 Web Systems and Technologies — Final Project
Caraga State University

A public portfolio that showcases my profile, skills, projects, and experience, with a
private dashboard where the portfolio owner can add, edit, and delete projects and read
messages sent from the contact form.

## Features
- **Public Portfolio:** profile, about, skills, projects (loaded from the database), experience, and contact form
- **Manage Projects:** the owner can add, edit, and delete projects from the dashboard sidebar
- **Owner Access:** only the portfolio owner can open Manage Projects and Inbox
- **Bonus: Contact and Inbox:** visitors send messages; the owner reads them and marks them as read

## Tech Stack
- Laravel Vue Starter Kit (Laravel + Inertia + Vue)
- FormKit for the project form
- Laravel Form Requests for server-side validation
- Tailwind CSS
- Database: **SQLite**

## Setup and Run

### 1. Clone and install
```bash
git clone https://github.com/<ivy>/portfolio.git
cd portfolio
composer install
npm install
```

### 2. Environment file
```bash
cp .env.example .env
php artisan key:generate
```
On Windows PowerShell, use `copy .env.example .env` instead of `cp`.

### 3. Database (SQLite)
This project uses SQLite, so no database server is needed.
Make sure `.env` has `DB_CONNECTION=sqlite`, then create the database file:
```bash
# macOS/Linux
touch database/database.sqlite

# Windows PowerShell
ni database/database.sqlite
```
Run the migrations and seed the demo data:
```bash
php artisan migrate --seed
```

### 4. Run the app
```bash
composer run dev
```
Open http://localhost:8000

## Demo Accounts
The seeder (`php artisan migrate --seed`) creates these accounts:

| Role | Email | Password |
|---|---|---|
| Portfolio owner | owner@example.com | password |
| Non-owner (for access testing) | test@example.com | password |

The portfolio owner is the user with `is_owner = true` in the `users` table.
Access is enforced with a `manage-projects` Gate on the routes and in the Form Request.

## Screenshots

### Public Portfolio
![Public Portfolio](docs/screenshots/portfolio.png)

### Projects Section
![Projects Section](docs/screenshots/projects-section.png)

### Manage Projects Dashboard
![Manage Projects](docs/screenshots/manage-projects.png)

### Validation Message
![Validation](docs/screenshots/validation.png)

### Inbox (Bonus)
![Inbox](docs/screenshots/inbox.png)

## Browser Checks Summary

| Check | Result |
|---|---|
| Add, edit, and delete a project | ✅ Each change appears on the public portfolio after a refresh. |
| Submit an invalid project | ✅ Submitting without a title shows "Please enter a project title." and no record is saved. |
| Owner access | ✅ Signed-out visitors are redirected to the login page. A signed-in non-owner (test@example.com) gets 403 Forbidden. |
| Layout | ✅ The public portfolio and dashboard are usable at phone and desktop widths. |
| Contact form (bonus) | ✅ Messages are saved; empty fields show validation errors. |
| Inbox (bonus) | ✅ The owner can view messages and mark them as read; non-owners get 403. |

## Bonus: Contact and Inbox
Visitors can send their name, email, and message from the portfolio's contact form.
Each message is saved to the `messages` table. The owner opens **Inbox** from the
dashboard sidebar to view messages and mark them as read. The contact form is
rate-limited to 5 submissions per minute to prevent spam.

## Video Demonstration
[Watch the video](<your-video-link>)