@extends('templates.base::layouts.master')

@section('head')
<title>Home</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
<script>document.title = 'Home';</script>
<style>
    body.WebDesigner .navigation-holder,
    body.WebDesigner #footer-layout,
    body.WebDesigner .mw-powered-by { display: none !important; }
    body.WebDesigner { margin: 0; background: #fff; }
    .studio, .studio * { box-sizing: border-box; }
    .studio { color: #111; background: #fff; font-family: Jost, "Segoe UI", "Helvetica Neue", Arial, sans-serif; overflow-x: hidden; }
    .studio a { color: inherit; text-decoration: none; }
    .studio-header {
        background: rgb(0, 0, 0);
        height: 98px;
        padding: 0 72px 0 36px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .studio-wordmark { color: #fff; font-size: 20px; font-weight: 400; line-height: 1; }
    .studio-wordmark span { color: #fff; font-size: 25px; font-weight: 400; line-height: 36px; }
    .studio-header { position: relative; z-index: 100; }
    .studio-burger {
        position: relative; z-index: 2;
        width: 25px; height: 25px; padding: 0; border: 0; background: transparent;
        display: block; flex: 0 0 25px; cursor: pointer; color: #fff;
    }
    .studio-burger svg { width: 25px; height: 25px; display: block; cursor: pointer; transition: transform 400ms; }
    .mw-vhmbgr--line {
        fill: none; stroke: currentColor; stroke-width: 5.5; stroke-linecap: round;
        transition: stroke-dasharray 400ms, stroke-dashoffset 400ms;
    }
    .mw-vhmbgr7 .mw-vhmbgr--top { stroke-dasharray: 40 82; }
    .mw-vhmbgr7 .mw-vhmbgr--middle { stroke-dasharray: 40 111; }
    .mw-vhmbgr7 .mw-vhmbgr--bottom { stroke-dasharray: 40 161; }
    .mw-vhmbgrRotate.mw-vhmbgr-active { transform: rotate(45deg); }
    .mw-vhmbgr7.mw-vhmbgr-active .mw-vhmbgr--top { stroke-dasharray: 17 82; stroke-dashoffset: -62px; }
    .mw-vhmbgr7.mw-vhmbgr-active .mw-vhmbgr--middle { stroke-dashoffset: 23px; }
    .mw-vhmbgr7.mw-vhmbgr-active .mw-vhmbgr--bottom { stroke-dashoffset: -83px; }
    .studio-panel {
        display: none; position: fixed; top: 98px; right: 0; width: 600px; height: 100vh;
        background: rgb(0, 0, 0); z-index: 60; padding: 115px 0 0 60px; box-sizing: border-box;
    }
    body.studio-menu-open .studio-panel { display: block; }
    .studio-panel a {
        display: block; width: 480px; max-width: calc(100% - 60px); margin: 0 0 40px;
        color: rgb(255, 255, 255); font-size: 24px; font-weight: 600; line-height: 36px;
    }
    .studio-close {
        position: absolute; top: 28px; right: 28px; z-index: 2;
        width: 48px; height: 48px; margin: 0; padding: 0; border: 0;
        background: transparent; color: #fff; cursor: pointer;
        font-size: 42px; line-height: 48px; font-weight: 400;
    }
    .studio-hero { position: relative; height: 800px; overflow: hidden; color: #fff; }
    .studio-hero-bg {
        position: absolute; inset: 0;
        background: url("{{ template_asset('img/demo/CPs2X8JYmS8-1600.jpg') }}") center/cover no-repeat;
    }
    .studio-hero-overlay { position: absolute; inset: 0; background: rgba(13, 13, 13, 0.75); }
    .studio-hero-copy {
        position: relative; z-index: 1; height: 100%;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        text-align: center; padding: 40px 16px;
    }
    .studio-hero h1 {
        margin: 0 0 48px; max-width: 994px; color: #fff;
        font-size: 64px; font-weight: 400; line-height: 96px; text-align: center;
    }
    .studio-hero h1 b { font-weight: 700; }
    .studio-hero p { margin: 0; max-width: 994px; color: #fff; font-size: 20px; font-weight: 400; line-height: 30px; text-align: center; }
    .studio-band { padding: 72px 40px; text-align: center; }
    .studio-band p { max-width: 820px; margin: 0 auto 18px; font-size: 22px; line-height: 34px; }
    .studio-band p:last-child { margin-bottom: 0; }
    .studio-cta { padding: 48px 20px 64px; text-align: center; }
    .studio a.studio-site-btn {
        display: inline-block; color: #111; background: #fff;
        border: 2px solid #111; border-radius: 0; padding: 16px 28px;
        font-size: 16px; font-weight: 400; letter-spacing: 0.04em;
    }
    .studio-heading { padding: 48px 20px 16px; text-align: center; }
    .studio-heading h2, .studio-best-title h2, .studio-pack-title h2 {
        margin: 0; color: #000; font-size: 52px; font-weight: 400; line-height: 78px; text-align: center;
    }
    .studio-services {
        display: grid; grid-template-columns: repeat(2, 315px); justify-content: center;
        column-gap: 24px; row-gap: 24px; align-items: start;
        padding-bottom: 40px;
    }
    .studio-card { display: flex; flex-direction: column; }
    .studio-card-flip .studio-shot { order: -1; }
    .studio-shot { position: relative; width: 315px; }
    .studio-card img { width: 315px; height: 350px; object-fit: cover; display: block; }
    .studio-titleband {
        position: absolute; left: 0; right: 0; bottom: 0; height: 100px;
        display: flex; align-items: center; padding: 0 8px;
        background: rgba(81, 0, 255, 0.7);
    }
    .studio-card-flip .studio-titleband { top: 0; bottom: auto; background: rgba(0, 0, 0, 0.7); }
    .studio-titlebox { display: inline-block; background: transparent; padding: 8px; }
    .studio-card h4 {
        position: static; margin: 0; background: transparent; color: #fff;
        font-size: 32px; font-weight: 700; line-height: 48px;
    }
    .studio-card p { margin: 0 16px 24px; font-size: 16px; line-height: 24px; }
    .studio-quality { position: relative; height: 1000px; overflow: hidden; }
    .studio-quality video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .studio-quality-overlay { position: absolute; inset: 0; background: rgba(0, 0, 0, 0.71); }
    .studio-quality h2 {
        position: relative; z-index: 1; margin: 0 auto; max-width: 1065px;
        color: #fff; font-size: 52px; font-weight: 400; line-height: 78px; text-align: center;
        padding: 0 24px;
    }
    .studio-quality-copy {
        position: relative; z-index: 1; height: 100%;
        display: flex; align-items: center; justify-content: center;
    }
    .studio-best {
        position: relative; min-height: 904px; color: #fff; overflow: hidden;
        display: flex; align-items: center;
    }
    .studio-best-bg {
        position: absolute; inset: 0;
        background: url("{{ template_asset('img/demo/5U_28ojjgms-1600.jpg') }}") center/cover no-repeat;
    }
    .studio-best-overlay { position: absolute; inset: 0; background: rgba(0, 0, 0, 0.55); }
    .studio-best-grid {
        position: relative; z-index: 1; width: 100%;
        display: grid; grid-template-columns: 1fr 1fr; gap: 28px 48px;
        padding: 64px 75px;
    }
    .studio-best-item { display: flex; align-items: flex-start; gap: 16px; }
    .studio-best-grid h3 { margin: 0 0 8px; color: #fff; font-size: 44px; font-weight: 700; line-height: 1.1; }
    .studio-best-grid p { margin: 0; color: #fff; font-size: 16px; line-height: 26px; }
    .studio-logos {
        display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 28px 36px;
        padding: 10px 40px 28px;
    }
    .studio-logos img { height: 48px; width: auto; max-width: 140px; object-fit: contain; }
    .studio-trust { text-align: center; margin: 0; padding: 0 20px 36px; font-size: 18px; }
    .studio-portfolio { display: grid; grid-template-columns: 1fr 1fr; width: calc(100% + 24px); margin-left: -12px; }
    .studio-portfolio img { width: 100%; height: 429px; object-fit: cover; display: block; }
    .studio-plans {
        position: relative; min-height: 953px; overflow: hidden;
        display: flex; align-items: center;
    }
    .studio-plans-bg {
        position: absolute; inset: 0;
        background: url("{{ template_asset('img/demo/5U_28ojjgms-1600.jpg') }}") center/cover no-repeat;
    }
    .studio-plans-overlay { display: none; }
    .studio-plan-grid {
        position: relative; z-index: 1; width: 100%;
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0;
        padding: 0; color: #fff;
    }
    .studio-plan { min-height: 635px; padding: 24px; background: rgba(0, 0, 0, 0.6); }
    .studio-plan-purple { background: rgba(81, 0, 255, 0.6); }
    .studio-plan h2 { margin: 0 0 12px; color: #fff; font-size: 52px; font-weight: 700; line-height: 78px; background: transparent; }
    .studio-plan p { margin: 0 0 8px; color: #fff; font-size: 32px; font-weight: 700; line-height: 1.2; }
    .studio-plan ul { margin: 12px 0 0; padding: 0; list-style: none; color: #fff; }
    .studio-plan li { margin: 4px 0; line-height: 32px; }
    .studio-talk { padding: 120px 24px; text-align: center; }
    .studio-pill {
        display: inline-block; margin: 0 0 8px; padding: 0 23px; height: 30px; line-height: 26px;
        border: 2px solid rgb(225, 225, 225); border-radius: 40px; background: transparent;
        color: rgba(0, 0, 0, 0.7); font-size: 13px; font-weight: 400; letter-spacing: 0;
    }
    .studio-talk h3 { margin: 0; color: rgb(81, 0, 255); font-size: 120px; font-weight: 700; line-height: 1.05; }
    .studio-more { text-align: center; margin: 28px 0 8px; }
    .studio-more a {
        display: inline-block; width: 129px; height: 52px; padding: 12px 0; box-sizing: border-box;
        color: rgb(255, 255, 255); background: rgb(81, 0, 255); border: 2px solid rgb(59, 156, 220);
        border-radius: 1px; font-size: 16px; font-weight: 400; line-height: 24px; text-align: center;
    }
    .studio-footer { background: rgb(0, 0, 0); color: #fff; min-height: 775px; padding: 72px 75px 36px; }
    .studio-footer h3 { margin: 0 0 28px; color: #fff; font-size: 52px; font-weight: 700; line-height: 1.2; text-align: center; }
    .studio-foot { display: grid; grid-template-columns: minmax(0, 1fr) 180px 293px; column-gap: 48px; align-items: start; }
    .studio-contact small { display: block; color: #fff; font-size: 16px; }
    .studio-contact p { margin: 8px 0 18px; color: #fff; font-size: 16px; }
    .studio-contact a { color: rgb(81, 0, 255); }
    .studio-social { display: flex; gap: 25px; margin-top: 8px; }
    .studio-social a {
        width: 40px; height: 40px; border-radius: 100px; border: 1px solid rgb(236, 236, 236);
        background: transparent; color: rgb(81, 0, 255);
        display: inline-flex; align-items: center; justify-content: center;
    }
    .studio-social .mdi, .studio-social .mdi:before {
        font-family: "Material Design Icons"; font-style: normal; font-weight: normal;
        font-size: 20px; line-height: 1; color: rgb(81, 0, 255);
    }
    .studio-footer-links { display: flex; flex-direction: column; gap: 0; list-style: none; margin: 0; padding: 0; }
    .studio-footer-links a { display: block; height: 40px; line-height: 40px; color: rgb(81, 0, 255); font-size: 16px; }
    .studio-footer form { display: grid; gap: 16px; width: 293px; max-width: 293px; margin: 0 0 0 auto; }
    .studio-footer input, .studio-footer textarea {
        width: 293px; max-width: 100%; border: 1px solid rgb(0, 0, 0); border-radius: 0; padding: 15px;
        font: inherit; font-size: 16px; color: rgb(0, 0, 0); background: rgb(81, 0, 255); box-sizing: border-box;
    }
    .studio-footer input { height: 56px; }
    .studio-footer textarea { height: 104px; resize: none; }
    .studio-footer input::placeholder, .studio-footer textarea::placeholder { color: rgb(255, 255, 255); }
    .studio-footer button {
        border: 2px solid rgb(81, 0, 255); border-radius: 1px; background: rgb(81, 0, 255); color: #fff;
        width: 293px; max-width: 100%; height: 52px; margin: 0; padding: 0; font: inherit; font-weight: 400; cursor: pointer;
    }
    .studio-footer > small { display: block; margin-top: 36px; color: #fff; font-size: 14px; }
    @media (max-width: 1100px) {
        .studio-services { grid-template-columns: repeat(2, minmax(0, 315px)); justify-content: center; }
    }
    @media (max-width: 1200px) {
        .studio-plan-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 700px) {
        .studio-header { height: 106px; padding: 0 44px 0 8px; }
        .studio-hero-copy { transform: translateY(-66px); }
        .studio-hero h1 { font-size: 32px; line-height: 48px; margin-bottom: 20px; }
        .studio-services, .studio-plan-grid, .studio-best-grid, .studio-portfolio { grid-template-columns: 1fr; }
        .studio-portfolio { width: 100%; margin-left: 0; }
        .studio-quality { height: 944px; }
        .studio-card img, .studio-shot { width: 100%; max-width: 315px; }
        .studio-card img { height: 350px; }
        .studio-plan h2 { font-size: 25px; line-height: 36px; }
        .studio-footer { min-height: 0; padding: 48px 18px 28px; }
        .studio-foot { grid-template-columns: 1fr; row-gap: 28px; }
        .studio-footer form, .studio-footer input, .studio-footer textarea, .studio-footer button { width: 293px; margin-left: 0; }
        .studio-header { z-index: 100; }
        .studio-panel { top: 0; left: 0; width: 100%; height: 100%; padding: 150px 24px 0; }
        .studio-panel a { width: auto; }
        .studio-close { top: 118px; right: 16px; }
        .studio-best-grid { padding: 40px 18px; }
        .studio-quality h2, .studio-heading h2, .studio-best-title h2, .studio-pack-title h2 {
            font-size: 32px; line-height: 42px;
        }
        .studio-talk h3 { font-size: 120px; line-height: 1.05; }
        .studio-talk { padding: 48px 12px; }
    }
    @media (min-width: 701px) {
        .studio-hero-copy { transform: translateY(-24px); }
        .studio-hero h1 { line-height: 109px; }
        .studio-plan:last-child h2 { width: 268px; }
    }
</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="studio" id="top">
    <header class="studio-header">
        <a class="studio-wordmark" href="#top"><span>WEB DESIGN STUDIO</span></a>
        <button class="studio-burger" type="button" aria-label="Menu" aria-expanded="false">
            <svg class="mw-vhmbgr mw-vhmbgrRotate mw-vhmbgr7" viewBox="0 0 100 100" aria-hidden="true">
                <path class="mw-vhmbgr--line mw-vhmbgr--top" d="m 70,33 h -40 c 0,0 -6,1.368796 -6,8.5 0,7.131204 6,8.5013 6,8.5013 l 20,-0.0013"></path>
                <path class="mw-vhmbgr--line mw-vhmbgr--middle" d="m 70,50 h -40"></path>
                <path class="mw-vhmbgr--line mw-vhmbgr--bottom" d="m 69.575405,67.073826 h -40 c -5.592752,0 -6.873604,-9.348582 1.371031,-9.348582 8.244634,0 19.053564,21.797129 19.053564,12.274756 l 0,-40"></path>
            </svg>
        </button>
    </header>
    <nav class="studio-panel" aria-label="Menu">
        <button class="studio-close" type="button" aria-label="Close menu">×</button>
        <a href="#top">Home</a>
        <a href="#services">Blog</a>
        <a href="#packets">Shop</a>
        <a href="#top">Contact us</a>
    </nav>

    <section class="studio-hero">
        <div class="studio-hero-bg"></div>
        <div class="studio-hero-overlay"></div>
        <div class="studio-hero-copy">
            <h1><b>WEB DESIGN SERVICES<br>AND CORPORATE IDENTIUTY</b></h1>
            <p>Make your business visible anytime, anywhere with us.</p>
        </div>
    </section>

    <section class="studio-band">
        <p>Enhance your brand with the help of our expert and ambitious team.</p>
        <p>Choose from our range of digital and creative services designed specifically to expand your business story.</p>
    </section>

    <section class="studio-cta">
        <a class="studio-site-btn" href="#packets">MAKE YOUR SITE WITH US</a>
    </section>

    <section class="studio-band">
        <p>Feel free to invite us to speak at your next project or to be of assistance on business, brand, design or innovation topics.</p>
    </section>

    <section class="studio-heading" id="services">
        <h2>Our Services</h2>
    </section>

    <section class="studio-services" aria-label="Services">
        <article class="studio-card">
            <div class="studio-shot">
                <img src="{{ template_asset('img/demo/XkKCui44iM0-1600.jpg') }}" alt="Person working at a desk">
                <div class="studio-titleband"><div class="studio-titlebox"><h4>Web Design</h4></div></div>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
        </article>
        <article class="studio-card studio-card-flip">
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
            <div class="studio-shot">
                <img src="{{ template_asset('img/demo/dWYU3i-mqEo-1600.jpg') }}" alt="Hands reviewing a layout">
                <div class="studio-titleband"><div class="studio-titlebox"><h4>Marketing</h4></div></div>
            </div>
        </article>
        <article class="studio-card">
            <div class="studio-shot">
                <img src="{{ template_asset('img/demo/g1Kr4Ozfoac-1600.jpg') }}" alt="Designer at a laptop">
                <div class="studio-titleband"><div class="studio-titlebox"><h4>Web Development</h4></div></div>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
        </article>
        <article class="studio-card studio-card-flip">
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
            <div class="studio-shot">
                <img src="{{ template_asset('img/demo/CPs2X8JYmS8-1600.jpg') }}" alt="Person at a laptop">
                <div class="studio-titleband"><div class="studio-titlebox"><h4>Branding</h4></div></div>
            </div>
        </article>
    </section>

    <section class="studio-quality">
        <video autoplay muted loop playsinline src="{{ template_asset('img/demo/2516160-hd-1920-1080-24fps.mp4') }}"></video>
        <div class="studio-quality-overlay"></div>
        <div class="studio-quality-copy">
            <h2>QUALITY DEVELEPMENT WEB DESIGN SERVICES</h2>
        </div>
    </section>

    <section class="studio-heading studio-best-title">
        <h2>What We Do Best</h2>
    </section>

    <section class="studio-best">
        <div class="studio-best-bg"></div>
        <div class="studio-best-overlay"></div>
        <div class="studio-best-grid">
            <article class="studio-best-item">
                <h3>01</h3>
                <div>
                    <h3>Web Design</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi.</p>
                </div>
            </article>
            <article class="studio-best-item">
                <h3>02</h3>
                <div>
                    <h3>Product Design</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi.</p>
                </div>
            </article>
            <article class="studio-best-item">
                <h3>03</h3>
                <div>
                    <h3>Branding</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi.</p>
                </div>
            </article>
            <article class="studio-best-item">
                <h3>04</h3>
                <div>
                    <h3>Graphic and video</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="studio-heading">
        <h2>Our Partners</h2>
    </section>
    <section class="studio-logos" aria-label="Our Partners">
        <img src="{{ template_asset('img/demo/tn-amazon.webp') }}" alt="Amazon">
        <img src="{{ template_asset('img/demo/tn-logitech.webp') }}" alt="Logitech">
        <img src="{{ template_asset('img/demo/tn-facebook.webp') }}" alt="Facebook">
        <img src="{{ template_asset('img/demo/tn-google.webp') }}" alt="Google">
        <img src="{{ template_asset('img/demo/tn-linkedin.webp') }}" alt="LinkedIn">
        <img src="{{ template_asset('img/demo/tn-philips.webp') }}" alt="Philips">
        <img src="{{ template_asset('img/demo/tn-paypal.webp') }}" alt="PayPal">
        <img src="{{ template_asset('img/demo/tn-visa.webp') }}" alt="Visa">
    </section>
    <p class="studio-trust">Trusted by over 350 companies around the world and growing</p>

    <section class="studio-heading">
        <h2>Our Portfolio</h2>
    </section>
    <section class="studio-portfolio" aria-label="Our Portfolio">
        <img src="{{ template_asset('img/demo/tn-portfolio-1.webp') }}" alt="Portfolio photograph">
        <img src="{{ template_asset('img/demo/tn-portfolio-2.webp') }}" alt="Portfolio photograph">
        <img src="{{ template_asset('img/demo/tn-portfolio-3.webp') }}" alt="Portfolio photograph">
        <img src="{{ template_asset('img/demo/tn-portfolio-4.webp') }}" alt="Portfolio photograph">
    </section>

    <section class="studio-heading studio-pack-title" id="packets">
        <h2>Our Web Packets</h2>
    </section>
    <section class="studio-plans">
        <div class="studio-plans-bg"></div>
        <div class="studio-plans-overlay"></div>
        <div class="studio-plan-grid">
            <article class="studio-plan">
                <h2>WEB</h2>
                <p>699'99 $ for first year</p>
                <p>299'99 $ for renewal</p>
                <ul>
                    <li>+ Company identity</li>
                    <li>+ Custom Design</li>
                    <li>+ Monthly Backup</li>
                    <li>+ 5 GB Disk Space</li>
                    <li>+ SSL Certification</li>
                    <li>+ Up to 50 Content Updates</li>
                    <li>+ Free Email Support</li>
                </ul>
            </article>
            <article class="studio-plan studio-plan-purple">
                <h2>WEB Plus</h2>
                <p>799'99 $ for first year</p>
                <p>359'99 $ for renewal</p>
                <ul>
                    <li>+ Company identity</li>
                    <li>+ Custom Design</li>
                    <li>+ Monthly Backup</li>
                    <li>+ 5 GB Disk Space</li>
                    <li>+ SSL Certification</li>
                    <li>+ Up to 50 Content Updates</li>
                    <li>+ Free Email Support</li>
                </ul>
            </article>
            <article class="studio-plan">
                <h2>WEB Store</h2>
                <p>999'99 $ for first year</p>
                <p>499'99 $ for renewal</p>
                <ul>
                    <li>+ Company identity</li>
                    <li>+ Custom Design</li>
                    <li>+ Monthly Backup</li>
                    <li>+ 5 GB Disk Space</li>
                    <li>+ SSL Certification</li>
                    <li>+ Up to 50 Content Updates</li>
                    <li>+ Free Email Support</li>
                </ul>
            </article>
            <article class="studio-plan studio-plan-purple">
                <h2>WEB Cover</h2>
                <p>1199'99 $ for first year</p>
                <p>599'99 $ for renewal</p>
                <ul>
                    <li>+ Company identity</li>
                    <li>+ Custom Design</li>
                    <li>+ Monthly Backup</li>
                    <li>+ 5 GB Disk Space</li>
                    <li>+ SSL Certification</li>
                    <li>+ Up to 50 Content Updates</li>
                    <li>+ Free Email Support</li>
                </ul>
            </article>
        </div>
    </section>
    <p class="studio-more"><a href="#packets">Learn more</a></p>

    <section class="studio-talk">
        <p class="studio-pill">WORK WITH US</p>
        <h3>Let's Talk</h3>
    </section>

    <footer class="studio-footer">
        <h3>Leave us an Email to Contact Us!</h3>
        <div class="studio-foot">
            <div class="studio-contact">
                <small>Phone</small>
                <p>123-456-7890</p>
                <small>Email</small>
                <p><a href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                <div class="studio-social">
                    <a href="https://facebook.com/" aria-label="Facebook" target="_blank"><i class="mdi mdi-facebook"></i></a>
                    <a href="https://twitter.com/" aria-label="Twitter" target="_blank"><i class="mdi mdi-twitter"></i></a>
                    <a href="https://linkedin.com/in/" aria-label="LinkedIn" target="_blank"><i class="mdi mdi-linkedin"></i></a>
                </div>
            </div>
            <ul class="studio-footer-links">
                <li><a href="#top">Home</a></li>
                <li><a href="#services">Blog</a></li>
                <li><a href="#packets">Shop</a></li>
                <li><a href="#top">Contact us</a></li>
            </ul>
            <form action="#top" method="get">
                <input name="name" placeholder="Name" aria-label="Name">
                <input type="email" name="email" placeholder="Email" aria-label="Email">
                <textarea name="message" rows="4" placeholder="Message about the project" aria-label="Message"></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
        <small>© All Rights Reserved.</small>
    </footer>
</div>
<script>
(function () {
    var btn = document.querySelector('.studio-burger');
    var panel = document.querySelector('.studio-panel');
    if (!btn || !panel) return;
    function setOpen(open) {
        document.body.classList.toggle('studio-menu-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        var svg = btn.querySelector('svg');
        if (svg) svg.classList.toggle('mw-vhmbgr-active', open);
    }
    btn.addEventListener('click', function () {
        setOpen(!document.body.classList.contains('studio-menu-open'));
    });
    panel.addEventListener('click', function (event) {
        if (event.target.closest('a') || event.target.closest('.studio-close') || event.target === panel) {
            setOpen(false);
        }
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') setOpen(false);
    });
})();
</script>
</div>
@endsection
