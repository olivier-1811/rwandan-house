<?php
/**
 * Rwanda Homes - View User (Admin)
 */

$pageTitle = "View User";
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$user = $db->getRow("SELECT * FROM users WHERE id = ?", [$userId], "i");

if (!$user) {
    redirect('manage-users.php');
}

// Get user properties if owner
$properties = [];
if ($user['role'] === 'owner') {
    $properties = $db->getRows("SELECT * FROM properties WHERE owner_id = ? LIMIT 10", [$userId], "i");
}

require_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-4">User Details</h2>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Username:</strong> <?php echo escape($user['username']); ?></p>
                            <p><strong>Email:</strong> <?php echo escape($user['email']); ?></p>
                            <p><strong>Full Name:</strong> <?php echo escape($user['full_name']); ?></p>
                            <p><strong>Phone:</strong> <?php echo escape($user['phone'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Role:</strong> <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'owner' ? 'warning' : 'secondary'); ?>"><?php echo ucfirst($user['role']); ?></span></p>
                            <p><strong>Status:</strong> <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'danger'; ?>"><?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?></span></p>
                            <p><strong>Member Since:</strong> <?php echo formatDate($user['created_at']); ?></p>
                            <p><strong>Last Updated:</strong> <?php echo formatDate($user['updated_at']); ?></p>
                        </div>
                    </div>

                    <?php if ($user['address']): ?>
                    <hr>
                    <p><strong>Address:</strong> <?php echo escape($user['address']); ?></p>
                    <?php endif; ?>

                    <?php if ($user['bio']): ?>
                    <p><strong>Bio:</strong> <?php echo escape($user['bio']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($user['role'] === 'owner' && !empty($properties)): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Properties Listed (<?php echo count($properties); ?>)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Price</th>
                                    <th>Views</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($properties as $property): ?>
                                <tr>
                                    <td><?php echo escape(substr($property['title'], 0, 30)); ?></td>
                                    <td><?php echo escape($property['property_type']); ?></td>
                                    <td><span class="badge bg-<?php echo $property['status'] === 'For Rent' ? 'info' : 'success'; ?>"><?php echo $property['status']; ?></span></td>
                                    <td><?php echo formatPrice($property['price']); ?></td>
                                    <td><?php echo $property['views']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
