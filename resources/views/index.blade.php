@extends('templates.base::layouts.master')

@section('head')
<title>Home</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;700&display=swap" rel="stylesheet">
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
    .studio-burger {
        width: 25px; height: 25px; padding: 0; border: 0; background: transparent;
        display: block; flex: 0 0 25px; cursor: pointer;
    }
    .studio-burger svg { width: 25px; height: 25px; display: block; }
    .studio-burger path { fill: none; stroke: #fff; stroke-width: 2; stroke-linecap: butt; }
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
        display: grid; grid-template-columns: repeat(4, 315px); justify-content: center; gap: 0;
        padding-bottom: 40px;
    }
    .studio-shot { position: relative; width: 315px; }
    .studio-card img { width: 315px; height: 350px; object-fit: cover; display: block; }
    .studio-card h4 {
        position: absolute; left: 0; right: 0; bottom: 0; margin: 0; padding: 10px 16px;
        background: rgb(81, 0, 255); color: #fff; font-size: 32px; font-weight: 700; line-height: 1.2;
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
    .studio-plans-overlay { position: absolute; inset: 0; background: rgba(0, 0, 0, 0.62); }
    .studio-plan-grid {
        position: relative; z-index: 1; width: 100%;
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px;
        padding: 48px 24px; color: #fff;
    }
    .studio-plan h2 { margin: 0 0 12px; color: #fff; font-size: 52px; font-weight: 700; line-height: 78px; }
    .studio-plan p { margin: 0 0 8px; color: #fff; font-size: 32px; font-weight: 700; line-height: 1.2; }
    .studio-plan ul { margin: 12px 0 0; padding-left: 18px; color: #fff; }
    .studio-plan li { margin: 4px 0; }
    .studio-talk { padding: 120px 24px; text-align: center; }
    .studio-talk p { margin: 0 0 8px; letter-spacing: 0.08em; font-size: 16px; }
    .studio-talk h3 { margin: 0; color: rgb(81, 0, 255); font-size: 120px; font-weight: 700; line-height: 1.05; }
    .studio-more { text-align: center; margin: 28px 0 8px; }
    .studio-more a { color: rgb(81, 0, 255); font-size: 16px; font-weight: 700; }
    .studio-footer { background: rgb(0, 0, 0); color: #fff; min-height: 775px; padding: 72px 75px 36px; }
    .studio-footer h3 { margin: 0 0 18px; color: #fff; font-size: 52px; font-weight: 700; line-height: 1.2; text-align: center; }
    .studio-footer p { margin: 0 0 8px; color: #fff; font-size: 16px; }
    .studio-footer-links { display: flex; gap: 18px; list-style: none; margin: 28px 0; padding: 0; }
    .studio-footer-links a { color: #fff; }
    .studio-footer form { display: grid; gap: 12px; max-width: none; margin-top: 24px; }
    .studio-footer input, .studio-footer textarea {
        width: 100%; border: 0; padding: 12px; font: inherit; color: #fff; background: rgb(81, 0, 255);
    }
    .studio-footer input::placeholder, .studio-footer textarea::placeholder { color: #fff; }
    .studio-footer button {
        border: 0; background: rgb(81, 0, 255); color: #fff; width: 293px; height: 52px;
        margin-left: auto; padding: 0; font: inherit; font-weight: 700; cursor: pointer;
    }
    .studio-footer small { display: block; margin-top: 36px; color: #fff; font-size: 14px; }
    @media (max-width: 1100px) {
        .studio-services { grid-template-columns: repeat(2, 315px); }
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
<div class="studio" id="top">
    <header class="studio-header">
        <a class="studio-wordmark" href="#top"><span>WEB DESIGN STUDIO</span></a>
        <button class="studio-burger" type="button" aria-label="Menu">
            <svg viewBox="0 0 25 25" aria-hidden="true">
                <path d="M3 6.5h19"></path>
                <path d="M3 12.5h19"></path>
                <path d="M3 18.5h19"></path>
            </svg>
        </button>
    </header>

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
                <h4>Web Design</h4>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
        </article>
        <article class="studio-card">
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
            <div class="studio-shot">
                <img src="{{ template_asset('img/demo/dWYU3i-mqEo-1600.jpg') }}" alt="Hands reviewing a layout">
                <h4>Marketing</h4>
            </div>
        </article>
        <article class="studio-card">
            <div class="studio-shot">
                <img src="{{ template_asset('img/demo/g1Kr4Ozfoac-1600.jpg') }}" alt="Designer at a laptop">
                <h4>Web Development</h4>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
        </article>
        <article class="studio-card">
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
            <div class="studio-shot">
                <img src="{{ template_asset('img/demo/CPs2X8JYmS8-1600.jpg') }}" alt="Person at a laptop">
                <h4>Branding</h4>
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
                    <li>Company identity</li>
                    <li>Custom Design</li>
                    <li>Monthly Backup</li>
                    <li>5 GB Disk Space</li>
                    <li>SSL Certification</li>
                    <li>Up to 50 Content Updates</li>
                    <li>Free Email Support</li>
                </ul>
            </article>
            <article class="studio-plan">
                <h2>WEB Plus</h2>
                <p>799'99 $ for first year</p>
                <p>359'99 $ for renewal</p>
                <ul>
                    <li>Company identity</li>
                    <li>Custom Design</li>
                    <li>Monthly Backup</li>
                    <li>5 GB Disk Space</li>
                    <li>SSL Certification</li>
                    <li>Up to 50 Content Updates</li>
                    <li>Free Email Support</li>
                </ul>
            </article>
            <article class="studio-plan">
                <h2>WEB Store</h2>
                <p>999'99 $ for first year</p>
                <p>499'99 $ for renewal</p>
                <ul>
                    <li>Company identity</li>
                    <li>Custom Design</li>
                    <li>Monthly Backup</li>
                    <li>5 GB Disk Space</li>
                    <li>SSL Certification</li>
                    <li>Up to 50 Content Updates</li>
                    <li>Free Email Support</li>
                </ul>
            </article>
            <article class="studio-plan">
                <h2>WEB Cover</h2>
                <p>1199'99 $ for first year</p>
                <p>599'99 $ for renewal</p>
                <ul>
                    <li>Company identity</li>
                    <li>Custom Design</li>
                    <li>Monthly Backup</li>
                    <li>5 GB Disk Space</li>
                    <li>SSL Certification</li>
                    <li>Up to 50 Content Updates</li>
                    <li>Free Email Support</li>
                </ul>
            </article>
        </div>
    </section>
    <p class="studio-more"><a href="#packets">Learn more</a></p>

    <section class="studio-talk">
        <p>WORK WITH US</p>
        <h3>Let's Talk</h3>
    </section>

    <footer class="studio-footer">
        <h3>Leave us an Email to Contact Us!</h3>
        <p>Phone 123-456-7890</p>
        <p>Email mail@yourcompany.com</p>
        <form action="#top" method="get">
            <input name="name" placeholder="Name" aria-label="Name">
            <input type="email" name="email" placeholder="Email" aria-label="Email">
            <textarea name="message" rows="4" placeholder="Message" aria-label="Message"></textarea>
            <button type="submit">Send Message</button>
        </form>
        <ul class="studio-footer-links">
            <li><a href="#top">Home</a></li>
            <li><a href="#services">Blog</a></li>
            <li><a href="#packets">Shop</a></li>
            <li><a href="#top">Contact us</a></li>
        </ul>
        <small>© All Rights Reserved.</small>
    </footer>
</div>
@endsection
