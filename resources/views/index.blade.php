@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
<style>
    body.Freelancer .navigation-holder,
    body.Freelancer .footer-background { display: none !important; }
    .fl-page { font-family: Jost, sans-serif; background: #fff; color: #1a1a1a; }
    .fl-page h1, .fl-page h2, .fl-page h3, .fl-page p, .fl-page a { color: #1a1a1a; }
    .fl-page a { text-decoration: none; }
    .fl-wrap { max-width: 1120px; margin: 0 auto; padding: 0 24px; }
    .fl-header { position: relative; background: rgb(0, 0, 0); display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 0 88px 0 63px; height: 106px; min-height: 106px; box-sizing: border-box; flex-wrap: nowrap; }
    .fl-nav { display: flex; gap: 8px 26px; flex-wrap: nowrap; }
    .fl-page .fl-header a { color: rgb(255, 255, 255); }
    .fl-page .fl-header .fl-nav a.is-home span { position: relative; }
    .fl-page .fl-header .fl-nav a.is-home span::after { content: ""; position: absolute; left: 0; right: 0; bottom: -6px; height: 1px; background: rgb(255, 255, 255); }
    .fl-page a.fl-mark, .fl-page a.fl-mark b { color: #fff; font-weight: 600; font-size: 30px; line-height: 43px; letter-spacing: 0; }
    .fl-page a.fl-phone { color: rgb(255, 255, 255); border: 2px solid rgb(255, 255, 255); border-radius: 100px; padding: 10px 32px; font-weight: 400; font-size: 16px; }
    .fl-toggle { display: none; width: 25px; height: 25px; padding: 0; border: 0; background: transparent; flex-direction: column; justify-content: center; gap: 4px; }
    .fl-toggle span { display: block; height: 2px; background: rgb(255, 255, 255); }
    .fl-hero { position: relative; background: #000; min-height: 820px; overflow: hidden; }
    .fl-wave { position: absolute; top: 0; left: 0; height: 100%; width: auto; z-index: 1; display: block; pointer-events: none; }
    .fl-wave path { fill: #ffcf57; }
    .fl-hero-inner { position: relative; z-index: 2; max-width: 1120px; margin: 0 auto; min-height: 820px; padding: 401px 24px 36px; }
    .fl-hero-copy { max-width: 640px; position: relative; z-index: 3; }
    .fl-hello { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
    .fl-hello img { width: 74px; height: 74px; border-radius: 50%; object-fit: cover; background: #fff; }
    .fl-page .fl-hero h1 { color: rgb(0, 0, 0); background: #fff; border-radius: 999px; display: inline-block; margin: 0; padding: 10px 22px; font-size: 44px; line-height: 1.1; font-weight: 400; box-shadow: 0 1rem 3rem rgba(0,0,0,.18); }
    .fl-page .fl-hero h1 b { color: rgb(0, 0, 0); font-weight: 700; }
    .fl-page .fl-hero h2 { color: rgb(255, 206, 83); background: #fff; border-radius: 100px; display: block; width: fit-content; max-width: 100%; margin: 0 0 22px; padding: 12px 22px; font-size: 38px; font-weight: 400; line-height: 1.25; box-shadow: 0 1rem 3rem rgba(0,0,0,.18); }
    .fl-page a.fl-talk { color: rgb(255, 255, 255); background: rgb(0, 0, 0); border: 2px solid rgb(255, 255, 255); border-radius: 100px; display: inline-block; padding: 12px 26px; font-weight: 400; }
    .fl-portrait { position: absolute; z-index: 3; left: 739px; top: 330px; width: 550px; height: 367px; border-radius: 0; background: transparent; overflow: visible; }
    .fl-disc { position: absolute; z-index: 1; top: -50px; left: 51px; width: 350px; height: 350px; border-radius: 100%; background: #fff; pointer-events: none; }
    .fl-portrait img { position: relative; z-index: 2; width: 550px; height: 367px; max-width: none; object-fit: contain; display: block; }
    .fl-story, .fl-facts, .fl-services, .fl-projects, .fl-contact { padding: 72px 0; }
    .fl-clients { background: #f9f9f9; padding: 56px 0; }
    .fl-split { display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: center; }
    .fl-photo { width: 100%; height: 420px; object-fit: cover; border-radius: 20px; display: block; }
    .fl-pill { background: #ffcf57; border-radius: 12px; display: flex; align-items: center; justify-content: flex-end; gap: 16px; padding: 10px 14px 10px 24px; margin-bottom: 18px; }
    .fl-pill img { width: 86px; height: 86px; border-radius: 50%; object-fit: cover; }
    .fl-page .fl-pill h2 { color: #fff; margin: 0; font-size: 52px; font-weight: 400; }
    .fl-services .fl-pill, .fl-projects .fl-pill { min-height: 180px; border-radius: 10px; justify-content: center; }
    .fl-services .fl-pill { width: min(925px, 100%); margin-left: auto; margin-right: auto; }
    .fl-services .fl-pill img, .fl-projects .fl-pill img { width: 160px; height: 160px; border-radius: 100px; }
    .fl-projects .fl-pill { width: min(735px, 100%); margin-left: auto; margin-right: -21px; }
    .fl-svc { display: flex; align-items: center; justify-content: space-between; gap: 18px; }
    .fl-ico { width: 90px; height: 90px; flex: 0 0 90px; }
    .fl-story .fl-pill { border-radius: 10px; min-height: 160px; }
    .fl-story .fl-pill img { width: 160px; height: 160px; border-radius: 100px; }
    .fl-page .fl-story .fl-pill h2 { color: rgb(255, 255, 255); font-size: 52px; font-weight: 400; }
    .fl-say { background: rgb(255, 207, 87); border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 24px; width: 545px; min-height: 180px; margin: 0 0 28px -21px; padding: 16px 24px; box-sizing: border-box; }
    .fl-say img { width: 160px; height: 160px; border-radius: 100px; object-fit: cover; }
    .fl-page .fl-say h2 { color: rgb(255, 255, 255); margin: 0; font-size: 52px; font-weight: 400; }
    .fl-contact-grid { display: grid; grid-template-columns: 273px 273px minmax(0, 1fr); gap: 0 20px; align-items: start; }
    .fl-contact-card { background: #fff; padding: 60px 30px 30px; box-sizing: border-box; }
    .fl-services-card { border-radius: 10px 0 0 10px; border-right: 1px solid rgb(236, 236, 236); }
    .fl-about-card { border-radius: 0 10px 10px 0; }
    .fl-contact-card strong { display: block; margin: 0 0 12px; font-size: 16px; font-weight: 700; }
    .fl-contact-card strong.fl-next { margin-top: 24px; }
    .fl-socials { display: flex; gap: 25px; margin-bottom: 8px; }
    .fl-page .fl-socials a { width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; color: rgb(0, 0, 0); border-radius: 100px; }
    .fl-socials i { font-family: "Material Design Icons"; font-size: 20px; line-height: 1; font-style: normal; }
    .fl-socials i:before { font-family: "Material Design Icons"; color: rgb(0, 0, 0); }
    .fl-chips { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .fl-page .fl-chips a { color: rgb(0, 0, 0); background: transparent; border: 1px solid rgb(236, 236, 236); border-radius: 20px; padding: 7px 14px; font-size: 14px; font-weight: 400; }
    .fl-page a.fl-mail { color: rgb(255, 196, 48); font-size: 16px; font-weight: 400; }
    .fl-checks { display: flex; flex-wrap: wrap; gap: 24px; }
    .fl-checks label { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; width: 108px; height: 73px; box-sizing: border-box; background: rgb(255, 255, 255); border: 1px solid rgb(236, 236, 236); border-radius: 5px; color: rgb(0, 0, 0); }
    .fl-page .fl-story h3 { margin: 0 0 12px; font-size: 44px; font-weight: 700; }
    .fl-page .fl-services h3 { margin: 0 0 12px; color: rgb(0, 0, 0); font-size: 44px; font-weight: 400; }
    .fl-page .fl-contact h3 { margin: 0 0 12px; font-size: 28px; }
    .fl-page .fl-story p, .fl-page .fl-services p, .fl-page .fl-contact p { line-height: 1.6; margin: 0 0 12px; }
    .fl-page .fl-story a { color: #111; text-decoration: underline; }
    .fl-card { border: 1px solid #ececec; border-radius: 20px; overflow: hidden; }
    .fl-card h3 { margin: 0; padding: 16px 24px; border-bottom: 1px solid #ececec; }
    .fl-row { display: flex; border-bottom: 1px solid #ececec; }
    .fl-row span { min-width: 140px; padding: 14px 22px; color: #ffce53; font-weight: 700; border-right: 1px solid #ececec; }
    .fl-row b { padding: 14px 18px; font-size: 16px; font-weight: 400; }
    .fl-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .fl-stat { border-bottom: 1px solid #ececec; padding-bottom: 12px; }
    .fl-page .fl-stat b { color: rgb(0, 0, 0); font-size: 64px; font-weight: 400; display: block; line-height: 1; }
    .fl-page .fl-stat p { margin: 6px 0 0; }
    .fl-page .fl-clients h2 { text-align: center; margin: 0 0 28px; }
    .fl-logos { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 28px 48px; }
    .fl-logos img { width: 100px; height: auto; max-width: 100px; object-fit: contain; }
    .fl-services { background: #fff; border-top: 1px solid #ececec; }
    .fl-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .fl-svc { background: #fff; border: 1px solid #ececec; border-radius: 20px; padding: 28px 24px 32px; }
    .fl-projects { background: #f9f9f9; }
    .fl-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .fl-work { background: #fff; border-radius: 18px; overflow: hidden; }
    .fl-work img { width: 100%; height: 240px; object-fit: cover; display: block; }
    .fl-work div { padding: 16px 18px 20px; }
    .fl-page .fl-work p { color: #ffce53; font-weight: 700; margin: 0 0 4px; }
    .fl-page .fl-work h3 { margin: 0; font-size: 22px; }
    .fl-contact { background: #fff; }
    .fl-page p.fl-lead { color: #ffce53; font-weight: 700; font-size: 20px; }
    .fl-form { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 24px; margin-top: 0; }
    .fl-form .fl-checks, .fl-form textarea, .fl-form .fl-send { grid-column: 1 / -1; }
    .fl-form input[type="text"], .fl-form input[type="email"], .fl-form textarea { font: inherit; border: 1px solid #ececec; border-radius: 5px; padding: 14px 14px; background: #fff; min-height: 52px; }
    .fl-form input[type="checkbox"] { width: auto; min-height: 0; margin: 0; }
    .fl-form textarea { min-height: 100px; }
    .fl-page button.fl-send { color: rgb(255, 255, 255); background: rgb(0, 0, 0); border: 2px solid rgb(0, 0, 0); border-radius: 100px; padding: 12px 28px; font-weight: 400; width: fit-content; justify-self: end; cursor: pointer; }
    .fl-footer { background: #111; padding: 28px 16px 28px 75px; text-align: left; }
    .fl-page .fl-footer p { color: #fff; margin: 0; font-size: 14px; font-weight: 400; }
    @media (max-width: 1200px) {
        .fl-contact-grid { grid-template-columns: 1fr 1fr; }
        .fl-form { grid-column: 1 / -1; min-width: 0; }
        .fl-contact-card { min-width: 0; }
        .fl-checks { max-width: 100%; }
    }
    @media (max-width: 800px) {
        .fl-page { overflow-x: clip; }
        .fl-hero { min-height: 1018px; }
        .fl-hero-inner { min-height: 0; }
        .fl-wave { height: 100%; }
        .fl-split, .fl-grid, .fl-cards, .fl-contact-grid, .fl-form { grid-template-columns: 1fr; }
        .fl-grid, .fl-cards, .fl-svc, .fl-svc > div, .fl-work { min-width: 0; }
        .fl-svc { box-sizing: border-box; max-width: 100%; }
        .fl-page .fl-services h3 { font-size: 28px; }
        .fl-ico { width: 64px; height: 64px; flex-basis: 64px; }
        .fl-stats { grid-template-columns: 1fr 1fr; }
        .fl-page .fl-stat b { font-size: 27.85px; }
        .fl-page .fl-story .fl-pill h2 { font-size: 24.71px; }
        .fl-nav { display: none; }
        .fl-header { display: block; height: auto; min-height: 141px; padding: 25px 16px 18px; }
        .fl-mark { display: inline-block; }
        .fl-phone { display: inline-block; margin: 5px 0 0 112px; }
        .fl-toggle { display: inline-flex; position: absolute; left: 326px; top: 85px; }
        .fl-hero-inner { padding-top: 80px; min-height: 0; }
        .fl-portrait { position: absolute; left: 12px; top: 618px; width: 550px; height: 367px; margin: 0; }
        .fl-disc { left: 1px; top: -50px; }
        .fl-services-card, .fl-about-card { border-radius: 10px; border-right: 0; }
        .fl-checks { gap: 16px; }
        .fl-portrait img { width: 550px; height: 367px; }
        .fl-page .fl-hero h1 { font-size: 32px; }
        .fl-page .fl-hero h2 { font-size: 22px; }
        .fl-photo { height: 260px; }
        .fl-say { width: min(545px, 100%); margin-left: 0; }
        .fl-services .fl-pill, .fl-projects .fl-pill { width: 100%; max-width: 100%; margin-right: 0; box-sizing: border-box; flex-wrap: wrap; }
        .fl-services .fl-pill img, .fl-projects .fl-pill img { width: 96px; height: 96px; }
        .fl-page .fl-services .fl-pill h2, .fl-page .fl-projects .fl-pill h2 { font-size: 32px; }
        .fl-projects .fl-pill { margin-right: 0; width: 100%; }
        .fl-page button.fl-send { justify-self: start; }
    }
</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="fl-page">
    <header class="fl-header" id="top">
        <a class="fl-mark" href="{{ site_url() }}"><b>#FreeLancer</b></a>
        <button class="fl-toggle" type="button" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
        <nav class="fl-nav" aria-label="Primary">
            <a class="is-home" href="{{ site_url() }}"><span>Home</span></a>
            <a href="#blog">Blog</a>
            <a href="#contact">Contact us</a>
        </nav>
        <a class="fl-phone" href="tel:+35989123456">+359 89 123 456</a>
    </header>

    <section class="fl-hero" aria-label="Introduction">
        <svg class="fl-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" aria-hidden="true">
            <path d="M0,160L24,160C48,160,96,160,144,138.7C192,117,240,75,288,64C336,53,384,75,432,106.7C480,139,528,181,576,208C624,235,672,245,720,240C768,235,816,213,864,186.7C912,160,960,128,1008,133.3C1056,139,1104,181,1152,202.7C1200,224,1248,224,1296,197.3C1344,171,1392,117,1416,90.7L1440,64L1440,0L1416,0C1392,0,1344,0,1296,0C1248,0,1200,0,1152,0C1104,0,1056,0,1008,0C960,0,912,0,864,0C816,0,768,0,720,0C672,0,624,0,576,0C528,0,480,0,432,0C384,0,336,0,288,0C240,0,192,0,144,0C96,0,48,0,24,0L0,0Z"></path>
        </svg>
        <div class="fl-hero-inner">
            <div class="fl-hero-copy">
                <div class="fl-hello">
                    <img src="{{ template_asset('img/layouts/freelancer/happy-bearded-young-man.jpg') }}" alt="Joshua">
                    <h1>Hello <b>friend</b>!</h1>
                </div>
                <h2>I’m available for freelance work.</h2>
                <a class="fl-talk" href="#contact">Let's Talk</a>
            </div>
        </div>
        <div class="fl-portrait">
            <span class="fl-disc" aria-hidden="true"></span>
            <img src="{{ template_asset('img/layouts/freelancer/portrait-happy-excited-man-holding-laptop-computer.png') }}" alt="Joshua with a laptop">
        </div>
    </section>

    <section class="fl-story" id="story">
        <div class="fl-wrap fl-split">
            <img class="fl-photo" src="{{ template_asset('img/layouts/freelancer/couple-working-from-home-together-sofa.jpg') }}" alt="Two people working together on a sofa">
            <div>
                <div class="fl-pill">
                    <h2>My Story</h2>
                    <img src="{{ template_asset('img/layouts/freelancer/happy-bearded-young-man.jpg') }}" alt="Joshua">
                </div>
                <h3>A little bit about Joshua</h3>
                <p>This one-page HTML portfolio is provided by <a href="https://microweber.com">Microweber</a>. This layout is based on Bootstrap v5.1.3 CSS and JS libraries. Image credits go to <a href="https://unsplash.com">Unsplash</a> and <a href="https://freepik.com">FreePik</a> for images used in this page. You are allowed to use this template for your websites. You are not allowed to redistribute the template ZIP file on any other website. Please contact us for more info.</p>
            </div>
        </div>
    </section>

    <section class="fl-facts">
        <div class="fl-wrap fl-split">
            <div class="fl-card">
                <h3>Information</h3>
                <div class="fl-row"><span>Name</span><b>Joshua Morgan</b></div>
                <div class="fl-row"><span>Birthday</span><b>Aug 12, 1986</b></div>
                <div class="fl-row"><span>Phone</span><b>120-240-9600</b></div>
                <div class="fl-row"><span>Email</span><b>hello@josh.design</b></div>
            </div>
            <div class="fl-stats">
                <div class="fl-stat"><b>20+</b><p>Years of Experiences</p></div>
                <div class="fl-stat"><b>245</b><p>Happy Customers</p></div>
                <div class="fl-stat"><b>640</b><p>Project Finished</p></div>
                <div class="fl-stat"><b>72+</b><p>Digital Awards</p></div>
            </div>
        </div>
    </section>

    <section class="fl-clients">
        <div class="fl-wrap">
            <h2>Companies I've had worked</h2>
            <div class="fl-logos">
                <img src="{{ template_asset('img/layouts/freelancer/clients/cachet.svg') }}" alt="Cachet">
                <img src="{{ template_asset('img/layouts/freelancer/clients/guitar-center.svg') }}" alt="Guitar Center">
                <img src="{{ template_asset('img/layouts/freelancer/clients/tokico.svg') }}" alt="Tokico">
                <img src="{{ template_asset('img/layouts/freelancer/clients/shopify.svg') }}" alt="Shopify">
                <img src="{{ template_asset('img/layouts/freelancer/clients/profil-rejser.svg') }}" alt="Profil Rejser">
            </div>
        </div>
    </section>

    <section class="fl-services" id="services">
        <div class="fl-wrap">
            <div class="fl-pill">
                <img src="{{ template_asset('img/layouts/freelancer/handshake-man-woman-after-signing-business-contract-closeup.jpg') }}" alt="Handshake after a signed contract">
                <h2>Services</h2>
            </div>
            <div class="fl-grid">
                <article class="fl-svc">
                    <div>
                        <h3>Websites</h3>
                        <p>You may want to explore Too CSS for great collection of free HTML CSS templates.</p>
                    </div>
                    <svg class="fl-ico" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="1.2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.8 3.8 5.8 3.8 9s-1.3 6.2-3.8 9c-2.5-2.8-3.8-5.8-3.8-9S9.5 5.8 12 3z"/></svg>
                </article>
                <article class="fl-svc">
                    <div>
                        <h3>Branding</h3>
                        <p>You can explore more CSS templates on TemplateMo website by browsing through different tags.</p>
                    </div>
                    <svg class="fl-ico" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="1.2" aria-hidden="true"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3 11c.4.4.7.9.8 1.5h4.4c.1-.6.4-1.1.8-1.5A6 6 0 0 0 12 3z"/></svg>
                </article>
                <article class="fl-svc">
                    <div>
                        <h3>Ecommerce</h3>
                        <p>If you need a customized ecommerce website for your business, feel free to discuss with me.</p>
                    </div>
                    <svg class="fl-ico" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="1.2" aria-hidden="true"><rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/></svg>
                </article>
                <article class="fl-svc">
                    <div>
                        <h3>SEO</h3>
                        <p>To list your website first on any search engine, we will work together. First Portfolio is one-page CSS Template for free download.</p>
                    </div>
                    <svg class="fl-ico" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="1.2" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v8M9 10.5h4.2a1.8 1.8 0 0 1 0 3.6H9"/></svg>
                </article>
            </div>
        </div>
    </section>

    <section class="fl-projects" id="blog">
        <div class="fl-wrap">
            <div class="fl-pill">
                <img src="{{ template_asset('img/layouts/freelancer/happy-bearded-young-man.jpg') }}" alt="">
                <h2>Projects</h2>
            </div>
            <div class="fl-cards">
                <article class="fl-work">
                    <img src="{{ template_asset('img/layouts/freelancer/projects/nikhil-KO4io-eCAXA-unsplash.jpg') }}" alt="Branding project">
                    <div><p>Branding</p><h3>Story Title Three</h3></div>
                </article>
                <article class="fl-work">
                    <img src="{{ template_asset('img/layouts/freelancer/projects/the-5th-IQYR7N67dhM-unsplash.jpg') }}" alt="Photography project">
                    <div><p>Photography</p><h3>Story Title Two</h3></div>
                </article>
                <article class="fl-work">
                    <img src="{{ template_asset('img/layouts/freelancer/projects/true-agency-9Bjog5FZ-oc-unsplash.jpg') }}" alt="Website project">
                    <div><p>Website</p><h3>Story Title</h3></div>
                </article>
            </div>
        </div>
    </section>

    <section class="fl-contact" id="contact">
        <div class="fl-wrap">
            <div class="fl-say">
                <img src="{{ template_asset('img/layouts/freelancer/aerial-view-man-using-computer-laptop-wooden-table.jpg') }}" alt="Hands on a laptop">
                <h2>Say Hi</h2>
            </div>
            <div class="fl-contact-grid">
                <aside class="fl-contact-card fl-services-card">
                    <strong>Services</strong>
                    <div class="fl-chips">
                        <a href="#services">Websites</a>
                        <a href="#services">Branding</a>
                        <a href="#services">Ecommerce</a>
                        <a href="#services">SEO</a>
                    </div>
                    <strong class="fl-next">Stay connected</strong>
                    <div class="fl-socials">
                        <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a>
                        <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a>
                        <a href="https://linkedin.com/in/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a>
                    </div>
                    <strong class="fl-next">Start a project</strong>
                    <p>I’m available for freelance projects</p>
                </aside>
                <aside class="fl-contact-card fl-about-card">
                    <strong>About</strong>
                    <p>Joshua is a professional web developer. Feel free to get in touch with me.</p>
                    <strong class="fl-next">Email</strong>
                    <p><a class="fl-mail" href="mailto:hello@josh.design">hello@josh.design</a></p>
                    <strong class="fl-next">Call</strong>
                    <p><a class="fl-mail" href="tel:120-240-9600">120-240-9600</a></p>
                </aside>
                <form class="fl-form" action="#contact">
                    <input type="text" name="name" placeholder="Name" aria-label="Name">
                    <input type="email" name="email" placeholder="Email address" aria-label="Email address">
                    <div class="fl-checks">
                        <label><input type="checkbox" name="choices[]" value="Websites"> Websites</label>
                        <label><input type="checkbox" name="choices[]" value="Branding"> Branding</label>
                        <label><input type="checkbox" name="choices[]" value="Ecommerce"> Ecommerce</label>
                        <label><input type="checkbox" name="choices[]" value="SEO"> SEO</label>
                    </div>
                    <textarea name="message" rows="4" placeholder="Tell me about your project" aria-label="Tell me about your project"></textarea>
                    <button class="fl-send" type="button">Send</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="fl-footer">
        <p>&copy; All Rights Reserved.</p>
    </footer>
</div>
</div>
@endsection





