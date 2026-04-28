<?php
/**
 * Rwanda Homes - Edit Property
 */

$pageTitle = "Edit Property";
require_once '../includes/config.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$db = Database::getInstance();
$propertyId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get property
$property = $db->getRow("SELECT * FROM properties WHERE id = ?", [$propertyId], "i");

if (!$property || !canEditProperty($propertyId)) {
    redirect('dashboard.php');
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verifyToken($csrfToken)) {
        $error = 'Invalid security token';
    } else {
        $title = sanitize(isset($_POST['title']) ? $_POST['title'] : '');
        $property_type = sanitize(isset($_POST['property_type']) ? $_POST['property_type'] : '');
        $status = sanitize(isset($_POST['status']) ? $_POST['status'] : '');
        $price = (float)(isset($_POST['price']) ? $_POST['price'] : 0);
        $bedrooms = (int)(isset($_POST['bedrooms']) ? $_POST['bedrooms'] : 0);
        $bathrooms = (int)(isset($_POST['bathrooms']) ? $_POST['bathrooms'] : 0);
        $district = sanitize(isset($_POST['district']) ? $_POST['district'] : '');
        $sector = sanitize(isset($_POST['sector']) ? $_POST['sector'] : '');
        $full_address = sanitize(isset($_POST['full_address']) ? $_POST['full_address'] : '');
        $description = sanitize(isset($_POST['description']) ? $_POST['description'] : '');

        if (empty($title) || empty($property_type) || empty($status) || $price <= 0 || empty($district) || empty($sector) || empty($full_address)) {
            $error = 'All required fields must be filled';
        } else {
            $db->update('properties', [
                'title' => $title,
                'property_type' => $property_type,
                'status' => $status,
                'price' => $price,
                'bedrooms' => $bedrooms,
                'bathrooms' => $bathrooms,
                'district' => $district,
                'sector' => $sector,
                'full_address' => $full_address,
                'description' => $description
            ], 'id = ?', [$propertyId], 'i');

            // Handle new images
            if (isset($_FILES['images']) && $_FILES['images']['tmp_name'][0]) {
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
                                'is_featured' => 0
                            ]);
                        }
                    }
                }
            }

            logAdminAction($_SESSION['user_id'], 'update_property', 'property', $propertyId, "Updated property: $title");

            setFlash('success', 'Property updated successfully!');
            redirect('dashboard.php');
        }
    }
}

// Get images
$images = $db->getRows("SELECT * FROM property_images WHERE property_id = ?", [$propertyId], "i");

require_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="mb-4">Edit Property</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo escape($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="needs-validation">
                <input type="hidden" name="csrf_token" value="<?php echo generateToken(); ?>">

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Property Title *</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo escape($property['title']); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="property_type" class="form-label">Property Type *</label>
                                <select class="form-select" id="property_type" name="property_type" required>
                                    <option value="House" <?php echo $property['property_type'] === 'House' ? 'selected' : ''; ?>>House</option>
                                    <option value="Apartment" <?php echo $property['property_type'] === 'Apartment' ? 'selected' : ''; ?>>Apartment</option>
                                    <option value="Land" <?php echo $property['property_type'] === 'Land' ? 'selected' : ''; ?>>Land</option>
                                    <option value="Office" <?php echo $property['property_type'] === 'Office' ? 'selected' : ''; ?>>Office</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="For Rent" <?php echo $property['status'] === 'For Rent' ? 'selected' : ''; ?>>For Rent</option>
                                    <option value="For Sale" <?php echo $property['status'] === 'For Sale' ? 'selected' : ''; ?>>For Sale</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price *</label>
                                <div class="input-group">
                                    <span class="input-group-text">₨</span>
                                    <input type="number" class="form-control" id="price" name="price" value="<?php echo $property['price']; ?>" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="district" class="form-label">District *</label>
                                <select class="form-select" id="district" name="district" required>
                                    <?php foreach (getRwandaDistricts() as $dist): ?>
                                        <option value="<?php echo escape($dist); ?>" <?php echo $dist === $property['district'] ? 'selected' : ''; ?>>
                                            <?php echo escape($dist); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sector" class="form-label">Sector/Village *</label>
                                <input type="text" class="form-control" id="sector" name="sector" value="<?php echo escape($property['sector']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="full_address" class="form-label">Full Address *</label>
                                <input type="text" class="form-control" id="full_address" name="full_address" value="<?php echo escape($property['full_address']); ?>" required>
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
                                <input type="number" class="form-control" id="bedrooms" name="bedrooms" value="<?php echo $property['bedrooms']; ?>" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="bathrooms" class="form-label">Bathrooms</label>
                                <input type="number" class="form-control" id="bathrooms" name="bathrooms" value="<?php echo $property['bathrooms']; ?>" min="0">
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
                        <textarea class="form-control" id="description" name="description" rows="6"><?php echo escape($property['description']); ?></textarea>
                    </div>
                </div>

                <?php if (!empty($images)): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Current Images</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($images as $image): ?>
                            <div class="col-md-3 mb-3">
                                <div class="position-relative">
                                    <img src="<?php echo UPLOAD_URL . escape($image['image_path']); ?>" class="img-thumbnail w-100" alt="Property image">
                                    <a href="delete-image.php?id=<?php echo $image['id']; ?>&property_id=<?php echo $propertyId; ?>" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Add More Images</h5>
                    </div>
                    <div class="card-body">
                        <label for="images" class="form-label">Upload Additional Images</label>
                        <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Save Changes</button>
                    <a href="dashboard.php" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
