<?php include 'includes/header.php'; ?>

<!-- Styles for Floating Messenger Button -->
<style>
    .floating-message-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: #0084ff; /* Facebook Messenger Blue */
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        z-index: 10000; /* High z-index to stay on top */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 2px solid rgba(255,255,255,0.2);
        cursor: pointer;
    }
    
    .floating-message-btn:hover {
        transform: scale(1.1) translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,132,255,0.6);
    }
    
    .floating-message-btn svg {
        width: 32px;
        height: 32px;
        fill: white;
        stroke: none;
    }

    /* Mobile adjustment */
    @media (max-width: 768px) {
        .floating-message-btn {
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
        }
        .floating-message-btn svg {
            width: 26px;
            height: 26px;
        }
    }
</style>

    <!-- Header (Navigation) -->
    <header>
        <nav class="container">
            <a href="#" class="logo">
                <img src="logo.jpg" alt="Penny Write Logo">
                <span class="logo-text">PennyWrite</span>
            </a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#games">Games</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="nav-actions">
                <button class="mobile-menu-btn" aria-label="Toggle Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>
        <!-- Mobile Menu -->
        <div class="mobile-menu">
            <ul class="mobile-nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#games">Games</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#rules">Rules</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-overlay"></div>
        <div class="container relative z-10">
            <div class="hero-content">
                <h1>Experience <span class="text-gradient">Premium</span> Casino Games</h1>
                <p>Join thousands of players enjoying our exciting collection of games with instant payouts and 24/7 support.</p>
                
                <div class="btn-group">
                    <a href="#games" class="btn btn-outline glow-effect">View Games</a>
                    <button id="hero-calculator-btn" class="btn btn-outline">Cashout Calc</button>
                    <a href="vip_login.php" class="btn btn-gold pulse">VIP Daily Spin</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Games Section -->
    <section class="section" id="games">
        <div class="container">
            <div class="section-title">
                <h2>Popular Games</h2>
                <p>Choose from our wide selection of exciting casino games</p>
            </div>
            <div class="games-grid" id="games-grid">
                <!-- Skeleton Loader -->
                <article class="game-card skeleton"><div class="skeleton-img"></div><div class="skeleton-info"><div class="skeleton-title"></div><div class="skeleton-text"></div><div class="skeleton-btn"></div></div></article>
                <article class="game-card skeleton"><div class="skeleton-img"></div><div class="skeleton-info"><div class="skeleton-title"></div><div class="skeleton-text"></div><div class="skeleton-btn"></div></div></article>
                <article class="game-card skeleton"><div class="skeleton-img"></div><div class="skeleton-info"><div class="skeleton-title"></div><div class="skeleton-text"></div><div class="skeleton-btn"></div></div></article>
                <article class="game-card skeleton"><div class="skeleton-img"></div><div class="skeleton-info"><div class="skeleton-title"></div><div class="skeleton-text"></div><div class="skeleton-btn"></div></div></article>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="section bg-darker" id="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>How It Works</h2>
                <p>Get started in just a few simple steps</p>
                <div class="vip-promo">
                    <p>Approved players can access our <strong>VIP Daily Spin</strong> to win freeplay & cash.</p>
                    <a href="vip_login.php" class="link-gold">Login / Request VIP &rarr;</a>
                </div>
            </div>
            <div class="steps-container">
                <div class="step">
                    <div class="step-icon">1</div>
                    <h3>Create Account</h3>
                    <p>Sign up in less than a minute</p>
                </div>
                <div class="step">
                    <div class="step-icon">2</div>
                    <h3>Make Deposit</h3>
                    <p>Choose from secure payment methods</p>
                </div>
                <div class="step">
                    <div class="step-icon">3</div>
                    <h3>Start Playing</h3>
                    <p>Enjoy your favorite games instantly</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rules Section -->
    <section class="section" id="rules">
        <div class="container">
            <div class="section-title">
                <h2>Rules & Guidelines</h2>
                <p>Please follow our rules for a safe gaming experience</p>
            </div>
            <div class="rules-container">
                <div class="rule-card">
                    <div class="rule-header"><span class="rule-num">01</span><h3>Age Restriction</h3></div>
                    <p>You must be at least 18 years old to play. By using our platform, you confirm you meet this requirement.</p>
                </div>
                <div class="rule-card">
                    <div class="rule-header"><span class="rule-num">02</span><h3>Fair Play</h3></div>
                    <p>We strictly prohibit cheating, bots, or exploitation. Violations result in immediate suspension.</p>
                </div>
                <div class="rule-card">
                    <div class="rule-header"><span class="rule-num">03</span><h3>Account Security</h3></div>
                    <p>Keep credentials secure. You are responsible for all activities under your account.</p>
                </div>
                <div class="rule-card">
                    <div class="rule-header"><span class="rule-num">04</span><h3>Payments</h3></div>
                    <p>All deposits and withdrawals are final. Double-check all details before confirming.</p>
                </div>
                <div class="rule-card">
                    <div class="rule-header"><span class="rule-num">05</span><h3>Cashout Policy</h3></div>
                    <p>Cashout winnings within 48 hours. Late cashouts are subject to a 20% payout limit.</p>
                </div>
                 <div class="rule-card">
                    <div class="rule-header"><span class="rule-num">06</span><h3>Responsible Gaming</h3></div>
                    <p>Play within limits. Set limits or self-exclude if needed. Stop when the fun stops.</p>
                 </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section bg-darker" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>Player Reviews</h2>
                <p>See what our community is saying</p>
            </div>
            <div class="testimonials-container">
                <button class="scroll-btn left" aria-label="Scroll left">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                </button>
                <div class="testimonials-scroll">
                    <div class="testimonial">
                        <div class="stars">★★★★★</div>
                        <p>"Amazing selection of games and instant payouts! I've been playing here for months and never had any issues."</p>
                        <div class="testimonial-author"><strong>John D.</strong><span>Regular Player</span></div>
                    </div>
                    <div class="testimonial">
                        <div class="stars">★★★★★</div>
                        <p>"Best customer service. The team is always helpful and responsive to any questions I have."</p>
                        <div class="testimonial-author"><strong>Sarah M.</strong><span>VIP Member</span></div>
                    </div>
                    <div class="testimonial">
                        <div class="stars">★★★★★</div>
                        <p>"I love trying out new slots and the graphics are top-notch. Definitely my go-to casino now."</p>
                        <div class="testimonial-author"><strong>Mike T.</strong><span>Regular Player</span></div>
                    </div>
                    <div class="testimonial">
                        <div class="stars">★★★★☆</div>
                        <p>"Fast payouts and fair games. Skeptical at first but they've proven to be trustworthy."</p>
                        <div class="testimonial-author"><strong>Emily R.</strong><span>New Player</span></div>
                    </div>
                    <div class="testimonial">
                        <div class="stars">★★★★★</div>
                        <p>"The VIP program is amazing! The rewards and bonuses keep getting better."</p>
                        <div class="testimonial-author"><strong>David K.</strong><span>VIP Member</span></div>
                    </div>
                    <div class="testimonial">
                        <div class="stars">★★★★★</div>
                        <p>"I love the live dealer games. Professional dealers and excellent streaming quality."</p>
                        <div class="testimonial-author"><strong>Lisa P.</strong><span>Regular Player</span></div>
                    </div>
                </div>
                <button class="scroll-btn right" aria-label="Scroll right">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>
            <div class="testimonial-dots"></div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Contact Us</h2>
                <p>24/7 Support available via chat or email</p>
            </div>
            <div class="contact-grid">
                <div class="contact-cards">
                    <a href="https://wa.me/+19893123454" target="_blank" class="contact-method whatsapp">
                        <div class="icon-wrapper"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></div>
                        <h3>WhatsApp</h3><span>Chat Now &rarr;</span>
                    </a>
                    <a href="https://t.me/@casinovegasslot" target="_blank" class="contact-method telegram">
                        <div class="icon-wrapper"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.2 2.1L2.9 10.7c-1.2.5-1.2 1.1-.2 1.3l4.1 1.3 1.9 6.1c.1.3.6.4.9.2l2.8-2.2 4.6 3.5c.8.6 1.4.3 1.6-.7l2.8-13.3c.3-1.3-.5-1.9-1.4-1.5z"></path><path d="M9.9 14.8l8.5-8.3"></path></svg></div>
                        <h3>Telegram</h3><span>Join Channel &rarr;</span>
                    </a>
                    <a href="https://www.facebook.com/profile.php?id=61579766518879" target="_blank" class="contact-method facebook">
                        <div class="icon-wrapper"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></div>
                        <h3>Facebook</h3><span>Follow Us &rarr;</span>
                    </a>
                </div>
                <div class="contact-form-wrapper">
                    <form class="contact-form">
                        <h3>Send a Message</h3>
                        <div class="input-group">
                            <input type="text" placeholder="Your Name" required>
                            <input type="email" placeholder="Your Email" required>
                        </div>
                        <textarea placeholder="How can we help?" rows="4" required></textarea>
                        <button type="submit" class="btn btn-primary w-full">Send Message</button>
                    </form>
                    <div class="contact-info-text">
                        <p><strong>Email:</strong> pennywrite@gmail.com</p>
                        <p><strong>Phone:</strong> (989) 312-3454</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <img src="logo.jpg" alt="Penny Write" loading="lazy">
                        <span>PennyWrite</span>
                    </div>
                    <p>The premium destination for online gaming entertainment.</p>
                </div>
                <div class="footer-links">
                    <h4>Navigate</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#games">Games</a></li>
                        <li><a href="#vip">VIP Access</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#rules">Rules</a></li>
                        <li><a href="#how-it-works">FAQ</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 PennyWrite. All rights reserved.</p>
                <div class="legal-links">
                    <a href="#">Terms</a>
                    <a href="#">Privacy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Calculator Modal -->
    <div id="calculator-modal" class="modal" aria-hidden="true">
        <div class="modal-content">
            <button class="close-btn" aria-label="Close">&times;</button>
            <h2>Cashout Calculator</h2>
            
            <div class="tabs">
                <button class="tab-btn active" data-tab="regular">Regular</button>
                <button class="tab-btn" data-tab="referral">Referral</button>
                <button class="tab-btn" data-tab="freeplay">Freeplay</button>
            </div>
            
            <div class="tab-content">
                <!-- Regular -->
                <div class="tab-pane active" id="regular-tab">
                    <div class="form-group">
                        <label for="regular-deposit">Deposit Amount ($):</label>
                        <input type="number" id="regular-deposit" class="form-control" min="1" value="100">
                    </div>
                    <div class="form-group">
                        <label for="regular-winnings">Current Winnings ($):</label>
                        <input type="number" id="regular-winnings" class="form-control" min="1" value="500">
                    </div>
                    <button id="calculate-regular" class="btn btn-primary w-full">Calculate Payout</button>
                    <div class="results">
                        <div class="result-row"><span>Min Cashout:</span><span id="regular-min">$300.00</span></div>
                        <div class="result-row"><span>Max Cashout:</span><span id="regular-max">$1,000.00</span></div>
                        <div class="result-row highlight"><strong>Payout:</strong><strong id="regular-final" class="text-gold">$500.00</strong></div>
                    </div>
                </div>
                <!-- Referral -->
                <div class="tab-pane" id="referral-tab">
                    <div class="form-group">
                        <label for="referral-deposit">Deposit Amount ($):</label>
                        <input type="number" id="referral-deposit" class="form-control" min="1" value="100">
                    </div>
                    <div class="form-group">
                        <label for="referral-winnings">Current Winnings ($):</label>
                        <input type="number" id="referral-winnings" class="form-control" min="1" value="500">
                    </div>
                    <button id="calculate-referral" class="btn btn-primary w-full">Calculate Payout</button>
                    <div class="results">
                        <div class="result-row"><span>Min Cashout:</span><span id="referral-min">$400.00</span></div>
                        <div class="result-row"><span>Max Cashout:</span><span id="referral-max">$800.00</span></div>
                        <div class="result-row highlight"><strong>Payout:</strong><strong id="referral-final" class="text-gold">$500.00</strong></div>
                    </div>
                </div>
                <!-- Freeplay -->
                <div class="tab-pane" id="freeplay-tab">
                    <div class="form-group">
                        <label for="freeplay-deposits">Deposits Made:</label>
                        <select id="freeplay-deposits" class="form-control">
                            <option value="3">3 Deposits</option>
                            <option value="5">5+ Deposits</option>
                        </select>
                    </div>
                    <button id="calculate-freeplay" class="btn btn-primary w-full">Calculate Payout</button>
                    <div class="results">
                        <div class="result-row highlight"><strong>Max Payout:</strong><strong id="freeplay-payout" class="text-gold">$10.00</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Floating Message Button -->
    <a href="https://m.me/61579766518879" class="floating-message-btn" target="_blank" title="Message Us">
        <svg viewBox="0 0 24 24" fill="white" stroke="none">
            <path d="M12 2C6.48 2 2 6.03 2 11C2 13.66 3.39 16.04 5.55 17.59V22L9.41 19.88C10.24 20.11 11.11 20.22 12 20.22C17.52 20.22 22 16.19 22 11C22 5.81 17.52 2 12 2ZM13.19 14.59L10.74 12.04L5.94 14.59L11.23 8.96L13.68 11.51L18.48 8.96L13.19 14.59Z" />
        </svg>
    </a>

    <!-- Scripts with Versioning -->
    <script src="<?= asset('js/calculator.js') ?>"></script>
    <script src="<?= asset('js/testimonials.js') ?>"></script>
    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
<?php include 'includes/footer.php'; ?>