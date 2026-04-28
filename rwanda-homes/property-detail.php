<?php
/**
 * Rwanda Homes - Property Detail Page
 */

$pageTitle = "Property Details";
require_once 'includes/header.php';

$db = Database::getInstance();
$propertyId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get property
$property = $db->getRow("SELECT p.*, u.full_name, u.phone, u.email FROM properties p JOIN users u ON p.owner_id = u.id WHERE p.id = ?", [$propertyId], "i");

if (!$property) {
    redirect('properties.php');
}

// Get property images
$images = $db->getRows("SELECT * FROM property_images WHERE property_id = ? ORDER BY is_featured DESC", [$propertyId], "i");

// Update view count
$db->query("UPDATE properties SET views = views + 1 WHERE id = ?", [$propertyId], "i");

// Check if favorited
$isFavorite = false;
if (isLoggedIn()) {
    $favorite = $db->getRow("SELECT id FROM favorites WHERE user_id = ? AND property_id = ?", [$_SESSION['user_id'], $propertyId], "ii");
    $isFavorite = !empty($favorite);
}

// Handle contact form
$contactSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyToken($_POST['csrf_token'] ?? '')) {
        $contactError = 'Invalid security token';
    } else {
        $visitorName = sanitize($_POST['name'] ?? '');
        $visitorEmail = sanitize($_POST['email'] ?? '');
        $visitorPhone = sanitize($_POST['phone'] ?? '');
        $message = sanitize($_POST['message'] ?? '');

        if (empty($visitorName) || empty($visitorEmail) || empty($message)) {
            $contactError = 'All fields are required';
        } else {
            $db->insert('contacts', [
                'user_id' => $_SESSION['user_id'] ?? null,
                'property_id' => $propertyId,
                'visitor_name' => $visitorName,
                'visitor_email' => $visitorEmail,
                'visitor_phone' => $visitorPhone,
                'message' => $message
            ]);
            $contactSuccess = true;
        }
    }
}
?>

<div class="container py-5">
    <div class="row">
        <!-- Images Gallery -->
        <div class="col-lg-8 mb-4">
            <div class="property-gallery mb-4">
                <?php if (!empty($images)): ?>
                    <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-3 overflow-hidden">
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
                    <div class="gallery-thumbnails mt-3">
                        <?php foreach ($images as $index => $image): ?>
                            <img src="<?php echo UPLOAD_URL . escape($image['image_path']); ?>" 
                                 class="img-thumbnail cursor-pointer me-2" 
                                 onclick="document.querySelector('.carousel-item.active').classList.remove('active'); document.querySelectorAll('.carousel-item')[<?php echo $index; ?>].classList.add('active');"
                                 alt="Thumbnail">
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <img src="https://via.placeholder.com/600x400" class="img-fluid rounded-3" alt="No Image">
                <?php endif; ?>
            </div>

            <!-- Property Details -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="mb-3"><?php echo escape($property['title']); ?></h2>
                    <p class="h4 text-primary mb-4"><?php echo formatPrice($property['price']); ?></p>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Property Type:</strong> <?php echo escape($property['property_type']); ?></p>
                            <p><strong>Status:</strong> <span class="badge bg-<?php echo $property['status'] === 'For Rent' ? 'info' : 'success'; ?>"><?php echo escape($property['status']); ?></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Location:</strong> <?php echo escape($property['district']) . ', ' . escape($property['sector']); ?></p>
                            <p><strong>Posted:</strong> <?php echo formatDate($property['created_at']); ?></p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="feature-box p-3 bg-light rounded text-center">
                                <h5><i class="fas fa-bed"></i> <?php echo $property['bedrooms'] ?? 'N/A'; ?></h5>
                                <p class="text-muted mb-0">Bedrooms</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-box p-3 bg-light rounded text-center">
                                <h5><i class="fas fa-bath"></i> <?php echo $property['bathrooms'] ?? 'N/A'; ?></h5>
                                <p class="text-muted mb-0">Bathrooms</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-box p-3 bg-light rounded text-center">
                                <h5><i class="fas fa-eye"></i> <?php echo $property['views']; ?></h5>
                                <p class="text-muted mb-0">Views</p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mb-3">Description</h5>
                    <p><?php echo nl2br(escape($property['description'])); ?></p>

                    <hr>

                    <h5 class="mb-3">Full Address</h5>
                    <p><?php echo escape($property['full_address']); ?></p>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Contact Owner Card -->
            <div class="card shadow-sm mb-4 sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title mb-4">Contact Property Owner</h5>

                    <div class="owner-info mb-4 p-3 bg-light rounded">
                        <p class="mb-2">
                            <strong><?php echo escape($property['full_name']); ?></strong>
                        </p>
                        <p class="mb-1 text-muted small">
                            <i class="fas fa-phone"></i> <?php echo escape($property['phone']); ?>
                        </p>
                        <p class="text-muted small">
                            <i class="fas fa-envelope"></i> <?php echo escape($property['email']); ?>
                        </p>
                    </div>

                    <?php if ($contactSuccess): ?>
                        <div class="alert alert-success mb-3">
                            Your message has been sent successfully!
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="mb-3">
                        <input type="hidden" name="csrf_token" value="<?php echo generateToken(); ?>">

                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">Send Message</button>
                    </form>

                    <?php if (isLoggedIn()): ?>
                    <button class="btn btn-outline-danger w-100 add-favorite-btn" data-property-id="<?php echo $propertyId; ?>">
                        <i class="fas fa-heart"></i> 
                        <?php echo $isFavorite ? 'Remove from Favorites' : 'Add to Favorites'; ?>
                    </button>
                    <?php else: ?>
                    <a href="login.php" class="btn btn-outline-danger w-100">
                        <i class="fas fa-heart"></i> Login to Save
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">Quick Info</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>Type:</strong> <?php echo escape($property['property_type']); ?>
                        </li>
                        <li class="mb-2">
                            <strong>Status:</strong> <?php echo escape($property['status']); ?>
                        </li>
                        <li class="mb-2">
                            <strong>District:</strong> <?php echo escape($property['district']); ?>
                        </li>
                        <li class="mb-2">
                            <strong>Sector:</strong> <?php echo escape($property['sector']); ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const favBtn = document.querySelector('.add-favorite-btn');
    if (favBtn) {
        favBtn.addEventListener('click', function() {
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
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
