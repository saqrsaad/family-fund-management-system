# Database Documentation

> **Version:** 1.0
> **Project:** Family Fund Management System

---

# Table of Contents

* [1. Overview](#1-overview)
* [2. Database Architecture](#2-database-architecture)
* [3. Database Tables](#3-database-tables)
* [4. Table Relationships](#4-table-relationships)
* [5. Database Views](#5-database-views)
* [6. Data Flow](#6-data-flow)
* [7. Security Notes](#7-security-notes)
* [8. Summary](#8-summary)

---

# 1. Overview

The Family Fund Management System uses a relational database to store and manage all application data.

The database is shared between the User Portal and the Admin Dashboard, allowing both modules to operate on a single source of data while maintaining separate application logic.

The database manages:

* Administrator accounts
* Membership applications
* Approved members
* User accounts
* Loan requests
* Payments
* Attachments
* Notifications

---

# 2. Database Architecture

The application follows a centralized database architecture.

```text
                Family Fund System
                       │
        ┌──────────────┴──────────────┐
        │                             │
        ▼                             ▼
   User Portal                 Admin Dashboard
        │                             │
        └──────────────┬──────────────┘
                       ▼
                 MySQL Database
```

Both application modules communicate with the same database through the Model layer.

---

# 3. Database Tables

## Core Tables

| Table                   | Description                                     |
| ----------------------- | ----------------------------------------------- |
| admins                  | Administrator accounts                          |
| members                 | Membership applications submitted by applicants |
| membership_applications | Membership application tracking and review      |
| approved_members        | Approved family members                         |
| users                   | User accounts used for authentication           |

---

## Financial Tables

| Table         | Description                 |
| ------------- | --------------------------- |
| loan_requests | Loan and grant requests     |
| payments      | Deposit and payment records |

---

## Supporting Tables

| Table             | Description                         |
| ----------------- | ----------------------------------- |
| attachments       | User attachments and uploaded files |
| application_files | Membership application documents    |
| notifications     | User notifications                  |

---

# 4. Table Relationships

The following relationships connect the primary entities within the system.

| Parent Table            | Relationship | Child Table             |
| ----------------------- | ------------ | ----------------------- |
| members                 | 1 → Many     | membership_applications |
| membership_applications | 1 → Many     | application_files       |
| admins                  | 1 → Many     | membership_applications |
| approved_members        | 1 → 1        | members                 |
| approved_members        | 1 → Many     | loan_requests           |
| users                   | 1 → Many     | payments                |
| users                   | 1 → Many     | attachments             |
| loan_requests           | 1 → Many     | attachments             |
| payments                | Many → 1     | attachments             |
| members                 | 1 → Many     | notifications           |

---

# 5. Database Views

The project includes database views that simplify data retrieval for common operations.

| View               | Purpose                                                             |
| ------------------ | ------------------------------------------------------------------- |
| v_approved_members | Combines member, application, approved member, and user information |
| v_loan_requests    | Combines loan requests with approved member information             |
| payments_view      | Combines payment records with user and attachment information       |

These views reduce query complexity and provide consolidated datasets for the application.

---

# 6. Data Flow

The following diagram illustrates the general flow of data between the application and the database.

```text
Browser

↓

Controller

↓

Model

↓

Database Query

↓

Database

↓

Result Set

↓

Model

↓

Controller

↓

View
```

All database operations are performed through the Model layer.

Views do not communicate directly with the database.

---

# 7. Security Notes

The current database implementation includes the following considerations.

### Password Storage

Administrator and user passwords currently require secure hashing.

The recommended PHP functions are:

* `password_hash()`
* `password_verify()`

---

### Foreign Keys

The database uses foreign key relationships to maintain data integrity.

Depending on the relationship, foreign keys use either:

* `ON DELETE CASCADE`
* `ON DELETE SET NULL`

---

### Separation of Membership Data

Membership applications and approved members are stored in separate tables.

This separation allows the application to distinguish between:

* Applicants
* Approved members

without mixing pending and active records.

---

# 8. Summary

The database is designed around a centralized relational model shared by both the User Portal and the Admin Dashboard.

Application data is organized into core, financial, and supporting tables connected through foreign key relationships. Database views simplify common queries, while the Model layer provides the only access point for database operations, ensuring a consistent architecture across the application.
