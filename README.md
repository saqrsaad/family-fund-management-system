# Family Fund Management System

<div align="center">

# Family Fund Management System

A web-based management system for handling family membership, financial assistance, deposits, and administrative operations.

**Built with PHP, MySQL, Tailwind CSS, and Vite**

</div>

---

## Table of Contents

* [Overview](#overview)
* [Screenshots](#Screenshots)
* [Features](#features)
* [System Architecture](#system-architecture)
* [Project Structure](#project-structure)
* [Technology Stack](#technology-stack)
* [Getting Started](#getting-started)
* [Application Modules](#application-modules)
* [Documentation](#documentation)
* [Development Notes](#development-notes)
* [License](#license)

---

# Overview

The **Family Fund Management System** is a web application designed to digitize the management of a family fund.

The system provides an integrated environment for handling membership applications, approved members, loan requests, deposits, notifications, and administrative operations through two independent interfaces:

* **User Portal**
* **Admin Dashboard**

The project follows a layered MVC architecture that separates presentation, business logic, and data access to simplify maintenance and future development.

---
# Screenshots
---
<h2 align="center">📸 Screenshots</h2>

<p align="center">
  <img src="docs/screenshots/1.png" width="220"/>
  <img src="docs/screenshots/2.png" width="220"/>
  <img src="docs/screenshots/3.png" width="220"/>
  <img src="docs/screenshots/4.png" width="220"/>
</p>

<p align="center">
  <img src="docs/screenshots/5.png" width="220"/>
  <img src="docs/screenshots/6.png" width="220"/>
  <img src="docs/screenshots/7.png" width="220"/>
  <img src="docs/screenshots/8.png" width="220"/>
</p>

<p align="center">
  <img src="docs/screenshots/9.png" width="220"/>
  <img src="docs/screenshots/10.png" width="220"/>
  <img src="docs/screenshots/11.png" width="220"/>
  <img src="docs/screenshots/12.png" width="220"/>
</p>

<p align="center">
  <img src="docs/screenshots/13.png" width="220"/>
  <img src="docs/screenshots/14.png" width="220"/>
  <img src="docs/screenshots/15.png" width="220"/>
  <img src="docs/screenshots/16.png" width="220"/>
</p>

<p align="center">
  <img src="docs/screenshots/17.png" width="220"/>
  <img src="docs/screenshots/18.png" width="220"/>
  <img src="docs/screenshots/19.png" width="220"/>
  <img src="docs/screenshots/20.png" width="220"/>
</p>

---
# Features

## User Portal

* Membership registration
* Application tracking
* Secure login
* Personal dashboard
* Loan request submission
* Deposit submission
* Payment history
* Notifications
* Profile management

---

## Admin Dashboard

* Administrator authentication
* Dashboard statistics
* Membership review
* Approved members management
* Loan request management
* Payment verification
* Member search and filtering

---

# System Architecture

The application follows a layered MVC architecture.

```text
Browser
    │
    ▼
Controllers
    │
    ▼
Models
    │
    ▼
MySQL Database
    │
    ▼
Views
```

The project is divided into two independent application modules that share the same database.

```text
Family Fund System
│
├── User Portal
│
└── Admin Dashboard
        │
        ▼
 Shared Database
```

---

# Project Structure

```text
family_fund/

├── config/
├── controllers/
├── models/
├── views/
├── admin/
├── user/
├── src/
├── uploads/
├── public/
├── storage/
├── core/
├── database.sql
└── README.md
```

The project structure preserves a clear separation between routing, controllers, models, views, frontend assets, uploaded files, and shared resources.

---

# Technology Stack

| Layer      | Technology      |
| ---------- | --------------- |
| Backend    | PHP 8+          |
| Database   | MySQL / MariaDB |
| Frontend   | HTML5           |
| Styling    | Tailwind CSS    |
| JavaScript | Alpine.js       |
| Build Tool | Vite            |
| Icons      | Font Awesome    |

---

# Getting Started

## Requirements

* PHP 8.0+
* MySQL or MariaDB
* Apache (XAMPP or similar)
* Node.js
* npm

---

## Installation

Clone the repository.

```bash
git clone https://github.com/saqrsaad/family_fund.git
```

Import the database.

```text
database.sql
```

Configure the database connection.

```text
config/database.php
```

Install frontend dependencies.

```bash
npm install
```

Start the development server.

```bash
npm run dev
```

Run Apache and MySQL, then open the project in your browser.

---

# Application Modules

| Module               | Description                                    |
| -------------------- | ---------------------------------------------- |
| User Portal          | Handles member services and financial requests |
| Admin Dashboard      | Handles administration and review operations   |
| Shared Database      | Stores all application data                    |
| Shared Design System | Provides a unified user interface              |

---

# Documentation

The project documentation is organized into separate documents.

| Document                  | Description                            |
| ------------------------- | -------------------------------------- |
| **USER_ARCHITECTURE.md**  | User Portal architecture and workflow  |
| **ADMIN_ARCHITECTURE.md** | Admin Dashboard architecture           |
| **DATABASE.md**           | Database schema and relationships      |
| **DESIGN_SYSTEM.md**      | Shared design system and UI components |

Each document focuses on a specific area of the system to keep the repository organized and easy to navigate.

---

# Development Notes

* The project follows a layered MVC architecture.
* Controllers contain request handling and business flow.
* Models are responsible for database interaction.
* Views contain presentation logic only.
* Shared UI components are located in `src/components`.
* Shared styles are maintained in `src/styles/theme.css`.

---

# License

This project is intended for educational and internal development purposes.

Please refer to the project license before redistribution or commercial use.
