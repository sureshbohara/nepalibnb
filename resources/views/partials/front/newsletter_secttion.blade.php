<section class="newsletter-section section">
    <div class="newsletter-container container">
        <div class="text-center mb-4">
            <h2 class="title">Stay Updated with NepaliBNB</h2>
            <p class="sub_title">Subscribe to our newsletter for the latest listings, promotions, and travel tips in Nepal.</p>
        </div>

        <form id="newsletterForm" method="POST">
            @csrf
            <div class="newsletter-form">
                <input type="email" name="email" class="newsletter-input" placeholder="Enter your email" aria-label="Enter your email for newsletter subscription" id="newsletterEmail">
                <button class="newsletter-btn" type="submit" aria-label="Subscribe to newsletter">Subscribe</button>
            </div>
        </form>
    </div>
</section>

