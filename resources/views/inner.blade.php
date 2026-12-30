<?php
/*
type: layout
content_type: static
name: Inner page
position: 2
description: Inner page with site header & footer
*/
?>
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
    .clinic-social { display: flex; gap: 12px; list-style: none; margin: 8px 0 0; padding: 0; }
    .clinic-footer { background: #012d5e; color: #fff; padding: 48px 20px 20px; }
    .clinic-footer-bar { max-width: 1120px; margin: 0 auto; display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 24px; }
    .clinic-footer p, .clinic-footer li, .clinic-footer a, .clinic-footer strong { color: #fff; }
    .clinic-footer .clinic-social .mdi, .clinic-footer .clinic-social .mdi:before { color: rgb(73, 157, 255); font-size: 24px; line-height: 1; font-family: "Material Design Icons"; }
    .clinic-footer ul { list-style: none; margin: 14px 0 0; padding: 0; }
    .clinic-footer li { margin: 6px 0; }
    .clinic-copy { margin: 18px auto 0; max-width: 1120px; color: #fff; font-size: 13px; }
    .clinic-up { position: fixed; right: 30px; bottom: 70px; width: 40px; height: 40px; border: 0; padding: 0; background: rgb(59, 193, 244); color: #fff; opacity: 0.4; z-index: 99; display: none; align-items: center; justify-content: center; cursor: pointer; }
    .clinic-up svg { width: 18px; height: 18px; display: block; }
    /* Inner page content area clears the header and gives the Microweber module skins room */
    .inner-main { background: #fff; padding: 72px 0 80px; }
    .inner-main .wrap { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
    .inner-main .page-title { font-family: "Jost", sans-serif; font-weight: 600; font-size: 44px; color: #012d5e; margin: 0 0 28px; }
    @media (max-width: 1024px) {
        .clinic-burger { display: inline-flex; }
        .clinic-header.is-open .clinic-burger span { display: none; }
        .clinic-header.is-open .clinic-burger:before { content: "\00d7"; color: #fff; font-size: 34px; line-height: 22px; font-weight: 300; }
        .clinic-bar { box-sizing: border-box; height: 70px; min-height: 70px; padding: 0 16px; }
        .clinic-bar > nav { display: none; }
        .clinic-header.is-open .clinic-bar > nav { display: flex; position: absolute; left: 16px; right: 16px; top: 70px; background: #012d5e; padding: 12px; z-index: 6; box-sizing: border-box; }
        .clinic-header.is-open .clinic-nav { display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; }
        .clinic-header.is-open .clinic-nav a { color: #fff; font-size: 16px; text-align: center; }
        .inner-main { padding-top: 48px; }
        .inner-main .page-title { font-size: 30px; }
        .clinic-footer-bar { display: block; }
    }
</style>
@endsection

@section('content')
<div class="clinic" id="top">
    <header class="clinic-header">
        <div class="clinic-bar">
            <a class="clinic-wordmark" href="/">Hospital</a>
            <button class="clinic-burger" type="button" aria-label="Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <nav aria-label="Primary">
                <ul class="clinic-nav">
                    <li><a href="/#about">About</a></li>
                    <li><a href="/#features">Features</a></li>
                    <li><a href="/#doctors">Doctors</a></li>
                    <li><a href="/blog">Blog</a></li>
                    <li><a href="/#reviews">Reviews</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="inner-main" id="main">
        <div class="wrap">
            <div class="edit main-content" data-layout-container rel="content" field="content">
                <module type="layouts" template="clean"/>
            </div>
        </div>
    </main>

    <footer class="clinic-footer">
        <div class="clinic-footer-bar">
            <div>
                <p><strong>Website Builder and CMS</strong></p>
                <p>Microweber is a website builder and content management system of new generation.</p>
                <ul>
                    <li><a href="/#about">About</a></li>
                    <li><a href="/#features">Features</a></li>
                    <li><a href="/#doctors">Doctors</a></li>
                    <li><a href="/blog">Blog</a></li>
                    <li><a href="/#reviews">Reviews</a></li>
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
    (function () {
        var burger = document.querySelector('.clinic-burger');
        var header = document.querySelector('.clinic-header');
        if (burger && header) {
            burger.addEventListener('click', function () {
                var open = header.classList.toggle('is-open');
                this.setAttribute('aria-expanded', open ? 'true' : 'false');
                this.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
            });
            header.addEventListener('click', function (event) {
                if (event.target.closest('a')) {
                    header.classList.remove('is-open');
                    burger.setAttribute('aria-expanded', 'false');
                    burger.setAttribute('aria-label', 'Menu');
                }
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    header.classList.remove('is-open');
                    burger.setAttribute('aria-expanded', 'false');
                    burger.setAttribute('aria-label', 'Menu');
                }
            });
        }
        var clinicUp = document.querySelector('.clinic-up');
        if (clinicUp) {
            function clinicSyncUp() {
                clinicUp.style.display = window.scrollY > 200 ? 'flex' : 'none';
            }
            window.addEventListener('scroll', clinicSyncUp, { passive: true });
            clinicSyncUp();
            clinicUp.addEventListener('click', function () {
                window.scrollTo(0, 0);
            });
        }
    })();
</script>
<button class="clinic-up" type="button" aria-label="Back to top"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#fff" d="M4 14l8-8 8 8h-5v6H9v-6z"/></svg></button>
@endsection
