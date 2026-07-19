# Design System

> **Version:** 1.0
> **Project:** Family Fund Management System

---

# Table of Contents

* [1. Overview](#1-overview)
* [2. Design Principles](#2-design-principles)
* [3. Color System](#3-color-system)
* [4. Typography](#4-typography)
* [5. User Interface Components](#5-user-interface-components)
* [6. Layout Guidelines](#6-layout-guidelines)
* [7. Responsive Design](#7-responsive-design)
* [8. Shared Assets](#8-shared-assets)
* [9. Summary](#9-summary)

---

# 1. Overview

The Family Fund Management System uses a unified design system to provide a consistent user experience across both the User Portal and the Admin Dashboard.

The visual interface is built using **Tailwind CSS**, with reusable components and shared styles defined in **`src/styles/theme.css`**.

The design system standardizes colors, typography, spacing, buttons, forms, tables, cards, and layout behavior throughout the application.

---

# 2. Design Principles

The interface follows a small set of consistent design principles.

| Principle      | Description                                                                  |
| -------------- | ---------------------------------------------------------------------------- |
| Consistency    | All pages follow the same visual language and component behavior.            |
| Clarity        | Clear typography, spacing, and color hierarchy improve readability.          |
| Simplicity     | Interfaces focus on essential actions without unnecessary visual complexity. |
| Reusability    | Shared components and styles are reused across the project.                  |
| Responsiveness | Layouts adapt to desktop, tablet, and mobile devices.                        |

---

# 3. Color System

The project uses a purple-based color palette as its primary visual identity.

## Primary Color

| Color              | Usage                                                                 |
| ------------------ | --------------------------------------------------------------------- |
| Purple (`#7c3aed`) | Primary buttons, headings, icons, links, borders, and active elements |

---

## Secondary Color

| Color | Usage                                                |
| ----- | ---------------------------------------------------- |
| Amber | Secondary highlights and selected dashboard elements |

---

## Functional Colors

| Color  | Purpose                                         |
| ------ | ----------------------------------------------- |
| Green  | Success and approved actions                    |
| Red    | Errors, rejected actions, and delete operations |
| Orange | Warning and review states                       |
| Blue   | Informational messages                          |

---

## Neutral Colors

| Color               | Usage                           |
| ------------------- | ------------------------------- |
| White               | Cards and primary content areas |
| Gray-50             | Page backgrounds                |
| Gray-800 / Gray-900 | Primary text                    |
| Gray-500 / Gray-600 | Secondary text                  |

---

# 4. Typography

The interface uses a clean Arabic typeface optimized for readability.

| Property         | Value      |
| ---------------- | ---------- |
| Primary Font     | Cairo      |
| Alternative Font | Tajawal    |
| Font Category    | Sans Serif |

---

## Font Weights

| Weight | Usage              |
| ------ | ------------------ |
| 400    | Body text          |
| 700    | Section headings   |
| 900    | Main page headings |

---

## Heading Hierarchy

| Element | Usage           |
| ------- | --------------- |
| H1      | Main page title |
| H2      | Section title   |
| Body    | General content |

---

# 5. User Interface Components

The application uses reusable UI components defined in **`theme.css`**.

---

## Buttons

Three button styles are used consistently throughout the project.

| Button         | Purpose                                        |
| -------------- | ---------------------------------------------- |
| Primary Button | Main actions such as Submit, Save, and Confirm |
| Outline Button | Secondary actions                              |
| Text Button    | Navigation and lightweight actions             |

Additional size variants are available where required.

---

## Form Controls

Standardized form controls are used throughout the application.

Supported components include:

* Text Input
* Select Menu
* Textarea

Common characteristics:

* Rounded corners
* Consistent spacing
* Focus highlighting
* Clear borders
* Large click/touch areas

---

## Cards

Cards are used to organize page content into logical sections.

Characteristics include:

* White background
* Rounded corners
* Light shadow
* Thin border
* Internal spacing

Cards are used extensively throughout both dashboards.

---

## Tables

Tables are used for administrative and financial data.

Common characteristics include:

* Full-width layout
* Highlighted header row
* Hover effect
* Consistent spacing
* Responsive horizontal scrolling when required

---

## Status Badges

Status badges visually identify record states.

Common statuses include:

| Status      | Purpose               |
| ----------- | --------------------- |
| Pending     | Waiting for review    |
| Approved    | Successfully accepted |
| Rejected    | Declined              |
| Information | Informational status  |

---

# 6. Layout Guidelines

Pages follow a consistent structural layout.

Typical page structure:

```text
Page Header

↓

Action Buttons

↓

Content Sections

↓

Cards

↓

Tables / Forms

↓

Footer
```

General layout rules include:

* Content is divided into logical sections.
* Each section is placed inside a card.
* Primary actions remain visually prominent.
* Navigation elements remain consistent across pages.

---

# 7. Responsive Design

The interface is designed to support multiple screen sizes.

Responsive behavior includes:

* Flexible grid layouts
* Mobile-friendly forms
* Responsive cards
* Horizontal table scrolling
* Collapsible side navigation on smaller screens
* Full-width primary buttons where appropriate

Tailwind CSS responsive utilities are used throughout the project.

---

# 8. Shared Assets

The design system relies on shared frontend resources.

| Resource                         | Purpose                  |
| -------------------------------- | ------------------------ |
| src/styles/theme.css             | Unified design system    |
| src/styles/main.css              | Main stylesheet          |
| src/styles/custom.css            | Additional custom styles |
| src/styles/fonts.css             | Local font loading       |
| src/components/header.php        | Shared header            |
| src/components/footer.php        | Shared footer            |
| src/components/sidebar-user.php  | User sidebar             |
| src/components/sidebar-admin.php | Admin sidebar            |
| src/components/buttons.php       | Shared button components |

These resources ensure visual consistency across all application pages.

---

# 9. Summary

The Family Fund Management System uses a centralized design system based on Tailwind CSS and shared styling resources.

By standardizing colors, typography, layout, and reusable interface components, the application maintains a consistent user experience across both the User Portal and the Admin Dashboard while simplifying future maintenance and interface enhancements.
