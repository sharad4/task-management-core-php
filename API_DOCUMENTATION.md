# API Documentation

## Authentication

### Login
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password123"
}
```

Response:
```json
{
    "success": true,
    "token": "jwt_token_here",
    "user": {
        "id": 1,
        "email": "user@example.com",
        "role": "user"
    }
}
```

## Tasks API

### Get All Tasks
```http
GET /api/tasks
Authorization: Bearer {token}
```

### Create Task
```http
POST /api/tasks
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Task Title",
    "description": "Task Description",
    "priority": "high",
    "due_date": "2024-12-31"
}
```

### Update Task
```http
PUT /api/tasks/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "status": "completed"
}
```

### Delete Task
```http
DELETE /api/tasks/{id}
Authorization: Bearer {token}
```

## Error Responses

```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field": "Validation error message"
    }
}
```

## Status Codes

- 200: Success
- 201: Created
- 400: Bad Request
- 401: Unauthorized
- 403: Forbidden
- 404: Not Found
- 422: Validation Error
- 500: Server Error
