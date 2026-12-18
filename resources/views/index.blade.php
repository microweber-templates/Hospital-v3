@extends('templates.base::layouts.master')

@section('head')
<style>
    body.Hospital .navigation-holder,
    body.Hospital #footer-layout,
    body.Hospital .mw-powered-by { display: none !important; }
    .clinic { color: #243044; background: #fff; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .clinic h1, .clinic h2, .clinic h3, .clinic p, .clinic a, .clinic li, .clinic label, .clinic button { font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .clinic a { text-decoration: none; }
    .clinic-header { background: #fff; border-bottom: 1px solid #e8eef2; position: sticky; top: 0; z-index: 5; }
    .clinic-bar { max-width: 1120px; margin: 0 auto; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .clinic-wordmark { color: #147a86; font-weight: 800; font-size: 22px; }
    .clinic-nav { display: flex; gap: 18px; list-style: none; margin: 0; padding: 0; }
    .clinic-nav a { color: #243044; font-size: 15px; }
    .clinic-btn { display: inline-block; background: #147a86; color: #fff; border: 0; padding: 12px 18px; font-weight: 700; }
    .clinic-btn:hover { background: #0f616b; color: #fff; }
    .clinic-hero { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; max-width: 1120px; margin: 0 auto; padding: 56px 20px; }
    .clinic-hero h1 { font-size: 42px; line-height: 1.15; margin: 0 0 14px; color: #16324a; }
    .clinic-hero p { color: #5c6b7a; margin: 0 0 18px; }
    .clinic-hero img { width: 100%; height: 360px; object-fit: cover; }
    .clinic-features { background: #f4f8f9; padding: 48px 20px; }
    .clinic-grid { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .clinic-card { background: #fff; padding: 18px; }
    .clinic-card img { width: 100%; height: 160px; object-fit: cover; display: block; margin-bottom: 12px; }
    .clinic-card h3 { margin: 0 0 8px; font-size: 18px; }
    .clinic-card p { margin: 0; color: #5c6b7a; line-height: 1.5; font-size: 14px; }
    .clinic-mission { text-align: center; padding: 72px 20px; background: #12343c; color: #fff; }
    .clinic-mission h2 { color: #fff; font-size: 32px; max-width: 680px; margin: 0 auto 12px; }
    .clinic-care { max-width: 1120px; margin: 0 auto; padding: 48px 20px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .clinic-care h3 { margin: 0 0 8px; font-size: 18px; }
    .clinic-care p { margin: 0; color: #5c6b7a; font-size: 14px; line-height: 1.5; }
    .clinic-team, .clinic-blog, .clinic-reviews { padding: 20px 20px 48px; }
    .clinic-team h2, .clinic-blog h2, .clinic-reviews h2, .clinic-form h2 { text-align: center; margin: 0 0 22px; }
    .clinic-docs { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
    .clinic-docs img { width: 100%; height: 220px; object-fit: cover; }
    .clinic-docs h3 { margin: 10px 0 0; font-size: 16px; }
    .clinic-docs p { margin: 0; color: #147a86; font-size: 14px; }
    .clinic-form { background: #f4f8f9; padding: 56px 20px; }
    .clinic-fields { max-width: 640px; margin: 0 auto; display: grid; gap: 10px; }
    .clinic-fields input, .clinic-fields textarea { width: 100%; border: 1px solid #cfd8de; padding: 10px; font: inherit; }
    .clinic-posts { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .clinic-posts article { border: 1px solid #e6eef2; padding: 16px; }
    .clinic-posts h3 { margin: 0 0 8px; font-size: 18px; }
    .clinic-quotes { max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .clinic-quotes article { background: #f7fbfb; padding: 18px; }
    .clinic-footer { background: #12343c; color: #e7f2f3; padding: 36px 20px; }
    .clinic-footer-bar { max-width: 1120px; margin: 0 auto; display: flex; justify-content: space-between; gap: 16px; }
    .clinic-footer a { color: #fff; }
    .clinic-footer ul { display: flex; gap: 14px; list-style: none; margin: 10px 0 0; padding: 0; }
    .clinic-copy { margin: 0; text-align: center; background: #f4f8f9; color: #6b7c88; padding: 12px; font-size: 13px; }
    @media (max-width: 800px) {
        .clinic-bar, .clinic-hero, .clinic-grid, .clinic-care, .clinic-docs, .clinic-posts, .clinic-quotes, .clinic-footer-bar { display: block; }
        .clinic-hero h1 { font-size: 32px; }
        .clinic-card, .clinic-docs img, .clinic-posts article { margin-top: 12px; }
    }
</style>
@endsection

@section('content')
<div class="clinic" id="top">
    <header class="clinic-header">
        <div class="clinic-bar">
            <a class="clinic-wordmark" href="#top">Hospital</a>
            <nav aria-label="Primary">
                <ul class="clinic-nav">
                    <li><a href="#about">About</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#doctors">Doctors</a></li>
                    <li><a href="#blog">Blog</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                </ul>
            </nav>
            <a class="clinic-btn" href="#reserve">Request a Reservation</a>
        </div>
    </header>

    <section class="clinic-hero" id="about">
        <div>
            <h1>We are providing best and affordable heath care</h1>
            <p>London, Main Steed 1</p>
            <a class="clinic-btn" href="#features">Learn More</a>
        </div>
        <img src="{{ template_asset('img/clinic/hero-clinic.jpg') }}" alt="Clinicians in a bright hospital corridor">
    </section>

    <section class="clinic-features" id="features">
        <div class="clinic-grid">
            <article class="clinic-card">
                <img src="{{ template_asset('img/clinic/doctors-hall.jpg') }}" alt="Medical staff in the clinic">
                <h3>Professional Medicine</h3>
                <p>I can change any and everything in my life by simply changing myself. This puts me in the driving seat of my life and makes the care plan clear.</p>
            </article>
            <article class="clinic-card">
                <img src="{{ template_asset('img/clinic/doc-portrait.jpg') }}" alt="Portrait of a clinic doctor">
                <h3>Qualified Doctors</h3>
                <p>Replenish him third creature and meat blessed void a fruit gathered you're behold had seed.</p>
            </article>
            <article class="clinic-card">
                <img src="{{ template_asset('img/clinic/emergency.jpg') }}" alt="Emergency bay in the hospital">
                <h3>Emergency Cases</h3>
                <p>Replenish him third creature and meat blessed void a fruit gathered you're behold had seed.</p>
            </article>
            <article class="clinic-card">
                <img src="{{ template_asset('img/clinic/doctors-hall.jpg') }}" alt="Professional clinic staff">
                <h3>Professional Staff</h3>
                <p>Replenish him third creature and meat blessed void a fruit gathered you're behold had seed.</p>
            </article>
            <article class="clinic-card">
                <img src="{{ template_asset('img/clinic/ambulance.jpg') }}" alt="Clinic van at the hospital entrance">
                <h3>Own Ambulance</h3>
                <p>Replenish him third creature and meat blessed void a fruit gathered you're behold had seed.</p>
            </article>
            <article class="clinic-card">
                <img src="{{ template_asset('img/clinic/children-ward.jpg') }}" alt="Quiet children's ward">
                <h3>Children's Ward</h3>
                <p>Replenish him third creature and meat blessed void a fruit gathered you're behold had seed.</p>
            </article>
            <article class="clinic-card">
                <img src="{{ template_asset('img/clinic/icu-room.jpg') }}" alt="Intensive care room">
                <h3>Intensive Care Unit</h3>
                <p>Replenish him third creature and meat blessed void a fruit gathered you're behold had seed.</p>
            </article>
        </div>
    </section>

    <section class="clinic-mission">
        <h2>Our Mission Is to Support the Good Health and Live!</h2>
        <a class="clinic-btn" href="#reserve">Learn more</a>
    </section>

    <section class="clinic-care">
        <article>
            <h3>Physical therapy</h3>
            <p>With us you will receive the best treatment, diagnosis and attention. We care for our patients as our loved ones.</p>
        </article>
        <article>
            <h3>Pediatric Services</h3>
            <p>With us you will receive the best treatment, diagnosis and attention. We care for our patients as our loved ones.</p>
        </article>
        <article>
            <h3>Healthcare Center</h3>
            <p>With us you will receive the best treatment, diagnosis and attention. We care for our patients as our loved ones.</p>
        </article>
        <article>
            <h3>Diagnostic Center</h3>
            <p>With us you will receive the best treatment, diagnosis and attention. We care for our patients as our loved ones.</p>
        </article>
    </section>

    <section class="clinic-team" id="doctors">
        <h2>Our Best Team</h2>
        <div class="clinic-docs">
            <article>
                <img src="{{ template_asset('img/clinic/doc-portrait.jpg') }}" alt="Clinic physician">
                <h3>Dr. Juan Anato</h3>
                <p>Cardiologists</p>
            </article>
            <article>
                <img src="{{ template_asset('img/clinic/doc-portrait-2.jpg') }}" alt="Clinic specialist">
                <h3>Dr. Bertha Farmer</h3>
                <p>Dental Specialist</p>
            </article>
            <article>
                <img src="{{ template_asset('img/clinic/doc-portrait-3.jpg') }}" alt="Clinic psychologist">
                <h3>Dr. Jonathon Deo</h3>
                <p>Psychologist</p>
            </article>
            <article>
                <img src="{{ template_asset('img/clinic/doc-portrait-4.jpg') }}" alt="Clinic gastroenterologist">
                <h3>Dr. Nell Robertson</h3>
                <p>Gastroenterologists</p>
            </article>
        </div>
    </section>

    <section class="clinic-form" id="reserve">
        <h2>Request a Reservation</h2>
        <form class="clinic-fields" action="#reserve" method="get">
            <label for="clinic-name">Full Name</label>
            <input id="clinic-name" name="name" type="text">
            <label for="clinic-email">Email</label>
            <input id="clinic-email" name="email" type="email">
            <label for="clinic-phone">Phone Number</label>
            <input id="clinic-phone" name="phone" type="text">
            <label for="clinic-message">Message</label>
            <textarea id="clinic-message" name="message" rows="4"></textarea>
            <button class="clinic-btn" type="submit">Send</button>
        </form>
    </section>

    <section class="clinic-blog" id="blog">
        <h2>Our Latest Blog Posts</h2>
        <div class="clinic-posts">
            <article>
                <h3>NFT In Healthcare: How Patients Could Monetise Their Health Data</h3>
                <p>01/18/2022 10:53 am</p>
            </article>
            <article>
                <h3>Future of Pharma</h3>
                <p>01/18/2022 10:49 am</p>
            </article>
            <article>
                <h3>World Mental Health Day 2021: mental health in an unequal world</h3>
                <p>01/18/2022 10:47 am</p>
            </article>
        </div>
    </section>

    <section class="clinic-reviews" id="reviews">
        <h2>Reviews</h2>
        <div class="clinic-quotes">
            <article>
                <p>We are recommend it! We visited the health facility and were examined carefully and the attitude is really special.</p>
                <h3>Sara Clark</h3>
            </article>
            <article>
                <p>I recommend this clinic for treatment and prevention. We visited the health facility and were examined carefully and the attitude is really special. I can safely recommend that you trust them.</p>
                <h3>Gabriela Huston</h3>
            </article>
        </div>
    </section>

    <footer class="clinic-footer">
        <div class="clinic-footer-bar">
            <div>
                <strong>Hospital</strong>
                <p>London, Main Steed 1</p>
            </div>
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#doctors">Doctors</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#reviews">Reviews</a></li>
            </ul>
        </div>
    </footer>
    <p class="clinic-copy">© All Rights Reserved. Hospital</p>
</div>
@endsection
