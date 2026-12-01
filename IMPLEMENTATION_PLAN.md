# Fishing Club Inquiries — Implementation Plan

## 1. Objective

Implement a custom WordPress plugin that connects the existing personalized fishing club T-shirt inquiry form to the WordPress administration panel.

The public landing page and inquiry form already exist. Do not rebuild or redesign them.

The plugin must allow administrators to receive, review, manage, and respond to club inquiries and securely download uploaded club logos.

The initial product offering includes T-shirts only.

## 2. Project paths

WordPress root:

`/mnt/c/Users/Jovan/Local Sites/fishing-store/app/public/`

Themes directory:

`/mnt/c/Users/Jovan/Local Sites/fishing-store/app/public/wp-content/themes/`

Active theme directory:

`/mnt/c/Users/Jovan/Local Sites/fishing-store/app/public/wp-content/themes/fishing-store/`

Plugins directory:

`/mnt/c/Users/Jovan/Local Sites/fishing-store/app/public/wp-content/plugins/`

New custom plugin:

`/mnt/c/Users/Jovan/Local Sites/fishing-store/app/public/wp-content/plugins/fishing-club-inquiries/`

Private file storage:

`/mnt/c/Users/Jovan/Local Sites/fishing-store/app/private/club-inquiries/`

These are development paths. Do not hardcode WSL-specific paths in production PHP code.

## 3. General implementation rules

- Read the existing AGENTS.md and PROJECT_STATE.md files before implementation.
- Inspect the existing club landing page, inquiry form, JavaScript, and form-processing logic.
- Inspect `inc/club-inquiries.php` if it exists.
- Reuse working functionality instead of duplicating it.
- Keep the existing page layout, Tailwind CSS, fonts, colors, and responsive behavior unchanged.
- Keep all customer-facing text in Serbian Latin.
- Use native WordPress APIs, hooks, capabilities, and database functions.
- Keep business logic inside the custom plugin.
- Do not modify WordPress core or WooCommerce plugin files.
- Do not introduce a separate database, frontend framework, or administration application.
- Do not create WooCommerce orders automatically when inquiries are submitted.
- Implement one milestone at a time.
- Do not automatically proceed to the next milestone.
- Update PROJECT_STATE.md after completing each milestone.
- Report actual test results and unresolved issues.

---

## M1 — Plugin foundation and data model

### Objective

Create an independently activatable WordPress plugin and register a private data model for club inquiries.

### Tasks

1. Inspect the existing theme and inquiry implementation.
2. Identify current form fields, submission mechanisms, validation, and storage behavior.
3. Create the `fishing-club-inquiries` plugin directory.
4. Create the main plugin file with standard WordPress plugin headers.
5. Register a private Custom Post Type named `club_inquiry`.
6. Add the Serbian administration menu label `Upiti klubova`.
7. Enable the native WordPress administration interface.
8. Disable public queries, public archives, public rewrites, navigation menu inclusion, and REST exposure.
9. Configure dedicated capabilities and assign them to administrators.
10. Define a consistent metadata schema.
11. Preserve existing inquiry data if the theme already stores submissions.
12. Do not register duplicate post types or conflicting hooks.

### Data model

Use WordPress posts and post metadata.

Post properties:

- Post ID: unique inquiry identifier.
- Post type: `club_inquiry`.
- Post title: club name.
- Post status: `private`.
- Post date: submission date and time.

Proposed metadata:

- `_fci_contact_name`
- `_fci_email`
- `_fci_phone`
- `_fci_quantity`
- `_fci_design_model`
- `_fci_message`
- `_fci_status`
- `_fci_admin_note`
- `_fci_logo`
- `_fci_notification_status`

Adapt this schema to the existing form fields. Do not introduce unnecessary frontend fields.

### Acceptance criteria

- The plugin appears in WP Admin → Plugins.
- The plugin can be activated without PHP errors.
- An `Upiti klubova` menu appears for administrators.
- The native inquiry list is accessible.
- Unauthorized users cannot access inquiry data.
- Inquiries are not publicly accessible.
- Plugin deactivation does not delete existing data.

---

## M2 — Connect the existing inquiry form

### Objective

Connect the existing frontend inquiry form to the plugin and persist submitted inquiry data.

### Tasks

1. Preserve the current public page and form markup wherever possible.
2. Reuse the existing AJAX or POST submission mechanism if suitable.
3. Register authenticated and unauthenticated submission handlers as required.
4. Add WordPress nonce verification.
5. Implement server-side validation and sanitization.
6. Validate required fields, email addresses, phone numbers when provided, quantities, text lengths, and allowed design identifiers.
7. Add basic anti-spam protection and submission rate limiting.
8. Implement duplicate submission protection.
9. Create inquiry records using `wp_insert_post()`.
10. Store metadata using native WordPress functions.
11. Set the initial inquiry status to `new`.
12. Remove obsolete theme-side handlers only after the replacement works.
13. Return clear Serbian success and validation messages.
14. Preserve existing form values when submission fails.
15. Prevent duplicate submissions while a request is pending.
16. Handle inactive plugin and server errors gracefully.

### Important constraint

File upload functionality is implemented in M3. During M2 development testing, do not silently discard selected files or falsely report that they were saved.

Do not release the complete inquiry workflow publicly before M3 is finished if the form offers file uploads.

### Success message

"Hvala na upitu! Kontaktiraćemo vas u najkraćem mogućem roku radi dogovora o detaljima."

### Acceptance criteria

- An anonymous visitor can submit a valid inquiry.
- The inquiry appears in WP Admin → Upiti klubova.
- Submitted text fields are correctly saved.
- Invalid requests are rejected.
- Duplicate requests do not create duplicate inquiries.
- The existing page appearance remains unchanged.
- The existing WooCommerce functionality is unaffected.

---

## M3 — Secure club logo upload and private storage

### Objective

Support optional club logo uploads and associate each uploaded file with its inquiry.

### Storage requirements

Store uploaded files outside the public WordPress document root.

Development storage directory:

`app/private/club-inquiries/`

Example structure:

- `club-inquiries/1043/a81f92b7.png`
- `club-inquiries/1044/c42da163.jpg`

Use an environment-specific absolute storage directory configured through `wp-config.php` or an equivalent documented configuration mechanism.

Never fall back silently to public WordPress uploads.

### Upload requirements

- Upload is optional.
- Accept one file per inquiry.
- Accept PNG and JPEG only.
- Maximum file size: 5 MB, subject to PHP server upload limits.
- Enforce a reasonable image dimension and pixel-count limit.
- Validate upload error codes, actual file size, extension, MIME type, and image content on the server.
- Reject invalid, malformed, unsupported, and oversized files.
- Generate random storage filenames.
- Never trust client-provided filenames or paths.
- Preserve the original image without resizing or compression.
- Store the original filename separately as metadata.
- Prevent path traversal, executable uploads, and direct public file access.
- Apply appropriate filesystem permissions.
- Do not create public Media Library attachments.

### File metadata

Associate the uploaded file with the inquiry ID.

Store:

- Original filename.
- Generated storage filename.
- Relative storage path.
- Validated MIME type.
- File size.
- Upload timestamp.

Do not expose the absolute filesystem path to users.

### Private download handler

Implement an authenticated WordPress administration download action.

The handler must:

1. Validate the request nonce.
2. Check the administrator's capability for the specific inquiry.
3. Verify that the requested record is a valid club inquiry.
4. Resolve the associated file using trusted metadata.
5. Ensure the resolved path remains inside the private storage directory.
6. Return the original file as a download.
7. Use safe response headers and prevent shared caching.
8. Reject unauthorized or invalid requests.

### Error handling and cleanup

- Do not return a successful submission response if the requested logo upload failed.
- Roll back incomplete submissions and remove orphaned files when necessary.
- Preserve files when inquiries are moved to the trash.
- Remove associated private files when inquiries are permanently deleted.
- Do not remove stored files during ordinary plugin deactivation.

### Acceptance criteria

- An inquiry can be submitted with or without a logo.
- Valid PNG and JPEG files are saved privately.
- Uploaded files are associated with the correct inquiry.
- Administrators can download original files.
- Unauthorized users cannot download files.
- Files cannot be accessed through direct public URLs.
- Invalid uploads are rejected without leaving orphaned records or files.

---

## M4 — Administration interface and inquiry management

### Objective

Extend the native WordPress administration interface to provide practical inquiry management.

### Inquiry list

Customize the existing Custom Post Type administration table.

Display columns for:

- Inquiry ID.
- Club name.
- Contact person.
- Email or telephone.
- Estimated T-shirt quantity.
- Selected design model.
- Logo attachment indicator.
- Inquiry status.
- Submission date.

Enable filtering by inquiry status.

Support searching by club name and inquiry ID. Contact search can be added using appropriate metadata queries.

Use native WordPress pagination.

### Individual inquiry screen

Display structured sections for:

1. Club information.
2. Contact information.
3. Requested quantity and design.
4. Additional customer requirements.
5. Uploaded logo and download action.
6. Inquiry status.
7. Internal administrator notes.

Customer-submitted information should be read-only by default. Administrators should be able to update inquiry status and internal notes.

### Inquiry statuses

- `new` — Novi upit
- `in_progress` — U dogovoru
- `design_preparation` — Dizajn u pripremi
- `offer_sent` — Ponuda poslata
- `accepted` — Ponuda prihvaćena
- `completed` — Završeno
- `rejected` — Odbijeno

Store business statuses in post metadata rather than using them as WordPress publication statuses.

### Security

- Check capabilities for every administrative action.
- Use nonce verification when saving administrative fields.
- Sanitize values before saving.
- Escape all untrusted values when rendering.
- Prevent unintended updates during autosaves and revisions.
- Prevent public access to internal notes and contact information.

### UI requirements

Use existing WordPress administration styles and components.

Do not create a separate dashboard or introduce Tailwind or React into the administration interface.

### Acceptance criteria

- Administrators can browse all inquiries.
- Inquiry details and uploaded logos are accessible.
- Status filtering works.
- Status and note changes persist after refreshing the page.
- Contact information is rendered safely.
- An administrator can permanently delete inquiries and their associated files.

---

## M5 — Email notifications

### Objective

Notify the store administrator when a new inquiry is successfully received.

### Tasks

1. Use the native WordPress `wp_mail()` function.
2. Use a configurable recipient address, defaulting to the WordPress administration email.
3. Send notifications only after the inquiry and any associated file are successfully persisted.
4. Include the inquiry ID, club name, submission date, and a protected link to the administration screen.
5. Do not attach uploaded club logos to notification emails.
6. Optionally send a simple acknowledgment to the customer's email address.
7. Use the store's configured sender identity.
8. Track mail submission success or failure.
9. Do not delete or roll back a valid inquiry when email delivery fails.
10. Prevent duplicate notifications.
11. Provide an administrator-only retry mechanism for failed notifications.
12. Document the required production SMTP configuration.

### Administrator email subject

"Novi upit za klupske majice — [Club Name]"

### Acceptance criteria

- New inquiries trigger an administrator notification.
- Email links open the corresponding inquiry after authentication.
- Failed email notifications do not cause lost inquiries.
- Notification status is available to the administrator.
- Local email testing and production email configuration are documented separately.

---

## M6 — Integration testing, deployment and documentation

### Progress (2026-11-30)

- Operational documentation is implemented in `wp-content/plugins/fishing-club-inquiries/README.md`: installation, private storage configuration, administration, notification setup, production prerequisites, backup/restore, retention/deletion, and a staging verification checklist.
- `PROJECT_STATE.md` records the implementation and configuration requirements.
- **Runtime acceptance remains pending.** PHP is unavailable in the current environment and the Local WordPress endpoint (`localhost:10010`) refused connections. The functional test matrix below has not been executed; do not treat M6 as fully accepted until it passes on a reachable staging/Local WordPress installation.
- The published WordPress privacy notice could not be inspected because the site is unavailable. Confirm it covers inquiry/contact data, optional club logos, access, retention, deletion, and privacy requests before production.

### Objective

Verify the complete workflow and prepare the plugin for production use.

### Functional tests

Test:

- Valid inquiry without a logo.
- Valid inquiry with a PNG logo.
- Valid inquiry with a JPEG logo.
- Missing required fields.
- Invalid email address.
- Invalid quantity or design identifier.
- Oversized file.
- Unsupported file type.
- File with a misleading extension.
- Excessive image dimensions.
- Repeated submission.
- Expired or invalid nonce.
- Unwritable private storage directory.
- Database or file storage failure.
- Email notification failure.
- Administrator download.
- Unauthorized download.
- Direct public access attempt.
- Path traversal attempt.
- Status updates and filtering.
- Internal note persistence.
- Trash and permanent deletion.
- Plugin deactivation and reactivation.
- Mobile form submission.
- Existing WooCommerce cart and checkout behavior.

### Deployment requirements

- Configure a private, persistent, writable storage directory outside the document root.
- Confirm that the storage directory cannot be accessed publicly.
- Configure PHP upload limits.
- Configure HTTPS.
- Configure SMTP.
- Back up both the WordPress database and private file storage.
- Verify that inquiries and files can be restored together.
- Exclude uploaded files and personal information from version control.
- Define a data retention and deletion procedure for inactive inquiries.
- Review the existing privacy notice to cover submitted contact details and club logos.
- Document any manual production configuration.

### Documentation

Create or update:

- Plugin README.md.
- IMPLEMENTATION_PLAN.md.
- PROJECT_STATE.md.
- Installation instructions.
- Storage configuration instructions.
- Administration workflow.
- Backup and restoration instructions.
- Security and testing documentation.

### Final acceptance criteria

The complete workflow must operate from the existing public inquiry form to the WordPress administration panel.

An administrator must be able to receive an inquiry, review its details, securely download its logo, update its status, add internal notes, and contact the club using its submitted contact information.

No existing storefront or WooCommerce functionality may be broken.
