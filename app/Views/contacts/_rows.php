<?php foreach ($contacts as $contact): ?>
<tr>
    <td>
        <div class="d-flex align-items-center">
            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                <?= strtoupper(substr(esc($contact['name']), 0, 1)) ?>
            </div>
            <div>
                <div class="fw-semibold"><?= esc($contact['name']) ?></div>
                <small class="text-muted">Contact</small>
            </div>
        </div>
    </td>
    <td>
        <div class="d-flex align-items-center">
            <i class="bi bi-telephone-fill text-success me-2"></i>
            <span><?= esc($contact['phone']) ?></span>
        </div>
    </td>
    <td>
        <div class="d-flex align-items-center">
            <i class="bi bi-envelope-fill text-info me-2"></i>
            <span><?= esc($contact['email']) ?></span>
        </div>
    </td>
    <td class="text-center">
        <button class="btn btn-sm btn-outline-primary me-1"
                hx-get="/contacts/edit/<?= $contact['id'] ?>"
                hx-target="#edit-contact-modal-body"
                hx-swap="innerHTML"
                data-bs-toggle="modal"
                data-bs-target="#editContactModal"
                title="Edit Contact">
            <i class="bi bi-pencil"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger me-1"
                hx-post="/contacts/delete/<?= $contact['id'] ?>"
                hx-confirm="Are you sure you want to delete <?= esc($contact['name']) ?>?"
                hx-target="closest tr"
                hx-swap="outerHTML swap:0.3s"
                title="Delete Contact">
            <i class="bi bi-trash"></i>
        </button>
    </td>
</tr>
<?php endforeach; ?>