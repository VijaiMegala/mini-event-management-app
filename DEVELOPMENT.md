# Development Guide

This guide covers development practices, coding standards, and workflow for the Event Management monorepo.

## 🏗️ Development Environment

### Prerequisites

- **Node.js** 18+ (use [nvm](https://github.com/nvm-sh/nvm) for version management)
- **PHP** 8.2+ (use [phpbrew](https://github.com/phpbrew/phpbrew) for version management)
- **Composer** (latest version)
- **Docker** and Docker Compose (optional but recommended)
- **Git** (latest version)

### IDE Setup

#### Recommended IDEs
- **VS Code** with extensions:
  - PHP Intelephense
  - Laravel Extension Pack
  - Next.js snippets
  - Tailwind CSS IntelliSense
  - GitLens
  - Docker

#### VS Code Settings

Create `.vscode/settings.json`:

```json
{
  "php.suggest.basic": false,
  "php.validate.enable": true,
  "php.validate.executablePath": "/usr/bin/php",
  "phpcs.enable": true,
  "phpcs.standard": "PSR12",
  "editor.formatOnSave": true,
  "editor.codeActionsOnSave": {
    "source.fixAll.eslint": true
  },
  "emmet.includeLanguages": {
    "blade": "html"
  },
  "files.associations": {
    "*.blade.php": "blade"
  }
}
```

## 📁 Project Structure Guidelines

### Directory Naming
- Use `kebab-case` for directories
- Use `PascalCase` for component files
- Use `camelCase` for utility files

### File Organization
```
apps/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/Api/  # API controllers
│   │   ├── Models/                # Eloquent models
│   │   ├── Services/              # Business logic
│   │   └── Repositories/          # Data access layer
│   ├── database/
│   │   ├── migrations/            # Database migrations
│   │   ├── seeders/              # Database seeders
│   │   └── factories/            # Model factories
│   └── tests/                    # Test files
└── frontend/                # Next.js Application
    ├── app/                 # App router pages
    ├── components/          # React components
    │   ├── ui/             # Reusable UI components
    │   └── features/       # Feature-specific components
    ├── lib/                # Utility functions
    └── __tests__/          # Test files
```

## 🎨 Coding Standards

### PHP (Laravel) Standards

#### PSR-12 Compliance
- Use 4 spaces for indentation
- Use PSR-12 coding standard
- Follow Laravel conventions

#### Naming Conventions
```php
// Classes: PascalCase
class EventController extends Controller

// Methods: camelCase
public function createEvent()

// Variables: camelCase
$eventData = [];

// Constants: UPPER_SNAKE_CASE
const MAX_CAPACITY = 100;
```

#### Code Organization
```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Implementation
    }
}
```

### TypeScript/React Standards

#### Naming Conventions
```typescript
// Components: PascalCase
export const EventCard = () => {}

// Functions: camelCase
const handleEventClick = () => {}

// Variables: camelCase
const eventData = {}

// Constants: UPPER_SNAKE_CASE
const MAX_CAPACITY = 100
```

#### Component Structure
```typescript
import React from 'react'
import { Button } from '@/components/ui/button'

interface EventCardProps {
  event: Event
  onEdit: (event: Event) => void
}

export const EventCard: React.FC<EventCardProps> = ({ event, onEdit }) => {
  return (
    <div className="event-card">
      {/* Component content */}
    </div>
  )
}
```

## 🔄 Git Workflow

### Branch Naming
- `feature/description` - New features
- `bugfix/description` - Bug fixes
- `hotfix/description` - Critical fixes
- `refactor/description` - Code refactoring
- `docs/description` - Documentation updates

### Commit Messages
Follow [Conventional Commits](https://www.conventionalcommits.org/):

```
type(scope): description

feat(backend): add event creation endpoint
fix(frontend): resolve event card layout issue
docs(readme): update installation instructions
refactor(api): improve error handling
```

### Pull Request Process

1. **Create Feature Branch**
   ```bash
   git checkout -b feature/add-event-search
   ```

2. **Make Changes**
   - Write code following standards
   - Add tests
   - Update documentation

3. **Commit Changes**
   ```bash
   git add .
   git commit -m "feat(backend): add event search functionality"
   ```

4. **Push and Create PR**
   ```bash
   git push origin feature/add-event-search
   ```

5. **Code Review**
   - Address review comments
   - Update tests if needed
   - Squash commits if requested

6. **Merge**
   - Use "Squash and merge" for feature branches
   - Use "Merge commit" for release branches

## 🧪 Testing Guidelines

### Backend Testing (Laravel)

#### Unit Tests
```php
<?php

namespace Tests\Unit;

use App\Models\Event;
use Tests\TestCase;

class EventTest extends TestCase
{
    public function test_can_create_event()
    {
        $event = Event::factory()->create([
            'name' => 'Test Event',
            'max_capacity' => 100
        ]);

        $this->assertEquals('Test Event', $event->name);
        $this->assertEquals(100, $event->max_capacity);
    }
}
```

#### Feature Tests
```php
<?php

namespace Tests\Feature;

use App\Models\Event;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    public function test_can_get_events()
    {
        Event::factory()->count(3)->create();

        $response = $this->getJson('/api/events');

        $response->assertStatus(200)
                ->assertJsonCount(3, 'data');
    }
}
```

### Frontend Testing (Next.js)

#### Component Tests
```typescript
import { render, screen } from '@testing-library/react'
import { EventCard } from '@/components/EventCard'

describe('EventCard', () => {
  it('renders event information', () => {
    const mockEvent = {
      id: 1,
      name: 'Test Event',
      location: 'Test Location'
    }

    render(<EventCard event={mockEvent} />)
    
    expect(screen.getByText('Test Event')).toBeInTheDocument()
    expect(screen.getByText('Test Location')).toBeInTheDocument()
  })
})
```

### Running Tests

```bash
# All tests
npm run test

# Backend only
npm run test:backend

# Frontend only
npm run test:frontend

# With coverage
npm run test -- --coverage
```

## 🔍 Code Quality

### Linting

#### PHP (Laravel Pint)
```bash
# Check code style
npm run lint:backend

# Fix code style issues
cd apps/backend && ./vendor/bin/pint
```

#### TypeScript/JavaScript (ESLint)
```bash
# Check code style
npm run lint:frontend

# Fix code style issues
cd apps/frontend && npm run lint:fix
```

### Pre-commit Hooks

Create `.husky/pre-commit`:

```bash
#!/bin/sh
. "$(dirname "$0")/_/husky.sh"

# Run linting
npm run lint

# Run tests
npm run test

# Type checking
cd apps/frontend && npm run type-check
```

## 🐳 Docker Development

### Development Environment

```bash
# Start all services
npm run docker:dev

# Start specific service
docker-compose -f docker-compose.dev.yml up backend

# View logs
docker-compose -f docker-compose.dev.yml logs -f backend
```

### Database Management

```bash
# Run migrations
docker-compose -f docker-compose.dev.yml exec backend php artisan migrate

# Seed database
docker-compose -f docker-compose.dev.yml exec backend php artisan db:seed

# Access database
docker-compose -f docker-compose.dev.yml exec mysql mysql -u root -p
```

## 📊 Performance Guidelines

### Backend Performance
- Use database indexes appropriately
- Implement caching for frequently accessed data
- Use eager loading to prevent N+1 queries
- Optimize database queries

### Frontend Performance
- Use React.memo for expensive components
- Implement code splitting
- Optimize images and assets
- Use proper loading states

## 🔒 Security Guidelines

### Backend Security
- Validate all input data
- Use CSRF protection
- Implement rate limiting
- Sanitize user inputs
- Use HTTPS in production

### Frontend Security
- Sanitize user inputs
- Use Content Security Policy
- Implement proper authentication
- Validate data on client side

## 📝 Documentation

### Code Documentation
- Write clear comments for complex logic
- Document public APIs
- Keep README files updated
- Use JSDoc for TypeScript functions

### API Documentation
- Use Swagger/OpenAPI for API docs
- Document all endpoints
- Include request/response examples
- Keep documentation in sync with code

## 🚀 Deployment

### Environment Variables
- Never commit sensitive data
- Use environment-specific configs
- Document all required variables
- Use secure secret management

### Database Migrations
- Always test migrations locally
- Use rollback strategies
- Backup before major changes
- Test with production-like data

## 🤝 Contributing

1. **Fork the repository**
2. **Create a feature branch**
3. **Follow coding standards**
4. **Write tests**
5. **Update documentation**
6. **Create pull request**
7. **Address review feedback**

## 📞 Getting Help

- Check existing issues
- Read documentation
- Ask in team chat
- Create detailed issue reports

---

Happy coding! 🎉
