<footer class="public-footer">
    <div class="public-footer-inner">
        <div class="footer-column footer-brand-block">
            <a class="brand footer-brand" href="{{ route('home') }}">
                <img class="brand-mark" src="{{ asset('ondo-sun-mark.svg') }}" alt="">
                <span>Explore Ondo</span>
            </a>
            <p>Discover places, people and stories from Ondo City.</p>
        </div>
        <nav class="footer-column footer-nav" aria-label="Footer navigation">
            <strong>NAVIGATION</strong>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('explore.index') }}">Explore places</a>
            <a href="{{ route('about-ondo') }}">About Ondo</a>
            <a href="{{ route('people-businesses') }}">People & businesses</a>
        </nav>
        <div class="footer-column footer-contact">
            <strong>FEATURE IN ONDO</strong>
            <p>Want to advertise your business or share your story with our community?</p>
            <a href="mailto:delightadebisi056@gmail.com">delightadebisi056@gmail.com <span aria-hidden="true">↗</span></a>
        </div>
        <div class="footer-column footer-subscribe">
            <strong>SUBSCRIBE FOR UPDATES</strong>
            <p>Get local stories and new places in your inbox.</p>
            <form class="footer-subscribe-form" action="{{ route('newsletter.subscribe') }}" method="post">
                @csrf
                <label class="sr-only" for="footer-newsletter-email">Your email address</label>
                <input id="footer-newsletter-email" name="email" type="email" placeholder="Enter your email" required maxlength="255">
                <button type="submit" aria-label="Subscribe to Explore Ondo updates">↗</button>
            </form>
        </div>
        <div class="footer-bottom">
            <small class="footer-copyright">© {{ date('Y') }} Explore Ondo</small>
            <span class="footer-location">Made with care in Ondo, Nigeria</span>
            @include('partials.photo-credits')
        </div>
    </div>
</footer>
