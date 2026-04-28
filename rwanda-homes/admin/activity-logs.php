<?php
/**
 * Rwanda Homes - Activity Logs (Admin)
 */

$pageTitle = "Activity Logs";
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Get activity logs
$result = paginate(
    "SELECT al.*, u.username FROM admin_logs al 
     JOIN users u ON al.admin_id = u.id 
     ORDER BY al.created_at DESC",
    [], "", $page, 50
);

require_once '../includes/header.php';
?>

<div class="container-fluid py-5">
    <h2 class="mb-4">Activity Logs</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>User</th>
                            <th>Action</th>
                            <th>Target</th>
                            <th>Target ID</th>
                            <th>Details</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result['data'] as $log): ?>
                        <tr>
                            <td><?php echo escape($log['username']); ?></td>
                            <td><span class="badge bg-secondary"><?php echo escape($log['action']); ?></span></td>
                            <td><?php echo escape($log['target_type']); ?></td>
                            <td><?php echo $log['target_id']; ?></td>
                            <td>
                                <?php if ($log['details']): ?>
                                    <button class="btn btn-xs btn-info" data-bs-toggle="tooltip" title="<?php echo escape($log['details']); ?>">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $log['created_at']; ?></td>
                        </tr>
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
                    <a class="page-link" href="activity-logs.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
