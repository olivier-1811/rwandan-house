<?php
/**
 * Rwanda Homes - Manage Properties
 */

$pageTitle = "Manage Properties";
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Get properties with pagination
$result = paginate(
    "SELECT p.*, u.full_name FROM properties p JOIN users u ON p.owner_id = u.id ORDER BY p.created_at DESC",
    [], "", $page, 20
);

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $propertyId = (int)($_POST['property_id'] ?? 0);

    if ($action === 'toggle_featured') {
        $property = $db->getRow("SELECT featured FROM properties WHERE id = ?", [$propertyId], "i");
        if ($property) {
            $newStatus = $property['featured'] ? 0 : 1;
            $db->update('properties', ['featured' => $newStatus], 'id = ?', [$propertyId], 'i');
            logAdminAction($_SESSION['user_id'], 'toggle_featured', 'property', $propertyId, "Toggled featured status");
        }
    } elseif ($action === 'toggle_available') {
        $property = $db->getRow("SELECT is_available FROM properties WHERE id = ?", [$propertyId], "i");
        if ($property) {
            $newStatus = $property['is_available'] ? 0 : 1;
            $db->update('properties', ['is_available' => $newStatus], 'id = ?', [$propertyId], 'i');
            logAdminAction($_SESSION['user_id'], 'toggle_available', 'property', $propertyId, "Toggled availability");
        }
    }
    redirect('manage-properties.php?page=' . $page);
}

require_once '../includes/header.php';
?>

<div class="container-fluid py-5">
    <h2 class="mb-4">Manage Properties</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Owner</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th>Featured</th>
                            <th>Available</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result['data'] as $property): ?>
                        <tr>
                            <td><?php echo $property['id']; ?></td>
                            <td><?php echo escape(substr($property['title'], 0, 40)); ?></td>
                            <td><?php echo escape($property['full_name']); ?></td>
                            <td><?php echo escape($property['property_type']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $property['status'] === 'For Rent' ? 'info' : 'success'; ?>">
                                    <?php echo escape($property['status']); ?>
                                </span>
                            </td>
                            <td><?php echo formatPrice($property['price']); ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="toggle_featured">
                                    <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                                    <button type="submit" class="btn btn-sm <?php echo $property['featured'] ? 'btn-warning' : 'btn-outline-warning'; ?>">
                                        <i class="fas fa-star"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="toggle_available">
                                    <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                                    <button type="submit" class="btn btn-sm <?php echo $property['is_available'] ? 'btn-success' : 'btn-outline-danger'; ?>">
                                        <?php echo $property['is_available'] ? 'Active' : 'Inactive'; ?>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="../property-detail.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="delete-property.php?id=<?php echo $property['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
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
            <?php if ($result['page'] > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="manage-properties.php?page=1">First</a>
                </li>
            <?php endif; ?>

            <?php for ($i = max(1, $result['page'] - 2); $i <= min($result['totalPages'], $result['page'] + 2); $i++): ?>
                <li class="page-item <?php echo $i === $result['page'] ? 'active' : ''; ?>">
                    <a class="page-link" href="manage-properties.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($result['page'] < $result['totalPages']): ?>
                <li class="page-item">
                    <a class="page-link" href="manage-properties.php?page=<?php echo $result['totalPages']; ?>">Last</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
