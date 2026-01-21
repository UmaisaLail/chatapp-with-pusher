# Chat App with Pusher

A real-time chat application built with Laravel 12, Vue 3, Inertia.js, and Pusher for real-time messaging.

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Vue 3, Inertia.js, TypeScript
- **Styling:** Tailwind CSS 4
- **Real-time:** Pusher
- **Database:** SQLite (default) / MySQL / PostgreSQL

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js & npm
- Pusher account (for real-time features)

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd chatapp-with-pusher
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install Node.js dependencies

```bash
npm install
```

### 4. Environment setup

Copy the example environment file:

```bash
cp .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure Pusher

Update your `.env` file with your Pusher credentials:

```env
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=mt1
```

You can get these credentials from [Pusher Dashboard](https://dashboard.pusher.com/).

### 7. Database setup

The application uses SQLite by default. Create the database and run migrations:

```bash
php artisan migrate
```

**For MySQL/PostgreSQL:** Update the `DB_*` variables in your `.env` file accordingly.

### 8. Build assets

For production:

```bash
npm run build
```

## Running the Application

### Quick Start (Recommended)

Run the development server with all services (web server, queue worker, and Vite):

```bash
composer dev
```

This starts:
- Laravel development server
- Queue worker
- Vite dev server

### Manual Start

If you prefer to run services separately:

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start queue worker (required for broadcasting)
php artisan queue:listen

# Terminal 3: Start Vite dev server
npm run dev
```

### Production

```bash
npm run build
php artisan serve
```

## Quick Setup (All-in-One)

For a fresh installation, you can use:

```bash
composer setup
```

This will:
1. Install Composer dependencies
2. Create `.env` file from `.env.example`
3. Generate application key
4. Run database migrations
5. Install npm dependencies
6. Build frontend assets

## Testing

```bash
composer test
```

Or using Pest directly:

```bash
php artisan test
```

## Code Quality

### Linting

```bash
npm run lint
```

### Formatting

```bash
npm run format
```

Check formatting without making changes:

```bash
npm run format:check
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
