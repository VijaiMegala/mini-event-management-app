# Event Management System - Monorepo

A full-stack event management application built with Laravel (Backend) and Next.js (Frontend) in a modern monorepo structure. This system allows users to create, manage events, and register attendees with real-time capacity tracking.

## 🏗️ Monorepo Structure

This project follows industrial standards for monorepo organization:

```
event-management-monorepo/
├── apps/                    # Applications
│   ├── backend/            # Laravel API
│   └── frontend/           # Next.js Application
├── packages/               # Shared packages (future)
├── scripts/                # Development and deployment scripts
├── .github/workflows/      # CI/CD pipelines
├── docker-compose.*.yml    # Docker configurations
└── package.json            # Root workspace configuration
```

## 🚀 Features

### Backend (Laravel API)
- **Event Management**: Create, read, update, and delete events
- **Attendee Registration**: Register attendees for events with email validation
- **Capacity Management**: Track event capacity and prevent overbooking
- **Timezone Support**: Handle different timezones for event scheduling
- **RESTful API**: Well-documented API endpoints with Swagger documentation
- **Data Validation**: Comprehensive input validation and error handling

### Frontend (Next.js)
- **Modern UI**: Built with Tailwind CSS and shadcn/ui components
- **Event Dashboard**: View all upcoming events with real-time data
- **Event Creation**: Intuitive form for creating new events
- **Attendee Management**: Register attendees and view attendee lists
- **Responsive Design**: Mobile-friendly interface

## 📋 Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js 18+ and npm
- SQLite (included) or MySQL/PostgreSQL
- Laravel 10+
- Next.js 13+

## 🛠️ Quick Start

### Prerequisites

- **Node.js** 18+ and npm
- **PHP** 8.2+ and Composer
- **PostgreSQL** 15+ (or Docker)
- **Docker** and Docker Compose (optional)

### Automated Setup

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd event-management-monorepo
   ```

2. **Run the setup script**
   ```bash
   ./scripts/setup.sh
   ```

3. **Start development servers**
   ```bash
   npm run dev
   # or
   ./scripts/dev.sh
   ```

### Manual Setup

1. **Install root dependencies**
   ```bash
   npm install
   ```

2. **Setup Backend**
   ```bash
   cd apps/backend
   composer install
   cp .env.example .env
   # Update .env with PostgreSQL configuration
   # DB_CONNECTION=pgsql
   # DB_HOST=127.0.0.1
   # DB_PORT=5432
   # DB_DATABASE=event_management
   # DB_USERNAME=event_user
   # DB_PASSWORD=event_password
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   ```

3. **Setup Frontend**
   ```bash
   cd apps/frontend
   npm install
   ```

4. **Start development servers**
   ```bash
   # From root directory
   npm run dev:backend    # Starts Laravel server
   npm run dev:frontend   # Starts Next.js server
   ```

### Docker Setup

1. **Start with Docker (Development)**
   ```bash
   npm run docker:dev
   # or
   docker-compose -f docker-compose.dev.yml up --build
   ```

2. **Start with Docker (Production)**
   ```bash
   npm run docker:prod
   # or
   docker-compose -f docker-compose.prod.yml up --build
   ```

## 📚 Documentation

### API Documentation
Interactive API documentation is available at:
- **Development**: `http://localhost:8000/api/documentation`

### Setup Guides
- **PostgreSQL Setup**: See [POSTGRESQL_SETUP.md](POSTGRESQL_SETUP.md)
- **Development Guide**: See [DEVELOPMENT.md](DEVELOPMENT.md)
- **GitHub Setup**: See [GITHUB_SETUP.md](GITHUB_SETUP.md)

### API Endpoints

#### Events
- `GET /api/events` - Get all upcoming events
- `POST /api/events` - Create a new event
- `GET /api/events/{id}` - Get specific event details
- `POST /api/events/{id}/register` - Register an attendee for an event
- `GET /api/events/{id}/attendees` - Get all attendees for an event

#### Example API Usage

**Create an Event**
```bash
curl -X POST http://localhost:8000/api/events \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Tech Conference 2024",
    "location": "Convention Center",
    "start_time": "2024-12-15 09:00:00",
    "end_time": "2024-12-15 17:00:00",
    "max_capacity": 100
  }'
```

**Register an Attendee**
```bash
curl -X POST http://localhost:8000/api/events/1/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com"
  }'
```

## 🗄️ Database Schema

### Events Table
- `id` - Primary key
- `name` - Event name
- `location` - Event location
- `start_time` - Event start time (timestamp)
- `end_time` - Event end time (timestamp)
- `max_capacity` - Maximum number of attendees
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Attendees Table
- `id` - Primary key
- `event_id` - Foreign key to events table
- `name` - Attendee name
- `email` - Attendee email
- `created_at` - Registration timestamp
- `updated_at` - Last update timestamp

## 🧪 Testing

### Backend Tests
```bash
cd backend
php artisan test
```

### Frontend Tests
```bash
cd frontend
npm test
```

## 🔧 Configuration

### Backend Configuration
- Database settings in `backend/.env`
- API routes in `backend/routes/api.php`
- Swagger configuration in `backend/config/l5-swagger.php`

### Frontend Configuration
- API base URL in `frontend/lib/api.ts`
- UI components in `frontend/components/`
- Styling with Tailwind CSS

## 📁 Project Structure

```
event-management-monorepo/
├── apps/                           # Applications
│   ├── backend/                   # Laravel API
│   │   ├── app/
│   │   │   ├── Http/Controllers/Api/
│   │   │   │   ├── EventController.php
│   │   │   │   └── AttendeeController.php
│   │   │   ├── Models/
│   │   │   │   ├── Event.php
│   │   │   │   └── Attendee.php
│   │   │   └── Services/
│   │   │       └── TimezoneService.php
│   │   ├── database/
│   │   │   ├── migrations/
│   │   │   └── seeders/
│   │   ├── routes/
│   │   │   └── api.php
│   │   ├── Dockerfile.dev
│   │   ├── Dockerfile.prod
│   │   └── composer.json
│   └── frontend/                  # Next.js Application
│       ├── app/
│       ├── components/
│       │   ├── ui/
│       │   ├── CreateEventDialog.tsx
│       │   ├── EventAttendeesDialog.tsx
│       │   └── RegisterAttendeeDialog.tsx
│       ├── lib/
│       │   └── api.ts
│       ├── Dockerfile.dev
│       ├── Dockerfile.prod
│       └── package.json
├── packages/                      # Shared packages (future)
├── scripts/                       # Development scripts
│   ├── setup.sh
│   ├── dev.sh
│   └── deploy.sh
├── .github/workflows/             # CI/CD pipelines
│   ├── ci.yml
│   └── cd.yml
├── docker-compose.dev.yml         # Development Docker setup
├── docker-compose.prod.yml        # Production Docker setup
├── package.json                   # Root workspace configuration
├── monorepo.config.js            # Monorepo configuration
└── README.md
```

## 🔧 Development Workflow

### Available Scripts

From the root directory, you can run:

```bash
# Development
npm run dev                 # Start both backend and frontend
npm run dev:backend         # Start only backend
npm run dev:frontend        # Start only frontend

# Building
npm run build              # Build both applications
npm run build:backend      # Build only backend
npm run build:frontend     # Build only frontend

# Testing
npm run test               # Run all tests
npm run test:backend       # Run backend tests
npm run test:frontend      # Run frontend tests

# Linting
npm run lint               # Lint all code
npm run lint:backend       # Lint backend code
npm run lint:frontend      # Lint frontend code

# Docker
npm run docker:dev         # Start development with Docker
npm run docker:prod        # Start production with Docker

# Utilities
npm run install:all        # Install all dependencies
npm run clean              # Clean all node_modules and vendor
```

### Monorepo Benefits

- **Unified Development**: Single repository for all related code
- **Shared Dependencies**: Common packages and configurations
- **Atomic Changes**: Make changes across multiple apps in one commit
- **Simplified CI/CD**: Single pipeline for all applications
- **Code Reuse**: Easy sharing of utilities and components
- **Consistent Tooling**: Unified linting, testing, and building

## 🚀 Deployment

### Using Scripts

```bash
# Deploy to staging
./scripts/deploy.sh staging --build

# Deploy to production
./scripts/deploy.sh production --no-cache
```

### Manual Deployment

1. **Backend Deployment**
   - Configure production database
   - Set `APP_ENV=production` in `.env`
   - Run `php artisan config:cache`
   - Run `php artisan route:cache`
   - Deploy to your preferred hosting platform

2. **Frontend Deployment**
   - Build the application: `npm run build`
   - Deploy the `out` directory to your hosting platform
   - Configure environment variables for production

### Docker Deployment

```bash
# Development
docker-compose -f docker-compose.dev.yml up --build

# Production
docker-compose -f docker-compose.prod.yml up --build
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

If you encounter any issues or have questions:

1. Check the [API Documentation](http://localhost:8000/api/documentation)
2. Review the [Issues](https://github.com/your-repo/issues) page
3. Create a new issue with detailed information

## 🔄 Changelog

### Version 1.0.0
- Initial release
- Event management functionality
- Attendee registration system
- Swagger API documentation
- Responsive frontend interface

---

**Happy Event Managing! 🎉**