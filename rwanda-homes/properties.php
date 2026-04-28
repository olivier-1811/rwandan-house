<?php
/**
 * Rwanda Homes - Properties Listing Page
 */

$pageTitle = "Properties";
require_once 'includes/header.php';

$db = Database::getInstance();

// Get filter parameters
$district = isset($_GET['district']) ? sanitize($_GET['district']) : '';
$type = isset($_GET['type']) ? sanitize($_GET['type']) : '';
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$bedrooms = isset($_GET['bedrooms']) ? (int)$_GET['bedrooms'] : 0;
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : PHP_INT_MAX;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Build query
$sql = "SELECT * FROM properties WHERE is_available = 1";
$params = [];
$types = "";

if ($district) {
    $sql .= " AND district = ?";
    $params[] = $district;
    $types .= "s";
}

if ($type) {
    $sql .= " AND property_type = ?";
    $params[] = $type;
    $types .= "s";
}

if ($status) {
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

if ($bedrooms) {
    $sql .= " AND bedrooms = ?";
    $params[] = $bedrooms;
    $types .= "i";
}

if ($min_price) {
    $sql .= " AND price >= ?";
    $params[] = $min_price;
    $types .= "d";
}

if ($max_price < PHP_INT_MAX) {
    $sql .= " AND price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

if ($search) {
    $sql .= " AND (MATCH(title, description) AGAINST(? IN BOOLEAN MODE) OR district LIKE ? OR sector LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $search;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "sss";
}

$sql .= " ORDER BY featured DESC, created_at DESC";

// Paginate
$result = paginate($sql, $params, $types, $page, 12);
?>

<div class="container py-5">
    <h1 class="mb-5">Browse Properties</h1>

    <!-- Filters -->
    <div class="card mb-5 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4">Filter Properties</h5>
            <form action="properties.php" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" 
                        value="<?php echo escape($search); ?>" placeholder="Search by name or location">
                </div>
                <div class="col-md-3">
                    <label class="form-label">District</label>
                    <select name="district" class="form-select">
                        <option value="">All Districts</option>
                        <?php foreach (getRwandaDistricts() as $d): ?>
                            <option value="<?php echo escape($d); ?>" 
                                <?php echo $d === $district ? 'selected' : ''; ?>>
                                <?php echo escape($d); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="House" <?php echo $type === 'House' ? 'selected' : ''; ?>>House</option>
                        <option value="Apartment" <?php echo $type === 'Apartment' ? 'selected' : ''; ?>>Apartment</option>
                        <option value="Land" <?php echo $type === 'Land' ? 'selected' : ''; ?>>Land</option>
                        <option value="Office" <?php echo $type === 'Office' ? 'selected' : ''; ?>>Office</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Both</option>
                        <option value="For Rent" <?php echo $status === 'For Rent' ? 'selected' : ''; ?>>For Rent</option>
                        <option value="For Sale" <?php echo $status === 'For Sale' ? 'selected' : ''; ?>>For Sale</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bedrooms</label>
                    <select name="bedrooms" class="form-select">
                        <option value="">Any</option>
                        <option value="1" <?php echo $bedrooms === 1 ? 'selected' : ''; ?>>1</option>
                        <option value="2" <?php echo $bedrooms === 2 ? 'selected' : ''; ?>>2</option>
                        <option value="3" <?php echo $bedrooms === 3 ? 'selected' : ''; ?>>3</option>
                        <option value="4" <?php echo $bedrooms === 4 ? 'selected' : ''; ?>>4+</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Min Price</label>
                    <input type="number" name="min_price" class="form-control" 
                        value="<?php echo $min_price ? $min_price : ''; ?>" placeholder="Min">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Max Price</label>
                    <input type="number" name="max_price" class="form-control" 
                        value="<?php echo $max_price < PHP_INT_MAX ? $max_price : ''; ?>" placeholder="Max">
                </div>
                <div class="col-md-3 align-self-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results -->
    <div class="mb-4">
        <p class="text-muted">
            Found <strong><?php echo $result['totalRecords']; ?></strong> properties
        </p>
    </div>

    <?php if (empty($result['data'])): ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-search"></i> No properties found. Try adjusting your filters.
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
                        <?php if (isLoggedIn()): ?>
                        <button class="btn btn-sm btn-light position-absolute top-2 end-2 add-favorite" data-property-id="<?php echo $property['id']; ?>">
                            <i class="far fa-heart"></i>
                        </button>
                        <?php endif; ?>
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
                                    <i class="fas fa-bed"></i> <?php echo $property['bedrooms']; ?> Bed
                                </span>
                            <?php endif; ?>
                            <?php if ($property['bathrooms']): ?>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-bath"></i> <?php echo $property['bathrooms']; ?> Bath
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
                <?php if ($result['page'] > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="properties.php?page=1&<?php echo http_build_query($_GET); ?>">First</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="properties.php?page=<?php echo $result['page'] - 1; ?>&<?php echo http_build_query($_GET); ?>">Previous</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = max(1, $result['page'] - 2); $i <= min($result['totalPages'], $result['page'] + 2); $i++): ?>
                    <li class="page-item <?php echo $i === $result['page'] ? 'active' : ''; ?>">
                        <a class="page-link" href="properties.php?page=<?php echo $i; ?>&<?php echo http_build_query($_GET); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <?php if ($result['page'] < $result['totalPages']): ?>
                    <li class="page-item">
                        <a class="page-link" href="properties.php?page=<?php echo $result['page'] + 1; ?>&<?php echo http_build_query($_GET); ?>">Next</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="properties.php?page=<?php echo $result['totalPages']; ?>&<?php echo http_build_query($_GET); ?>">Last</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
