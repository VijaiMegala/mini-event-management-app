# Event Management API Documentation

## Overview

The Event Management API is a RESTful service built with Laravel that provides comprehensive event and attendee management functionality. This API follows REST conventions and returns JSON responses.

## Base URL
```
http://localhost:8000/api
```

## Authentication
Currently, the API does not require authentication. All endpoints are publicly accessible.

## Response Format

All API responses follow a consistent format:

### Success Response
```json
{
  "success": true,
  "data": { ... },
  "message": "Optional success message"
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error description",
  "errors": { ... }
}
```

## HTTP Status Codes

- `200` - OK
- `201` - Created
- `400` - Bad Request
- `404` - Not Found
- `422` - Validation Error
- `500` - Internal Server Error

## Endpoints

### 1. Get All Upcoming Events

**GET** `/events`

Retrieves a list of all upcoming events with attendee counts.

#### Response
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Tech Conference 2024",
      "location": "Convention Center",
      "start_time": "2024-12-15 09:00:00",
      "end_time": "2024-12-15 17:00:00",
      "max_capacity": 100,
      "attendees_count": 25,
      "created_at": "2024-09-04 17:00:00",
      "updated_at": "2024-09-04 17:00:00"
    }
  ]
}
```

### 2. Create Event

**POST** `/events`

Creates a new event.

#### Request Body
```json
{
  "name": "Tech Conference 2024",
  "location": "Convention Center",
  "start_time": "2024-12-15 09:00:00",
  "end_time": "2024-12-15 17:00:00",
  "max_capacity": 100
}
```

#### Validation Rules
- `name`: required, string, max 255 characters
- `location`: required, string, max 255 characters
- `start_time`: required, valid date
- `end_time`: required, valid date, must be after start_time
- `max_capacity`: required, integer, minimum 1

#### Response
```json
{
  "success": true,
  "message": "Event created successfully",
  "data": {
    "id": 1,
    "name": "Tech Conference 2024",
    "location": "Convention Center",
    "start_time": "2024-12-15 09:00:00",
    "end_time": "2024-12-15 17:00:00",
    "max_capacity": 100,
    "created_at": "2024-09-04 17:00:00",
    "updated_at": "2024-09-04 17:00:00"
  }
}
```

### 3. Get Event Details

**GET** `/events/{id}`

Retrieves details of a specific event.

#### Parameters
- `id` (path, required): Event ID

#### Response
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Tech Conference 2024",
    "location": "Convention Center",
    "start_time": "2024-12-15 09:00:00",
    "end_time": "2024-12-15 17:00:00",
    "max_capacity": 100,
    "attendees_count": 25,
    "created_at": "2024-09-04 17:00:00",
    "updated_at": "2024-09-04 17:00:00"
  }
}
```

### 4. Register Attendee

**POST** `/events/{id}/register`

Registers a new attendee for a specific event.

#### Parameters
- `id` (path, required): Event ID

#### Request Body
```json
{
  "name": "John Doe",
  "email": "john@example.com"
}
```

#### Validation Rules
- `name`: required, string, max 255 characters
- `email`: required, valid email address, max 255 characters

#### Business Rules
- Event must be upcoming (start_time > now)
- Event must have available capacity
- Email must be unique for the event

#### Response
```json
{
  "success": true,
  "message": "Successfully registered for the event",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "event_id": 1,
    "created_at": "2024-09-04 17:00:00",
    "updated_at": "2024-09-04 17:00:00"
  }
}
```

#### Error Responses

**Event at Full Capacity (400)**
```json
{
  "success": false,
  "message": "Event is at full capacity"
}
```

**Past Event (400)**
```json
{
  "success": false,
  "message": "Cannot register for past events"
}
```

**Duplicate Email (400)**
```json
{
  "success": false,
  "message": "Email already registered for this event"
}
```

### 5. Get Event Attendees

**GET** `/events/{id}/attendees`

Retrieves all attendees for a specific event.

#### Parameters
- `id` (path, required): Event ID

#### Response
```json
{
  "success": true,
  "data": {
    "event": {
      "id": 1,
      "name": "Tech Conference 2024",
      "location": "Convention Center",
      "start_time": "2024-12-15 09:00:00",
      "end_time": "2024-12-15 17:00:00",
      "max_capacity": 100
    },
    "attendees": [
      {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "event_id": 1,
        "created_at": "2024-09-04 17:00:00",
        "updated_at": "2024-09-04 17:00:00"
      }
    ],
    "total_attendees": 1,
    "available_capacity": 99
  }
}
```

## Error Handling

### Validation Errors (422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "name": ["The name field is required."],
    "email": ["The email field must be a valid email address."]
  }
}
```

### Not Found (404)
```json
{
  "success": false,
  "message": "Event not found"
}
```

### Server Error (500)
```json
{
  "success": false,
  "message": "Failed to create event",
  "error": "Database connection failed"
}
```

## Rate Limiting

Currently, there are no rate limits implemented. Consider implementing rate limiting for production use.

## CORS

The API is configured to accept requests from `http://localhost:3000` (frontend development server). Update CORS settings for production deployment.

## Timezone Handling

All timestamps are stored in UTC and returned in the application's configured timezone. The API includes timezone middleware for proper timezone handling.

## Data Models

### Event Model
```php
{
  "id": integer,
  "name": string,
  "location": string,
  "start_time": datetime,
  "end_time": datetime,
  "max_capacity": integer,
  "created_at": datetime,
  "updated_at": datetime
}
```

### Attendee Model
```php
{
  "id": integer,
  "event_id": integer,
  "name": string,
  "email": string,
  "created_at": datetime,
  "updated_at": datetime
}
```

## Testing

### Using cURL

**Create Event**
```bash
curl -X POST http://localhost:8000/api/events \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test Event",
    "location": "Test Location",
    "start_time": "2024-12-15 09:00:00",
    "end_time": "2024-12-15 17:00:00",
    "max_capacity": 50
  }'
```

**Register Attendee**
```bash
curl -X POST http://localhost:8000/api/events/1/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com"
  }'
```

### Using Postman

Import the API collection or use the Swagger UI at `http://localhost:8000/api/documentation` for interactive testing.

## Swagger Documentation

Interactive API documentation is available at:
- **Development**: `http://localhost:8000/api/documentation`

The Swagger UI provides:
- Interactive endpoint testing
- Request/response examples
- Schema definitions
- Authentication testing (when implemented)

## Future Enhancements

- [ ] Authentication and authorization
- [ ] Event updates and deletion
- [ ] Attendee management (update, delete)
- [ ] Event categories and tags
- [ ] Email notifications
- [ ] File uploads for event images
- [ ] Advanced filtering and search
- [ ] Pagination for large datasets
- [ ] Rate limiting
- [ ] API versioning