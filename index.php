<?php $pageTitle = 'Aster Card Demo | Credit Card Services & Protection Plan Enquiries';
require __DIR__ . '/includes/header.php'; ?>
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="eyebrow">
                    <span class="pulse"></span> INDEPENDENT SERVICE ASSISTANCE
                </div>
                <h1>Welcome to <em>Aster Card Demo</em><br>Credit Card Services</h1>
                <p class="hero-copy">Explore service information, understand protection-plan options, request assistance and follow up on your enquiry through one convenient digital experience.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="application.php">Apply / Send Enquiry <i class="bi bi-arrow-right"></i></a>
                    <a class="btn btn-outline-primary" href="#services">Explore Services</a>
                </div>
                <div class="safe-note">
                    <i class="bi bi-shield-check"></i> We never ask for your card PIN, CVV, OTP or banking password.
                </div>
            </div>
            <div class="col-lg-6">
                <div class="reward-wrap">
                    <div class="reward-kicker">DISCOVER MORE VALUE</div>
                    <div class="swiper rewardSwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="reward-card reward-one">
                                    <div>
                                        <span class="reward-pill">REWARDS</span>
                                        <h2>Reward Points</h2>
                                        <p>Learn about reward programmes and ways to explore available redemption options.</p>
                                        <a href="application.php?type=Rewards%20%26%20Cashback%20Enquiry">Check Rewards <i class="bi bi-arrow-up-right"></i></a>
                                    </div>
                                    <i class="bi bi-gift reward-art"></i>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="reward-card reward-two">
                                    <div>
                                        <span class="reward-pill">EXCLUSIVE</span>
                                        <h2>Special Offers</h2>
                                        <p>Find out about promotional offers and benefits that may be available.</p><a href="application.php?type=Rewards%20%26%20Cashback%20Enquiry">Explore Offers <i class="bi bi-arrow-up-right"></i></a>
                                    </div>
                                    <i class="bi bi-stars reward-art"></i>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="reward-card reward-three">
                                    <div>
                                        <span class="reward-pill">CASHBACK</span>
                                        <h2>Cashback Benefits</h2>
                                        <p>Submit an enquiry to learn more about cashback-related information.</p><a href="application.php?type=Rewards%20%26%20Cashback%20Enquiry">Know More <i class="bi bi-arrow-up-right"></i></a>
                                    </div>
                                    <i class="bi bi-wallet2 reward-art"></i>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="reward-card reward-four">
                                    <div>
                                        <span class="reward-pill">PROTECTION</span>
                                        <h2>Card Protection</h2>
                                        <p>Explore general information about protection-plan enquiries and support.</p>
                                        <a href="application.php?type=Card%20Protection%20Plan">Explore Plans <i class="bi bi-arrow-up-right"></i></a>
                                    </div>
                                    <i class="bi bi-shield-check reward-art"></i>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
</section>
<section class="app-promo container">
    <div class="app-icon">
        <i class="bi bi-phone"></i>
    </div>
    <div><b>Aster Card Demo Digital Services</b>
        <p>Quick access to service information and enquiry assistance.</p>
    </div>
    <a href="application.php" aria-label="Open application portal">
        <i class="bi bi-arrow-up-right-circle-fill"></i></a>
</section>
<section class="section-pad" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="about-visual">
                    <div class="visual-circle">
                        <i class="bi bi-credit-card-2-front"></i>
                    </div>
                    <div class="floating-chip">
                        <i class="bi bi-headset"></i><span>Here to help</span>
                    </div>
                    <div class="visual-caption">SERVICE INFORMATION<br>
                        <b>Made simple</b>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <span class="section-tag">ABOUT Aster Card Demo</span>
                <h2 class="section-title">A simpler way to explore <em>card services</em></h2>
                <p class="lead-copy">Aster Card Demo brings service information and enquiry assistance together in a clear, easy-to-use digital experience.</p>
                <p class="muted">Explore general information about card protection, rewards, billing support, application assistance and other service topics. Submit an enquiry and our configured team can get in touch using your preferred contact method.</p>
                <div class="mini-points">
                    <span><i class="bi bi-check-circle-fill"></i> Convenient digital access</span>
                    <span><i class="bi bi-check-circle-fill"></i> Clear service information</span>
                    <span><i class="bi bi-check-circle-fill"></i> Customer-focused assistance</span>
                    <span><i class="bi bi-check-circle-fill"></i> Privacy-conscious enquiries</span>
                </div>
                <a href="application.php" class="btn btn-primary mt-4">Talk to Our Team <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<section class="section-pad soft-bg" id="quick">
    <div class="container">
        <div class="section-heading text-center">
            <span class="section-tag">QUICK ACTIONS</span>
            <h2 class="section-title">Instant <em>Services</em></h2>
            <p class="muted">Choose a topic to explore information or submit a request.</p>
        </div>
        <div class="quick-grid">
            <?php $quick = [['CPP Active', 'bi-shield-check', 'pink', 'Card Protection Plan'], ['CPP Deactive', 'bi-shield-x', 'orange', 'Card Protection Plan'], ['Pay Bill', 'bi-wallet2', 'blue', 'Credit Card Service Enquiry'], ['Limit Upgrade', 'bi-graph-up-arrow', 'green', 'Card Limit Upgrade Enquiry'], ['Redeem Points', 'bi-gift', 'gold', 'Rewards & Cashback Enquiry'], ['Generate PIN', 'bi-key', 'purple', 'safe'], ['Convert EMI', 'bi-arrow-left-right', 'teal', 'Credit Card Service Enquiry'], ['Track Status', 'bi-search', 'rose', 'Card Application Assistance']];
            foreach ($quick as $q): ?>
                <a class="quick-item" href="<?= $q[3] === 'safe' ? '#safeNotice' : 'application.php?type=' . rawurlencode($q[3]) ?>" <?= $q[3] === 'safe' ? 'data-safe-action="pin"' : '' ?>>
                    <span class="quick-icon <?= h($q[2]) ?>">
                        <i class="bi <?= h($q[1]) ?>"></i></span>
                    <b><?= h($q[0]) ?></b>
                </a>
            <?php endforeach; ?>
        </div>
        <p class="safe-inline" id="safeNotice"><i class="bi bi-info-circle"></i> PIN generation and other sensitive banking operations must be completed only through an authorized bank service. This website does not collect PINs or login credentials.</p>
    </div>
</section>
<section class="section-pad" id="services">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">WHAT WE CAN HELP WITH</span>
            <h2 class="section-title">Our <em>Services</em></h2>
            <p class="muted">Select a service to learn more or send an enquiry.</p>
        </div>
        <div class="row g-4">
            <?php $services = [
                ['Card Protection Plan (CPP)', 'bi-shield-check', 'pink', 'Understand protection-plan information and request assistance with related enquiries.', 'Card Protection Plan', 'Explore Protection', 'Send Enquiry'],
                ['Rewards & Cashback', 'bi-gift', 'gold', 'Discover reward programmes, cashback information and available promotional benefits.', 'Rewards & Cashback Enquiry', 'Explore Rewards', 'View Offers'],
                ['Card Limit & Upgrade', 'bi-graph-up-arrow', 'green', 'Submit an enquiry regarding available card limit upgrade information.', 'Card Limit Upgrade Enquiry', 'Request Upgrade', 'Learn More'],
                ['Apply & Track Card', 'bi-credit-card', 'blue', 'Get application guidance and learn how to track through an authorized service.', 'Card Application Assistance', 'Apply Now', 'Track Application'],
                ['Transaction Management', 'bi-arrow-left-right', 'purple', 'Find guidance for transaction history, failed payments and dispute assistance.', 'Transaction Enquiry', 'Transaction Help', 'Report Enquiry'],
                ['Card Settings & Controls', 'bi-sliders', 'teal', 'Explore general information about card controls and notification preferences.', 'Credit Card Service Enquiry', 'Explore Settings', 'Get Support'],
                ['Billing & Payments', 'bi-receipt', 'orange', 'Get information about billing statements, payment options and assistance.', 'Credit Card Service Enquiry', 'Payment Help', 'Billing Enquiry'],
                ['Customer Support', 'bi-headset', 'rose', 'Connect with the configured support team for service-related questions.', 'Other', 'Help Center', 'Contact Support']
            ];
            foreach ($services as $s): ?>
                <div class="col-md-6">
                    <article class="service-card">
                        <div class="service-icon <?= h($s[2]) ?>"><i class="bi <?= h($s[1]) ?>"></i>
                        </div>
                        <h3><?= h($s[0]) ?></h3>
                        <p>
                            <?= h($s[3]) ?></p>
                        <div class="card-actions">
                            <a class="btn btn-primary btn-sm" href="application.php?type=<?= rawurlencode($s[4]) ?>"><?= h($s[5]) ?>
                            </a>
                            <a class="btn btn-outline-primary btn-sm" href="application.php?type=<?= rawurlencode($s[4]) ?>"><?= h($s[6]) ?>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section-pad soft-bg" id="plans">
    <div class="container">
        <div class="section-heading text-center">
            <span class="section-tag">CARD CARE INFORMATION</span>
            <h2 class="section-title">Card Protection <em>Plans</em></h2>
            <p class="muted">Plan names are informational. Confirm actual coverage, eligibility, terms and pricing with the authorized provider.</p>
        </div>
        <div class="row g-4">
            <?php $plans = [['Basic Protection', 'Basic protection information and support guidance', ['General plan information', 'Protection-related enquiry help', 'Customer support information']], ['Standard Protection', 'More information about protection topics and assistance', ['Extended protection information', 'Transaction safety guidance', 'Enquiry assistance']], ['Premium Protection', 'Explore available premium support information', ['Premium plan information', 'Additional support options', 'Dedicated enquiry request']]];
            foreach ($plans as $i => $p): ?>
                <div class="col-lg-4">
                    <article class="plan-card <?= $i === 1 ? 'featured' : '' ?>">
                        <div class="plan-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <?php if ($i === 1): ?>
                            <span class="recommended">FEATURED INFORMATION</span>
                        <?php endif; ?>
                        <h3><?= h($p[0]) ?></h3>
                        <p><?= h($p[1]) ?></p>
                        <ul>
                            <?php foreach ($p[2] as $benefit): ?>
                                <li>
                                    <i class="bi bi-check2"></i><?= h($benefit) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="plan-price">Contact for Details</div>
                        <a class="btn btn-primary w-100" href="application.php?type=Card%20Protection%20Plan&plan=<?= rawurlencode($p[0]) ?>">Send Enquiry</a>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section-pad" id="features">
    <div class="container">
        <div class="section-heading text-center">
            <span class="section-tag">WHY USE Aster Card Demo</span>
            <h2 class="section-title">Designed around <em>convenience</em></h2>
        </div>
        <div class="row g-4">
            <?php $features = [['bi-shield-check', 'Privacy-conscious Enquiries', 'We request only the details needed to respond to your enquiry.'], ['bi-file-earmark-text', 'Application Assistance', 'Find clear guidance for common service and application questions.'], ['bi-chat-dots', 'Enquiry Support', 'Send your request through a simple, accessible form.'], ['bi-phone', 'Digital Convenience', 'Explore service information across mobile, tablet and desktop.'], ['bi-headset', 'Customer Support', 'Share your preferred contact method for follow-up.'], ['bi-search', 'Application Follow-up', 'Provide a reference number when you need help with an existing request.']];
            foreach ($features as $f): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card"><i class="bi <?= h($f[0]) ?>"></i>
                        <h3><?= h($f[1]) ?></h3>
                        <p><?= h($f[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="contact-cta">
    <div class="container">
        <div><span class="section-tag">NEED ASSISTANCE?</span>
            <h2>Let's help you find the <em>right information.</em></h2>
            <p>Send a service enquiry and tell us how we can assist.</p>
        </div><a class="btn btn-light" href="application.php">Start an Enquiry <i class="bi bi-arrow-right"></i></a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>