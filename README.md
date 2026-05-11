# Customer Experience Management System

Laravel 10 academic project aligned with Units I-VI of the syllabus. The project keeps two main modules only: customer feedback and support tickets.

## Composer and Artisan Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Composer installs Laravel, Breeze, and framework dependencies. Artisan is used for key generation, migrations, seeders, storage links, route inspection, and serving the app.

## Database

Create a MySQL database:

```sql
CREATE DATABASE cxm_system;
```

Recommended `.env` values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cxm_system
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=log
```

## Demo Logins

- Admin: `admin@example.com` / `password`
- Customer: `customer@example.com` / `password`

## Folder Structure

```text
app/
  Http/
    Controllers/
      Admin/
      Api/
      Auth/
      Syllabus/
      FeedbackController.php
      TicketController.php
      TicketReplyController.php
    Middleware/EnsureRole.php
    Requests/SyllabusContactRequest.php
  Mail/SyllabusDemoMail.php
  Models/Feedback.php
  Models/Ticket.php
  Models/TicketReply.php
  Models/User.php
  Rules/NoSpamWords.php
database/
  migrations/
  seeders/DatabaseSeeder.php
lang/
  en/messages.php
  hi/messages.php
resources/views/
  layouts/
  feedback/
  tickets/
  admin/
  syllabus/
  emails/
routes/
  web.php
  api.php
```

## MongoDB Note

MongoDB is not required for this syllabus implementation. If needed for an optional demo, install `mongodb/laravel-mongodb` with Composer and use it for unstructured activity logs.
