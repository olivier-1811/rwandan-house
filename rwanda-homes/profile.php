<?php
/**
 * Rwanda Homes - User Profile Page
 */

$pageTitle = "My Profile";
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$db = Database::getInstance();
$user = getCurrentUser();
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token';
    } else {
        $full_name = sanitize($_POST['full_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $bio = sanitize($_POST['bio'] ?? '');

        $db->update('users', [
            'full_name' => $full_name,
            'phone' => $phone,
            'address' => $address,
            'bio' => $bio
        ], 'id = ?', [$_SESSION['user_id']], 'i');

        // Refresh user data
        $user = getCurrentUser();
        $success = true;
    }
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h2 class="mb-4">My Profile</h2>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Profile updated successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo escape($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" class="card shadow-sm p-4">
                <input type="hidden" name="csrf_token" value="<?php echo generateToken(); ?>">

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" value="<?php echo escape($user['username']); ?>" disabled>
                    <small class="text-muted">Cannot be changed</small>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" value="<?php echo escape($user['email']); ?>" disabled>
                    <small class="text-muted">Cannot be changed</small>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <input type="text" class="form-control" value="<?php echo ucfirst($user['role']); ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo escape($user['full_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo escape($user['phone'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" value="<?php echo escape($user['address'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="bio" class="form-label">Bio</label>
                    <textarea class="form-control" id="bio" name="bio" rows="4"><?php echo escape($user['bio'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
