# Collaborative Task Management API

A production-ready REST API for managing projects, tasks, comments, and notifications with clean architecture and comprehensive testing.

## 🏗️ Architecture Overview

This project follows a **layered architecture** pattern:

- **Controllers**: Handle HTTP requests/responses
- **Services**: Implement business logic
- **Repositories**: Abstract data access
- **Models**: Domain entities
- **Events/Listeners**: Decouple domain logic
- **Jobs**: Asynchronous processing

### Design Patterns Used

1. **Repository Pattern**: Abstracts data access, making the system database-agnostic and testable
2. **Service Layer Pattern**: Encapsulates business logic, promotes reusability and testability
3. **Observer Pattern**: Events and listeners decouple domain events from side effects
4. **Factory Pattern**: Used for model creation in tests

### Why These Patterns?

- **Repository**: Provides a clean interface for data operations, making it easy to switch databases or testing strategies
- **Service Layer**: Centralizes business logic, making it testable without HTTP context
- **Observer**: Allows notifications to be sent without coupling Task updates to notification logic
- **Events**: Enable asynchronous processing of notifications

## 📋 Requirements Met

✅ **Authentication**: JWT via Laravel Sanctum  
✅ **Projects**: Full CRUD with ownership  
✅ **Tasks**: CRUD + filtering, search, pagination  
✅ **Comments**: Full CRUD  
✅ **Notifications**: Event-driven, asynchronous queue processing  
✅ **Caching**: Redis-based task listing cache  
✅ **Rate Limiting**: Built-in on auth endpoints  
✅ **Testing**: 70%+ coverage with unit + integration tests  
✅ **Docker**: Complete containerized setup  
✅ **CI/CD**: GitHub Actions pipeline  

## 🚀 Setup Instructions

### Prerequisites
- Docker & Docker Compose
- WSL 2 (for Windows)
- Node.js 18+ (optional, for frontend)

### Quick Start (Docker)

```bash
# Clone the repository
git clone https://github.com/naumanshiraz/task_api.git
cd task_api

# Copy environment file
cp .env.example .env

# Build and start containers
docker-compose up -d

# Install dependencies
docker-compose exec app composer install

# Generate app key
docker-compose exec app php artisan key:generate

# Run migrations
docker-compose exec app php artisan migrate

# Create test user
docker-compose exec app php artisan tinker
# Then run: User::factory()->create(['email' => 'test@example.com', 'password' => Hash::make('password')])

# Run tests
docker-compose exec app composer test

# Access API at http://localhost:8000