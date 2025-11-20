<?php foreach ($contacts as $contact): ?>
<tr>
    <td><?= esc($contact['name']) ?></td>
    <td><?= esc($contact['phone']) ?></td>
    <td><?= esc($contact['email']) ?></td>
    <td>
        <button class="btn btn-danger btn-sm"
                hx-post="/contacts/delete/<?= $contact['id'] ?>"
                hx-confirm="Delete this contact?"
                hx-target="closest tr"
                hx-swap="outerHTML swap:0.3s">
            Delete
        </button>
    </td>
</tr>
<?php endforeach; ?>