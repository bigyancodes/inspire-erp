# Locked Technology Stack

## Decision

This project is optimized for:

- Fast office usage
- Low server resource usage
- Shared/cPanel hosting compatibility
- Easy maintenance
- Easy future migration to VPS
- Strong document security
- Simple deployment

---

## Backend

### Laravel 13

Use Laravel as a monolithic application.

Reasons:

- Excellent fit for business/ERP systems
- Strong routing, authentication, validation and ORM
- Good shared hosting compatibility
- Built-in queues and scheduler
- Easy file storage abstraction
- Easy future move to Redis/Octane/VPS

### PHP

Preferred production version:

- PHP 8.5 if fully supported by hosting
- Otherwise PHP 8.4

Development and production should use the same major PHP version where possible.

---

## Database

### MySQL 8

Use MySQL for all relational business data.

Do not use:

- MongoDB
- Firebase as primary database
- PostgreSQL unless hosting requirements change

Important indexes will be created for:

- candidate_code
- passport_number
- phone
- status
- pro_id
- company_id
- demand_id
- country_id
- created_at

---

## Frontend

### Blade

Use Laravel Blade for server-rendered pages.

### Alpine.js

Use Alpine.js for:

- dropdowns
- modals
- tabs
- sidebar
- confirmations
- lightweight interactivity

### Fetch / AJAX

Use targeted AJAX for:

- global candidate search
- document verification
- status changes
- filters
- notifications
- autocomplete
- dynamic dashboard widgets

Avoid full SPA complexity for V1.

### Tailwind CSS

Use Tailwind for the UI system.

The production server only serves compiled CSS.

### Vite

Use Vite for:

- CSS builds
- JavaScript builds
- production asset optimization

---

## Charts

### Chart.js

Use only for meaningful dashboard charts.

Do not overload dashboards with unnecessary graphs.

---

## Authentication

Use Laravel session authentication.

Requirements:

- No public registration
- Superuser creates users
- Strong passwords
- Account active/inactive status
- Login throttling
- Password reset
- Session expiration
- Optional 2FA for Head and Superuser

---

## Roles

V1 has exactly six roles:

- reception
- pro
- documentation
- account
- head
- superuser

Use Laravel Policies/Gates.

Do not introduce a complex permission package until there is a real need.

---

## Queue

### Laravel Database Queue

Use database-backed queues for V1 because it works well on shared hosting.

Queue jobs include:

- Google Drive document backup
- image optimization
- large report generation
- emails
- notification processing

Future VPS option:

- Redis Queue

---

## Scheduler

Use Laravel Scheduler.

Run through cPanel Cron:

```bash
php artisan schedule:run
```

Scheduled tasks:

- expiry checks
- daily DB backup
- retry failed backups
- notification generation
- cleanup of temporary files

---

## File Storage

### Primary / Live Storage

Private Nest hosting storage.

Never place sensitive files directly under a publicly accessible uploads folder.

Use private storage controlled by Laravel authorization.

### Backup Storage

Google Drive is used as an **independent backup**, not as live synchronized storage.

Rule:

> Deleting a live ERP file must never automatically delete the Google Drive backup.

### Future

The application must use Laravel's storage abstraction so live files can later move to:

- Cloudflare R2
- Backblaze B2
- Amazon S3

without redesigning the ERP.

---

## Hosting

### V1

Nest Nepal Cloud Babaal / cPanel.

### Future Scaling

Same Laravel application can later move to:

- VPS
- Redis
- S3-compatible object storage
- Laravel Octane / FrankenPHP

without rebuilding business logic.

---

## Development Laptop

Install:

1. Laravel Herd
2. MySQL Community Server
3. Visual Studio Code
4. Git for Windows

Avoid unnecessary local tools for V1:

- XAMPP
- WAMP
- Docker
- Redis
- MongoDB
- Kubernetes
- separate Node backend

---

## Performance Principles

1. Server-side pagination.
2. Maximum ~50 candidate rows per page by default.
3. Never load every candidate at once.
4. Lazy-load candidate tabs.
5. Use database indexes.
6. Store document metadata in MySQL, not document bytes.
7. Generate image thumbnails.
8. Cache dashboard summaries.
9. Queue slow tasks.
10. Avoid unnecessary JavaScript libraries.
