<?php
/**
 * Rwanda Homes - Add Property Page (Owner)
 */

$pageTitle = "Add Property";
require_once '../includes/config.php';

// Check if user is logged in and is owner or admin
if (!isLoggedIn()) {
    redirect('../login.php');
}

if (!isOwner() && !isAdmin()) {
    redirect('../index.php');
}

$db = Database::getInstance();
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token';
    } else {
        // Get form data
        $title = sanitize($_POST['title'] ?? '');
        $property_type = sanitize($_POST['property_type'] ?? '');
        $status = sanitize($_POST['status'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $bedrooms = (int)($_POST['bedrooms'] ?? 0);
        $bathrooms = (int)($_POST['bathrooms'] ?? 0);
        $district = sanitize($_POST['district'] ?? '');
        $sector = sanitize($_POST['sector'] ?? '');
        $full_address = sanitize($_POST['full_address'] ?? '');
        $description = sanitize($_POST['description'] ?? '');

        // Validate
        if (empty($title) || empty($property_type) || empty($status) || $price <= 0 || empty($district) || empty($sector) || empty($full_address)) {
            $error = 'All required fields must be filled';
        } else {
            // Insert property
            $propertyId = $db->insert('properties', [
                'owner_id' => $_SESSION['user_id'],
                'title' => $title,
                'property_type' => $property_type,
                'status' => $status,
                'price' => $price,
                'bedrooms' => $bedrooms,
                'bathrooms' => $bathrooms,
                'district' => $district,
                'sector' => $sector,
                'full_address' => $full_address,
                'description' => $description,
                'is_available' => 1
            ]);

            if ($propertyId) {
                // Handle image upload
                if (isset($_FILES['images'])) {
                    $uploadedCount = 0;
                    $isFeatured = true;

                    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                        if (!empty($tmpName)) {
                            $file = [
                                'name' => $_FILES['images']['name'][$key],
                                'tmp_name' => $tmpName,
                                'size' => $_FILES['images']['size'][$key],
                                'error' => $_FILES['images']['error'][$key]
                            ];

                            $uploadResult = uploadPropertyImage($file);
                            if ($uploadResult['success']) {
                                $db->insert('property_images', [
                                    'property_id' => $propertyId,
                                    'image_path' => $uploadResult['filename'],
                                    'is_featured' => $isFeatured ? 1 : 0
                                ]);

                                // Set first image as featured for property
                                if ($isFeatured) {
                                    $db->update('properties', ['featured_image' => $uploadResult['filename']], 'id = ?', [$propertyId], 'i');
                                    $isFeatured = false;
                                }

                                $uploadedCount++;
                            }
                        }
                    }
                }

                // Log admin action if admin
                if (isAdmin()) {
                    logAdminAction($_SESSION['user_id'], 'create_property', 'property', $propertyId, "Created property: $title");
                }

                setFlash('success', 'Property added successfully!');
                redirect('../owner/dashboard.php');
            } else {
                $error = 'Failed to add property. Please try again.';
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="mb-4">Add New Property</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo escape($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo generateToken(); ?>">

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Property Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required placeholder="e.g., Beautiful 3-Bedroom House">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="property_type" class="form-label">Property Type *</label>
                                <select class="form-select" id="property_type" name="property_type" required>
                                    <option value="">Select Type</option>
                                    <option value="House">House</option>
                                    <option value="Apartment">Apartment</option>
                                    <option value="Land">Land</option>
                                    <option value="Office">Office</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="For Rent">For Rent</option>
                                    <option value="For Sale">For Sale</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price *</label>
                                <div class="input-group">
                                    <span class="input-group-text">₨</span>
                                    <input type="number" class="form-control" id="price" name="price" step="0.01" required placeholder="0.00">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="district" class="form-label">District *</label>
                                <select class="form-select" id="district" name="district" required>
                                    <option value="">Select District</option>
                                    <?php foreach (getRwandaDistricts() as $dist): ?>
                                        <option value="<?php echo escape($dist); ?>"><?php echo escape($dist); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sector" class="form-label">Sector/Village *</label>
                                <input type="text" class="form-control" id="sector" name="sector" required placeholder="e.g., Gisozi">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="full_address" class="form-label">Full Address *</label>
                                <input type="text" class="form-control" id="full_address" name="full_address" required placeholder="Complete street address">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Features</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="bedrooms" class="form-label">Bedrooms</label>
                                <input type="number" class="form-control" id="bedrooms" name="bedrooms" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="bathrooms" class="form-label">Bathrooms</label>
                                <input type="number" class="form-control" id="bathrooms" name="bathrooms" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Description</h5>
                    </div>
                    <div class="card-body">
                        <label for="description" class="form-label">Property Description</label>
                        <textarea class="form-control" id="description" name="description" rows="6" placeholder="Describe the property, amenities, etc."></textarea>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Images</h5>
                    </div>
                    <div class="card-body">
                        <label for="images" class="form-label">Upload Property Images</label>
                        <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                        <small class="text-muted">Upload multiple images. First image will be featured.</small>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Add Property</button>
                    <a href="dashboard.php" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
