<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="main-container p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>Contacts
            </h1>
            <p class="text-muted mb-0">Manage your contact list with ease</p>
        </div>
        <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addContactModal">
            <i class="bi bi-person-plus-fill me-2"></i>Add New Contact
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="input-group input-group-lg">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Search contacts by name, phone, or email..."
                       hx-post="/contacts/search" hx-trigger="keyup changed delay:500ms"
                       hx-target="#contact-list">
            </div>
        </div>
        <div class="col-md-6 text-end">
            <a href="/contacts/export" class="btn btn-success btn-lg me-2">
                <i class="bi bi-download me-2"></i>Export CSV
            </a>
            <label class="btn btn-info btn-lg mb-0" style="cursor: pointer;">
                <i class="bi bi-upload me-2"></i>Import CSV
                <input type="file" name="csv_file" accept=".csv" style="display: none;"
                       hx-post="/contacts/import" hx-encoding="multipart/form-data" hx-target="#contact-list"
                       hx-trigger="change">
            </label>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">
                                <i class="bi bi-person me-2"></i>Name
                            </th>
                            <th class="border-0">
                                <i class="bi bi-telephone me-2"></i>Phone
                            </th>
                            <th class="border-0">
                                <i class="bi bi-envelope me-2"></i>Email
                            </th>
                            <th class="border-0 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="contact-list">
                        <?= view('contacts/_rows', ['contacts' => $contacts]) ?>
                    </tbody>
                </table>
                <div id="no-contacts-message" class="text-center py-5" style="display: none;">
                    <i class="bi bi-people display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No contacts found</h4>
                    <p class="text-muted">Start by adding your first contact!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Contact Modal -->
<div class="modal fade" id="addContactModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus-fill me-2"></i>Add New Contact
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form hx-post="/contacts/create" hx-target="#contact-list" hx-swap="innerHTML"
                  hx-on::after-request="this.reset(); bootstrap.Modal.getInstance(document.querySelector('#addContactModal')).hide(); htmx.trigger(document.body, 'refreshContacts');">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-person me-2"></i>Full Name
                            </label>
                            <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter full name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-telephone me-2"></i>Phone Number
                            </label>
                            <input type="tel" name="phone" class="form-control form-control-lg" placeholder="+1 (555) 123-4567" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-envelope me-2"></i>Email Address
                            </label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="email@example.com" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Add Contact
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Contact Modal -->
<div class="modal fade" id="editContactModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square me-2"></i>Edit Contact
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form hx-post="/contacts/update" hx-target="#contact-list" hx-swap="innerHTML"
                  hx-encoding="multipart/form-data"
                  hx-on::after-request="bootstrap.Modal.getInstance(document.querySelector('#editContactModal')).hide(); htmx.trigger(document.body, 'refreshContacts');">
                <div id="edit-contact-modal-body" class="modal-body">
                    <!-- Form content will be loaded here via HTMX -->
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Update Contact
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>