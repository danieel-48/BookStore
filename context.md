# Project: BookStore

---

## Tech Stack

Frontend:
- React
- TypeScript
- Vite
- Tailwind

Backend:
- PHP (standalone)
- Laravel

Database:
- MySQL (Docker)

---

## Architecture (MANDATORY)

We use Hexagonal Architecture.

Structure:

app/
  Domain/
  Application/
  Infrastructure/
  Http/

Rules:

- Controllers MUST be thin
- Business logic MUST be inside Use Cases
- Domain MUST be framework-independent
- Use repository interfaces in Domain
- Infrastructure implements repositories
- NEVER access the database directly from controllers

---

## Frontend Architecture (MANDATORY)

Feature-based structure:

src/
  features/
    <feature>/
      components/
      hooks/
      services/
      types/

  shared/
    components/
    utils/

Rules:

- Components MUST be presentational (UI only)
- NO business logic inside components
- NO API calls inside components

- Hooks handle state and logic
- Services handle API communication

- Keep components small, reusable, and focused

---

## UI Quality Rules (MANDATORY)

- UI MUST follow modern SaaS design patterns
- Avoid basic/plain layouts
- Use spacing, hierarchy, and visual structure
- Prefer cards, grids and sections over raw tables
- Sidebar layout is required
- Use modals for create/edit flows
- UI MUST be responsive (desktop-first)

---

## State Management & Auth

- Use React Context or Zustand
- Store authenticated user and JWT globally
- Persist session in localStorage

On app load:
- Restore session from localStorage

On 401 response:
- Clear session
- Redirect to login

---

## Backend Rules

- Use DTOs for requests and responses
- NEVER expose domain entities directly
- Use repository pattern for data access
- UseCases depend on interfaces, not implementations

- Backend is the source of truth:
  - validations
  - calculations
  - business rules

---

## Database Rules

- Use Laravel migrations ONLY
- DO NOT create or modify tables manually
- Use snake_case naming
- Use plural table names

---

## API Rules

- Use RESTful conventions
- Return JSON responses only
- Use proper HTTP status codes

Standard response format:

{
  "success": boolean,
  "message": "string",
  "data": any
}

---

## Security Rules

- Use JWT authentication
- All protected routes MUST validate token
- Passwords MUST be hashed using bcrypt

---

## Core Modules

- Users
- Clients
- Books
- Sales
- Reports

---

## Development Approach

- Build feature by feature

Each feature MUST include:
- types
- service
- hook
- components

- Keep code simple and readable
- Avoid over-engineering

---

## Constraints

- Do NOT introduce new frameworks
- Do NOT change the defined architecture
- Do NOT mix responsibilities between layers