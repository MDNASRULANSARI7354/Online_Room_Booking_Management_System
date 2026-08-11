<?php
// index.php
// Main landing page for Online Room Search and Booking System

$page_title = "Home";
require_once 'config/database.php';
include 'includes/header.php';

// Fetch 3 top-rated available rooms to showcase
try {
    $stmt = $pdo->prepare("SELECT r.*, ri.image_path 
                           FROM rooms r 
                           LEFT JOIN room_images ri ON r.id = ri.room_id AND ri.is_primary = 1 
                           WHERE r.status = 'Available' 
                           ORDER BY r.rating DESC, r.id DESC 
                           LIMIT 3");
    $stmt->execute();
    $featured_rooms = $stmt->fetchAll();
} catch (PDOException $e) {
    $featured_rooms = [];
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container animate-fade-in-up">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold mb-3"><i class="bi bi-star-fill me-1"></i>Voted Best College Accommodations Site</span>
                <h1 class="hero-title text-dark">Find Your Perfect <br><span class="hero-accent">Comfort Room</span> Today.</h1>
                <p class="lead text-muted mb-4">Discover premium rooms, suites, and shared apartments in prime locations. Fully-managed spaces, transparent rates, and easy booking options.</p>
                <div class="d-flex gap-3">
                    <a href="rooms.php" class="btn btn-primary-custom btn-lg rounded-pill px-4">Browse All Rooms</a>
                    <a href="about.php" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="position-relative">
                    <img src="assets/images/room1.jpg" alt="Deluxe Room" class="img-fluid rounded-4 shadow-lg" style="transform: rotate(2deg); border: 8px solid var(--card-bg);">
                    <div class="glass-panel position-absolute p-3 rounded-3 shadow-lg" style="bottom: -20px; left: -20px; max-width: 250px; background: rgba(255,255,255,0.85);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-fill-check text-success fs-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">100% Verified</h6>
                                <small class="text-muted">Host properties checked</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Bar Container -->
<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="search-card-container">
                <form action="rooms.php" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="location" class="form-label fw-semibold text-muted"><i class="bi bi-geo-alt-fill me-1 text-primary"></i>Location</label>
                        <select name="city" id="location" class="form-select">
                            <option value="">Any City</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Pune">Pune</option>
                            <option value="Bangalore">Bangalore</option>
                            <option value="Ooty">Ooty</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="room_type" class="form-label fw-semibold text-muted"><i class="bi bi-door-open-fill me-1 text-primary"></i>Room Type</label>
                        <select name="room_type" id="room_type" class="form-select">
                            <option value="">Any Type</option>
                            <option value="Single">Single Room</option>
                            <option value="Double">Double Room</option>
                            <option value="Shared">Shared Room</option>
                            <option value="Deluxe">Deluxe Room</option>
                            <option value="Suite">Suite</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="max_price" class="form-label fw-semibold text-muted"><i class="bi bi-currency-rupee me-1 text-primary"></i>Max Budget (₹)</label>
                        <input type="number" name="max_price" id="max_price" class="form-control" placeholder="e.g. 3000">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-3"><i class="bi bi-search me-2"></i>Search</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<section class="py-5 my-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Book With <span class="text-primary">Roomify</span>?</h2>
            <p class="text-muted col-lg-6 mx-auto">We connect students and working professionals with host rentals. Enjoy a smooth renting experience with top-tier benefits.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 text-center p-4 h-100" style="background-color: var(--card-bg); border-radius: 16px;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle mb-3 p-3 mx-auto" style="width: 60px; height: 60px;">
                        <i class="bi bi-shield-check fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Safe & Verified</h5>
                    <p class="text-muted mb-0">Every room listing is inspected and verified. Rest easy knowing that the properties are exactly as described in images.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 text-center p-4 h-100" style="background-color: var(--card-bg); border-radius: 16px;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-cyan-subtle text-primary rounded-circle mb-3 p-3 mx-auto" style="width: 60px; height: 60px; background-color: rgba(6, 182, 212, 0.1);">
                        <i class="bi bi-wallet2 fs-3" style="color: var(--secondary-color);"></i>
                    </div>
                    <h5 class="fw-bold">No Hidden Fees</h5>
                    <p class="text-muted mb-0">What you see is what you pay. Transparent pricing with calculated deposits, utilities, and zero brokerage costs.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 text-center p-4 h-100" style="background-color: var(--card-bg); border-radius: 16px;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success-subtle text-success rounded-circle mb-3 p-3 mx-auto" style="width: 60px; height: 60px;">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Instant Approvals</h5>
                    <p class="text-muted mb-0">Submit inquiries and book directly. Host answers within 24 hours with email updates on approval status.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Rooms Section -->
<section class="py-5" style="background-color: rgba(120,120,120,0.02); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold">Featured <span class="text-primary">Rooms & Suites</span></h2>
                <p class="text-muted mb-0">Explore our most popular and highly rated listings.</p>
            </div>
            <a href="rooms.php" class="btn btn-outline-primary rounded-pill">View All Rooms <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($featured_rooms)): ?>
                <?php foreach ($featured_rooms as $room): ?>
                    <div class="col-md-4">
                        <div class="card card-custom">
                            <div class="card-custom-img-wrapper">
                                <?php 
                                    $img_src = !empty($room['image_path']) && file_exists($room['image_path']) ? $room['image_path'] : 'assets/images/room1.jpg';
                                ?>
                                <img src="<?php echo htmlspecialchars($img_src); ?>" alt="<?php echo htmlspecialchars($room['title']); ?>" class="card-custom-img">
                                <span class="card-custom-badge"><?php echo htmlspecialchars($room['room_type']); ?></span>
                                <span class="card-custom-price">₹<?php echo number_format($room['rent'], 0); ?> / night</span>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?php echo htmlspecialchars($room['area'] . ", " . $room['city']); ?></span>
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="bi bi-star-fill text-warning small"></i>
                                        <span class="small fw-bold"><?php echo htmlspecialchars(number_format($room['rating'], 1)); ?></span>
                                    </div>
                                </div>
                                <h5 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($room['title']); ?></h5>
                                <p class="card-text text-muted small mb-4"><?php echo htmlspecialchars(substr($room['description'], 0, 110)) . '...'; ?></p>
                                
                                <div class="d-flex flex-wrap gap-1 mb-4">
                                    <?php 
                                    $amens = explode(',', $room['amenities']);
                                    // Show up to 3 amenities
                                    $amens = array_slice($amens, 0, 3);
                                    foreach ($amens as $amen): 
                                    ?>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-1 font-monospace" style="font-size: 0.75rem;"><?php echo htmlspecialchars(trim($amen)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center border-top pt-3" style="border-color: var(--border-color)!important;">
                                    <span class="text-muted small">Max Guests: <?php echo htmlspecialchars($room['max_guests']); ?></span>
                                    <a href="room-details.php?id=<?php echo htmlspecialchars($room['id']); ?>" class="btn btn-primary-custom py-2 px-3 rounded-pill btn-sm">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No rooms currently available. Please check back later.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Stats Showcase -->
<section class="py-5 my-5">
    <div class="container text-center">
        <div class="row g-4 justify-content-center">
            <div class="col-md-3 col-6">
                <div class="p-3 border-end" style="border-color: var(--border-color)!important;">
                    <h2 class="fw-extrabold text-primary" style="font-size: 3rem;">50+</h2>
                    <p class="text-muted fw-bold mb-0">Premium Rooms</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 border-end" style="border-color: var(--border-color)!important;">
                    <h2 class="fw-extrabold text-primary" style="font-size: 3rem;">1.2k+</h2>
                    <p class="text-muted fw-bold mb-0">Happy Renters</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 border-end" style="border-color: var(--border-color)!important;">
                    <h2 class="fw-extrabold text-primary" style="font-size: 3rem;">20+</h2>
                    <p class="text-muted fw-bold mb-0">Verified Areas</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h2 class="fw-extrabold text-primary" style="font-size: 3rem;">4.8/5</h2>
                    <p class="text-muted fw-bold mb-0">Average Rating</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
