<?php
/**
 * Rwanda Homes - Owner Dashboard
 */

$pageTitle = "My Listings";
require_once '../includes/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

// Check if user is owner or admin
if (!isOwner() && !isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$userId = $_SESSION['user_id'];
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Get user properties
$result = getUserProperties($userId, $page, 10);

require_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>My Properties</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="add-property.php" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Add New Property
            </a>
        </div>
    </div>

    <?php if (empty($result['data'])): ?>
        <div class="alert alert-info text-center py-5">
            <h5>No Properties Yet</h5>
            <p>You haven't added any properties yet. <a href="add-property.php">Click here to add your first property</a></p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Location</th>
                        <th>Views</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result['data'] as $property): ?>
                    <tr>
                        <td>
                            <strong><?php echo escape(substr($property['title'], 0, 30)); ?></strong>
                        </td>
                        <td><?php echo escape($property['property_type']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $property['status'] === 'For Rent' ? 'info' : 'success'; ?>">
                                <?php echo escape($property['status']); ?>
                            </span>
                        </td>
                        <td><?php echo formatPrice($property['price']); ?></td>
                        <td><?php echo escape($property['district']); ?></td>
                        <td><?php echo $property['views']; ?></td>
                        <td><?php echo formatDate($property['created_at']); ?></td>
                        <td>
                            <a href="edit-property.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="view-property.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-primary" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-danger delete-property" data-id="<?php echo $property['id']; ?>" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($result['totalPages'] > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($result['page'] > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="dashboard.php?page=1">First</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="dashboard.php?page=<?php echo $result['page'] - 1; ?>">Previous</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = max(1, $result['page'] - 2); $i <= min($result['totalPages'], $result['page'] + 2); $i++): ?>
                    <li class="page-item <?php echo $i === $result['page'] ? 'active' : ''; ?>">
                        <a class="page-link" href="dashboard.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($result['page'] < $result['totalPages']): ?>
                    <li class="page-item">
                        <a class="page-link" href="dashboard.php?page=<?php echo $result['page'] + 1; ?>">Next</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="dashboard.php?page=<?php echo $result['totalPages']; ?>">Last</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this property? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" class="btn btn-danger" id="confirmDelete">Delete Property</a>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.delete-property').forEach(btn => {
    btn.addEventListener('click', function() {
        const propertyId = this.getAttribute('data-id');
        document.getElementById('confirmDelete').href = 'delete-property.php?id=' + propertyId;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
