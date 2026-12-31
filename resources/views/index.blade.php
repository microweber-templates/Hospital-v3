@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;600&display=swap" rel="stylesheet">
<style>
    body.Hospital .navigation-holder,
    body.Hospital #footer-layout,
    body.Hospital .mw-powered-by { display: none !important; }
    .clinic { color: #243044; background: #fff; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .clinic h1, .clinic h2, .clinic h3, .clinic p, .clinic a, .clinic li, .clinic label, .clinic button { font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .clinic a { text-decoration: none; }
    .clinic-header { background: #012d5e; position: relative; z-index: 5; }
    .clinic-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 0 36px; height: 62px; min-height: 62px; box-sizing: border-box; position: relative; }
    .clinic a.clinic-wordmark { color: #fff; font-family: "Jost", sans-serif; font-weight: 400; font-size: 28px; line-height: 27px; padding: 0; white-space: nowrap; }
    .clinic-nav { display: flex; gap: 4px; list-style: none; margin: 0; padding: 0; align-items: center; }
    .clinic-nav a { color: #fff; font-size: 16px; padding: 8px 12px; }
    .clinic-burger { display: none; width: 25px; height: 25px; padding: 0; border: 0; background: transparent; cursor: pointer; flex-direction: column; justify-content: center; gap: 5px; }
    .clinic-burger span { display: block; width: 25px; height: 2px; background: #fff; }
    .clinic-btn { display: inline-block; background: #3bc1f4; color: #fff; border: 0; padding: 16px 28px; font-weight: 400; font-size: 16px; }
    .clinic-btn:hover { background: #1aa8e0; color: #fff; }
    .clinic-hero { min-height: 100vh; display: flex; align-items: flex-start; justify-content: flex-start; text-align: left; color: #fff; background: #012d5e center / cover no-repeat; position: relative; font-family: "Jost", sans-serif; font-weight: 400; }
    .clinic-hero::before { content: ""; position: absolute; inset: 0; background: rgba(0, 0, 0, 0.51); }
    .clinic-hero-copy { position: relative; z-index: 1; width: 100%; max-width: none; min-width: 0; box-sizing: border-box; margin: 0; padding: 193px 20px 70px; text-align: left; }
    .clinic-hero h1, .clinic-hero p, .clinic-hero a { font-family: "Jost", sans-serif; font-weight: 400; }
    .clinic-hero h1 { color: #fff; font-size: 64px; line-height: 1.5; margin: 0 0 22px; font-weight: 400; text-align: left; }
    .clinic-hero h1 span { color: #3bc1f4; font-weight: 600; }
    .clinic-hero .clinic-btn { display: inline-flex; align-items: center; justify-content: center; width: 181px; height: 58px; padding: 0; box-sizing: border-box; }
    .clinic-hero p { color: #fff; margin: 0 0 22px; font-size: 18px; }
    .clinic-loc { margin: 48px 0 0; color: #fff; font-size: 18px; display: flex; align-items: center; gap: 8px; }
    .clinic-loc i { color: #00940d; font-size: 24px; line-height: 25px; width: 24px; height: 25px; display: inline-block; text-align: center; }
    .clinic-features { background: #fff; padding: 72px 20px 40px; text-align: center; }
    .clinic-features h2 { font-size: 52px; color: #000; margin: 0 0 12px; font-weight: 700; }
    .clinic-features .clinic-lead { max-width: 760px; margin: 0 auto 36px; color: #222; }
    .clinic-grid { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px 18px; }
    .clinic-icon { color: #3bc1f4; height: 73px; display: flex; align-items: center; justify-content: center; font-size: 72px; line-height: 1; }
    .clinic-icon i { font-size: 72px; line-height: 1; color: #3bc1f4; }
    .clinic-card h4 { margin: 18px 0 8px; font-size: 32px; font-weight: 400; color: #000; }
    .clinic-card p { margin: 0; color: #333; line-height: 1.5; }
    .clinic-offer { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; max-width: 1180px; margin: 0 auto; padding: 64px 28px; }
    .clinic-offer img { width: auto; height: auto; max-width: 100%; display: block; margin: 0 auto; object-fit: cover; }
    .clinic-offer h3 { margin: 0 0 16px; font-size: 32px; line-height: 1.25; }
    .clinic-offer h3 span { color: #4bc4f3; }
    .clinic-offer li { color: #4bc4f3; margin: 6px 0; }
    .clinic-mission { min-height: 450px; display: flex; align-items: center; text-align: left; color: #fff; background: #12343c center / cover no-repeat; padding: 72px 8vw; }
    .clinic-mission h3 { color: #fff; font-size: 44px; font-weight: 300; font-style: italic; max-width: 760px; margin: 0 0 18px; line-height: 1.25; }
    .clinic-mission img { display: block; width: 142px; height: 53px; object-fit: contain; margin: 0 0 18px; }
    .clinic-care-wrap { max-width: 1120px; margin: 0 auto; padding: 56px 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; }
    .clinic-care { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .clinic-care article { border-left: 3px solid #3bc1f4; padding-left: 14px; }
    .clinic-care h3 { margin: 0 0 8px; font-size: 20px; }
    .clinic-care p { margin: 0; color: #333; font-size: 16px; line-height: 1.5; }
    .clinic-care-wrap > img { width: auto; height: auto; max-width: 100%; display: block; margin-left: auto; }
    .clinic-team, .clinic-blog, .clinic-reviews { padding: 56px 20px; }
    .clinic-team h2, .clinic-reviews h2 { text-align: center; margin: 0 auto 12px; font-size: 36px; max-width: 760px; }
    .clinic-team > p { text-align: center; max-width: 760px; margin: 0 auto 28px; }
    .clinic-docs { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; text-align: center; }
    .clinic-docs img { width: 100%; height: auto; display: block; }
    .clinic-docs h3 { margin: 12px 0 0; font-size: 18px; color: #000; }
    .clinic-docs p { margin: 4px 0 8px; color: #333; }
    .clinic-doc-social { display: flex; justify-content: center; gap: 16px; list-style: none; margin: 8px 0 0; padding: 0; }
    .clinic-doc-social .mdi, .clinic-doc-social .mdi:before { color: rgb(59, 193, 244); font-size: 40px; line-height: 1; font-family: "Material Design Icons"; }
    .clinic-social { display: flex; gap: 12px; justify-content: center; }
    .clinic-social a { color: #012d5e; }
    .clinic-form { color: #000; background: #123 center bottom / cover no-repeat scroll; position: relative; padding: 250px 20px; }
    .clinic-form::before { content: none; }
    .clinic-form-copy { position: relative; z-index: 1; max-width: 1139px; margin: 0 auto; background: #fff; padding: 48px 40px 64px; box-sizing: border-box; }
    .clinic-form h2 { margin: 0 0 22px; color: #000; font-size: 52px; font-weight: 400; text-align: center; line-height: 1.15; }
    .clinic-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .clinic-fields label { display: block; margin: 12px 0 6px; font-size: 16px; font-weight: 400; color: #000; text-align: left; }
    .clinic-fields .wide { grid-column: 1 / -1; }
    .clinic-fields input, .clinic-fields textarea { width: 100%; border: 1px solid #000; background: #fff; color: #000; padding: 16px 12px; min-height: 56px; font-family: inherit; font-size: 16px; font-weight: 400; box-sizing: border-box; }
    .clinic-up { position: fixed; right: 30px; bottom: 70px; width: 40px; height: 40px; border: 0; padding: 0; background: rgb(59, 193, 244); color: #fff; opacity: 0.4; z-index: 99; display: none; align-items: center; justify-content: center; cursor: pointer; }
    .clinic-up svg { width: 18px; height: 18px; display: block; }
    .clinic-posts { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
    .clinic-posts img { width: 100%; height: 260px; object-fit: cover; display: block; }
    .clinic-posts h3 { margin: 8px 0; font-size: 32px; font-weight: 400; line-height: 1.2; }
    .clinic-posts h3 a { color: #3bc1f4; }
    .clinic-posts article p { margin: 0; font-size: 18px; color: #000; text-align: center; }
    .clinic-posts small { color: #666; }
    .clinic-acc { max-width: 900px; margin: 18px auto 0; border: 1px solid #3bc1f4; border-radius: 5px; background: #fff; }
    .clinic-acc + .clinic-acc { margin-top: 12px; }
    .clinic-acc summary { cursor: pointer; color: rgb(54, 204, 247); font-size: 32px; padding: 16px 20px; list-style: none; }
    .clinic-acc summary::-webkit-details-marker { display: none; }
    .clinic-acc p { margin: 0; padding: 0 20px 18px; }
    .clinic-quotes { max-width: 900px; margin: 0 auto; }
    .clinic-quotes article { padding: 18px 8px 28px; text-align: center; }
    .clinic-quotes h3 { margin: 16px 0 0; text-align: right; }
    .clinic-footer { background: #012d5e; color: #fff; padding: 48px 20px 20px; }
    .clinic-footer-bar { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 24px; }
    .clinic-footer p, .clinic-footer li, .clinic-footer a, .clinic-footer strong { color: #fff; }
    .clinic-social { display: flex; gap: 12px; list-style: none; margin: 8px 0 0; padding: 0; }
    .clinic-social .mdi, .clinic-social .mdi:before { color: rgb(73, 157, 255); font-size: 24px; line-height: 1; font-family: "Material Design Icons"; }
    .clinic-footer ul { list-style: none; margin: 14px 0 0; padding: 0; }
    .clinic-footer li { margin: 6px 0; }
    .clinic-copy { margin: 18px auto 0; max-width: 1120px; color: #fff; font-size: 13px; }
    @media (min-width: 1025px) {
        .clinic-hero-copy { padding-left: 246px; }
        .clinic-offer > img { width: 541px; height: 811px; max-width: none; object-fit: cover; }
        .clinic-care-wrap > img { width: 478px; height: 751px; max-width: none; object-fit: cover; }
        .clinic-docs img { width: 223px; height: 223px; object-fit: cover; margin: 0 auto; }
        .clinic-posts img { width: 358px; height: 350px; object-fit: cover; }
    }
    @media (max-width: 1024px) {
        .clinic-burger { display: inline-flex; }
        .clinic-header.is-open .clinic-burger span { display: none; }
        .clinic-header.is-open .clinic-burger:before { content: "\00d7"; color: #fff; font-size: 34px; line-height: 22px; font-weight: 300; }
        .clinic-bar { box-sizing: border-box; height: 70px; min-height: 70px; padding: 0 16px; }
        .clinic-hero-copy { padding-top: 162px; }
        .clinic-bar > nav { display: none; }
        .clinic-header.is-open .clinic-bar > nav { display: flex; position: fixed; left: 38px; top: 100px; width: 300px; height: 210px; background: #012d5e; padding: 12px; z-index: 6; box-sizing: border-box; }
        .clinic-header.is-open .clinic-nav { display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; height: 100%; }
        .clinic-header.is-open .clinic-nav a { color: #fff; font-size: 16px; text-align: center; }
        .clinic-hero h1 { font-size: 32px; }
        .clinic-features h2 { font-size: 25px; }
        .clinic-card h4 { font-size: 22px; }
        .clinic-posts h3 { font-size: 22px; }
        .clinic-mission h3 { font-size: 23px; }
        .clinic-form h2 { width: 300px; height: 77px; margin-left: auto; margin-right: auto; font-size: 24.71px; line-height: 37.065px; font-weight: 400; }
        .clinic-form h2 span { display: block; }
        .clinic-acc summary { font-size: 22px; }
        .clinic-offer, .clinic-care-wrap, .clinic-grid, .clinic-care, .clinic-docs, .clinic-posts, .clinic-fields, .clinic-footer-bar { display: block; }
        .clinic-docs article, .clinic-posts article, .clinic-card { margin-top: 18px; }
    }
</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="clinic" id="top">
    <header class="clinic-header">
        <div class="clinic-bar">
            <a class="clinic-wordmark" href="#top">Hospital</a>
            <button class="clinic-burger" type="button" aria-label="Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <nav aria-label="Primary">
                <ul class="clinic-nav">
                    <li><a href="#about">About</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#doctors">Doctors</a></li>
                    <li><a href="#blog">Blog</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="clinic-hero" id="about" style="background-image: url('{{ template_asset('img/clinic/solen-feyissa-jgmbzypofpc-unsplash.jpg') }}?v=2');">
        <div class="clinic-hero-copy">
            <h1>We are providing best and<br>affordable <span>health care</span>.</h1>
            <p>From everyday checkups to specialist treatment, our doctors put your health and comfort first &mdash; trusted medical care close to home.</p>
            <a class="clinic-btn" href="#features">Learn More</a>
            <p class="clinic-loc"><i class="mw-micon-Location-2" aria-hidden="true"></i> London, Main Steed 1</p>
        </div>
    </section>

    <section class="clinic-features" id="features">
        <h2>Professional Medicine</h2>
        <p class="clinic-lead">Experienced physicians, modern facilities and a caring team working together to keep you and your family healthy, year after year.</p>
        <div class="clinic-grid">
            <article class="clinic-card">
                <div class="clinic-icon" aria-hidden="true"><i class="mw-micon-Doctor"></i></div>
                <h4>Qualified Doctors</h4>
                <p>Replenish him third creature and meat blessed void a fruit gathered you’re behold had seed.</p>
            </article>
            <article class="clinic-card">
                <div class="clinic-icon" aria-hidden="true"><i class="mw-micon-Hospital-2"></i></div>
                <h4>Emergency Cases</h4>
                <p>Replenish him third creature and meat blessed void a fruit gathered you’re behold had seed.</p>
            </article>
            <article class="clinic-card">
                <div class="clinic-icon" aria-hidden="true"><i class="mw-micon-Professor"></i></div>
                <h4>Professional Staff</h4>
                <p>Replenish him third creature and meat blessed void a fruit gathered you’re behold had seed.</p>
            </article>
            <article class="clinic-card">
                <div class="clinic-icon" aria-hidden="true"><i class="mw-micon-Ambulance"></i></div>
                <h4>Own Аmbulance</h4>
                <p>Replenish him third creature and meat blessed void a fruit gathered you’re behold had seed.</p>
            </article>
            <article class="clinic-card">
                <div class="clinic-icon" aria-hidden="true"><i class="mw-micon-Baby-Clothes"></i></div>
                <h4>Children's Ward</h4>
                <p>Replenish him third creature and meat blessed void a fruit gathered you’re behold had seed.</p>
            </article>
            <article class="clinic-card">
                <div class="clinic-icon" aria-hidden="true"><i class="mw-micon-Blood"></i></div>
                <h4>Intensive Care Unit</h4>
                <p>Replenish him third creature and meat blessed void a fruit gathered you’re behold had seed.</p>
            </article>
        </div>
    </section>

    <section class="clinic-offer">
        <img src="{{ template_asset('img/clinic/inner-image-11.jpg') }}?v=2" alt="Clinic consultation">
        <div>
            <h3>We offer <span>quantity<br>medicite and health</span><br>consultations</h3>
            <p>Incorporate visuals like images, videos, and graphics that complement your story. Visuals can enhance understanding and emotional impact. Platform Relevance: Adapt your story to the platform you're using. What works on a blog might not work on Instagram or Twitter. Tailor your content accordingly. Value Proposition: Clearly communicate the value your idea, business, or project brings to your audience.</p>
            <ul>
                <li>Emergency cases</li>
                <li>Children's Ward</li>
                <li>24/7 Doctors on Duty</li>
                <li>Professional Health Care</li>
                <li>Speacial Equipment</li>
            </ul>
        </div>
    </section>

    <section class="clinic-mission" style="background-image: url('{{ template_asset('img/clinic/hero-about.jpg') }}?v=2');">
        <div>
            <h3>"Our Mission Is to Support the<br>Good Health and Live!"</h3>
            <img src="{{ template_asset('img/clinic/signature-03.png') }}?v=2" alt="">
            <a class="clinic-btn" href="#reserve">Learn more</a>
        </div>
    </section>

    <section class="clinic-care-wrap">
        <div class="clinic-care">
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
        </div>
        <img src="{{ template_asset('img/clinic/doctors.jpg') }}?v=2" alt="Doctors together">
    </section>

    <section class="clinic-team" id="doctors">
        <h2>Our Best Team</h2>
        <p>I’m not really sure how old I was when I got the gift for Christmas, but I remember thinking it was a pretty impressive piece of electronic hardware.</p>
        <div class="clinic-docs">
            <article>
                <img src="{{ template_asset('img/clinic/doctor1.jpg') }}?v=2" alt="Dr. Juan Anato">
                <h3>Dr. Juan Anato</h3>
                <p>Cardiologists</p>
                <ul class="clinic-doc-social">
                    <li><a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a></li>
                    <li><a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a></li>
                    <li><a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a></li>
                </ul>
            </article>
            <article>
                <img src="{{ template_asset('img/clinic/doctor4.jpg') }}?v=2" alt="Dr. Bertha Farmer">
                <h3>Dr. Bertha Farmer</h3>
                <p>Dental Specialist</p>
                <ul class="clinic-doc-social">
                    <li><a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a></li>
                    <li><a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a></li>
                    <li><a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a></li>
                </ul>
            </article>
            <article>
                <img src="{{ template_asset('img/clinic/doctor3.jpg') }}?v=2" alt="Dr. Jonathon Deo">
                <h3>Dr. Jonathon Deo</h3>
                <p>Psychologist</p>
                <ul class="clinic-doc-social">
                    <li><a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a></li>
                    <li><a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a></li>
                    <li><a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a></li>
                </ul>
            </article>
            <article>
                <img src="{{ template_asset('img/clinic/doctor2.jpg') }}?v=2" alt="Dr. Nell Robertson">
                <h3>Dr. Nell Robertson</h3>
                <p>Gastroenterologists</p>
                <ul class="clinic-doc-social">
                    <li><a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a></li>
                    <li><a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a></li>
                    <li><a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a></li>
                </ul>
            </article>
        </div>
    </section>

    <section class="clinic-form" id="reserve" style="background-image: url('{{ template_asset('img/clinic/2.jpg') }}?v=3');">
        <div class="clinic-form-copy">
            <h2><span>Make An</span> <span>Appointment</span></h2>
            <form class="clinic-fields" action="#reserve" method="get">
                <div class="wide">
                    <label for="clinic-name">Full Name</label>
                    <input id="clinic-name" name="name" type="text" placeholder="Full Name">
                </div>
                <div class="wide">
                    <label for="clinic-email">Email</label>
                    <input id="clinic-email" name="email" type="email" placeholder="Email">
                </div>
                <div class="wide">
                    <label for="clinic-phone">Phone Number</label>
                    <input id="clinic-phone" name="phone" type="text" placeholder="Phone Number">
                </div>
                <div>
                    <label for="clinic-nights">How many nights?</label>
                    <input id="clinic-nights" name="nights" type="text" placeholder="How many nights?">
                </div>
                <div>
                    <label for="clinic-guests">How many guests?</label>
                    <input id="clinic-guests" name="guests" type="text" placeholder="How many guests?">
                </div>
                <div>
                    <label for="clinic-from">From</label>
                    <input id="clinic-from" name="from" type="text" placeholder="From">
                </div>
                <div>
                    <label for="clinic-to">To</label>
                    <input id="clinic-to" name="to" type="text" placeholder="To">
                </div>
                <div class="wide">
                    <label for="clinic-message">Message</label>
                    <textarea id="clinic-message" name="message" rows="4" placeholder="Message"></textarea>
                </div>
                <button class="clinic-btn wide" type="submit">Send</button>
            </form>
            <button class="clinic-up" type="button" aria-label="Back to top"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#fff" d="M4 14l8-8 8 8h-5v6H9v-6z"/></svg></button>
        </div>
    </section>

    <section class="clinic-blog" id="blog">
        <div class="clinic-posts">
            <article>
                <img src="{{ template_asset('img/clinic/blog-nft.jpg') }}?v=2" alt="">
                <small>01/18/2022 10:53 am</small>
                <h3><a href="#blog">NFT In Healthcare: How Patients Could Monetise Their Health Data</a></h3>
                <p>When it comes to non-fungible tokens (NFTs), or the emerging form of digital certificate that certifies an asset as being…</p>
            </article>
            <article>
                <img src="{{ template_asset('img/clinic/blog-pharma.jpg') }}?v=2" alt="">
                <small>01/18/2022 10:49 am</small>
                <h3><a href="#blog">Future of Pharma</a></h3>
                <p>The global revenue of the pharmaceutical market is 1.2 trillion dollars. With such capital at stake and with the pace of…</p>
            </article>
            <article>
                <img src="{{ template_asset('img/clinic/blog-mental.jpg') }}?v=2" alt="">
                <small>01/18/2022 10:47 am</small>
                <h3><a href="#blog">World Mental Health Day 2021: mental health in an unequal world</a></h3>
                <p>The World Federation for Mental Health’s World International Mental Day falls on October 10th and researchers are…</p>
            </article>
        </div>
        <details class="clinic-acc" open>
            <summary>Can we use the ambulance?</summary>
            <p>Accordion content</p>
        </details>
        <details class="clinic-acc">
            <summary>Do you offer treatment with Covid-19</summary>
            <p>Accordion content</p>
        </details>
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
                <p><strong>Website Builder and CMS</strong></p>
                <p>Microweber is a website builder and content management system of new generation.</p>
                <ul>
                    <li><a href="#about">About</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#doctors">Doctors</a></li>
                    <li><a href="#blog">Blog</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                </ul>
            </div>
            <div>
                <p>Phone</p>
                <p>123-456-7890</p>
                <p>Email</p>
                <p><a href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                <p>Social</p>
                <ul class="clinic-social">
                    <li><a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a></li>
                    <li><a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a></li>
                    <li><a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a></li>
                </ul>
            </div>
            <div>
                <p>California</p>
                <p>21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                <p>New York</p>
                <p>74 Howell Islands Suite 834 Rochester, NY</p>
            </div>
        </div>
        <p class="clinic-copy">© All Rights Reserved.</p>
    </footer>
</div>
<script>
    document.querySelector('.clinic-burger').addEventListener('click', function () {
        var header = document.querySelector('.clinic-header');
        var open = header.classList.toggle('is-open');
        this.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    var clinicUp = document.querySelector('.clinic-up');
    function clinicSyncUp() {
        clinicUp.style.display = window.scrollY > 200 ? 'flex' : 'none';
    }
    window.addEventListener('scroll', clinicSyncUp, { passive: true });
    clinicSyncUp();
    clinicUp.addEventListener('click', function () {
        window.scrollTo(0, 0);
    });
</script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.clinic-header');
    var btn = document.querySelector('.clinic-burger');
    var nav = document.querySelector('.clinic-nav');
    if (!root || !nav) return;
    function isOpen() { return root.classList.contains('is-open'); }
    function closeMenu() {
        root.classList.remove('is-open');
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

</div>
@endsection
