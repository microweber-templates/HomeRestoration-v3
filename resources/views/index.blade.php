<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home Restoration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;700&family=Source+Sans+3:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ template_asset('css/restoration.css') }}?v=6">
</head>
<body class="HomeRestoration">
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="#top">Home Restoration</a>
            <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>
            <nav class="nav" id="site-nav" aria-label="Primary">
                <a href="#top">Home</a>
                <a href="#services">Services</a>
                <a href="#portfolio">Portfolio</a>
                <a href="#reviews">Reviews</a>
                <a href="#phases">Phases</a>
                <a href="#contacts">Contacts</a>
            </nav>
        </div>
    </header>

    <main id="top">
        <section class="hero" style="background-image:url('{{ template_asset('img/renovation/depositphotos-358500.webp') }}')">
            <div class="hero-overlay"></div>
            <div class="wrap">
                <h1>Home renovation services<br>with a 5-year guarantee</h1>
                <p class="sub">We carry out renovations of houses, flats, and offices</p>
                <a class="btn" href="#contacts">Calculate your project</a>
                <p class="place"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#fff" d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>Sofia, Bulgaria</p>
            </div>
        </section>

        <section class="services" id="services">
            <div class="wrap">
                <h2>Our renovation services</h2>
                <p class="lede">We offer three basic plans of repair processes. All building materials, reconstruction, and cleaning are included in each plan</p>
                <div class="plans">
                    <article class="plan">
                        <img src="{{ template_asset('img/renovation/icon-rooms.png') }}" alt="">
                        <h3>Rooms renovation from<br>20 €/m²</h3>
                        <p>Meet with our cost consultant to estimate the cost of the full works and materials. On the same day, we will decide upon the timescale.</p>
                    </article>
                    <article class="plan">
                        <img src="{{ template_asset('img/renovation/icon-overhaul.png') }}" alt="">
                        <h3>Complete overhaul from<br>50 €/m²</h3>
                        <p>Free design projects, building materials, and works are included. On the same day, we will arrange the timescale of the working process</p>
                    </article>
                    <article class="plan">
                        <img src="{{ template_asset('img/renovation/icon-design.png') }}" alt="">
                        <h3>Individual design from<br>70 €/m²</h3>
                        <p>Free consultation with our designers, building materials, and timescales are included. Additionally, you will get a full list of the overhaul works.</p>
                    </article>
                </div>
                <p><a class="btn solid" href="#contacts">Calculate your project</a></p>
            </div>
        </section>

        <section class="works" id="portfolio">
            <div class="wrap">
                <h2>Our works</h2>
                <p class="lede">See our gallery to check out the works we are most proud of</p>
                <div class="gallery">
                    <img src="{{ template_asset('img/renovation/gallery-1.jpg') }}" alt="">
                    <img src="{{ template_asset('img/renovation/gallery-2.jpg') }}" alt="">
                    <img src="{{ template_asset('img/renovation/gallery-3.jpg') }}" alt="">
                    <img src="{{ template_asset('img/renovation/gallery-4.jpg') }}" alt="">
                    <img src="{{ template_asset('img/renovation/gallery-5.jpg') }}" alt="">
                    <img src="{{ template_asset('img/renovation/gallery-6.jpg') }}" alt="">
                    <img src="{{ template_asset('img/renovation/gallery-7.jpg') }}" alt="">
                    <img src="{{ template_asset('img/renovation/gallery-8.jpg') }}" alt="">
                </div>
            </div>
        </section>

        <section class="reviews" id="reviews">
            <div class="wrap">
                <h2>Reviews</h2>
                <div class="review-grid">
                    <article class="review">
                        <img src="{{ template_asset('img/renovation/review-1.jpg') }}" alt="">
                        <h3>Wilma Hover</h3>
                        <p class="role">Example Inc. · Creator</p>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                    </article>
                    <article class="review">
                        <img src="{{ template_asset('img/renovation/review-2.jpg') }}" alt="">
                        <h3>Hattie Nelson</h3>
                        <p class="role">Example Inc. · Game Designer</p>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                    </article>
                    <article class="review">
                        <img src="{{ template_asset('img/renovation/review-3.jpg') }}" alt="">
                        <h3>John Doe</h3>
                        <p class="role">Example Inc. · Social Media Ninja</p>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                    </article>
                    <article class="review">
                        <img src="{{ template_asset('img/renovation/review-4.jpg') }}" alt="">
                        <h3>Mark Brown</h3>
                        <p class="role">Example Inc. · Social Media Ninja</p>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="why" id="why">
            <div class="wrap">
                <h2>Why choose us?</h2>
                <p class="lede">Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
                <div class="reasons">
                    <article>
                        <h3>Price is fixed</h3>
                        <p>Works price is fixed. We plan out the works and the costs the day of the consultation.</p>
                    </article>
                    <article>
                        <h3>Design projet</h3>
                        <p>We can realize your own design project, or use the services of our designers.</p>
                    </article>
                    <article>
                        <h3>Guarantee documents</h3>
                        <p>All renovation works and materials are under a 5-year guarantee.</p>
                    </article>
                    <article>
                        <h3>Quality of materials</h3>
                        <p>We carry out the purchasing and delivery. We work with the best suppliers: KNAUF, ABB, and BIOFA.</p>
                    </article>
                    <article>
                        <h3>Best professionals</h3>
                        <p>Division of labour is great – that’s why every project is developed by a subject matter specialist.</p>
                    </article>
                    <article>
                        <h3>Separate phase payment</h3>
                        <p>All works consist of 4 main phases. You approve and pay for each phase separately.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="price-band" id="contacts">
            <div class="wrap">
                <h2>Calculate your project price for free</h2>
                <p class="intro">Our consultant will get in touch with you to arrange a convenient time for a visit. On the same day, we will arrange the timescale and the cost plan for your project</p>
                <form action="#" method="post" onsubmit="return false">
                    <div class="pair">
                        <div class="field">
                            <label for="quote-name">Name</label>
                            <input id="quote-name" type="text" name="name" placeholder="Name">
                        </div>
                        <div class="field">
                            <label for="quote-email">Email</label>
                            <input id="quote-email" type="email" name="email" placeholder="Email">
                        </div>
                    </div>
                    <div class="field msg">
                        <label for="quote-message">Message</label>
                        <textarea id="quote-message" name="message" rows="4" placeholder="Message"></textarea>
                    </div>
                    <button class="btn solid" type="submit">Send</button>
                </form>
                <p class="addr">6100 Your address here<br>Palo Alto, CA</p>
            </div>
        </section>

        <section class="phases" id="phases">
            <div class="wrap">
                <h2 class="phases-title">Phases of our works</h2>
                <div class="timeline">
                    <h2 class="timeline__item timeline__item--year"></h2>
                    <div class="timeline__item">
                        <h3 class="timeline__title">Your request</h3>
                        <p class="timeline__description">Leave a request, and our consultant will arrange to visit you and create the works plan.</p>
                    </div>
                    <h2 class="timeline__item timeline__item--year"></h2>
                    <div class="timeline__item">
                        <h3 class="timeline__title">Сost calculation</h3>
                        <p class="timeline__description">We'll generate a bill and a Job pack and will send it to you for the approval.</p>
                    </div>
                    <h2 class="timeline__item timeline__item--year"></h2>
                    <div class="timeline__item">
                        <h3 class="timeline__title">Works</h3>
                        <p class="timeline__description">The next day, we are ready to order and deliver all necessary materials and begin the works.</p>
                    </div>
                    <h2 class="timeline__item timeline__item--year"></h2>
                    <div class="timeline__item">
                        <h3 class="timeline__title">Work approval</h3>
                        <p class="timeline__description">You accept and pay for each stage separately. The whole work process is completed in 4 stages.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq">
            <div class="wrap">
                <h2>Frequently asked questions</h2>
                <details open>
                    <summary>How much does the renovation takes?</summary>
                    <p>It depends on the type and length of the project. Our basic room renovations take approximately 3 weeks.</p>
                </details>
                <details>
                    <summary>Can a customer buy all materials?</summary>
                    <p>Yes! You can find out more about our licensing and requisitions in the "License" section of the website.</p>
                </details>
                <details>
                    <summary>Do you have license and requistitions ?</summary>
                    <p>Yes! You can find out more about our licensing and requisitions in the "License" section of the website.</p>
                </details>
                <details>
                    <summary>How much does a consultant's work cost ?</summary>
                    <p>This is a free service.</p>
                </details>
            </div>
        </section>

        <section class="visit" id="visit">
            <div class="visit-grid">
                <div>
                    <h2>Contact us:</h2>
                    <p>+12 345 6789</p>
                    <p><a href="mailto:email@yourwebsite.com">{{ 'email@yourwebsite.com' }}</a></p>
                    <p>www.yourwebsite.com</p>
                    <p>California, USA</p>
                    <p>We love to place promotions on our social networks.</p>
                    <p>To follow them and know about them follow us.</p>
                    <ul class="socials">
                        <li><a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook mdi-40px"></i></a></li>
                        <li><a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter mdi-40px"></i></a></li>
                        <li><a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin mdi-40px"></i></a></li>
                    </ul>
                </div>
                <img class="map" alt="Map of One Infinite Loop, Cupertino" src="{{ template_asset('img/map-cupertino.jpg') }}">
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <a class="brand" href="#top">Home Restoration</a>
            <nav aria-label="Footer">
                <a href="#services">Services</a>
                <a href="#portfolio">Portfolio</a>
                <a href="#reviews">Reviews</a>
                <a href="#phases">Phases</a>
                <a href="#contacts">Contacts</a>
            </nav>
            <p class="copy">© All Rights Reserved.</p>
        </div>
    </footer>
    <script>
        var toggle = document.querySelector('.nav-toggle');
        var nav = document.getElementById('site-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
    </script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.site-header');
    var btn = document.querySelector('.nav-toggle');
    var nav = document.querySelector('#site-nav');
    if (!root || !nav) return;
    function isOpen() { return nav.classList.contains('open'); }
    function closeMenu() {
        nav.classList.remove('open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</body>
</html>
