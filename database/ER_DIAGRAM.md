# Entity Relationship Diagram

## Construction Project Management ERP

```mermaid
erDiagram
    roles ||--o{ users : has
    roles ||--o{ role_permissions : has
    permissions ||--o{ role_permissions : granted_to
    users ||--o{ projects : creates
    users ||--o{ audit_logs : performs
    users ||--o{ notifications : receives

    projects ||--o{ budgets : has
    projects ||--o{ project_milestones : has
    projects ||--o{ project_documents : has
    projects ||--o{ expenses : incurs
    projects ||--o{ material_requests : requests
    projects ||--o{ workers : assigns
    projects ||--o{ daily_reports : has
    projects ||--o{ progress_tracking : tracks
    projects ||--o{ documents : stores
    projects ||--o{ contractors : hires

    budgets ||--o{ budget_adjustments : has

    materials ||--|| inventory : stocked_in
    materials ||--o{ inventory_history : logs
    materials ||--o{ material_requests : requested

    material_requests ||--o{ material_request_logs : audit

    workers ||--o{ worker_history : has
    workers ||--o{ attendance : records
    workers ||--o{ payroll : paid_via

    contractors ||--o{ contractor_payments : receives

    documents ||--o{ document_versions : versioned

    roles {
        int id PK
        string name
        string slug UK
    }

    permissions {
        int id PK
        string slug UK
        string module
    }

    users {
        int id PK
        int role_id FK
        string email UK
        string password
    }

    projects {
        int id PK
        string project_code UK
        decimal budget
        enum status
        decimal progress_percentage
    }

    budgets {
        int id PK
        int project_id FK
        enum category
        decimal allocated_amount
        decimal spent_amount
    }

    materials {
        int id PK
        string material_name
        string barcode UK
    }

    inventory {
        int id PK
        int material_id FK UK
        decimal quantity
        enum stock_status
    }

    material_requests {
        int id PK
        int project_id FK
        int material_id FK
        enum status
    }

    workers {
        int id PK
        string employee_id UK
        enum position
        decimal salary
    }

    attendance {
        int id PK
        int worker_id FK
        date attendance_date
        enum status
    }

    payroll {
        int id PK
        int worker_id FK
        int month
        int year
        decimal net_salary
    }

    expenses {
        int id PK
        int project_id FK
        enum category
        decimal amount
    }

    contractors {
        int id PK
        int project_id FK
        enum contract_type
        decimal contract_amount
    }

    daily_reports {
        int id PK
        int project_id FK
        date report_date
    }

    progress_tracking {
        int id PK
        int project_id FK
        enum phase
        decimal planned_progress
        decimal actual_progress
    }

    documents {
        int id PK
        int project_id FK
        enum category
        int version
    }

    notifications {
        int id PK
        int user_id FK
        enum type
        boolean is_read
    }

    audit_logs {
        int id PK
        int user_id FK
        string action
        string module
    }
```

## Key Relationships

| Parent | Child | Relationship |
|--------|-------|--------------|
| roles | users | One-to-Many |
| roles | permissions | Many-to-Many (via role_permissions) |
| projects | budgets | One-to-Many |
| projects | expenses | One-to-Many (auto-updates budget) |
| materials | inventory | One-to-One |
| material_requests | inventory_history | Triggers stock update on issue |
| workers | payroll | One-to-Many (monthly) |
| workers | attendance | One-to-Many (daily) |

## Indexes Summary

- All foreign keys are indexed
- Unique constraints on: project_code, employee_id, barcode, email
- Composite indexes on: attendance (worker_id + date), payroll (worker_id + month + year)
- Date-based indexes for reporting queries
