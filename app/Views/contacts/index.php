<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Contacts</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addContactModal">
            Add New
        </button>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Search contacts..."
                   hx-post="/contacts/search" hx-trigger="keyup changed delay:500ms"
                   hx-target="#contact-list">
        </div>
        <div class="col-md-6 text-end">
            <a href="/contacts/export" class="btn btn-success me-2">Export</a>
            <form class="d-inline" hx-post="/contacts/import" hx-encoding="multipart/form-data" hx-target="#contact-list">
                <input type="file" name="csv_file" class="form-control d-inline-block w-auto me-2" accept=".csv">
                <button type="submit" class="btn btn-info">Import</button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="contact-list">
                <?= view('contacts/_rows', ['contacts' => $contacts]) ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Contact Modal -->
<div class="modal fade" id="addContactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Contact</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form hx-post="/contacts/create" hx-target="#contact-list" hx-swap="innerHTML"
                  hx-on::after-request="this.reset(); bootstrap.Modal.getInstance(document.querySelector('#addContactModal')).hide();">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Contact</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>