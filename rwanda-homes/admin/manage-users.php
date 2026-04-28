<?php
/**
 * Rwanda Homes - Manage Users
 */

$pageTitle = "Manage Users";
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Get users with pagination
$result = paginate(
    "SELECT * FROM users ORDER BY created_at DESC",
    [], "", $page, 20
);

// Handle user status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $userId = (int)($_POST['user_id'] ?? 0);

    if ($action === 'toggle_active') {
        $user = $db->getRow("SELECT is_active FROM users WHERE id = ?", [$userId], "i");
        if ($user && $user['id'] != $_SESSION['user_id']) { // Don't allow self-deactivation
            $newStatus = $user['is_active'] ? 0 : 1;
            $db->update('users', ['is_active' => $newStatus], 'id = ?', [$userId], 'i');
            logAdminAction($_SESSION['user_id'], 'toggle_user_status', 'user', $userId, "Toggled user active status");
        }
    }
    redirect('manage-users.php?page=' . $page);
}

require_once '../includes/header.php';
?>

<div class="container-fluid py-5">
    <h2 class="mb-4">Manage Users</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Full Name</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result['data'] as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo escape($user['username']); ?></td>
                            <td><?php echo escape($user['email']); ?></td>
                            <td><?php echo escape($user['full_name']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'owner' ? 'warning' : 'secondary'); ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="toggle_active">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn btn-sm <?php echo $user['is_active'] ? 'btn-success' : 'btn-outline-danger'; ?>" 
                                        <?php echo $user['id'] == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                        <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </button>
                                </form>
                            </td>
                            <td><?php echo formatDate($user['created_at']); ?></td>
                            <td>
                                <a href="view-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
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
                    <a class="page-link" href="manage-users.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
