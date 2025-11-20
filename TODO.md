# Project: Flash Contacts (CI4 + HTMX + Bootstrap)

## Phase 1: Environment & Setup
- [x] **Install CodeIgniter 4**
    - Run: `composer create-project codeigniter4/appstarter flash-contacts`
    - Run: `chmod -R 777 writable/` (Important for Linux permissions)
- [x] **Configure Environment**
    - Rename `env` to `.env`.
    - Set `CI_ENVIRONMENT = development`.
    - Set `app.baseURL = 'http://localhost:8080/'`.
- [x] **Database Setup**
    - Create a MySQL/MariaDB database (e.g., `flash_contacts`).
    - Update `.env` with database credentials (`database.default.hostname`, etc.).
- [x] **Install Assets (CDN)**
    - Open `app/Views/layout.php` (create this master layout).
    - Add Bootstrap 5 CSS & JS via CDN.
    - Add HTMX script via CDN.

## Phase 2: Database & Models
- [x] **Create Migration**
    - Run: `php spark make:migration CreateContactsTable`.
    - Define columns: `id`, `name`, `phone`, `email`, `created_at`.
    - Run: `php spark migrate`.
- [x] **Create Model**
    - Run: `php spark make:model ContactModel`.
    - Set `$allowedFields = ['name', 'phone', 'email'];`.
    - Enable timestamps: `$useTimestamps = true;`.

## Phase 3: Core UI (Read & Create)
- [x] **Main Controller**
    - Create `Contacts` Controller.
    - Create `index()` method to fetch data and load the view.
- [x] **Main View Structure (`views/contacts/index.php`)**
    - Use Bootstrap Container.
    - Add a "Search" input (`form-control`).
    - Add an "Export" button and "Import" form.
    - Add a Table (`table table-hover`).
    - **Crucial:** Isolate table rows into a partial view: `views/contacts/_rows.php`.
- [x] **Create Contact Feature**
    - Add a "Add New" button triggering a Bootstrap Modal.
    - Inside the modal: `<form hx-post="/contacts/create" hx-target="#contact-list" hx-swap="prepend">`.
    - Controller: `create()` method validates and returns *only* the new row HTML.

## Phase 4: The "Flash" Features (HTMX Interaction)
- [x] **Active Search**
    - Add `hx-post="/contacts/search"`, `hx-trigger="keyup changed delay:500ms"` to the search input.
    - Target the table body: `hx-target="#contact-list"`.
    - Controller: Filter data using `LIKE` query and return `view('contacts/_rows')`.
- [x] **Inline Delete**
    - Add Delete button to row: `btn btn-danger btn-sm`.
    - Add `hx-delete="/contacts/delete/{id}"`.
    - Add `hx-confirm="Delete this contact?"`.
    - Add `hx-target="closest tr"` and `hx-swap="outerHTML swap:1s"`.
    - Controller: Delete ID and return empty string.

## Phase 5: Data Management (Import/Export)
- [x] **Export to CSV**
    - Create `export()` method in Controller.
    - Use `fputcsv` to write data to memory.
    - Return `response()->download(...)`.
- [x] **Import from CSV**
    - Add File Input to UI (`form-control`).
    - Add Upload Button with `hx-post="/contacts/import"`, `hx-encoding="multipart/form-data"`.
    - Controller: Read file, loop through rows, insert into DB.
    - Return updated table rows to refresh list automatically.

## Phase 6: Polish & Logic (Optional)
- [x] **Flash Messages**
    - Add a `div` for success/error messages.
    - Use HTMX `hx-swap-oob="true"` to update the message area when adding/deleting contacts.
- [x] **Validation**
    - Handle duplicate phone numbers in the Controller.
    - Return error HTML if validation fails.

## Phase 7: Advanced Contact Management
- [ ] **Edit Contact Feature**
    - Add edit button to each row with modal for editing
    - Implement `update()` method in controller
    - Add validation for edited data
- [ ] **Contact Details View**
    - Click on contact row to view full details
    - Show additional fields like address, birthday, notes
    - Add profile picture upload capability
- [ ] **Contact Groups/Categories**
    - Add categories (Family, Work, Friends, etc.)
    - Filter contacts by category
    - Color-coded tags for visual organization
