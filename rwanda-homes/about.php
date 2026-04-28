<?php
/**
 * Rwanda Homes - About Page
 */

$pageTitle = "About Us";
require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <img src="https://via.placeholder.com/500x400" class="img-fluid rounded" alt="About Us">
        </div>
        <div class="col-lg-6">
            <h1 class="mb-4">About Rwanda Homes</h1>
            <p class="lead">
                Rwanda Homes is Rwanda's leading online real estate platform, dedicated to connecting property owners with buyers and renters across the country.
            </p>
            <p>
                Our mission is to make finding, listing, and managing properties simple, safe, and transparent for everyone in Rwanda. Whether you're looking to rent a cozy apartment, buy your dream house, or invest in land, Rwanda Homes is your trusted partner.
            </p>
        </div>
    </div>

    <h2 class="text-center mb-5">Why Choose Rwanda Homes?</h2>
    <div class="row mb-5">
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center shadow-sm p-4">
                <div class="feature-icon mb-3">
                    <i class="fas fa-shield-alt fa-3x text-primary"></i>
                </div>
                <h5>Secure & Verified</h5>
                <p>All listings are verified and property owners are authenticated for your security.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center shadow-sm p-4">
                <div class="feature-icon mb-3">
                    <i class="fas fa-search fa-3x text-success"></i>
                </div>
                <h5>Easy Search</h5>
                <p>Advanced filters help you find the perfect property that matches your needs.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center shadow-sm p-4">
                <div class="feature-icon mb-3">
                    <i class="fas fa-headset fa-3x text-info"></i>
                </div>
                <h5>Expert Support</h5>
                <p>Our dedicated support team is here to help you 24/7.</p>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <h2 class="text-center mb-5">Our Team</h2>
    <div class="row">
        <div class="col-md-4 mb-4 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
            <h5>John Doe</h5>
            <p class="text-muted">Founder & CEO</p>
        </div>
        <div class="col-md-4 mb-4 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
            <h5>Jane Smith</h5>
            <p class="text-muted">CTO & Co-Founder</p>
        </div>
        <div class="col-md-4 mb-4 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
            <h5>Peter Johnson</h5>
            <p class="text-muted">Community Manager</p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
