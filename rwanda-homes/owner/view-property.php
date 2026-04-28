<?php
/**
 * Rwanda Homes - Property Detail View (Owner)
 */

$pageTitle = "View Property";
require_once '../includes/config.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$db = Database::getInstance();
$propertyId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get property
$property = $db->getRow("SELECT p.*, u.full_name, u.phone FROM properties p JOIN users u ON p.owner_id = u.id WHERE p.id = ?", [$propertyId], "i");

if (!$property || !canEditProperty($propertyId)) {
    redirect('dashboard.php');
}

// Get images
$images = $db->getRows("SELECT * FROM property_images WHERE property_id = ? ORDER BY is_featured DESC", [$propertyId], "i");

require_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <?php if (!empty($images)): ?>
            <div id="propertyCarousel" class="carousel slide mb-4 rounded-3 overflow-hidden" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($images as $index => $image): ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <img src="<?php echo UPLOAD_URL . escape($image['image_path']); ?>" class="d-block w-100" alt="Property">
                    </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
            <?php else: ?>
            <img src="https://via.placeholder.com/600x400" class="img-fluid rounded-3 mb-4" alt="No Image">
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h2><?php echo escape($property['title']); ?></h2>
                    <p class="text-primary h4 mb-4"><?php echo formatPrice($property['price']); ?></p>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Type:</strong> <?php echo escape($property['property_type']); ?></p>
                            <p><strong>Status:</strong> <?php echo escape($property['status']); ?></p>
                            <p><strong>Bedrooms:</strong> <?php echo $property['bedrooms']; ?></p>
                            <p><strong>Bathrooms:</strong> <?php echo $property['bathrooms']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>District:</strong> <?php echo escape($property['district']); ?></p>
                            <p><strong>Sector:</strong> <?php echo escape($property['sector']); ?></p>
                            <p><strong>Views:</strong> <?php echo $property['views']; ?></p>
                            <p><strong>Created:</strong> <?php echo formatDate($property['created_at']); ?></p>
                        </div>
                    </div>

                    <hr>

                    <h5>Description</h5>
                    <p><?php echo nl2br(escape($property['description'])); ?></p>

                    <hr>

                    <h5>Address</h5>
                    <p><?php echo escape($property['full_address']); ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <a href="edit-property.php?id=<?php echo $property['id']; ?>" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-edit"></i> Edit Property
                    </a>
                    <a href="../property-detail.php?id=<?php echo $property['id']; ?>" class="btn btn-info w-100 mb-2" target="_blank">
                        <i class="fas fa-external-link-alt"></i> View Public
                    </a>
                    <button class="btn btn-danger w-100" onclick="if(confirm('Delete this property?')) window.location='delete-property.php?id=<?php echo $property['id']; ?>'">
                        <i class="fas fa-trash"></i> Delete Property
                    </button>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Statistics</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Total Views:</strong> <span class="badge bg-primary"><?php echo $property['views']; ?></span>
                    </p>
                    <p class="mb-2">
                        <strong>Images:</strong> <span class="badge bg-info"><?php echo count($images); ?></span>
                    </p>
                    <p>
                        <strong>Available:</strong> <span class="badge bg-<?php echo $property['is_available'] ? 'success' : 'danger'; ?>"><?php echo $property['is_available'] ? 'Yes' : 'No'; ?></span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
