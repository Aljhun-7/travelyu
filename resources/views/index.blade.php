<x-layout>
    <!-- HERO SECTION -->
    <section id="hero">
        <video autoplay muted loop id="background-vid">
            <source src="media/home.mp4" type="video/mp4">
        </video>

        <div class="hero-content">
            <h1>Travel With Us!</h1>
            <p>Plan, Customize, and Experience Elyu Like Never Before!</p>

        </div>
    </section>

    <!-- FEATURES -->
    <section class="features">
        <h2>Why Choose TravELYU?</h2>
        <div class="feature-container">
            <div class="feature">
                <img src="media/f1.png" alt="Cost Savers">
                <h3>Cost Savers</h3>
                <p>Get the best travel deals for transport, food, and stays.</p>
            </div>

            <div class="feature">
                <img src="media/f2.png" alt="Custom Travel">
                <h3>Custom Travel Packages</h3>
                <p>Personalize your itinerary with just a few clicks.</p>
            </div>

            <div class="feature">
                <img src="media/f3.png" alt="Easy Booking">
                <h3>Hassle-Free Booking</h3>
                <p>Secure and quick online reservations anytime.</p>
            </div>
        </div>
    </section>

    <!-- SLIDER -->
    <section class="slider">
        <h2>Featured Places</h2>

        <div class="list">
            <div class="item active">
                <img src="media/img1.jpg">
                <div class="content">
                    <p>ELYU'S TOP SPOTS</p>
                    <h2>San Juan Beach</h2>
                    <p>The most popular surfing destination in La Union with vibrant nightlife.</p>
                </div>
            </div>

            <div class="item">
                <img src="media/img2.jpg">
                <div class="content">
                    <p>ELYU'S TOP SPOTS</p>
                    <h2>Poro Point Baywalk</h2>
                    <p>A scenic coastal promenade with breathtaking sunset views.</p>
                </div>
            </div>

            <div class="item">
                <img src="media/img3.webp">
                <div class="content">
                    <p>ELYU'S TOP SPOTS</p>
                    <h2>Immuki Island</h2>
                    <p>Explore natural lagoons with crystal-clear waters.</p>
                </div>
            </div>

            <div class="item">
                <img src="media/img4.JPG">
                <div class="content">
                    <p>ELYU'S TOP SPOTS</p>
                    <h2>Bahay na Bato</h2>
                    <p>An artistic stone museum showcasing local sculptures.</p>
                </div>
            </div>

            <div class="item">
                <img src="media/img5.jpg">
                <div class="content">
                    <p>ELYU'S TOP SPOTS</p>
                    <h2>Thunderbird Resort</h2>
                    <p>A Santorini-inspired luxury resort with stunning views.</p>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <div class="arrows">
            <button id="prev">&#10094;</button>
            <button id="next">&#10095;</button>
        </div>

        <!-- Thumbnails -->
        <div class="thumbnail">
            <div class="item active"><img src="media/img1.jpg"><p>San Juan Beach</p></div>
            <div class="item"><img src="media/img2.jpg"><p>Poro Point</p></div>
            <div class="item"><img src="media/img3.webp"><p>Immuki Island</p></div>
            <div class="item"><img src="media/img4.JPG"><p>Bahay na Bato</p></div>
            <div class="item"><img src="media/img5.jpg"><p>Thunderbird Resort</p></div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-container">
            <div class="col">
                <img class="footer-logo" src="media/logo.png">
                <h3>Contact</h3>
                <p><strong>Address:</strong> Luna, La Union</p>
                <p><strong>Phone:</strong> 0912 345 678</p>
                <p><strong>Hours:</strong> Mon–Fri (7 AM - 6 PM)</p>

                <h3>Follow Us</h3>
                <div class="social-icons">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-youtube"></i>
                </div>
            </div>

            <div class="col">
                <h3>About</h3>
                <a href="about.html">About Us</a>
                <a href="contact.html">Contact Us</a>
            </div>

            <div class="col">
                <h3>My Account</h3>
                <a href="inbox.html">View Inbox</a>
                <a href="#">Log Out</a>
            </div>
        </div>

        <p class="copyright">
            © 2025 TravELYU. All Rights Reserved.
        </p>
    </footer>
</x-layout>
