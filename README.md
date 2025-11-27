# Laravel Article Management API

A RESTful API built with Laravel for managing articles, featuring JWT-based authentication. Users can register, login, and perform CRUD operations on articles.

## Features

- **User Authentication**: JWT-based login and registration.
- **Article Management**: Full CRUD operations for articles (Create, Read, Update, Delete).
- **Secure Endpoints**: Protected routes using Laravel Sanctum and JWT Auth.
- **Database Migrations**: Eloquent ORM with migrations for users and articles.
- **API-First Design**: Built for API consumption with JSON responses.

## Installation

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd projet_api
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Set up environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run migrations**:
   ```bash
   php artisan migrate
   ```

5. **Build assets**:
   ```bash
   npm run build
   ```

Alternatively, use the setup script:
```bash
composer run-script setup
```

## Usage

### Development Server
Start the development server with all services:
```bash
composer run-script dev
```
This runs the Laravel server, queue listener, logs, and Vite dev server concurrently.

### Testing
Run tests:
```bash
composer run-script test
```

## API Endpoints

### Authentication
- `POST /api/login` - User login
- `POST /api/register` - User registration
- `GET /api/me` - Get authenticated user details (requires auth)
- `POST /api/logout` - User logout (requires auth)

### Articles (requires authentication)
- `GET /api/articles` - List all articles
- `GET /api/articles/{id}` - Get a specific article
- `POST /api/articles` - Create a new article
- `PUT /api/articles/{id}` - Update an article
- `DELETE /api/articles/{id}` - Delete an article

### Example Requests

**Register a new user**:
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John Doe","email":"john@example.com","password":"password"}'
```

**Login**:
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"password"}'
```

**Create an article** (include JWT token in Authorization header):
```bash
curl -X POST http://localhost:8000/api/articles \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{"title":"My Article","content":"Article content here"}'
```

## Technologies Used

- **Laravel 12**: PHP framework
- **Laravel Sanctum**: API authentication
- **JWT Auth**: JSON Web Token authentication
- **MySQL/SQLite**: Database
- **Composer**: PHP dependency management
- **NPM**: Node.js dependency management
- **Vite**: Frontend build tool

## Contributing

Thank you for considering contributing! Please follow Laravel's contribution guidelines.

## License

This project is licensed under the MIT License.
