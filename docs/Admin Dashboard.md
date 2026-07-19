# Admin Dashboard

> **Version:** 1.0
> **Project:** Family Fund Management System

---

# Table of Contents

* [1. Overview](#1-overview)
* [2. Dashboard Modules](#2-dashboard-modules)
* [3. Dashboard Page](#3-dashboard-page)
* [4. Membership Management](#4-membership-management)
* [5. Approved Members](#5-approved-members)
* [6. Loan Requests](#6-loan-requests)
* [7. Payment Requests](#7-payment-requests)
* [8. Member Details Panel](#8-member-details-panel)
* [9. Administrator Permissions](#9-administrator-permissions)
* [10. Technical Notes](#10-technical-notes)
* [11. Summary](#11-summary)

---

# 1. Overview

The Admin Dashboard is the administrative workspace of the Family Fund Management System.

It provides administrators with centralized access to membership management, approved members, loan requests, payment verification, and overall system monitoring.

All administrative pages use the project's shared design system and operate on the same database as the User Portal.

---

# 2. Dashboard Modules

The administrative workspace is organized into the following functional modules.

| Module                  | Purpose                                  |
| ----------------------- | ---------------------------------------- |
| Dashboard               | System overview and statistics           |
| Membership Applications | Review submitted membership applications |
| Approved Members        | Search and manage approved members       |
| Loan Requests           | Review financial assistance requests     |
| Payment Requests        | Verify deposits and uploaded receipts    |
| Authentication          | Secure administrator access              |

Each module is independent while sharing the same infrastructure and design system.

---

# 3. Dashboard Page

**View**

```text
views/admin/dashboard.php
```

**Entry Point**

```text
admin/dashboard.php
```

**Controller**

```text
AdminDashboardController.php
```

**Model**

```text
Application.php
```

The dashboard provides administrators with a high-level overview of the system.

### Dashboard Sections

#### Statistics

The statistics section summarizes the current status of membership applications.

Displayed categories include:

* Pending
* Under Review
* Approved
* Rejected

Each category is presented using a dedicated statistics card.

---

#### Recent Applications

The dashboard displays the most recent membership applications.

Each record includes:

* Applicant name
* Application number
* Email address
* Submission date
* View action

If no applications exist, an empty state is displayed.

---

# 4. Membership Management

**View**

```text
views/admin/application_view.php
```

**Entry Point**

```text
admin/application.php
```

**Controller**

```text
AdminApplicationController.php
```

**Model**

```text
Application.php
```

This module allows administrators to review submitted membership applications.

Available actions include:

* View applicant information
* Review submitted documents
* Approve application
* Reject application

Membership decisions are processed through:

```text
admin/action.php
```

---

# 5. Approved Members

**View**

```text
views/admin/approved_members.php
```

**Entry Point**

```text
admin/approvedPoint.php
```

**Controller**

```text
ApprovedMemberController.php
```

**Model**

```text
ApprovedMember.php
```

This module manages approved family members.

### Search and Filtering

Administrators can search members using:

* Member name
* National ID
* Membership number

Filtering is available by member status.

---

### Member List

The member table displays:

* Member information
* National ID
* Contact information
* Membership status
* Approval date
* Available actions

---

### Member Actions

Available actions include:

* View details
* Activate member
* Suspend member
* Delete member

Administrative actions are processed through:

```text
admin/actions/
```

---

# 6. Loan Requests

**View**

```text
views/admin/loan_requests.php
views/admin/loan_view.php
```

**Entry Points**

```text
admin/loan_requests.php
admin/loan_view.php
```

**Controller**

```text
AdminLoanController.php
```

**Model**

```text
AdminLoanRequest.php
```

This module manages member loan requests.

### Loan List

The list page provides:

* Search
* Status filtering
* Loan information
* Member information
* Request status

---

### Loan Review

Each request displays:

* Applicant information
* Loan amount
* Request type
* Repayment period
* Purpose
* Attached documents

Available administrative actions include:

* Approve
* Reject
* Request additional documentation

---

# 7. Payment Requests

**View**

```text
views/admin/payment.php
views/admin/payment_views.php
```

**Entry Points**

```text
admin/deposit_requests.php
admin/payment_view.php
```

**Controller**

```text
AdminPaymentController.php
```

**Model**

```text
Payment.php
```

This module manages deposit verification.

### Payment List

Administrators can:

* Search payments
* Filter by payment type
* Filter by status
* Filter by date

Each record displays:

* Member information
* Depositor name
* Amount
* Payment method
* Submission date
* Current status

---

### Payment Review

The payment details page includes:

* Member information
* Payment information
* Receipt attachment
* Administrative notes
* Status update

Available actions include:

* Approve payment
* Reject payment
* Save review

---

# 8. Member Details Panel

**Entry Point**

```text
admin/member_view_ajax.php
```

**Model**

```text
ApprovedMember.php
```

Member details are loaded dynamically using AJAX.

The side panel displays:

* Member information
* Membership number
* Contact details
* National ID
* Membership status

Available actions include:

* Activate
* Suspend
* Delete

The panel allows administrators to review member information without leaving the current page.

---

# 9. Administrator Permissions

The dashboard provides administrative access to the following operations.

| Permission                     | Description                          |
| ------------------------------ | ------------------------------------ |
| Review Membership Applications | Review submitted applications        |
| Approve Membership             | Approve membership requests          |
| Reject Membership              | Reject membership requests           |
| Manage Approved Members        | Activate, suspend, or delete members |
| Review Loan Requests           | Process loan applications            |
| Review Payments                | Verify deposit requests              |
| View Dashboard Statistics      | Monitor application activity         |

---

# 10. Technical Notes

The administrative dashboard includes several implementation details.

* Session validation is performed before protected administrative pages are displayed.
* Member details are loaded asynchronously through AJAX.
* Database operations use prepared statements.
* Status values are shared consistently across application modules.
* Administrative pages use the shared design system defined in `src/styles/theme.css`.

---

# 11. Summary

The Admin Dashboard provides a centralized environment for managing all administrative operations within the Family Fund Management System.

Its modular organization separates membership management, approved members, loan processing, payment verification, and dashboard monitoring while maintaining a consistent user interface and shared backend architecture.
