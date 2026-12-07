# info2180-project2
Dolphin CRM - INFO2180 Group Project

## Shared Interface and Integration
The shared interface, CSS styling, AJAX navigation and form submission functionality have been implemented.

### Project Structure
- `index.php` – Main application layout.
- `assets/` – Shared CSS and JavaScript files.
- `includes/` – Header and sidebar.
- `config/` – Database configuration.
- `auth/` – Login and logout.
- `users/` – User management.
- `contacts/` – Dashboard and new contacts.
- `details/` – Contact details and notes.
- `test-pages/` – Temporary testing files.

### Development Guidelines
- Work on your assigned Git branch.
- Use the shared CSS for consistent styling.
- Use the `nav-link` class for AJAX navigation.
- Use the `ajax-form` class for AJAX form submissions.
- Include a `form-message` container for feedback.
- PHP form handlers should return JSON with `success` and `message`.
- Validate user inputs and use prepared SQL statements.
- Ensure protected pages check authentication and user permissions.
- Do not duplicate the header or sidebar.
- Commit and push your changes regularly.

The temporary test pages will be removed once all members complete their features and the system is fully integrated.