<div class="row">
    <div class="col-md-12 mb-3">
        <label class="form-label fw-bold">
            <i class="bi bi-person me-2"></i>Full Name
        </label>
        <input type="hidden" name="id" value="<?= $contact['id'] ?>">
        <input type="text" name="name" class="form-control form-control-lg" value="<?= esc($contact['name']) ?>" placeholder="Enter full name" required>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">
            <i class="bi bi-telephone me-2"></i>Phone Number
        </label>
        <input type="tel" name="phone" class="form-control form-control-lg" value="<?= esc($contact['phone']) ?>" placeholder="+1 (555) 123-4567" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">
            <i class="bi bi-envelope me-2"></i>Email Address
        </label>
        <input type="email" name="email" class="form-control form-control-lg" value="<?= esc($contact['email']) ?>" placeholder="email@example.com" required>
    </div>
</div>