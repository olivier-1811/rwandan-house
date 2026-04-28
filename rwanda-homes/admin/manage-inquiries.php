<?php
/**
 * Rwanda Homes - Manage Inquiries
 */

$pageTitle = "Manage Inquiries";
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Mark as read if requested
if (isset($_GET['mark_read'])) {
    $contactId = (int)$_GET['mark_read'];
    $db->update('contacts', ['is_read' => 1], 'id = ?', [$contactId], 'i');
}

// Get inquiries with pagination
$result = paginate(
    "SELECT c.*, p.title as property_title FROM contacts c LEFT JOIN properties p ON c.property_id = p.id ORDER BY c.created_at DESC",
    [], "", $page, 20
);

require_once '../includes/header.php';
?>

<div class="container-fluid py-5">
    <h2 class="mb-4">Inquiries & Messages</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>From</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Property</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result['data'] as $contact): ?>
                        <tr class="<?php echo !$contact['is_read'] ? 'table-light fw-bold' : ''; ?>">
                            <td><?php echo escape($contact['visitor_name']); ?></td>
                            <td><?php echo escape($contact['visitor_email']); ?></td>
                            <td><?php echo escape($contact['visitor_phone']); ?></td>
                            <td><?php echo escape($contact['property_title'] ?? 'N/A'); ?></td>
                            <td><?php echo escape(substr($contact['message'], 0, 50)) . '...'; ?></td>
                            <td><?php echo formatDate($contact['created_at']); ?></td>
                            <td>
                                <span class="badge <?php echo $contact['is_read'] ? 'bg-success' : 'bg-warning'; ?>">
                                    <?php echo $contact['is_read'] ? 'Read' : 'Unread'; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $contact['id']; ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="manage-inquiries.php?mark_read=<?php echo $contact['id']; ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-check"></i>
                                </a>
                                <a href="delete-inquiry.php?id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- View Modal -->
                        <div class="modal fade" id="viewModal<?php echo $contact['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Message Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>From:</strong> <?php echo escape($contact['visitor_name']); ?></p>
                                        <p><strong>Email:</strong> <?php echo escape($contact['visitor_email']); ?></p>
                                        <p><strong>Phone:</strong> <?php echo escape($contact['visitor_phone']); ?></p>
                                        <p><strong>Property:</strong> <?php echo escape($contact['property_title'] ?? 'N/A'); ?></p>
                                        <hr>
                                        <p><strong>Message:</strong></p>
                                        <p><?php echo nl2br(escape($contact['message'])); ?></p>
                                        <hr>
                                        <p class="text-muted"><small>Sent: <?php echo $contact['created_at']; ?></small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($result['totalPages'] > 1): ?>
    <nav aria-label="Page navigation" class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = max(1, $result['page'] - 2); $i <= min($result['totalPages'], $result['page'] + 2); $i++): ?>
                <li class="page-item <?php echo $i === $result['page'] ? 'active' : ''; ?>">
                    <a class="page-link" href="manage-inquiries.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
