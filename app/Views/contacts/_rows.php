<?php foreach ($contacts as $contact): ?>
<tr>
    <td><?= esc($contact['name']) ?></td>
    <td><?= esc($contact['phone']) ?></td>
    <td><?= esc($contact['email']) ?></td>
    <td>
        <button class="btn btn-danger btn-sm" 
                hx-delete="/contacts/delete/<?= $contact['id'] ?>" 
                hx-confirm="Delete this contact?" 
                hx-target="closest tr" 
                hx-swap="outerHTML swap:1s">
            Delete
        </button>
    </td>
</tr>
<?php endforeach; ?>