<?= view('layouts/header') ?>

<!-- 🦾 Hero Section -->
<section class="hero-section d-flex align-items-center text-white text-center" 
    style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), 
           url('https://s3-alpha.figma.com/hub/file/2528413178/a138a9bb-b111-43db-b394-8f286d33a6fb-cover.png') 
           no-repeat center/cover; height: 80vh;">
    <div class="container">
        <h1 class="display-4 fw-bold text-uppercase text-danger">Welcome to Gym Trainer</h1>
        <p class="lead text-light mb-4">Your journey to strength and health starts today. Push limits. Achieve greatness.</p>
        <button class="btn btn-danger btn-lg px-4 rounded-pill fw-semibold" data-bs-toggle="modal" data-bs-target="#loginModal">
            <i class="bi bi-lightning-charge me-1"></i> Get Started
        </button>
    </div>
</section>

<!-- 🧩 Services Section -->
<section id="services" class="py-5 bg-dark text-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold text-uppercase text-danger">Our Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card bg-dark border-danger shadow-sm h-100">
                    <img src="https://d1csarkz8obe9u.cloudfront.net/posterpreviews/gym-discount-offer-instagram-post-template-design-8a5b8dfdad67f5590768c6fa9875ef54_screen.jpg?ts=1561458236" class="card-img-top" alt="Personal Training">
                    <div class="card-body text-center">
                        <h5 class="card-title text-danger fw-bold">Personal Training</h5>
                        <p class="card-text text-light">One-on-one sessions with certified trainers designed to crush your goals faster.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-dark border-success shadow-sm h-100">
                    <img src="https://d1csarkz8obe9u.cloudfront.net/posterpreviews/gym-discount-offer-instagram-post-template-design-8a5b8dfdad67f5590768c6fa9875ef54_screen.jpg?ts=1561458236" class="card-img-top" alt="Group Classes">
                    <div class="card-body text-center">
                        <h5 class="card-title text-success fw-bold">Group Fitness</h5>
                        <p class="card-text text-light">Build strength, stamina, and motivation in our high-energy group classes.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-dark border-warning shadow-sm h-100">
                    <img src="https://d1csarkz8obe9u.cloudfront.net/posterpreviews/gym-discount-offer-instagram-post-template-design-8a5b8dfdad67f5590768c6fa9875ef54_screen.jpg?ts=1561458236" class="card-img-top" alt="Nutrition Coaching">
                    <div class="card-body text-center">
                        <h5 class="card-title text-warning fw-bold">Nutrition Coaching</h5>
                        <p class="card-text text-light">Fuel your body right — get tailored meal plans and diet coaching for results.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 🏆 Promotions Section -->
<section id="promotions" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold text-uppercase text-danger">Special Offers</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="promo-box alert alert-danger shadow-sm text-center">
                    <h4 class="fw-bold">🔥 Summer Fit Deal</h4>
                    <p class="mb-0">Join before <strong>June 30</strong> and get <strong>2 months FREE</strong> on annual membership!</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="promo-box alert alert-success shadow-sm text-center">
                    <h4 class="fw-bold">🤝 Refer a Friend</h4>
                    <p class="mb-0">Invite your workout buddy and both enjoy <strong>10% OFF</strong> your next month!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 💪 About & Contact -->
<section id="about-contact" class="py-5 bg-dark text-light">
    <div class="container">
        <div class="row">
            <div id="about" class="col-md-6 mb-4">
                <h3 class="text-danger fw-bold text-uppercase mb-3">About Us</h3>
                <p>At <strong>GymCI4</strong>, we believe fitness is more than physical strength — it’s mental resilience and community spirit. Our certified trainers and modern equipment help you build both.</p>
            </div>
            <div id="contact" class="col-md-6 mb-4">
                <h3 class="text-danger fw-bold text-uppercase mb-3">Contact</h3>
                <ul class="list-unstyled">
                    <li><i class="bi bi-geo-alt-fill text-danger me-2"></i> Example Street, Cagayan de Oro</li>
                    <li><i class="bi bi-telephone-fill text-danger me-2"></i> (092) 123-4567</li>
                    <li><i class="bi bi-envelope-fill text-danger me-2"></i> info@gymci4.com</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 👤 Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-danger">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="bi bi-person-circle me-2 text-danger"></i>User Login</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <form action="<?= site_url('login/attempt') ?>" method="post">
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" id="username" class="form-control border-danger" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" id="password" class="form-control border-danger" required>
                    </div>
                    <button class="btn btn-danger w-100 fw-bold">Login</button>
                </form>
                <div class="text-center mt-3">
                    <a href="<?= site_url('register') ?>" class="text-danger fw-semibold">Register</a> | 
                    <a href="<?= site_url('admin-login') ?>" class="text-danger fw-semibold">Admin Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>

<!-- Extra Styling -->
<style>
    .hero-section h1 {
        letter-spacing: 1px;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
    }
    .promo-box {
        transition: 0.3s;
    }
    .promo-box:hover {
        transform: scale(1.03);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .card img {
        height: 220px;
        object-fit: cover;
    }
</style>
