<?php
/**
 * Rwanda Homes - Home Page
 */

$pageTitle = "Home";
require_once 'includes/header.php';

$db = Database::getInstance();

// Get featured properties
$featured = $db->getRows(
    "SELECT * FROM properties WHERE featured = 1 AND is_available = 1 ORDER BY created_at DESC LIMIT 6",
    [], ""
);

// Get latest properties
$latest = $db->getRows(
    "SELECT * FROM properties WHERE is_available = 1 ORDER BY created_at DESC LIMIT 12",
    [], ""
);

// Get statistics
$stats = getPropertyStats();
?>

<!-- Hero Section -->
<section class="hero-section py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Find Your Dream Home</h1>
                <p class="lead mb-4">Discover the perfect property in Rwanda. Browse thousands of houses, apartments, and lands.</p>
                <a href="properties.php" class="btn btn-light btn-lg">Browse Properties</a>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/500x400" alt="Home" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<!-- Quick Search Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Quick Search</h2>
        <form action="properties.php" method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="district" class="form-select">
                    <option value="">All Districts</option>
                    <?php foreach (getRwandaDistricts() as $district): ?>
                        <option value="<?php echo escape($district); ?>">
                            <?php echo escape($district); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="House">House</option>
                    <option value="Apartment">Apartment</option>
                    <option value="Land">Land</option>
                    <option value="Office">Office</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Both</option>
                    <option value="For Rent">For Rent</option>
                    <option value="For Sale">For Sale</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose Rwanda Homes?</h2>
        <div class="row">
            <div class="col-md-3 text-center">
                <div class="stat-box p-4">
                    <h3 class="text-primary"><?php echo $stats['total']; ?></h3>
                    <p>Active Properties</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="stat-box p-4">
                    <h3 class="text-success"><?php echo $stats['total_users']; ?></h3>
                    <p>Happy Users</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="stat-box p-4">
                    <h3 class="text-info"><?php echo $stats['owners']; ?></h3>
                    <p>Property Owners</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="stat-box p-4">
                    <h3 class="text-warning"><?php echo $stats['total_contacts']; ?></h3>
                    <p>Inquiries Sent</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Properties -->
<?php if (!empty($featured)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-5">
            <i class="fas fa-star text-warning"></i> Featured Properties
        </h2>
        <div class="row">
            <?php foreach ($featured as $property): ?>
            <div class="col-md-4 mb-4">
                <div class="card property-card h-100 shadow-sm hover-shadow">
                    <div class="property-image">
                        <img src="<?php 
                            if ($property['featured_image']) {
                                echo UPLOAD_URL . escape($property['featured_image']);
                            } else {
                                echo 'https://via.placeholder.com/300x200';
                            }
                        ?>" class="card-img-top" alt="Property">
                        <span class="badge bg-danger position-absolute top-2 start-2">
                            <?php echo escape($property['status']); ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo escape($property['title']); ?></h5>
                        <p class="text-primary h5 mb-3"><?php echo formatPrice($property['price']); ?></p>
                        <p class="card-text text-muted small">
                            <i class="fas fa-map-marker-alt"></i> 
                            <?php echo escape($property['district']) . ', ' . escape($property['sector']); ?>
                        </p>
                        <div class="property-features mb-3">
                            <?php if ($property['bedrooms']): ?>
                                <span class="badge bg-light text-dark">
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
    </div>
</section>
<?php endif; ?>

<!-- Latest Properties -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-5">Latest Properties</h2>
        <div class="row">
            <?php foreach ($latest as $property): ?>
            <div class="col-md-4 mb-4">
                <div class="card property-card h-100 shadow-sm">
                    <div class="property-image">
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
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo escape($property['title']); ?></h5>
                        <p class="text-primary h5 mb-3"><?php echo formatPrice($property['price']); ?></p>
                        <p class="card-text text-muted small">
                            <i class="fas fa-map-marker-alt"></i> 
                            <?php echo escape($property['district']); ?>
                        </p>
                        <a href="property-detail.php?id=<?php echo $property['id']; ?>" class="btn btn-primary btn-sm w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="properties.php" class="btn btn-outline-primary btn-lg">View All Properties</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4">Want to List Your Property?</h2>
        <p class="lead mb-4">Join thousands of property owners and rent or sell your home today!</p>
        <a href="<?php echo isLoggedIn() ? 'owner/add-property.php' : 'register.php'; ?>" class="btn btn-light btn-lg">
            Get Started
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
