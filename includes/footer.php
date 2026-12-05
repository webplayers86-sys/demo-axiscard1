</main>
<section class="trust-strip">
    <div class="container">
        <div><i class="bi bi-shield-check"></i>
            <span><b>Secure Enquiry</b>
                <small>Only relevant contact details</small>
            </span>
        </div>
        <div><i class="bi bi-chat-dots"></i>
            <span><b>Helpful Assistance</b>
                <small>Clear service information</small>
            </span>
        </div>
        <div>
            <i class="bi bi-headset"></i>
            <span><b>Customer Support</b>
                <small>Contact through configured channels</small>
            </span>
        </div>
    </div>
</section>
<footer class="footer" id="contact">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="navbar-brand footer-brand" href="index.php">
                    <span>
                        <img src="assets/images/logo.webp" width="200" alt="">
                    </span>
                </a>
                <p class="mt-3">A convenient independent platform for service information and customer enquiries.</p>
                <p class="small disclaimer">Axis Bank is an independent service website and is not affiliated with, endorsed by, or operated by Axis Bank.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Explore</h3>
                <a href="index.php#about">About Us</a>
                <a href="index.php#services">Services</a>
                <a href="index.php#plans">Protection Plans</a>
                <a href="application.php">Apply / Enquire</a>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Information</h3>
                <a href="privacy.php">Privacy Policy</a>
                <a href="terms.php">Terms & Conditions</a>
                <a href="index.php#contact">Contact Support</a>
            </div>
            <div class="col-lg-4">
                <h3>Contact</h3>
                <p><i class="bi bi-telephone me-2"></i><?= h(CONTACT_PHONE_DISPLAY) ?></p>
                <p><i class="bi bi-envelope me-2"></i><?= h(CONTACT_EMAIL) ?></p>
                <p><i class="bi bi-geo-alt me-2"></i><?= h(CONTACT_ADDRESS) ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>Copyright © <?= date('Y') ?> Axis Bank. All rights reserved.</span>
            <span>Independent service assistance website</span>
        </div>
    </div>
</footer>
<a class="float-call" href="tel:<?= h(CONTACT_PHONE) ?>" aria-label="Call now">
    <i class="bi bi-telephone-fill"></i></a>
<?php if (preg_match('/^\d{10,15}$/', WHATSAPP_NUMBER)): ?>
    <a class="float-wa" href="https://wa.me/<?= h(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
<?php endif; ?>
<button class="back-top" id="backTop" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>

</html>