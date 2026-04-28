<?php
/**
 * Rwanda Homes - Favorites Page
 */

$pageTitle = "My Favorites";
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$db = Database::getInstance();
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Get user's favorite properties
$result = paginate(
    "SELECT p.* FROM properties p 
     JOIN favorites f ON p.id = f.property_id 
     WHERE f.user_id = ? AND p.is_available = 1
     ORDER BY f.added_at DESC",
    [$_SESSION['user_id']], "i", $page, 12
);
?>

<div class="container py-5">
    <h2 class="mb-5">My Favorite Properties</h2>

    <?php if (empty($result['data'])): ?>
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-heart"></i> You haven't added any favorite properties yet.
            <br><a href="properties.php">Browse properties</a> and add your favorites!
        </div>
    <?php else: ?>
        <div class="row mb-5">
            <?php foreach ($result['data'] as $property): ?>
            <div class="col-md-4 mb-4">
                <div class="card property-card h-100 shadow-sm">
                    <div class="property-image position-relative">
                        <img src="<?php 
                            if ($property['featured_image']) {
                                echo UPLOAD_URL . escape($property['featured_image']);
                            } else {
                                echo 'https://via.placeholder.com/300x200';
                            }
                        ?>" class="card-img-top" alt="Property">
                        <span class="badge bg-<?php echo $property['status'] === 'For Rent' ? 'info' : 'success'; ?> position-absolute top-2 start-2">
                            <?php echo escape($property['status']); ?>
                        </span>
                        <button class="btn btn-sm btn-light position-absolute top-2 end-2 remove-favorite" data-property-id="<?php echo $property['id']; ?>">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo escape($property['title']); ?></h5>
                        <p class="text-primary h5 mb-3"><?php echo formatPrice($property['price']); ?></p>
                        <p class="card-text text-muted small mb-3">
                            <i class="fas fa-map-marker-alt"></i> 
                            <?php echo escape($property['district']) . ', ' . escape($property['sector']); ?>
                        </p>
                        <div class="property-features mb-3">
                            <?php if ($property['bedrooms']): ?>
                                <span class="badge bg-light text-dark me-2">
                                    <i class="fas fa-bed"></i> <?php echo $property['bedrooms']; ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($property['bathrooms']): ?>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-bath"></i> <?php echo $property['bathrooms']; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <a href="property-detail.php?id=<?php echo $property['id']; ?>" class="btn btn-primary btn-sm w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($result['totalPages'] > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php for ($i = max(1, $result['page'] - 2); $i <= min($result['totalPages'], $result['page'] + 2); $i++): ?>
                    <li class="page-item <?php echo $i === $result['page'] ? 'active' : ''; ?>">
                        <a class="page-link" href="favorites.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.remove-favorite').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const propertyId = this.getAttribute('data-property-id');
        fetch('api/favorite.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'property_id=' + propertyId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
