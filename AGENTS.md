# AGENTS.md

## 1. Project Overview

This project is a custom WordPress and WooCommerce e-commerce website selling fishing-themed T-shirts, hoodies, and personalized apparel for fishing clubs.

The WordPress theme is based on the Underscores (`_s`) starter theme and is being developed as a custom theme.

### Technology Stack

- WordPress
- WooCommerce
- PHP
- HTML5
- Tailwind CSS
- JavaScript
- AJAX
- MySQL
- Node.js and npm for frontend development and CSS compilation
- Git for version control

The website initially supports sales within Serbia, exclusively using Cash on Delivery (COD). Online card payments are not required.

All customer-facing content must be written in Serbian Latin.

## 2. Core Architecture

WooCommerce must remain the single source of truth for:

- Products and product variations.
- Product attributes, prices, and availability.
- Cart items and customer sessions.
- Checkout fields and validation.
- Shipping methods and shipping costs.
- Order creation and management.
- Payment methods.
- Order notifications.

The custom WordPress theme is responsible for the presentation layer, layout, styling, and user experience.

Do not recreate functionality already provided by WordPress or WooCommerce.

Do not introduce a separate cart system, custom order database, independent session management, or unnecessary backend services.

Use native WooCommerce functions, hooks, filters, templates, and supported APIs whenever possible.

Do not modify WordPress or WooCommerce core files.

## 3. UI and UX Guidelines

Before implementing new UI components, inspect the existing relevant pages, styles, and reusable components.

All new pages and components must:

- Follow the existing website's visual identity.
- Reuse existing font families and typography.
- Reuse existing colors, spacing, buttons, borders, and container widths.
- Use the existing Tailwind CSS configuration and build process.
- Maintain a clean, professional, and consistent e-commerce appearance.
- Be fully responsive on desktop, tablet, and mobile devices.
- Provide accessible interactions and keyboard navigation.
- Include appropriate loading, success, error, and empty states.

Do not introduce another CSS framework, a separate design system, or Tailwind CDN.

Reuse existing headers, footers, and template parts.

Product photography follows a consistent standard:

- Resolution: 1086 × 1448 pixels.
- Aspect ratio: 3:4 (portrait).
- Background color: #BAA89A.

Preserve the original aspect ratio of product images without stretching or distortion.

## 4. Implementation Roadmap

Complete the following milestones in order unless explicitly instructed otherwise.

Before implementing a milestone, check whether any of its functionality has already been completed.

Do not unnecessarily rewrite existing working implementations.

### M1 — Single Product Page and AJAX Add to Cart

Update the existing `woocommerce/single-product.php` and related templates.

Implement:

- Color selection using visual color swatches.
- Size selection using individual buttons.
- Quantity selection.
- Dynamic product image updates when the selected color changes.
- Dynamic variation price and availability updates.
- Disabled states for unavailable variation combinations.
- Validation of required product attributes.
- AJAX Add to Cart without a full page reload.
- Header cart count synchronization.

Use WooCommerce's native variable product functionality and validation mechanisms.

Ensure the correct product ID, variation ID, selected attributes, and quantity are passed to WooCommerce.

Customers must select a valid color and size before adding a variable product to the cart.

The server must determine prices and validate product availability.

After a successful Add to Cart operation, trigger an event that can be used to open the cart drawer.

### M2 — Cart Drawer

Implement a reusable global cart drawer that slides into view from the right side of the screen.

The drawer must open:

- Automatically after a successful Add to Cart operation.
- Manually when the customer clicks the header cart icon.

Display all actual WooCommerce cart items, including:

- Product thumbnail.
- Product name.
- Selected color and size.
- Quantity.
- Price.
- Quantity controls.
- Remove item action.
- Cart subtotal.

Include the following actions:

- "Završi kupovinu"
- "Pogledaj korpu"
- "Nastavi kupovinu"

Implement AJAX quantity updates and item removal.

Keep the drawer, header cart count, and native WooCommerce cart synchronized.

The drawer should be approximately 400–450 pixels wide on desktop and full-width on mobile.

Include smooth transitions, an overlay, scroll locking, accessible focus management, and Escape key support.

Do not maintain an independent JavaScript cart or duplicate cart data in localStorage.

### M3 — Cart Page

Implement or customize the native WooCommerce Cart page using the classic WooCommerce cart shortcode:

`[woocommerce_cart]`

Use WooCommerce template overrides where necessary.

The page must include:

- Product thumbnails.
- Product names.
- Selected variations.
- Quantities and quantity controls.
- Item removal.
- Product subtotals.
- Cart totals.
- Shipping information.
- Checkout button.
- Empty cart state.

Use a two-column desktop layout with cart items on the left and the order summary on the right. Stack the sections vertically on mobile.

Keep the Cart page, Cart Drawer, and header cart count synchronized.

Reuse existing cart logic rather than duplicating it.

### M4 — Checkout Page and Cash on Delivery

Implement a custom checkout layout using native WooCommerce checkout functionality.

Use the classic checkout shortcode:

`[woocommerce_checkout]`

Customize WooCommerce checkout templates where necessary.

Preserve required WooCommerce hooks, field names, nonces, validation, checkout scripts, shipping calculations, and order processing.

The checkout page must allow guest customers to complete purchases without registering an account.

Use native WooCommerce fields for:

- First name.
- Last name.
- Email address.
- Phone number.
- Street address and house number.
- Additional address information.
- City.
- Postal code.
- Country.
- Region, if required.
- Optional delivery notes.

Use Serbia (`RS`) as the destination country for the initial launch.

Display an order summary containing the actual cart items, selected variations, quantities, prices, shipping costs, applicable taxes, and final order total.

Use WooCommerce's native Cash on Delivery gateway (`cod`).

Display the following payment information:

"Plaćanje pouzećem"

"Porudžbinu plaćate kuriru prilikom preuzimanja paketa."

Use the following order submission button text:

"Poruči uz obavezu plaćanja"

Preserve native terms and conditions acceptance, validation, and order creation functionality.

Do not hardcode prices, shipping costs, tax rules, or order totals.

A successfully submitted COD order must not be treated as already paid.

All order details must be available in WordPress Admin → WooCommerce → Orders.

### M5 — Order Confirmation and End-to-End Testing

Customize the native WooCommerce order confirmation page.

Display:

- Order confirmation message.
- Order number and date.
- Ordered products.
- Selected colors and sizes.
- Quantities.
- Delivery information, where authorized.
- Shipping costs.
- Total amount payable upon delivery.
- Payment method.
- Continue shopping link.

Preserve native order access protections and confirmation hooks.

Verify WooCommerce's customer and administrator email notifications.

Test the complete purchase workflow:

1. Open a product.
2. Select a color and size.
3. Add the product to the cart.
4. Verify that the cart drawer opens.
5. Modify quantities or remove items.
6. Verify cart persistence after refreshing the page.
7. Proceed to checkout.
8. Enter customer and delivery information.
9. Submit a Cash on Delivery order.
10. Verify the order confirmation page.
11. Verify the order and its associated information in WooCommerce Admin.

Test validation errors, unavailable products, invalid variations, failed AJAX requests, repeated submissions, guest sessions, and responsive layouts.

Do not report tests as successful unless they were actually executed and passed.

## 5. Development Rules

- Keep implementations modular, readable, and maintainable.
- Reuse existing functionality before creating new components.
- Use WordPress and WooCommerce coding conventions.
- Sanitize and validate incoming data.
- Escape output using appropriate WordPress functions.
- Preserve native security mechanisms and session handling.
- Never trust client-side prices or order totals.
- Do not directly modify WooCommerce database tables.
- Do not install unnecessary plugins or dependencies.
- Do not introduce unrelated changes outside the assigned task.
- Do not commit `node_modules`, credentials, environment secrets, or temporary files.
- Preserve compatibility with the installed WooCommerce version.
- Prefer minimal, targeted changes over unnecessary refactoring.

## 6. Context Management and PROJECT_STATE.md

Maintain a `PROJECT_STATE.md` file in the root directory of the theme.

This file serves as the persistent technical context and implementation history of the project.

### Before Starting a Task

1. Read `AGENTS.md`.
2. Read `PROJECT_STATE.md`, if it exists.
3. Identify the current milestone and its implementation status.
4. Review the documented architecture, relevant files, existing functions, and dependencies.
5. Inspect only the source files necessary to complete the assigned task.

Do not repeatedly scan or read the entire project when the required context is already documented in `PROJECT_STATE.md`.

Use targeted file searches and inspect relevant source code when additional information is required.

Treat `PROJECT_STATE.md` as a technical guide, but verify relevant implementation details against the actual source code when necessary.

If documentation and source code disagree, investigate the discrepancy and update the documentation accordingly.

### After Completing a Task

Update `PROJECT_STATE.md` before finishing the task.

If the file does not exist, create it.

Document:

- The completed task and milestone.
- Current implementation status.
- Important implementation decisions.
- Created and modified files, including their paths and responsibilities.
- Important PHP functions, classes, hooks, and filters.
- Important JavaScript functions and frontend events.
- AJAX endpoints and their responsibilities.
- Data flow between frontend components and WooCommerce.
- Component dependencies and integration points.
- Required WordPress and WooCommerce settings.
- Build and testing commands.
- Tests performed and their actual results.
- Known issues and limitations.
- Pending tasks and recommended next steps.

Maintain an accurate and concise description of the current implementation.

Update outdated information rather than endlessly appending duplicate entries.

Do not include complete source files, unnecessary implementation details, credentials, or sensitive information.

The documentation must provide enough technical context for another AI agent or developer to continue working without having to analyze the entire project again.

## 7. Task Execution Workflow

For every assigned task:

1. Read the project instructions and current project state.
2. Identify the relevant implementation files.
3. Inspect existing functionality.
4. Implement only the requested task.
5. Test the implementation.
6. Fix identified issues within the task's scope.
7. Update `PROJECT_STATE.md`.
8. Provide a concise final implementation report.

The final report must include:

- What was implemented.
- Which files were created or modified.
- Important technical decisions.
- Tests performed and their results.
- Known issues or required manual configuration.
- The next recommended task.

Complete one assigned milestone at a time. Do not automatically proceed to the next milestone unless explicitly instructed.

## 8. Primary Development Objective

Build a professional, maintainable, responsive WooCommerce store while relying on native WordPress and WooCommerce business logic.

Minimize unnecessary code, dependencies, repeated project analysis, and AI context consumption.

Prioritize correctness, security, compatibility, performance, and a consistent customer experience.