# AvocatFlow Backend API Documentation

## Base URL
- Development: `http://localhost:8000/api`
- Production: `https://oapi.adev.ma/api/Dashbord/`

## Authentication

All API endpoints except login/register require authentication using Bearer token.

### Headers Required
```
Content-Type: application/json
Authorization: Bearer {your_token_here}
```

## Authentication Endpoints

### POST /api/login
Login user and get authentication token.

**Request Body:**
```json
{
  "email": "admin@avocat.ma",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@avocat.ma",
      "role": "Admin",
      "profil": "Administrateur"
    },
    "token": "1|abc123def456..."
  }
}
```

### POST /api/register
Register new user.

**Request Body:**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+212 6 12 34 56 78"
}
```

### POST /api/logout
Logout current user (requires authentication).

### GET /api/user
Get current authenticated user details.

## Dashboard Endpoints

### GET /api/reports/dashboard
Get dashboard statistics including:
- Total cases, active cases, completed cases, urgent cases
- Total clients, new cases this month
- Cases by status and type
- Upcoming deadlines and recent cases

### GET /api/reports/cases-by-status
Get cases grouped by status with counts.

### GET /api/reports/cases-by-type
Get cases grouped by type with counts.

### GET /api/reports/monthly-statistics
Get monthly case statistics for the last 12 months.

## Case Management

### GET /api/cases
List all legal cases with pagination and filtering.

**Query Parameters:**
- `status` - Filter by case status (nouveau, en_cours, termine, archive)
- `case_type` - Filter by case type ID
- `client_id` - Filter by client ID
- `search` - Search in title, case number, description, client name
- `urgent` - Set to 'true' to get urgent cases (deadline within 7 days)
- `active` - Set to 'true' to get active cases only
- `per_page` - Number of items per page (default: 15)

### POST /api/cases
Create a new legal case.

**Request Body:**
```json
{
  "title": "Affaire Commercial - Client ABC",
  "description": "Description de l'affaire...",
  "client_id": 1,
  "case_type_id": 5,
  "deadline_date": "2025-09-15",
  "court": "Tribunal de première instance de Casablanca",
  "opposing_party": "Société XYZ",
  "is_client_defendant": false
}
```

### GET /api/cases/{id}
Get detailed information about a specific case including client, documents, notes, alerts, and phases.

### PUT /api/cases/{id}
Update an existing case.

### DELETE /api/cases/{id}
Delete a case (soft delete).

### GET /api/cases/{id}/documents
Get all documents for a specific case.

### GET /api/cases/{id}/notes
Get all notes for a specific case.

### POST /api/cases/{id}/notes
Add a note to a case.

**Request Body:**
```json
{
  "content": "Note content here..."
}
```

## Client Management

### GET /api/clients
List all clients with pagination and search.

**Query Parameters:**
- `search` - Search in first name, last name, email, phone, CIN
- `per_page` - Number of items per page (default: 15)

### POST /api/clients
Create a new client.

**Request Body:**
```json
{
  "first_name": "Ahmed",
  "last_name": "El Mansouri",
  "email": "ahmed@example.com",
  "phone": "+212 6 12 34 56 78",
  "address": "123 Rue Mohammed V, Casablanca",
  "cin": "AB123456",
  "is_defendant": false
}
```

### GET /api/clients/{id}
Get client details with associated cases.

### PUT /api/clients/{id}
Update client information.

### DELETE /api/clients/{id}
Delete a client (only if no associated cases exist).

### GET /api/clients/{id}/cases
Get all cases for a specific client.

## Case Types

### GET /api/case-types
Get all available case types.

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Pénal",
      "name_ar": "جِنَائِي",
      "description": "Affaires criminelles et pénales",
      "enum_value": "penal"
    }
  ]
}
```

### POST /api/case-types
Create a new case type.

### PUT /api/case-types/{id}
Update a case type.

### DELETE /api/case-types/{id}
Delete a case type (only if no associated cases exist).

## Document Management

### POST /api/cases/{case_id}/documents
Upload a document to a case.

**Request (multipart/form-data):**
- `file` - The file to upload (max 10MB, PDF/DOC/DOCX/JPG/PNG)
- `name` - Document name (optional, defaults to filename)
- `description` - Document description (optional)
- `phase_id` - Associated phase ID (optional)

### GET /api/documents/{id}
Get document details.

### GET /api/documents/{id}/download
Download a document file.

### DELETE /api/documents/{id}
Delete a document and its file.

## Notifications & Alerts

### GET /api/notifications
Get user notifications with pagination.

**Query Parameters:**
- `unread` - Set to 'true' to get unread notifications only
- `type` - Filter by type (deadline, reminder, notification)
- `per_page` - Items per page

### POST /api/notifications/{alert_id}/read
Mark a specific notification as read.

### POST /api/notifications/read-all
Mark all notifications as read.

### GET /api/alerts
Get active alerts (upcoming within next 10 items).

### GET /api/deadlines
Get upcoming case deadlines.

**Query Parameters:**
- `days` - Number of days ahead to check (default: 7)

## Development Endpoints

### GET /api/config
Reset database and run seeders (only works in debug mode).
This endpoint will run `migrate:fresh --seed` if `APP_DEBUG=true`.

## Error Responses

All endpoints return consistent error responses:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Validation error message"]
  }
}
```

## HTTP Status Codes

- `200` - Success
- `201` - Created
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `409` - Conflict
- `422` - Validation Error
- `500` - Server Error

## Sample Test Credentials

```
Email: admin@avocat.ma
Password: password123
```

Use these credentials to test the API endpoints.
