# Admin Architecture

> **Version:** 1.0
> **Project:** Family Fund Management System

---

# Table of Contents

* [1. Overview](#1-overview)
* [2. Admin Module Structure](#2-admin-module-structure)
* [3. Admin Entry Points](#3-admin-entry-points)
* [4. Admin Controllers](#4-admin-controllers)
* [5. Admin Models](#5-admin-models)
* [6. Admin Views](#6-admin-views)
* [7. Administrative Workflow](#7-administrative-workflow)
* [8. Functional Modules](#8-functional-modules)
* [9. Authentication Flow](#9-authentication-flow)
* [10. Shared Components](#10-shared-components)
* [11. Summary](#11-summary)

---

# 1. Overview

The Admin module provides administrative functionality for managing the Family Fund Management System.

It allows authorized administrators to review membership applications, manage approved members, process loan requests, verify payments, and monitor overall system activity through a centralized dashboard.

The module is completely separated from the User module while sharing the same database, configuration, and frontend resources.

---

# 2. Admin Module Structure

The administrative area is organized into four primary layers.

```text
admin/
controllers/admin/
models/admin/
views/admin/
```

Each layer has a dedicated responsibility.

| Layer              | Responsibility              |
| ------------------ | --------------------------- |
| admin/             | Administrative entry points |
| controllers/admin/ | Business logic              |
| models/admin/      | Database access             |
| views/admin/       | Administrative interface    |

---

# 3. Admin Entry Points

The administration area exposes the following entry points.

| File                        | Purpose                                          |
| --------------------------- | ------------------------------------------------ |
| index.php                   | Redirects administrators to the appropriate page |
| login.php                   | Administrator login                              |
| logout.php                  | Ends the administrator session                   |
| dashboard.php               | Dashboard gateway                                |
| application.php             | Membership application review                    |
| approvedPoint.php           | Approved members gateway                         |
| loan_requests.php           | Loan requests gateway                            |
| loan_view.php               | Loan details gateway                             |
| deposit_requests.php        | Payment requests gateway                         |
| payment_view.php            | Payment details gateway                          |
| member_view_ajax.php        | Loads member information using AJAX              |
| action.php                  | Processes membership approval and rejection      |
| actions/activate_member.php | Updates member status                            |
| actions/delete_member.php   | Removes a member                                 |

These files receive browser requests and forward them to the appropriate controller or process the requested administrative action.

---

# 4. Admin Controllers

The Admin module uses the following controllers.

## Core Administration

| Controller                     | Responsibility                               |
| ------------------------------ | -------------------------------------------- |
| AdminAuthController.php        | Administrator authentication                 |
| AdminDashboardController.php   | Dashboard statistics and recent applications |
| AdminApplicationController.php | Membership application details               |

---

## Administrative Modules

| Controller                   | Responsibility             |
| ---------------------------- | -------------------------- |
| ApprovedMemberController.php | Approved member management |
| AdminLoanController.php      | Loan request management    |
| AdminPaymentController.php   | Payment management         |

Controllers coordinate business logic between the administrative interface and the data layer.

---

# 5. Admin Models

The administrative data layer consists of the following models.

## General Models

| Model            | Responsibility                     |
| ---------------- | ---------------------------------- |
| Admin.php        | Administrator authentication       |
| Application.php  | Membership application management  |
| Attachment.php   | Membership application attachments |
| Notification.php | Notification management            |

---

## Administrative Models

| Model                | Responsibility                   |
| -------------------- | -------------------------------- |
| ApprovedMember.php   | Approved member management       |
| AdminLoanRequest.php | Loan request processing          |
| Payment.php          | Payment verification and updates |

These models perform all database operations required by the administration area.

---

# 6. Admin Views

The administration interface consists of the following pages.

| View                 | Description                   |
| -------------------- | ----------------------------- |
| login.php            | Administrator login page      |
| dashboard.php        | Dashboard overview            |
| application_view.php | Membership application review |
| approved_members.php | Approved members list         |
| loan_requests.php    | Loan requests list            |
| loan_view.php        | Loan request details          |
| payment.php          | Payment requests list         |
| payment_views.php    | Payment review page           |

Each page is responsible only for presenting data received from its controller.

---

# 7. Administrative Workflow

The administrator performs system management through the following workflow.

```text
Administrator

↓

Login

↓

Dashboard

↓

Membership Applications
Approved Members
Loan Requests
Payment Requests

↓

Administrative Actions

↓

Database Update

↓

Dashboard Refresh
```

The dashboard serves as the central navigation point for all administrative operations.

---

# 8. Functional Modules

## Administrator Authentication

Responsible for authenticating administrators before granting access to protected resources.

Main components:

* login.php
* AdminAuthController.php
* Admin.php

---

## Dashboard

Provides an overview of system activity.

Main components:

* dashboard.php
* AdminDashboardController.php
* Application.php

The dashboard displays:

* Application statistics
* Recent membership applications

---

## Membership Applications

Allows administrators to review submitted membership applications.

Main components:

* application.php
* application_view.php
* AdminApplicationController.php
* Application.php

Typical actions include:

* View application details
* Review submitted documents
* Approve application
* Reject application

---

## Approved Members

Responsible for managing approved members.

Main components:

* approvedPoint.php
* approved_members.php
* ApprovedMemberController.php
* ApprovedMember.php

Available operations include:

* Search
* Filter
* View details
* Activate member
* Suspend member
* Delete member

---

## Loan Requests

Handles financial assistance requests submitted by members.

Main components:

* loan_requests.php
* loan_view.php
* AdminLoanController.php
* AdminLoanRequest.php

Administrative actions include:

* Review request
* Approve
* Reject
* Request additional documentation

---

## Payment Requests

Responsible for verifying member payments and deposits.

Main components:

* deposit_requests.php
* payment_view.php
* payment.php
* payment_views.php
* AdminPaymentController.php
* Payment.php

Available operations include:

* View payment details
* Review uploaded receipt
* Approve payment
* Reject payment
* Add administrative notes

---

## AJAX Member Details

Member information can be loaded dynamically without refreshing the page.

Main components:

* member_view_ajax.php
* ApprovedMember.php

This functionality is used by the approved members page to display member details inside a side panel.

---

# 9. Authentication Flow

Administrative authentication follows the workflow below.

```text
Administrator

↓

Login Page

↓

AdminAuthController.php

↓

Admin.php

↓

Session Created

↓

Dashboard

↓

Protected Administrative Pages

↓

Logout

↓

Session Destroyed
```

All protected administrative pages require an active administrator session before access is granted.

---

# 10. Shared Components

The Admin module uses shared frontend resources available throughout the project.

| Resource                         | Purpose               |
| -------------------------------- | --------------------- |
| src/components/header.php        | Shared page header    |
| src/components/footer.php        | Shared page footer    |
| src/components/sidebar-admin.php | Administrator sidebar |
| src/components/buttons.php       | Shared button styles  |
| src/styles/theme.css             | Unified design system |

Using shared components ensures a consistent administrative interface across all pages.

---

# 11. Summary

The Admin module centralizes all administrative operations through dedicated entry points, controllers, models, and views.

Its modular organization separates authentication, dashboard management, membership review, approved member management, loan processing, and payment verification while sharing the common infrastructure of the Family Fund Management System.
