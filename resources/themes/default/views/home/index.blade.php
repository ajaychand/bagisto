<!-- SEO Meta Content -->
@push ('meta')
    <meta
        name="description"
        content="KhatimaOne — discover nearby shops, compare local quotations and find trusted professionals in Khatima."
    />
@endPush

@push ('styles')
    <style>
        :root{--green:#145b43;--green2:#1d7655;--lime:#dff3a6;--orange:#ff8a3d;--ink:#17251e;--muted:#68776f;--line:#e8eee9;--paper:#fbfcfa;--white:#fff;--soft:#f2f7f2;--shadow:0 18px 48px rgba(24,67,47,.10)}
        .khatima-home *{box-sizing:border-box}
        #main:has(.khatima-home){overflow-x:hidden;max-width:100vw}
        .khatima-home{background:var(--paper);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;min-height:100vh;width:100%;max-width:100vw;overflow-x:hidden}
        .khatima-home button,.khatima-home input,.khatima-home select,.khatima-home textarea{font:inherit}
        .khatima-home button{cursor:pointer}
        .khatima-home a{color:inherit}
        .khatima-home .wrap{width:min(1180px,calc(100% - 40px));margin:auto}
        .khatima-home .topline{background:#103f31;color:#e9f6ec;font-size:12px;padding:8px 0}
        .khatima-home .topline .wrap{display:flex;justify-content:space-between;gap:12px}
        .khatima-home .topline b{color:#dff3a6}
        .khatima-home .header{background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:20}
        .khatima-home .headrow{display:flex;align-items:center;gap:25px;padding:16px 0}
        .khatima-home .brand{display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--ink);min-width:190px}
        .khatima-home .logo{width:42px;height:42px;border-radius:14px;background:var(--green);display:grid;place-items:center;color:#fff;font-size:22px;font-weight:900;box-shadow:0 7px 15px #145b4333}
        .khatima-home .brandname{font-size:19px;line-height:1;font-weight:850;letter-spacing:-.5px}
        .khatima-home .brandname span{color:var(--green2)}
        .khatima-home .tagline{display:block;font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.7px;margin-top:5px;text-transform:uppercase}
        .khatima-home .loc{display:flex;align-items:center;gap:9px;min-width:176px;border:0;background:none;text-align:left;color:var(--ink);padding:6px}
        .khatima-home .locicon{width:34px;height:34px;border-radius:11px;background:#edf6ed;display:grid;place-items:center;color:var(--green)}
        .khatima-home .loc small{display:block;font-size:10px;color:var(--muted);margin-bottom:3px}
        .khatima-home .loc strong{font-size:13px}
        .khatima-home .search{height:46px;background:#f5f8f5;border:1px solid #e7eee8;border-radius:13px;display:flex;align-items:center;gap:10px;flex:1;padding:0 14px}
        .khatima-home .search input{border:0;outline:0;background:transparent;width:100%;font-size:13px;color:var(--ink)}
        .khatima-home .search:focus-within{border-color:#8ab99e;box-shadow:0 0 0 3px #1d765514}
        .khatima-home .headactions{display:flex;align-items:center;gap:10px}
        .khatima-home .iconbtn{border:1px solid var(--line);background:#fff;border-radius:12px;width:43px;height:43px;color:var(--green);font-size:18px;display:grid;place-items:center;text-decoration:none}
        .khatima-home .login{border:0;background:var(--green);color:#fff;border-radius:12px;padding:13px 19px;font-size:13px;font-weight:750;text-decoration:none;display:inline-block}
        .khatima-home .hero{padding:35px 0 26px}
        .khatima-home .hero-panel{min-height:315px;border-radius:27px;overflow:hidden;background:radial-gradient(circle at 82% 20%,#4c9871 0,transparent 30%),linear-gradient(115deg,#104a37 0%,#176a4d 58%,#247755 100%);color:white;display:grid;grid-template-columns:1.12fr .88fr;position:relative;box-shadow:var(--shadow)}
        .khatima-home .hero-panel:after{content:"";position:absolute;width:370px;height:370px;border:1px solid #ffffff20;border-radius:50%;right:105px;top:-175px;box-shadow:0 0 0 38px #ffffff08,0 0 0 80px #ffffff06}
        .khatima-home .hero-copy{padding:40px 0 36px 44px;position:relative;z-index:2}
        .khatima-home .eyebrow{display:inline-flex;align-items:center;gap:8px;border:1px solid #ffffff40;background:#ffffff12;border-radius:100px;padding:7px 11px;font-size:11px;color:#e8f6df;font-weight:650}
        .khatima-home .eyedot{width:7px;height:7px;background:#d9f59a;border-radius:50%}
        .khatima-home .hero h1{font-size:clamp(32px,4.2vw,49px);line-height:1.08;letter-spacing:-1.8px;max-width:540px;margin:19px 0 12px;color:#fff}
        .khatima-home .hero h1 em{font-style:normal;color:#dff3a6}
        .khatima-home .hero p{font-size:14px;line-height:1.65;color:#d7e9dc;max-width:440px;margin:0 0 21px}
        .khatima-home .hero-search{display:flex;align-items:center;gap:8px;padding:6px;background:#fff;border-radius:14px;max-width:490px;box-shadow:0 10px 28px #072d2055}
        .khatima-home .hero-search input{min-width:0;flex:1;border:0;outline:0;padding:10px 10px;color:var(--ink);font-size:13px}
        .khatima-home .hero-search button{border:0;background:var(--orange);color:#2b241f;padding:12px 17px;border-radius:10px;font-weight:800;font-size:12px;white-space:nowrap}
        .khatima-home .hero-note{font-size:11px;color:#d6e8dc;margin-top:13px}
        .khatima-home .hero-art{position:relative;display:flex;align-items:center;justify-content:center;z-index:1;min-height:290px}
        .khatima-home .market-card{width:270px;background:#fff;color:var(--ink);border-radius:22px;padding:18px;box-shadow:0 22px 50px #062f2066;transform:rotate(3deg);position:relative;z-index:2}
        .khatima-home .market-top{display:flex;align-items:center;justify-content:space-between;font-size:11px;color:var(--muted)}
        .khatima-home .live{color:#26764b;background:#eaf7ed;border-radius:30px;padding:5px 8px;font-size:10px;font-weight:800}
        .khatima-home .market-card h3{font-size:17px;margin:16px 0 4px;letter-spacing:-.4px}
        .khatima-home .market-card p{font-size:11px;color:var(--muted);margin:0 0 13px}
        .khatima-home .mini-items{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
        .khatima-home .mini{background:#f4f8f3;border-radius:12px;text-align:center;padding:11px 4px 9px}
        .khatima-home .mini span{display:block;font-size:23px}
        .khatima-home .mini small{display:block;font-size:9px;color:#53665a;margin-top:5px;font-weight:700}
        .khatima-home .market-foot{display:flex;align-items:center;justify-content:space-between;margin-top:13px;border-top:1px solid var(--line);padding-top:12px;font-size:10px}
        .khatima-home .avatar-stack{display:flex}
        .khatima-home .avatar-stack i{font-style:normal;width:22px;height:22px;border-radius:50%;background:#f8c99f;border:2px solid #fff;margin-left:-5px;display:grid;place-items:center;font-size:9px}
        .khatima-home .float-pill{position:absolute;background:#fff;color:var(--ink);border-radius:13px;padding:11px 14px;box-shadow:0 12px 25px #062f2040;font-size:11px;font-weight:800;z-index:3}
        .khatima-home .float-pill span{font-size:16px;margin-right:7px}
        .khatima-home .float-one{left:5%;top:24%}
        .khatima-home .float-two{right:6%;bottom:17%}
        .khatima-home .trustrow{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:17px}
        .khatima-home .trust{display:flex;align-items:center;gap:11px;padding:11px 14px;background:#fff;border:1px solid var(--line);border-radius:14px}
        .khatima-home .trustico{width:35px;height:35px;border-radius:11px;display:grid;place-items:center;background:#eff7eb;font-size:17px}
        .khatima-home .trust b{display:block;font-size:11px}
        .khatima-home .trust small{display:block;color:var(--muted);font-size:10px;margin-top:3px}
        .khatima-home .section{padding:28px 0}
        .khatima-home .section-head{display:flex;justify-content:space-between;align-items:end;gap:16px;margin-bottom:17px}
        .khatima-home .kicker{font-size:10px;letter-spacing:1.4px;color:#43815d;text-transform:uppercase;font-weight:850}
        .khatima-home .section h2{font-size:24px;letter-spacing:-.7px;margin:5px 0 0}
        .khatima-home .sub{font-size:12px;color:var(--muted);margin-top:6px}
        .khatima-home .textlink{font-size:12px;color:var(--green);font-weight:800;text-decoration:none;white-space:nowrap}
        .khatima-home .feature-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px}
        .khatima-home .feature{border:1px solid var(--line);background:#fff;text-align:left;border-radius:17px;padding:16px 13px;min-height:151px;transition:.2s;position:relative;overflow:hidden}
        .khatima-home .feature:hover{transform:translateY(-4px);box-shadow:var(--shadow);border-color:#c7ddca}
        .khatima-home .feature .ficon{width:45px;height:45px;border-radius:14px;display:grid;place-items:center;font-size:23px;margin-bottom:12px;background:var(--tint)}
        .khatima-home .feature strong{font-size:12px;display:block;line-height:1.25}
        .khatima-home .feature small{font-size:10px;line-height:1.35;color:var(--muted);display:block;margin-top:5px}
        .khatima-home .feature .arrow{position:absolute;right:13px;top:16px;font-size:13px;color:#8b9a90}
        .khatima-home .feature.primary{background:#f3f8ec;border-color:#dbe8ce}
        .khatima-home .promo{margin:17px 0 5px;background:#fff1e5;border:1px solid #f7dfcc;border-radius:19px;padding:20px 23px;display:flex;align-items:center;justify-content:space-between;gap:20px}
        .khatima-home .promo-left{display:flex;align-items:center;gap:15px}
        .khatima-home .promo-icon{width:49px;height:49px;border-radius:15px;background:#ffe0c8;display:grid;place-items:center;font-size:25px}
        .khatima-home .promo h3{font-size:16px;margin:0 0 4px}
        .khatima-home .promo p{font-size:11px;color:#78665a;margin:0}
        .khatima-home .promo button{border:0;background:var(--green);color:white;border-radius:11px;padding:12px 16px;font-size:11px;font-weight:800;white-space:nowrap}
        .khatima-home .chips{display:flex;gap:9px;flex-wrap:wrap}
        .khatima-home .chip{border:1px solid var(--line);border-radius:100px;background:#fff;padding:10px 14px;font-size:11px;color:#52645a;font-weight:650}
        .khatima-home .chip.active{background:#eaf5e8;border-color:#cfe4cc;color:#1b6849}
        .khatima-home .shop-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
        .khatima-home .shop{background:#fff;border:1px solid var(--line);border-radius:17px;overflow:hidden}
        .khatima-home .shop-visual{height:115px;display:flex;align-items:center;justify-content:center;font-size:47px;background:linear-gradient(135deg,#eff7e9,#e1eee3);position:relative}
        .khatima-home .shop-visual.alt{background:linear-gradient(135deg,#fff1e4,#ffe5ce)}
        .khatima-home .shop-visual.blue{background:linear-gradient(135deg,#e8f3f7,#dcecf0)}
        .khatima-home .demo-tag{position:absolute;top:10px;left:10px;background:#ffffffd9;color:#68776f;border-radius:30px;padding:5px 8px;font-size:9px;font-weight:750}
        .khatima-home .shop-body{padding:13px 15px}
        .khatima-home .shop-title{display:flex;align-items:center;justify-content:space-between;gap:7px}
        .khatima-home .shop-title b{font-size:13px}
        .khatima-home .rating{font-size:10px;color:#9a6b18;font-weight:800}
        .khatima-home .shop-body p{font-size:10px;color:var(--muted);margin:7px 0 11px}
        .khatima-home .shop-bottom{display:flex;justify-content:space-between;align-items:center;font-size:10px;color:var(--muted)}
        .khatima-home .outline-btn{border:1px solid #dce9df;color:var(--green);border-radius:9px;background:#fff;font-size:10px;padding:7px 10px;font-weight:800}
        .khatima-home .how{background:#f1f7f0;border-radius:23px;padding:25px}
        .khatima-home .steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px}
        .khatima-home .step{display:flex;gap:12px;align-items:flex-start}
        .khatima-home .step-no{width:31px;height:31px;flex:0 0 31px;border-radius:10px;background:var(--green);color:#fff;display:grid;place-items:center;font-size:12px;font-weight:850}
        .khatima-home .step b{font-size:12px;display:block;margin:2px 0 5px}
        .khatima-home .step p{font-size:10px;color:var(--muted);line-height:1.5;margin:0}
        .khatima-home .vendor-band{background:#153f32;color:#fff;border-radius:22px;padding:23px 25px;display:flex;align-items:center;justify-content:space-between;gap:20px}
        .khatima-home .vendor-band h2{margin:0 0 7px;font-size:22px;color:#fff}
        .khatima-home .vendor-band p{margin:0;color:#d2e2d7;font-size:11px}
        .khatima-home .vendor-band button{border:0;background:var(--lime);color:#183a2d;font-weight:850;padding:13px 17px;border-radius:11px;font-size:11px;white-space:nowrap}
        .khatima-home .footer{background:#102f25;color:#c5d7cc;margin-top:35px;padding:32px 0 20px}
        .khatima-home .footrow{display:flex;justify-content:space-between;gap:25px;flex-wrap:wrap}
        .khatima-home .footbrand{color:#fff;font-weight:850;font-size:19px}
        .khatima-home .footbrand span{color:var(--lime)}
        .khatima-home .footer p{font-size:11px;max-width:340px;line-height:1.6;color:#b7cbbf}
        .khatima-home .footlinks{display:flex;gap:22px;flex-wrap:wrap;font-size:11px}
        .khatima-home .footlinks a{color:#e0ebe4;text-decoration:none}
        .khatima-home .copyright{border-top:1px solid #ffffff1c;margin-top:24px;padding-top:15px;font-size:10px;color:#92aa9a}
        .khatima-home .mobile-nav{display:none}
        .khatima-home .toast{position:fixed;bottom:24px;left:50%;transform:translate(-50%,20px);background:#173f31;color:#fff;padding:12px 16px;border-radius:12px;font-size:12px;box-shadow:var(--shadow);opacity:0;pointer-events:none;transition:.25s;z-index:50}
        .khatima-home .toast.show{opacity:1;transform:translate(-50%,0)}
        .khatima-home .modal-back{position:fixed;inset:0;background:#10251bcc;display:none;align-items:center;justify-content:center;padding:20px;z-index:40}
        .khatima-home .modal-back.show{display:flex}
        .khatima-home .modal{background:#fff;border-radius:20px;width:min(470px,100%);padding:23px;box-shadow:0 25px 80px #0004;color:var(--ink)}
        .khatima-home .modal-head{display:flex;align-items:center;justify-content:space-between}
        .khatima-home .modal h3{font-size:19px;margin:0}
        .khatima-home .close{border:0;background:#f0f4f0;border-radius:9px;width:32px;height:32px;font-size:18px}
        .khatima-home .modal p{font-size:11px;color:var(--muted);line-height:1.5}
        .khatima-home .formrow{display:grid;gap:6px;margin:13px 0}
        .khatima-home .formrow label{font-size:11px;font-weight:750}
        .khatima-home .formrow input,.khatima-home .formrow select,.khatima-home .formrow textarea{border:1px solid #dce6de;border-radius:10px;padding:11px;font-size:12px;outline:none}
        .khatima-home .formrow textarea{min-height:75px;resize:vertical}
        .khatima-home .submit{width:100%;border:0;background:var(--green);color:#fff;border-radius:11px;padding:13px;font-weight:850;font-size:12px;margin-top:5px}
        .khatima-home .disclaimer{font-size:9px!important;background:#f5f8f4;padding:9px;border-radius:9px}
        @media(max-width:900px){.khatima-home .headrow{gap:12px}.khatima-home .brand{min-width:150px}.khatima-home .loc{min-width:145px}.khatima-home .feature-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.khatima-home .hero-copy{padding-left:30px}.khatima-home .hero-art{transform:scale(.9)}.khatima-home .shop-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:620px){.khatima-home .wrap{width:min(100% - 28px,500px)}.khatima-home .topline .wrap{justify-content:center}.khatima-home .topline span:last-child{display:none}.khatima-home .headrow{padding:11px 0;display:grid;grid-template-columns:1fr auto;gap:10px}.khatima-home .brand{min-width:0}.khatima-home .logo{width:37px;height:37px}.khatima-home .brandname{font-size:17px}.khatima-home .headactions{grid-column:2;grid-row:1}.khatima-home .headactions .login{display:none}.khatima-home .headactions .iconbtn{width:38px;height:38px}.khatima-home .loc{grid-column:1/-1;grid-row:2;padding:2px}.khatima-home .search{grid-column:1/-1;grid-row:3;height:43px}.khatima-home .hero{padding:18px 0 15px}.khatima-home .hero-panel{grid-template-columns:minmax(0,1fr);min-height:0;border-radius:22px}.khatima-home .hero-copy{padding:25px 22px 20px}.khatima-home .hero h1{font-size:34px;max-width:400px;margin:15px 0 9px}.khatima-home .hero p{font-size:12px;margin-bottom:16px}.khatima-home .hero-search{max-width:none}.khatima-home .hero-search button{padding:11px 12px}.khatima-home .hero-art{min-height:190px;margin-top:-7px;transform:none}.khatima-home .market-card{width:235px;padding:13px;transform:rotate(2deg)}.khatima-home .market-card h3{font-size:15px;margin:10px 0 3px}.khatima-home .mini{padding:7px 3px}.khatima-home .mini span{font-size:19px}.khatima-home .float-one{left:4%;top:10%}.khatima-home .float-two{right:3%;bottom:8%}.khatima-home .float-pill{font-size:9px;padding:9px}.khatima-home .trustrow{gap:7px;margin-top:10px}.khatima-home .trust{padding:9px 7px;gap:6px}.khatima-home .trustico{width:28px;height:28px;font-size:13px}.khatima-home .trust b{font-size:9px}.khatima-home .trust small{font-size:8px}.khatima-home .section{padding:22px 0}.khatima-home .section h2{font-size:21px}.khatima-home .section-head{margin-bottom:13px}.khatima-home .feature-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.khatima-home .feature{min-height:135px;padding:13px}.khatima-home .feature .ficon{width:40px;height:40px;font-size:21px;margin-bottom:10px}.khatima-home .feature strong{font-size:11px}.khatima-home .feature small{font-size:9px}.khatima-home .promo{padding:14px;gap:10px}.khatima-home .promo-icon{width:39px;height:39px;font-size:21px}.khatima-home .promo h3{font-size:13px}.khatima-home .promo p{font-size:9px}.khatima-home .promo button{font-size:9px;padding:10px}.khatima-home .shop-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.khatima-home .shop-visual{height:90px;font-size:38px}.khatima-home .shop-body{padding:10px}.khatima-home .shop-title b{font-size:11px}.khatima-home .shop-body p{font-size:9px}.khatima-home .steps{grid-template-columns:minmax(0,1fr);gap:17px}.khatima-home .how{padding:18px}.khatima-home .vendor-band{align-items:flex-start;flex-direction:column;padding:20px}.khatima-home .vendor-band h2{font-size:19px}.khatima-home .footrow{display:block}.khatima-home .footlinks{margin-top:17px;gap:15px}.khatima-home .footer{padding-bottom:76px}.khatima-home .mobile-nav{display:flex;position:fixed;bottom:0;left:0;right:0;z-index:25;background:#fff;border-top:1px solid var(--line);justify-content:space-around;padding:8px 4px calc(8px + env(safe-area-inset-bottom));box-shadow:0 -6px 20px #163c2710}.khatima-home .mobile-nav a,.khatima-home .mobile-nav button{border:0;background:transparent;color:#63746a;font-size:9px;display:grid;justify-items:center;gap:3px;min-width:53px;text-decoration:none}.khatima-home .mobile-nav span{font-size:18px}.khatima-home .textlink{font-size:10px}}
    </style>
@endPush

<x-shop::layouts :has-header="false" :has-feature="false" :has-footer="false">
    <x-slot:title>
        KhatimaOne — Your Town. One Marketplace.
    </x-slot>

    <div class="khatima-home">
        <div class="topline"><div class="wrap"><span>🌿 <b>Made for Khatima</b> — shop local, hire local, grow local</span><span>One marketplace. Your neighbourhood.</span></div></div>

        <header class="header"><div class="wrap headrow">
            <a class="brand" href="#home" aria-label="KhatimaOne home"><span class="logo">K</span><span><span class="brandname">Khatima<span>One</span></span><span class="tagline">Your town. One marketplace.</span></span></a>
            <button class="loc" id="locationBtn"><span class="locicon">⌖</span><span><small>Your location</small><strong> Khatima, Uttarakhand ▾</strong></span></button>
            <label class="search"><span>⌕</span><input id="topSearch" placeholder="Search shops, services, products or anything local..." /><span style="font-size:10px;color:#94a29a">↵</span></label>
            <div class="headactions">
                <button class="iconbtn" title="Saved items" onclick="toast('Saved items will be available after sign-in.')">♡</button>
                <a class="iconbtn" href="{{ route('shop.checkout.cart.index') }}" title="Cart">🛒</a>
                <a class="login" href="{{ route('shop.customer.session.index') }}">Sign in</a>
            </div>
        </div></header>

        <main id="home">
            <section class="hero"><div class="wrap">
                <div class="hero-panel">
                    <div class="hero-copy">
                        <div class="eyebrow"><i class="eyedot"></i> KHATIMA'S LOCAL MARKETPLACE</div>
                        <h1>Your town has it all.<br><em>Find it right here.</em></h1>
                        <p>Discover nearby shops, compare quotations, find trusted professionals and connect with local sellers — all in one place.</p>
                        <div class="hero-search"><span style="color:#718078;padding-left:9px">⌕</span><input id="heroSearch" placeholder="What are you looking for today?" /><button onclick="runSearch(document.getElementById('heroSearch').value)">Search nearby</button></div>
                        <div class="hero-note">Try “electrician”, “cement”, “grocery” or “second-hand bike”.</div>
                    </div>
                    <div class="hero-art" aria-hidden="true">
                        <div class="float-pill float-one"><span>📍</span>Near you in Khatima</div>
                        <div class="market-card"><div class="market-top"><span>YOUR LOCAL MARKET</span><span class="live">● LOCAL</span></div><h3>Everything nearby, together.</h3><p>One simple place to discover local services and stores.</p><div class="mini-items"><div class="mini"><span>🛍️</span><small>Local shops</small></div><div class="mini"><span>🧰</span><small>Experts</small></div><div class="mini"><span>📋</span><small>Best quotes</small></div></div><div class="market-foot"><span>Supporting neighbourhood businesses</span><span class="avatar-stack"><i>✦</i><i>⌂</i><i>✓</i></span></div></div>
                        <div class="float-pill float-two"><span>🤝</span>Local people. Real connections.</div>
                    </div>
                </div>
                <div class="trustrow"><div class="trust"><span class="trustico">✓</span><span><b>Local-first discovery</b><small>Businesses around Khatima</small></span></div><div class="trust"><span class="trustico">₹</span><span><b>Compare before you decide</b><small>Get more than one quotation</small></span></div><div class="trust"><span class="trustico">🤝</span><span><b>Built around local trust</b><small>Profiles and reviews</small></span></div></div>
            </div></section>

            <section class="section"><div class="wrap">
                <div class="section-head"><div><div class="kicker">EXPLORE THE MARKETPLACE</div><h2>What do you need today?</h2><div class="sub">Six ways to get things done in and around Khatima.</div></div><a class="textlink" href="#all-features">View all features →</a></div>
                <div class="feature-grid" id="all-features">
                    <button class="feature primary" onclick="openRequest('Get Best Quotes')"><span class="arrow">↗</span><span class="ficon" style="--tint:#e5f2d5">📋</span><strong>Get Best Quotes</strong><small>Post once. Compare offers from local providers.</small></button>
                    <button class="feature" onclick="toast('Professional directory preview selected. Directory filters will be added next.')"><span class="arrow">↗</span><span class="ficon" style="--tint:#fff0dc">🧰</span><strong>Find Professionals</strong><small>Book trusted local service experts.</small></button>
                    <button class="feature" onclick="window.location.href='{{ route('shop.search.index') }}'"><span class="arrow">↗</span><span class="ficon" style="--tint:#e2f2f1">🛍️</span><strong>Shop Local</strong><small>Discover stores and products near you.</small></button>
                    <button class="feature" onclick="toast('Buy, Sell & Rent selected. Classified listings are planned for Phase 2.')"><span class="arrow">↗</span><span class="ficon" style="--tint:#f1eafa">♻️</span><strong>Buy, Sell & Rent</strong><small>List new, used or rental items locally.</small></button>
                    <button class="feature" onclick="toast('Farmers & Producers selected. This module is planned for Phase 3.')"><span class="arrow">↗</span><span class="ficon" style="--tint:#edf3d8">🌾</span><strong>Farmers & Producers</strong><small>Connect local growers with buyers.</small></button>
                    <button class="feature" onclick="toast('Delivery & Pickup selected. Local delivery options are planned for Phase 2.')"><span class="arrow">↗</span><span class="ficon" style="--tint:#e7edf8">🛵</span><strong>Delivery & Pickup</strong><small>Arrange local pickup and scheduled delivery.</small></button>
                </div>
                <div class="promo"><div class="promo-left"><div class="promo-icon">🧱</div><div><h3>Planning a project or a big purchase?</h3><p>Tell us what you need and compare local quotations before choosing.</p></div></div><button onclick="openRequest('Get Best Quotes')">Post your requirement →</button></div>
            </div></section>

            <section class="section" style="padding-top:10px"><div class="wrap">
                <div class="section-head"><div><div class="kicker">BROWSE LOCAL</div><h2>Popular categories</h2><div class="sub">Start with the things people look for most.</div></div><a class="textlink" href="#shops">Explore marketplace →</a></div>
                <div class="chips">
                    <button class="chip active" onclick="selectChip(this)">All categories</button>
                    <button class="chip" onclick="selectChip(this)">Grocery & daily needs</button>
                    <button class="chip" onclick="selectChip(this)">Hardware & building</button>
                    <button class="chip" onclick="selectChip(this)">Electric & electronics</button>
                    <button class="chip" onclick="selectChip(this)">Home services</button>
                    <button class="chip" onclick="selectChip(this)">Fruits & vegetables</button>
                    <button class="chip" onclick="selectChip(this)">Furniture</button>
                    <button class="chip" onclick="selectChip(this)">Automotive</button>
                </div>
            </div></section>

            <section class="section" id="shops"><div class="wrap">
                <div class="section-head"><div><div class="kicker">DISCOVER NEARBY</div><h2>Explore local businesses</h2><div class="sub">An example of how nearby shops and service providers will appear.</div></div><a class="textlink" href="#all-features">See categories →</a></div>
                <div class="shop-grid">
                    <article class="shop"><div class="shop-visual"><span class="demo-tag">DEMO LISTING</span>🥬</div><div class="shop-body"><div class="shop-title"><b>Grocery & Daily Needs</b><span class="rating">★ Local</span></div><p>Staples, packaged foods, household essentials and more.</p><div class="shop-bottom"><span>Shop category</span><button class="outline-btn" onclick="toast('This is an illustrative category card, not a live shop.')">Explore</button></div></div></article>
                    <article class="shop"><div class="shop-visual alt"><span class="demo-tag">DEMO LISTING</span>🧱</div><div class="shop-body"><div class="shop-title"><b>Hardware & Building</b><span class="rating">★ Local</span></div><p>Cement, steel, tools, plumbing and construction materials.</p><div class="shop-bottom"><span>Shop category</span><button class="outline-btn" onclick="openRequest('Building materials quotation')">Get quotes</button></div></div></article>
                    <article class="shop"><div class="shop-visual blue"><span class="demo-tag">DEMO LISTING</span>🔧</div><div class="shop-body"><div class="shop-title"><b>Home Repair Services</b><span class="rating">★ Local</span></div><p>Find electricians, plumbers, carpenters and technicians.</p><div class="shop-bottom"><span>Service category</span><button class="outline-btn" onclick="toast('Service provider listings will connect to the verified directory.')">Find expert</button></div></div></article>
                </div>
            </div></section>

            <section class="section"><div class="wrap"><div class="how">
                <div class="section-head"><div><div class="kicker">SIMPLE TO USE</div><h2>How KhatimaOne works</h2><div class="sub">A simple experience for customers and neighbourhood businesses.</div></div></div>
                <div class="steps">
                    <div class="step"><span class="step-no">1</span><div><b>Choose what you need</b><p>Search for a product, find a professional or post a requirement.</p></div></div>
                    <div class="step"><span class="step-no">2</span><div><b>Connect with local providers</b><p>Explore nearby options, compare quotations and ask questions.</p></div></div>
                    <div class="step"><span class="step-no">3</span><div><b>Choose and get it done</b><p>Deal directly with the selected provider and arrange fulfilment.</p></div></div>
                </div>
            </div></div></section>

            <section class="section"><div class="wrap"><div class="vendor-band"><div><h2>Have a shop or offer a local service?</h2><p>Bring your business online and reach more customers in Khatima.</p></div><button onclick="toast('Vendor registration will be enabled when the admin and vendor portal are built.')">Join as a local partner →</button></div></div></section>
        </main>

        <footer class="footer"><div class="wrap">
            <div class="footrow">
                <div><div class="footbrand">Khatima<span>One</span></div><p>A local marketplace concept designed to connect customers, shops, professionals, producers and delivery partners in Khatima.</p></div>
                <nav class="footlinks"><a href="#all-features">Marketplace</a><a href="{{ route('shop.search.index') }}">Local businesses</a><a href="#home" onclick="openRequest('Get Best Quotes')">Post a requirement</a><a href="{{ route('shop.home.contact_us') }}">Contact</a></nav>
            </div>
            <div class="copyright">© 2026 KhatimaOne concept prototype. Brand name and listings are placeholders. Not affiliated with AAGYO.</div>
        </div></footer>

        <nav class="mobile-nav">
            <button class="active" onclick="scrollTo({top:0,behavior:'smooth'})"><span>⌂</span>Home</button>
            <button onclick="document.getElementById('all-features').scrollIntoView({behavior:'smooth'})"><span>▦</span>Explore</button>
            <button onclick="openRequest('Get Best Quotes')"><span>＋</span>Post request</button>
            <button onclick="toast('Saved items will be available after sign-in.')"><span>♡</span>Saved</button>
            <a href="{{ route('shop.customer.session.index') }}"><span>◉</span>Account</a>
        </nav>

        <div class="toast" id="toast"></div>

        <div class="modal-back" id="requestModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="modal">
                <div class="modal-head"><h3 id="modalTitle">Post a requirement</h3><button class="close" onclick="closeRequest()" aria-label="Close">×</button></div>
                <p>Share what you are looking for. In the finished app, relevant local providers will be able to respond with quotations.</p>
                <form id="requestForm">
                    <div class="formrow"><label for="reqCategory">Requirement category</label><select id="reqCategory"><option>Construction & building materials</option><option>Home repair / professional service</option><option>Product or bulk purchase</option><option>Other local requirement</option></select></div>
                    <div class="formrow"><label for="reqTitle">What do you need?</label><input id="reqTitle" required placeholder="e.g. 100 bags of cement, electrician visit" /></div>
                    <div class="formrow"><label for="reqDetails">Details (optional)</label><textarea id="reqDetails" placeholder="Quantity, preferred date, area in Khatima..."></textarea></div>
                    <button class="submit" type="submit">Preview requirement</button>
                </form>
                <p class="disclaimer">Prototype only: this preview does not send or save your details. A secure backend and provider notification workflow are not connected yet.</p>
            </div>
        </div>
    </div>

    @push ('scripts')
        <script>
            const toastEl = document.getElementById('toast');
            let toastTimer;

            function toast(message) {
                toastEl.textContent = message;
                toastEl.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toastEl.classList.remove('show'), 2800);
            }

            function openRequest(title) {
                document.getElementById('modalTitle').textContent = title === 'Get Best Quotes' ? 'Get quotations from local providers' : 'Post a requirement';
                document.getElementById('requestModal').classList.add('show');
            }

            function closeRequest() {
                document.getElementById('requestModal').classList.remove('show');
            }

            document.getElementById('requestModal').addEventListener('click', e => {
                if (e.target.id === 'requestModal') closeRequest();
            });

            document.getElementById('requestForm').addEventListener('submit', e => {
                e.preventDefault();
                const title = document.getElementById('reqTitle').value.trim();
                if (! title) return;
                closeRequest();
                toast('Preview ready: “' + title + '”. No request has been submitted.');
                e.target.reset();
            });

            function runSearch(term) {
                const q = (term || '').trim();
                if (! q) {
                    toast('Type a product, shop or service to search.');
                    return;
                }
                window.location.href = '{{ route('shop.search.index') }}?term=' + encodeURIComponent(q);
            }

            document.getElementById('heroSearch').addEventListener('keydown', e => {
                if (e.key === 'Enter') runSearch(e.target.value);
            });

            document.getElementById('topSearch').addEventListener('keydown', e => {
                if (e.key === 'Enter') runSearch(e.target.value);
            });

            function selectChip(btn) {
                document.querySelectorAll('.chip').forEach(x => x.classList.remove('active'));
                btn.classList.add('active');
                toast(btn.textContent + ' selected. Live category filtering will be connected to the catalogue.');
            }

            document.getElementById('locationBtn').addEventListener('click', () => toast('Khatima is the first launch area. More towns can be enabled later.'));
        </script>
    @endPush
</x-shop::layouts>
