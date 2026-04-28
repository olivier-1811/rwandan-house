<?php
/**
 * Rwanda Homes - Admin Dashboard
 */

$pageTitle = "Admin Dashboard";
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$stats = getPropertyStats();
$typeStats = getPropertyStatsByType();

// Get recent activities
$recentActivities = $db->getRows(
    "SELECT al.*, u.username FROM admin_logs al 
     JOIN users u ON al.admin_id = u.id 
     ORDER BY al.created_at DESC LIMIT 10",
    [], ""
);

require_once '../includes/header.php';
?>

<div class="container-fluid py-5">
    <h2 class="mb-5">Admin Dashboard</h2>

    <!-- Statistics Row -->
    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-white-50">Total Properties</h6>
                    <h2><?php echo $stats['total']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-white-50">For Sale</h6>
                    <h2><?php echo $stats['for_sale']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-white-50">For Rent</h6>
                    <h2><?php echo $stats['for_rent']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-white-50">Total Users</h6>
                    <h2><?php echo $stats['total_users']; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-white-50">Property Owners</h6>
                    <h2><?php echo $stats['owners']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-secondary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title text-white-50">Featured</h6>
                    <h2><?php echo $stats['featured']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total Inquiries</h6>
                    <h2><?php echo $stats['total_contacts']; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Properties by Type</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td>Houses</td>
                            <td><strong><?php echo $typeStats['House']; ?></strong></td>
                        </tr>
                        <tr>
                            <td>Apartments</td>
                            <td><strong><?php echo $typeStats['Apartment']; ?></strong></td>
                        </tr>
                        <tr>
                            <td>Land</td>
                            <td><strong><?php echo $typeStats['Land']; ?></strong></td>
                        </tr>
                        <tr>
                            <td>Office</td>
                            <td><strong><?php echo $typeStats['Office']; ?></strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="manage-properties.php" class="btn btn-primary btn-sm w-100 mb-2">
                        <i class="fas fa-home"></i> Manage Properties
                    </a>
                    <a href="manage-users.php" class="btn btn-info btn-sm w-100 mb-2">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                    <a href="manage-inquiries.php" class="btn btn-success btn-sm w-100 mb-2">
                        <i class="fas fa-envelope"></i> Inquiries
                    </a>
                    <a href="activity-logs.php" class="btn btn-warning btn-sm w-100">
                        <i class="fas fa-history"></i> Activity Logs
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Recent Activities</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Action</th>
                            <th>Target</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentActivities as $activity): ?>
                        <tr>
                            <td><?php echo escape($activity['username']); ?></td>
                            <td><?php echo escape($activity['action']); ?></td>
                            <td><?php echo escape($activity['target_type']); ?> #<?php echo $activity['target_id']; ?></td>
                            <td><?php echo formatDate($activity['created_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
