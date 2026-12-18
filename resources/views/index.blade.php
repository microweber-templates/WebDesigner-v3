@extends('templates.base::layouts.master')

@section('head')
<style>
    body.WebDesigner .navigation-holder,
    body.WebDesigner #footer-layout,
    body.WebDesigner .mw-powered-by { display: none !important; }
    .studio { color: #1c1c1c; background: #fff; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .studio a { color: inherit; text-decoration: none; }
    .studio-header { background: #111; position: sticky; top: 0; z-index: 5; }
    .studio-bar { max-width: 1120px; margin: 0 auto; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .studio-wordmark { color: #fff; font-weight: 800; letter-spacing: 0.06em; font-size: 18px; }
    .studio-nav { display: flex; gap: 18px; list-style: none; margin: 0; padding: 0; align-items: center; }
    .studio-nav a { color: #fff; font-size: 15px; }
    .studio-btn { display: inline-block; background: #111; color: #fff; border: 0; padding: 12px 18px; font-weight: 700; }
    .studio-btn.light { background: #fff; color: #111; }
    .studio-hero { position: relative; min-height: 620px; display: grid; color: #fff; }
    .studio-hero img { width: 100%; height: 620px; object-fit: cover; grid-area: 1 / 1; }
    .studio-hero-copy { grid-area: 1 / 1; align-self: center; max-width: 760px; padding: 48px 28px; background: rgba(0,0,0,0.45); }
    .studio-hero h1 { font-size: 40px; line-height: 1.15; margin: 0 0 14px; }
    .studio-hero p { margin: 0 0 12px; }
    .studio-services, .studio-best, .studio-portfolio, .studio-packets, .studio-talk { max-width: 1120px; margin: 0 auto; padding: 48px 20px; }
    .studio-services h2, .studio-best h2, .studio-portfolio h2, .studio-packets h2, .studio-talk h2 { margin: 0 0 18px; font-size: 32px; }
    .studio-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
    .studio-grid article, .studio-cards article { background: #f6f6f6; padding: 16px; }
    .studio-grid h3, .studio-cards h3 { margin: 0 0 8px; }
    .studio-best { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; }
    .studio-best img { width: 100%; height: 320px; object-fit: cover; }
    .studio-kicker { letter-spacing: 0.08em; font-weight: 800; margin: 0 0 8px; }
    .studio-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
    .studio-cards img { width: 100%; height: 180px; object-fit: cover; }
    .studio-plans { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
    .studio-plans article { background: #111; color: #fff; padding: 18px; }
    .studio-plans h3 { margin: 0 0 8px; }
    .studio-plans ul { margin: 12px 0 0; padding-left: 16px; }
    .studio-fields { display: grid; gap: 10px; max-width: 520px; }
    .studio-fields input, .studio-fields textarea { width: 100%; border: 1px solid #ccc; padding: 10px; font: inherit; }
    .studio-footer { background: #111; color: #fff; padding: 28px 20px; }
    .studio-footer-bar { max-width: 1120px; margin: 0 auto; display: flex; justify-content: space-between; gap: 16px; }
    .studio-footer ul { display: flex; gap: 14px; list-style: none; margin: 8px 0 0; padding: 0; }
    .studio-footer a { color: #fff; }
    .studio-copy { margin: 0; text-align: center; background: #f6f6f6; color: #666; padding: 12px; font-size: 13px; }
    @media (max-width: 800px) {
        .studio-bar, .studio-grid, .studio-best, .studio-cards, .studio-plans, .studio-footer-bar { display: block; }
        .studio-hero h1 { font-size: 30px; }
        .studio-grid article, .studio-plans article { margin-top: 12px; }
    }
</style>
@endsection

@section('content')
<div class="studio" id="top">
    <header class="studio-header">
        <div class="studio-bar">
            <a class="studio-wordmark" href="#top">WEB DESIGN STUDIO</a>
            <nav aria-label="Primary">
                <ul class="studio-nav">
                    <li><a href="#services">Our Services</a></li>
                    <li><a href="#blog">Blog</a></li>
                    <li><a href="#packets">Shop</a></li>
                    <li><a href="#contact">Contact us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="studio-hero">
        <img src="{{ template_asset('img/studio/pair.jpg') }}" alt="Two people working at laptops in a bright office">
        <div class="studio-hero-copy">
            <h1>WEB DESIGN SERVICES AND CORPORATE IDENTIUTY</h1>
            <p>Make your business visible anytime, anywhere with us.</p>
            <p>Enhance your brand with the help of our expert and ambitious team.</p>
            <p>Choose from our range of digital and creative services designed specifically to expand your business story.</p>
            <a class="studio-btn light" href="#packets">MAKE YOUR SITE WITH US</a>
        </div>
    </section>

    <section class="studio-services" id="services">
        <h2>Our Services</h2>
        <p>Feel free to invite us to speak at your next project or to be of assistance on business, brand, design or innovation topics.</p>
        <div class="studio-grid">
            <article>
                <h3>Web Design</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat.</p>
            </article>
            <article>
                <h3>Marketing</h3>
                <p>Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
            </article>
            <article>
                <h3>Web Development</h3>
                <p>Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
            </article>
            <article>
                <h3>Branding</h3>
                <p>Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris. Nulla facilisi.</p>
            </article>
        </div>
    </section>

    <section class="studio-best" id="best">
        <img src="{{ template_asset('img/studio/screens.jpg') }}" alt="Two monitors with abstract color layouts">
        <div>
            <p class="studio-kicker">QUALITY DEVELEPMENT</p>
            <h2>What We Do Best</h2>
            <p>01. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi scelerisque justo sed mattis volutpat. Aenean eu felis nisi.</p>
            <h3>Product Design</h3>
            <p>02. Aenean eu felis nisi. Suspendisse quis porta tortor, id cursus mauris.</p>
            <p>03. Graphic and video</p>
            <p>04. Brand systems, sites, and the pages that carry them.</p>
        </div>
    </section>

    <section class="studio-portfolio" id="portfolio">
        <h2>Our Portfolio</h2>
        <p>Our Partners. Trusted by over 350 companies around the world and growing.</p>
        <div class="studio-cards">
            <article>
                <img src="{{ template_asset('img/studio/screens.jpg') }}" alt="Abstract layout on studio monitors">
                <h3>web design</h3>
            </article>
            <article>
                <img src="{{ template_asset('img/studio/brand.jpg') }}" alt="Color swatches and a closed notebook">
                <h3>logo</h3>
            </article>
            <article>
                <img src="{{ template_asset('img/studio/pair.jpg') }}" alt="Designers at work in the studio">
                <h3>personal design</h3>
            </article>
        </div>
    </section>

    <section class="studio-packets" id="packets">
        <h2>Our Web Packets</h2>
        <div class="studio-plans">
            <article>
                <h3>WEB</h3>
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
            <article>
                <h3>WEB Plus</h3>
                <p>799'99 $ for first year</p>
                <p>359'99 $ for renewal</p>
            </article>
            <article>
                <h3>WEB Store</h3>
                <p>999'99 $ for first year</p>
                <p>499'99 $ for renewal</p>
            </article>
            <article>
                <h3>WEB Cover</h3>
                <p>1199'99 $ for first year</p>
                <p>599'99 $ for renewal</p>
            </article>
        </div>
    </section>

    <section class="studio-talk" id="blog">
        <h2>Work with us</h2>
        <p>Let's Talk. Leave us an Email to Contact Us.</p>
    </section>

    <section class="studio-talk" id="contact">
        <h2>Contact us</h2>
        <form class="studio-fields" action="#contact" method="get">
            <label>Name<input name="name" placeholder="Name"></label>
            <label>Email<input type="email" name="email" placeholder="Email"></label>
            <button class="studio-btn" type="submit">Send Message</button>
        </form>
    </section>

    <footer class="studio-footer">
        <div class="studio-footer-bar">
            <strong>WEB DESIGN STUDIO</strong>
            <ul>
                <li><a href="#services">Our Services</a></li>
                <li><a href="#portfolio">Our Portfolio</a></li>
                <li><a href="#packets">Shop</a></li>
                <li><a href="#contact">Contact us</a></li>
            </ul>
        </div>
    </footer>
    <p class="studio-copy">© All Rights Reserved. WEB DESIGN STUDIO</p>
</div>
@endsection
