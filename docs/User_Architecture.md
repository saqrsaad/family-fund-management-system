# User Architecture

> **Version:** 1.0
> **Project:** Family Fund Management System

---

# Table of Contents

* [1. Overview](#1-overview)
* [2. User Module Structure](#2-user-module-structure)
* [3. User Entry Points](#3-user-entry-points)
* [4. User Controllers](#4-user-controllers)
* [5. User Models](#5-user-models)
* [6. User Views](#6-user-views)
* [7. User Journey](#7-user-journey)
* [8. Functional Modules](#8-functional-modules)
* [9. Authentication Flow](#9-authentication-flow)
* [10. Shared Components](#10-shared-components)
* [11. Summary](#11-summary)

---

# 1. Overview

The User module provides all functionality available to registered members of the Family Fund system.

It covers the complete user journey, beginning with membership registration and continuing through account activation, authentication, loan requests, deposits, notifications, and profile management.

The module is implemented using dedicated entry points, controllers, models, and views while sharing the common database, configuration, and design system with the Admin module.

---

# 2. User Module Structure

The User module is organized into four primary layers.

```text
user/
controllers/user/
models/user/
views/users/
```

Each layer performs a specific responsibility.

| Layer             | Responsibility      |
| ----------------- | ------------------- |
| user/             | Public entry points |
| controllers/user/ | Request processing  |
| models/user/      | Database operations |
| views/users/      | User interface      |

---

# 3. User Entry Points

The application exposes the following user entry points.

| File               | Purpose                     |
| ------------------ | --------------------------- |
| dashboard_User.php | User dashboard entry point  |
| deposit.php        | Deposit module entry point  |
| loans.php          | Loan module entry point     |
| logout.php         | Terminates the user session |

These files act as gateways between the browser and the application controllers.

---

# 4. User Controllers

The User module uses the following controllers.

| Controller                 | Responsibility                                         |
| -------------------------- | ------------------------------------------------------ |
| DepositController.php      | Handles deposit requests and displays the deposit form |
| LoanController.php         | Creates, lists, and displays loan requests             |
| NotificationController.php | Displays and manages user notifications                |
| PaymentController.php      | Handles payment uploads and payment history            |
| UserController.php         | Updates profile information and user data              |
| UserLoginController.php    | Authenticates users and manages login                  |

Each controller is responsible for processing incoming requests, communicating with the appropriate model, and returning the required view.

---

# 5. User Models

The following models provide the data layer for authenticated users.

| Model            | Responsibility                                |
| ---------------- | --------------------------------------------- |
| Attachment.php   | Stores and retrieves user attachments         |
| DepositModel.php | Creates and manages deposit records           |
| LoanRequest.php  | Manages user loan requests                    |
| Notification.php | Retrieves user notifications                  |
| Payment.php      | Handles payment information                   |
| User.php         | Manages user accounts and profile information |

All database communication for authenticated users is performed through these models.

---

# 6. User Views

The presentation layer of the User module consists of the following pages.

| View                      | Description                     |
| ------------------------- | ------------------------------- |
| dashboard_views.php       | User dashboard                  |
| deposit_form.php          | New deposit form                |
| deposit_success.php       | Deposit confirmation page       |
| loans_create_view.php     | Loan application form           |
| loans_list_view.php       | List of submitted loan requests |
| loans_view_view.php       | Loan request details            |
| login_view.php            | User login page                 |
| notifications_view.php    | Notification center             |
| payments_history_view.php | Payment history                 |
| payments_upload_view.php  | Upload payment receipt          |
| profile_view.php          | User profile                    |

Each view focuses solely on presenting information to the user.

---

# 7. User Journey

The complete user workflow follows the sequence below.

```text
Visitor

↓

Membership Registration

↓

Application Tracking

↓

Application Approval

↓

User Login

↓

Dashboard

↓

Loans
Deposits
Notifications
Profile

↓

Logout
```

Once the membership application is approved, the member can authenticate and access all available user services.

---

# 8. Functional Modules

## Membership Registration

The registration process allows new family members to submit their membership application together with the required documents.

Primary files involved include:

* register_form.php
* registerController.php
* MemberModel.php
* Attachment.php

---

## Application Tracking

Applicants can monitor the current status of their submitted application.

Primary files include:

* track_application.php
* track_result_views.php
* track_result.php
* resultApplication.php

---

## User Authentication

Authentication is available only after membership approval.

Main components include:

* login_view.php
* UserLoginController.php
* User.php

---

## Dashboard

The dashboard serves as the starting point after login.

It provides quick access to:

* Loan requests
* Deposits
* Notifications
* Profile management

---

## Loan Requests

Members can submit and monitor loan requests.

Primary components include:

* LoanController.php
* LoanRequest.php
* loans_create_view.php
* loans_list_view.php
* loans_view_view.php

---

## Deposits

Members can register deposits and upload payment receipts.

Primary components include:

* DepositController.php
* DepositModel.php
* deposit_form.php
* deposit_success.php

---

## Payments

Payment records and uploaded receipts are managed through:

* PaymentController.php
* Payment.php
* payments_upload_view.php
* payments_history_view.php

---

## Notifications

The notification module displays application and system notifications.

Primary components include:

* NotificationController.php
* Notification.php
* notifications_view.php

---

## Profile Management

Users can update their personal information after authentication.

Primary components include:

* UserController.php
* User.php
* profile_view.php

---

# 9. Authentication Flow

The authentication workflow follows the sequence below.

```text
Application Approved

↓

User Login

↓

UserLoginController.php

↓

User.php

↓

Session Created

↓

Dashboard

↓

Authenticated User Pages

↓

Logout

↓

Session Destroyed
```

Authenticated pages rely on the active user session to provide access to protected resources.

---

# 10. Shared Components

The User module uses shared frontend resources provided by the project.

| Resource                        | Purpose               |
| ------------------------------- | --------------------- |
| src/components/header.php       | Shared page header    |
| src/components/footer.php       | Shared page footer    |
| src/components/sidebar-user.php | User sidebar          |
| src/components/buttons.php      | Shared button styles  |
| src/styles/theme.css            | Unified design system |

These shared resources ensure a consistent interface throughout the application.

---

# 11. Summary

The User module is organized into dedicated entry points, controllers, models, and views that work together to provide membership services, authentication, financial requests, deposits, notifications, and profile management.

By separating presentation, business logic, and data access, the module remains structured, maintainable, and consistent with the overall architecture of the Family Fund Management System.
