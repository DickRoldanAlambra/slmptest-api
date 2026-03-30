# Laravel API Project

This is a Laravel-based API project that provides endpoints for managing users, posts, comments, albums, photos, and todos.

## Setup Instructions

### Prerequisites
- PHP 8.3 or higher
- Composer
- Node.js and npm (for frontend assets)
- MySQL or another database supported by Laravel

### Installation

#### Option 1: Local Development

1. **Clone the repository** (if applicable) or navigate to the project directory.

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies:**
   ```bash
   npm install
   ```

4. **Environment Configuration:**
   - Copy `.env.example` to `.env`:
     ```bash
     cp .env.example .env
     ```
   - Update the `.env` file with your database credentials and other settings.

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Run Database Migrations:**
   ```bash
   php artisan migrate
   ```

7. **Seed the Database:**
   - For basic seeding:
     ```bash
     php artisan db:seed
     ```
   - To populate with data from JSONPlaceholder:
     ```bash
     php artisan app:fetch-json-placeholder-data
     ```

8. **Build Frontend Assets:**
   ```bash
   npm run build
   ```

9. **Start the Development Server:**
   ```bash
   php artisan serve
   ```
   The API will be available at `http://localhost:8000`.

#### Option 2: Using Laravel Sail (Docker)

Laravel Sail provides a simple way to run the application using Docker.

1. **Prerequisites:**
   - Install Docker and Docker Compose.
   - Ensure ports 80 and 3306 are available (or configure different ports in `.env`).

2. **Install Dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Environment Configuration:**
   - Copy `.env.example` to `.env`.
   - Set `DB_HOST=mysql` and ensure other database settings match the Sail defaults.

4. **Start Sail:**
   ```bash
   ./vendor/bin/sail up -d
   ```

5. **Run Migrations and Seed Data:**
   ```bash
   ./vendor/bin/sail artisan migrate
   ./vendor/bin/sail artisan app:fetch-json-placeholder-data
   ```

6. **Build Assets (if needed):**
   ```bash
   ./vendor/bin/sail npm run build
   ```

7. **Access the Application:**
   - The app will be available at `http://localhost` (or the configured port).
   - To run Artisan commands: `./vendor/bin/sail artisan <command>`
   - To run npm commands: `./vendor/bin/sail npm <command>`

For more Sail commands, see the [Laravel Sail documentation](https://laravel.com/docs/sail).

### API Endpoints

All API endpoints require authentication via Laravel Sanctum. Use the Postman collection (`laravel-api.postman_collection.json`) to test the endpoints.

- `GET /api/user` - Get authenticated user info
- `GET /api/posts` - Get all posts
- `GET /api/albums` - Get all albums
- `GET /api/photos` - Get all photos
- `GET /api/todos` - Get all todos
- `GET /api/users` - Get all users
- `POST /api/login` - Login user to get Bearer Token

### Authentication

To authenticate:
1. Obtain a token (you may need to implement a login endpoint or use existing user tokens).
2. Include the token in the `Authorization` header: `Bearer {token}`.

### Testing

Run the test suite:
```bash
php artisan test
```

### Additional Notes

- This project uses Laravel Sanctum for API authentication.
- Database migrations are located in `database/migrations/`.
- Models are in `app/Models/`.
- Controllers are in `app/Http/Controllers/`.

For more information, refer to the [Laravel Documentation](https://laravel.com/docs).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
