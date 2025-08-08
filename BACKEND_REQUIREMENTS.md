# AvocatFlow - Backend Requirements Documentation

## Overview
This document provides comprehensive backend requirements for **AvocatFlow**, a law office management system frontend built with React, TypeScript, and modern UI libraries. The application manages legal cases, clients, documents, notifications, and reporting for law firms.

## Application Architecture

### Tech Stack (Frontend)
- **Framework**: React 18 with TypeScript
- **Build Tool**: Vite
- **State Management**: Redux Toolkit
- **HTTP Client**: Axios
- **UI Framework**: Radix UI + Tailwind CSS
- **Routing**: React Router
- **Internationalization**: i18next (French, Arabic, English)
- **Data Tables**: TanStack Table
- **Date Handling**: date-fns, dayjs

### Configuration
- **API Base URL**: `http://127.0.0.1:8000/api` (Development)
- **Production API**: `https://oapi.adev.ma/api/Dashbord/`
- **Application**: Law Office Management System
- **Languages Supported**: French, Arabic, English
- **Currency**: MAD (Moroccan Dirham)

## Authentication & Authorization

### Authentication System
```typescript
// User Model
interface User {
  id: number
  name: string
  email: string
  password: string
  role: string
  token: string
  stores?: Store[]
  created_at: Date
  profil: string
}

// Auth State
interface Admin {
  token?: string
  user?: User
}
```

### Required Auth Endpoints
- **POST** `/api/login` - User login
- **POST** `/api/logout` - User logout  
- **POST** `/api/register` - User registration
- **GET** `/api/user` - Get authenticated user profile

### Authentication Flow
1. Login with email/password
2. Receive JWT token
3. Store token in Redux state
4. Include `Authorization: Bearer {token}` in all requests
5. Auto-logout on 401 responses

## Core Data Models

### 1. Legal Cases Management

#### Case Types (Types d'affaires)
```typescript
interface CaseType {
  id: string
  name: string
  nameAr: string  // Arabic name
  description?: string
}
```

**Predefined Case Types:**
- Pénal (جِنَائِي) - Criminal cases
- Contravention (جُنْحِي) - Minor infractions  
- Affaires familiales (أُسَرِي) - Family law
- Immobilier (عَقَارِي) - Real estate
- Commercial (تِجَارِي) - Commercial law

#### Case Status
```typescript
interface CaseStatus {
  id: string
  name: string
  nameAr: string
  color: string  // Hex color for UI
  order: number  // Display order
}
```

**Status Flow:**
1. Nouveau (جديد) - New - #3b82f6
2. En cours (جاري) - In Progress - #f59e0b  
3. Terminé (منتهي) - Completed - #10b981
4. Archivé (مؤرشف) - Archived - #6b7280

#### Case Phases (Workflow Steps)
```typescript
interface CasePhase {
  id: string
  name: string
  nameAr: string
  description?: string
  order: number
  isRequired: boolean
}

interface CasePhaseProgress {
  id: string
  caseId: string
  phaseId: string
  phase: CasePhase
  isCompleted: boolean
  completedAt?: string
  documents: Document[]
  notes: string[]
  startedAt?: string
}
```

#### Legal Case Entity
```typescript
interface LegalCase {
  id: string
  title: string
  description?: string
  caseNumber: string  // Auto-generated unique number
  clientId: string
  client: Client
  caseTypeId: string
  caseType: CaseType
  statusId: string
  status: CaseStatus
  currentPhaseId?: string
  currentPhase?: CasePhase
  createdAt: string
  updatedAt: string
  deadlineDate?: string
  court?: string  // Court name
  opposingParty?: string  // Opposing party details
  isClientDefendant: boolean  // true if client is defendant
  documents: Document[]
  notes: CaseNote[]
  alerts: CaseAlert[]
  phases: CasePhaseProgress[]
}
```

### 2. Client Management

#### Client Entity
```typescript
interface Client {
  id: string
  firstName: string
  lastName: string
  email?: string
  phone: string
  address?: string
  cin?: string  // National ID (Morocco)
  isDefendant: boolean  // Legal status in cases
  createdAt: string
  updatedAt: string
}
```

### 3. Document Management

#### Document Entity
```typescript
interface Document {
  id: string
  name: string
  filename: string
  filePath: string
  fileSize: number
  mimeType: string
  uploadedAt: string
  caseId: string
  phaseId?: string  // Optional phase association
  description?: string
}
```

### 4. Notes & Communication

#### Case Notes
```typescript
interface CaseNote {
  id: string
  content: string
  createdAt: string
  caseId: string
  authorId: string
  authorName: string
}
```

### 5. Alerts & Notifications

#### Case Alerts
```typescript
interface CaseAlert {
  id: string
  title: string
  description: string
  alertDate: string
  isRead: boolean
  caseId: string
  type: 'deadline' | 'reminder' | 'notification'
  priority: 'low' | 'medium' | 'high'
}
```

#### Notification Settings
```typescript
interface NotificationSetting {
  id: string
  caseTypeId: string
  alertDays: number  // Days before deadline
  notificationType: 'sms' | 'push' | 'email'
  isActive: boolean
}
```

### 6. Jurisdiction Management

#### Jurisdiction Types
```typescript
interface Jurisdiction {
  id: string
  name: string
  nameAr: string
  type: 'ibtidaia' | 'istinaf' | 'naqd'  // Court levels in Morocco
}
```

## API Endpoints Required

### Authentication
- `POST /api/login`
- `POST /api/logout`  
- `POST /api/register`
- `GET /api/user`

### Case Management
- `GET /api/cases` - List all cases with pagination, filters
- `POST /api/cases` - Create new case
- `GET /api/cases/{id}` - Get case details
- `PUT /api/cases/{id}` - Update case
- `DELETE /api/cases/{id}` - Delete case
- `GET /api/cases/{id}/documents` - Get case documents
- `POST /api/cases/{id}/documents` - Upload document
- `GET /api/cases/{id}/notes` - Get case notes
- `POST /api/cases/{id}/notes` - Add case note

### Case Types
- `GET /api/case-types` - List all case types
- `POST /api/case-types` - Create case type
- `PUT /api/case-types/{id}` - Update case type
- `DELETE /api/case-types/{id}` - Delete case type

### Client Management  
- `GET /api/clients` - List clients with pagination
- `POST /api/clients` - Create client
- `GET /api/clients/{id}` - Get client details
- `PUT /api/clients/{id}` - Update client
- `DELETE /api/clients/{id}` - Delete client
- `GET /api/clients/{id}/cases` - Get client's cases

### Notifications & Alerts
- `GET /api/notifications` - Get user notifications
- `POST /api/notifications/{id}/read` - Mark as read
- `GET /api/alerts` - Get active alerts
- `GET /api/deadlines` - Get upcoming deadlines

### Reports & Statistics
- `GET /api/reports/dashboard` - Dashboard statistics
- `GET /api/reports/cases-by-status` - Cases grouped by status
- `GET /api/reports/cases-by-type` - Cases grouped by type
- `GET /api/reports/monthly-statistics` - Monthly case statistics

### Settings
- `GET /api/settings` - Get application settings
- `PUT /api/settings` - Update settings

## Dashboard Requirements

### Statistics Needed
```typescript
interface DashboardStats {
  totalCases: number
  activeCases: number
  completedCases: number
  urgentCases: number  // Cases with approaching deadlines
  totalClients: number
  newCasesThisMonth: number
  casesByStatus: { status: string, count: number }[]
  casesByType: { type: string, count: number }[]
  upcomingDeadlines: LegalCase[]
  recentCases: LegalCase[]
}
```

## Features & Business Logic

### Case Management Features
1. **Case Creation Workflow**
   - Auto-generate case numbers
   - Set initial status to "Nouveau"
   - Assign to case phases
   - Set deadline alerts

2. **Phase Management**
   - Track case progress through phases
   - Mark phases as completed
   - Upload phase-specific documents
   - Add phase notes

3. **Document Management**
   - File upload with size limits
   - File type validation
   - Organize by case/phase
   - Search documents

4. **Deadline Management**
   - Set case deadlines
   - Automatic alerts before deadlines
   - Overdue case notifications
   - Calendar integration

### Client Management Features
1. **Client Profiles**
   - Complete contact information
   - Case history
   - Legal status tracking
   - CIN validation (Morocco)

2. **Client-Case Relationships**
   - Multiple cases per client
   - Defendant/Plaintiff status
   - Case sharing between clients

### Notification System
1. **Alert Types**
   - Deadline reminders
   - Case status changes  
   - Document uploads
   - Court date reminders

2. **Notification Channels**
   - In-app notifications
   - Email notifications
   - SMS alerts (optional)

## Internationalization (i18n)

### Language Support
- **French** (Primary)
- **Arabic** (Secondary) 
- **English** (Tertiary)

### Translation Keys Structure
```
sidebar:
  dashboard: "Tableau de Bord"
  caseManagement: "Gestion des Dossiers"
  allCases: "Tous les Dossiers"
  newCase: "Nouveau Dossier"
  caseTypes: "Types d'Affaires"
  clientManagement: "Gestion des Clients"
  allClients: "Tous les Clients"
  newClient: "Nouveau Client"
  notifications: "Notifications"
  alerts: "Alertes"
  deadlines: "Échéances"
  reports: "Rapports"
  statistics: "Statistiques"

cases:
  title: "Titre"
  caseNumber: "Numéro du Dossier"
  client: "Client"
  type: "Type"
  status: "Statut"
  deadline: "Échéance"
  court: "Tribunal"
  
clients:
  firstName: "Prénom"
  lastName: "Nom"
  phone: "Téléphone"
  email: "Email"
  address: "Adresse"
  cin: "CIN"
```

## Security Requirements

### Authentication Security
- JWT token-based authentication
- Token expiration handling
- Secure password hashing
- Role-based access control

### Data Security
- Input validation and sanitization
- SQL injection prevention
- File upload security
- CORS configuration
- Rate limiting

### Privacy Compliance
- Client data protection
- Document confidentiality
- Audit trail logging
- Data retention policies

## Performance Requirements

### Response Times
- API responses < 200ms
- File uploads < 5MB
- Dashboard load < 1s
- Search results < 500ms

### Scalability
- Handle 1000+ cases
- Support 100+ concurrent users
- Efficient pagination
- Database indexing

## Database Schema Requirements

### Tables Needed
1. **users** - User authentication
2. **clients** - Client information
3. **case_types** - Case type definitions
4. **case_statuses** - Case status definitions  
5. **case_phases** - Case phase definitions
6. **cases** - Legal cases
7. **case_phase_progress** - Case phase tracking
8. **documents** - File metadata
9. **case_notes** - Case notes and comments
10. **case_alerts** - Alert definitions
11. **notifications** - User notifications
12. **jurisdictions** - Court jurisdictions
13. **notification_settings** - Notification preferences

### Key Relationships
- Users → Cases (one-to-many)
- Clients → Cases (one-to-many)
- Cases → Documents (one-to-many)
- Cases → Notes (one-to-many)
- Cases → Alerts (one-to-many)
- CaseTypes → Cases (one-to-many)
- CasePhases → CasePhaseProgress (one-to-many)

## File Storage Requirements

### Document Storage
- Local filesystem or cloud storage
- File path structure: `/uploads/cases/{caseId}/{filename}`
- Supported formats: PDF, DOC, DOCX, JPG, PNG
- Maximum file size: 10MB
- File versioning support

### Security
- Access control based on case permissions
- Virus scanning for uploads
- Encrypted storage (optional)

## Deployment Considerations

### Environment Configuration
```env
APP_URL=http://localhost:8000
API_URL=http://localhost:8000/api
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=avocatflow
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025

JWT_SECRET=your-secret-key
JWT_TTL=1440

FILESYSTEM_DISK=local
```

### Production Requirements
- HTTPS enabled
- Database backups
- Log monitoring
- Error tracking
- Performance monitoring

## Integration Requirements

### External APIs
- SMS gateway for notifications
- Email service (SMTP/API)
- Calendar integration
- Document signing services (optional)

### Export/Import
- Case data export (PDF, Excel)
- Document batch download
- Data backup/restore
- Client data import

This comprehensive documentation provides all the information needed to build a robust backend API for the AvocatFlow law office management system, ensuring compatibility with the existing React frontend.
