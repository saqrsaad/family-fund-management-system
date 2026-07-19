# Project Architecture

> **Version:** 1.0
> **Project:** Family Fund Management System

---

# Table of Contents

* [1. Overview](#1-overview)
* [2. Architectural Pattern](#2-architectural-pattern)
* [3. High-Level Architecture](#3-high-level-architecture)
* [4. Project Structure](#4-project-structure)
* [5. Directory Responsibilities](#5-directory-responsibilities)
* [6. Application Layers](#6-application-layers)
* [7. Request Lifecycle](#7-request-lifecycle)
* [8. User and Admin Separation](#8-user-and-admin-separation)
* [9. Shared Resources](#9-shared-resources)
* [10. Technology Stack](#10-technology-stack)
* [11. Summary](#11-summary)

---

# 1. Overview

The **Family Fund Management System** is a PHP-based web application developed using a simplified MVC (Model–View–Controller) architecture. The system provides two independent workspaces:

* **User Portal**
* **Admin Dashboard**

Both workspaces share the same database, design system, authentication mechanism, and project resources while maintaining separate controllers, views, and entry points.

The architecture focuses on clear separation of responsibilities between presentation, business logic, and data access, making the project easier to maintain and extend.

---

# 2. Architectural Pattern

The project follows a simplified MVC architecture.

```text
                 Client Request
                        │
                        ▼
              Entry Point (admin/ or user/)
                        │
                        ▼
                 Controller Layer
                        │
                        ▼
                   Model Layer
                        │
                        ▼
                   MySQL Database
                        │
                        ▼
                   Model Response
                        │
                        ▼
                 Controller Response
                        │
                        ▼
                    View Rendering
                        │
                        ▼
                    Browser Output
```

Each layer has a single responsibility.

| Layer       | Responsibility                           |
| ----------- | ---------------------------------------- |
| Views       | User Interface and page rendering        |
| Controllers | Request handling and application logic   |
| Models      | Database communication and business data |
| Database    | Persistent data storage                  |
| Components  | Shared UI elements                       |
| Config      | Database configuration                   |
| Core        | Shared application utilities             |

---

# 3. High-Level Architecture

```text
                    Family Fund System
                           │
        ┌──────────────────┴──────────────────┐
        │                                     │
        ▼                                     ▼
   User Portal                        Admin Dashboard
        │                                     │
        ▼                                     ▼
 User Controllers                   Admin Controllers
        │                                     │
        └──────────────┬──────────────────────┘
                       ▼
                  Shared Models
                       ▼
                MySQL Database
                       ▼
              Shared Project Resources
```

Both portals operate independently while sharing the same backend infrastructure.

---

# 4. Project Structure

```text
family_fund/

├── config/
├── core/
├── models/
│   ├── admin/
│   └── user/
│
├── controllers/
│   ├── admin/
│   └── user/
│
├── views/
│   ├── admin/
│   └── users/
│
├── admin/
├── user/
│
├── src/
│   ├── components/
│   └── styles/
│
├── uploads/
├── public/
├── storage/
│
├── database.sql
├── package.json
├── tailwind.config.js
└── README.md
```

---

# 5. Directory Responsibilities

## Root Directory

Contains the project configuration files, package management files, SQL schema, and documentation.

---

## config/

Responsible for application configuration.

| File         | Purpose                                                                    |
| ------------ | -------------------------------------------------------------------------- |
| database.php | Creates the PDO/MySQL database connection used throughout the application. |

---

## core/

Contains reusable core utilities.

| File    | Purpose                                                |
| ------- | ------------------------------------------------------ |
| log.php | Writes application errors into `storage/logs/app.log`. |

---

## models/

Implements the application's data layer.

Responsibilities include:

* Reading data
* Creating records
* Updating records
* Database queries
* Business data retrieval

The models are divided into:

* General models
* Admin models
* User models

No presentation logic exists inside this layer.

---

## controllers/

Implements the application's business logic.

Responsibilities include:

* Processing HTTP requests
* Validating user input
* Calling models
* Preparing data
* Loading views
* Redirecting requests

Controllers are organized into:

* General controllers
* Admin controllers
* User controllers

---

## views/

Contains the presentation layer.

Responsibilities include:

* HTML rendering
* Displaying application data
* Forms
* Tables
* User interface

Views contain no direct database operations.

---

## admin/

Acts as the entry point for the administration area.

This directory contains the public endpoints responsible for:

* Authentication
* Dashboard access
* Member management
* Loan management
* Payment management
* AJAX requests
* Administrative actions

---

## user/

Acts as the entry point for authenticated users.

Provides access to:

* Dashboard
* Loans
* Deposits
* Logout

---

## src/

Contains frontend resources.

### styles/

Stores the project's shared styling resources including the unified design system.

### components/

Contains reusable interface components shared across multiple pages.

Examples include:

* Header
* Footer
* User Sidebar
* Admin Sidebar
* Shared Button Components

---

## uploads/

Stores uploaded files generated during application usage.

The directory is organized by upload type.

---

## public/

Contains locally hosted frontend assets such as fonts and libraries.

---

## storage/

Stores runtime application data.

Currently used for application logging.

---

# 6. Application Layers

## Presentation Layer

Implemented inside:

```text
views/
```

Responsible for displaying data to users.

---

## Business Logic Layer

Implemented inside:

```text
controllers/
```

Responsible for processing requests and coordinating application behavior.

---

## Data Access Layer

Implemented inside:

```text
models/
```

Responsible for all communication with the database.

---

## Persistence Layer

Implemented by:

```text
MySQL Database
```

Stores all application entities including members, loans, payments, notifications, users, and administrative data.

---

# 7. Request Lifecycle

The application processes requests using the following flow.

```text
Browser

↓

Entry Point

↓

Controller

↓

Model

↓

Database

↓

Model

↓

Controller

↓

View

↓

Browser
```

Typical request sequence:

1. A user accesses an application endpoint.
2. The entry point loads the appropriate controller.
3. The controller validates the request.
4. The controller calls the required model.
5. The model executes database operations.
6. Results are returned to the controller.
7. The controller prepares the response.
8. The appropriate view renders the final page.

---

# 8. User and Admin Separation

The project separates user functionality from administrative functionality while sharing the same backend infrastructure.

## User Area

Located in:

```text
user/
views/users/
controllers/user/
models/user/
```

Responsible for:

* Authentication
* Dashboard
* Loan requests
* Deposits
* Notifications
* Profile management

---

## Admin Area

Located in:

```text
admin/
views/admin/
controllers/admin/
models/admin/
```

Responsible for:

* Dashboard
* Membership review
* Member management
* Loan review
* Payment review
* Administrative actions

---

# 9. Shared Resources

The following resources are shared across both application areas.

| Resource             | Purpose                         |
| -------------------- | ------------------------------- |
| config/database.php  | Database connection             |
| src/styles/theme.css | Unified design system           |
| src/components/      | Shared UI components            |
| uploads/             | Uploaded documents and receipts |
| storage/logs/        | Application logging             |
| database.sql         | Database schema                 |

---

# 10. Technology Stack

| Technology      | Purpose                           |
| --------------- | --------------------------------- |
| PHP 8+          | Server-side application           |
| MySQL / MariaDB | Relational database               |
| PDO             | Database access                   |
| Tailwind CSS    | User interface styling            |
| Vite            | Frontend asset bundling           |
| Alpine.js       | Lightweight frontend interactions |
| Font Awesome    | Icons                             |

---

# 11. Summary

The Family Fund Management System is organized around a simplified MVC architecture with a clear separation between presentation, business logic, and data access.

The application provides independent User and Admin workspaces while sharing common resources such as the database, configuration, frontend assets, and design system. This structure improves maintainability, keeps responsibilities isolated, and supports future enhancements without changing the overall architecture.
