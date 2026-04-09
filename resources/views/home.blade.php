<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oromia Bureau of Agriculture | Home</title>
    <!-- Google Fonts + Font Awesome + Bootstrap CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #1e2a2f;
        }
        :root {
            --primary-dark: #1a4d2e;
            --primary: #2b6e3c;
            --primary-light: #eaf7e6;
            --accent-gold: #d9a13b;
            --gray-bg: #f9fafb;
        }
        /* ========== MENU STYLE (Inspired by MoA) ========== */
        .top-bar {
            background: #f5f2e8;
            font-size: 0.8rem;
            padding: 0.4rem 0;
            border-bottom: 1px solid #e9e2d2;
        }
        .navbar-main {
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            padding: 0.7rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.7rem;
            color: var(--primary-dark);
        }
        .navbar-brand i {
            color: var(--accent-gold);
        }
        .nav-link {
            font-weight: 600;
            color: #1f3b2c;
            margin: 0 0.2rem;
            transition: 0.2s;
        }
        .nav-link:hover, .dropdown-item:hover {
            color: var(--primary);
        }
        .dropdown-menu {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 12px 28px rgba(0,0,0,0.08);
            margin-top: 0.5rem;
        }
        /* Hero Slider */
        .hero-slider {
            background: linear-gradient(105deg, #0c2f1b 0%, #154e29 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-slide {
            min-height: 500px;
            padding: 4rem 0;
            color: white;
        }
        .slide-badge {
            background: rgba(255,215,120,0.2);
            backdrop-filter: blur(4px);
            border-radius: 40px;
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
            display: inline-block;
        }
        .slider-controls {
            position: absolute;
            bottom: 30px;
            right: 30px;
            display: flex;
            gap: 0.8rem;
            z-index: 10;
        }
        .slider-btn {
            background: rgba(255,255,245,0.2);
            border: none;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            color: white;
            transition: 0.2s;
        }
        .slider-btn:hover {
            background: var(--accent-gold);
        }
        .slide-counter {
            background: rgba(0,0,0,0.5);
            padding: 0.3rem 1rem;
            border-radius: 30px;
            font-size: 0.9rem;
        }
        /* section titles */
        .section-title {
            font-weight: 800;
            position: relative;
            margin-bottom: 2rem;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 70px;
            height: 3px;
            background: var(--accent-gold);
        }
        .card-vision, .card-mission, .card-goal {
            border: none;
            border-radius: 1.5rem;
            padding: 1.8rem;
            background: white;
            box-shadow: 0 6px 18px rgba(0,0,0,0.05);
            transition: 0.25s;
            height: 100%;
        }
        .minister-card {
            background: #fefaf0;
            border-radius: 1.8rem;
            padding: 1.8rem;
            border-left: 6px solid var(--accent-gold);
        }
        .news-card {
            border-radius: 1.2rem;
            overflow: hidden;
            border: 1px solid #edf2ec;
            transition: 0.2s;
            background: white;
        }
        .news-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.1);
        }
        .news-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        footer {
            background: #0e2a1b;
            color: #e2e6da;
        }
        @media (max-width: 768px) {
            .hero-slide { padding: 2rem 0; text-align: center; }
            .slider-controls { bottom: 10px; right: 10px; }
        }
    </style>
</head>
<body>

<!-- Top bar (extra info) -->
<div class="top-bar d-none d-md-block">
    <div class="container">
        <div class="d-flex justify-content-between">
            <span><i class="fas fa-phone-alt me-1"></i> +251-115-578-900</span>
            <span><i class="fas fa-envelope me-1"></i> info@oromiaboagri.gov.et</span>
        </div>
    </div>
</div>

<!-- Main Navigation (Mega menu style) -->
<nav class="navbar navbar-expand-lg navbar-main sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-leaf me-2"></i>OBA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">About</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Overview</a></li>
                        <li><a class="dropdown-item" href="#">Leadership</a></li>
                        <li><a class="dropdown-item" href="#">Organizational Structure</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#">Media</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">News</a></li>
                        <li><a class="dropdown-item" href="#">Press Releases</a></li>
                        <li><a class="dropdown-item" href="#">Gallery</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="#">Opportunities</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>
            <form class="d-flex ms-lg-3">
                <input class="form-control form-control-sm rounded-pill" type="search" placeholder="Search...">
            </form>
        </div>
    </div>
</nav>

<!-- Hero Slider - Similar to MoA.gov.et style with slide indicators -->
<div class="hero-slider">
    <div class="container hero-slide active-slide" id="slide1">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="slide-badge mb-3"><i class="fas fa-trophy me-1"></i> National Recognition</span>
                <h1 class="display-4 fw-bold">Ethiopia is the Largest Wheat Producer in Africa.</h1>
                <p class="lead my-3">Oromia leads with high-yield clusters and expanded irrigation, driving food self-sufficiency and exports.</p>
                <div class="mt-4 d-flex gap-3 flex-wrap">
                    <a href="#" class="btn btn-light rounded-pill px-4 py-2 fw-semibold">Explore Programs</a>
                    <a href="#" class="btn btn-outline-light rounded-pill px-4 py-2">Learn More</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="row g-3">
                    <div class="col-6"><div class="bg-white bg-opacity-10 p-3 rounded-4 text-center"><div class="fs-1 fw-bold text-warning">2.8M+</div><div>Farmers Reached</div></div></div>
                    <div class="col-6"><div class="bg-white bg-opacity-10 p-3 rounded-4 text-center"><div class="fs-1 fw-bold text-warning">35%</div><div>Yield Increase</div></div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="container hero-slide" id="slide2" style="display:none;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="slide-badge mb-3"><i class="fas fa-mug-hot me-1"></i> Global Leader</span>
                <h1 class="display-4 fw-bold">For a strong Economy, Develop Agriculture.</h1>
                <p class="lead my-3">Diinagdee cimaa ijaaruuf Qonna guddisuu!</p>
                <div class="mt-4"><a href="#" class="btn btn-light rounded-pill px-4 py-2">Value Chain →</a></div>
            </div>
            <div class="col-lg-5"><div class="bg-white bg-opacity-10 p-3 rounded-4 text-center"><div class="fs-1 fw-bold text-warning">#1</div><div>Coffee Export Africa</div></div></div>
        </div>
    </div>
    <div class="container hero-slide" id="slide3" style="display:none;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="slide-badge mb-3"><i class="fas fa-horse me-1"></i> Livestock Economy</spa>
                <h1 class="display-4 fw-bold">Largest Livestock Population in Africa</h1>
                <p class="lead my-3">Driving meat, dairy, and leather industries across Oromia – a pillar of pastoral and agricultural communities.</p>
                <div class="mt-4"><a href="#" class="btn btn-light rounded-pill px-4 py-2">Livestock Dev't →</a></div>
            </div>
            <div class="col-lg-5"><div class="bg-white bg-opacity-10 p-3 rounded-4 text-center"><div class="fs-1 fw-bold text-warning">70M+</div><div>Livestock Head</div></div></div>
        </div>
    </div>
    <!-- Slider controls + counter -->
    <div class="slider-controls">
        <button class="slider-btn" id="prevSlide"><i class="fas fa-chevron-left"></i></button>
        <span class="slide-counter text-white" id="slideCounter">Slide 1 / 3</span>
        <button class="slider-btn" id="nextSlide"><i class="fas fa-chevron-right"></i></button>
    </div>
    <div class="text-center text-white pb-3" style="position: relative; z-index: 5;">
        <small>Beyond Production! ከማምረት በላይ!</small>
    </div>
</div>

<!-- Message From Minister (exact reference layout) -->
<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-7">
            <div class="minister-card">
                <i class="fas fa-quote-left fa-2x text-primary opacity-25 mb-3"></i>
                <h3 class="fw-bold">Message From Our Minister</h3>
                <p class="mt-3">With rapid population growth, increased demand for more food, fragile ecosystems, and imminent dangers from climate change, the agricultural sector in Oromia will invest in technological advances to guarantee food security. The Bureau is committed to working with farmers, investors, and development partners to ensure transformation at an accelerated pace. Our focus: incentives, data-driven extension, and strategic infrastructure.</p>
                <div class="d-flex align-items-center mt-4 gap-3">
                    <img src="https://placehold.co/80x80/e0e8df/2c5e2e?text=HE" class="rounded-circle" width="70" alt="Minister">
                    <div><strong class="fs-5">Mr. Getu Gemechu</strong><br><span class="text-muted">Head of Oromia Bureau of Agriculture</span></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="bg-white rounded-4 p-4 shadow-sm border">
                <div class="d-flex align-items-center gap-3 mb-3"><i class="fas fa-chart-line fs-1 text-primary"></i><div><span class="fw-bold">Beyond Production!</span><br><small class="text-secondary">ከማምረት በላይ!</small></div></div>
                <hr>
                <p class="small">The three domains MoA focuses on: optimal incentives, data-driven skills, and priority infrastructures.</p>
            </div>
        </div>
    </div>
</div>

<!-- Vision, Mission, Goal Cards -->
<div class="bg-light py-5">
    <div class="container">
        <div class="row text-center mb-4"><h2 class="section-title d-inline-block mx-auto">Our Strategic Framework</h2></div>
        <div class="row g-4">
            <div class="col-md-4"><div class="card-vision text-center"><i class="fas fa-eye fa-3x mb-3" style="color:var(--primary);"></i><h4 class="fw-bold">Vision</h4><p>To see a Transformed Agriculture that contributes to structural transformation of Oromia's economy by 2030.</p></div></div>
            <div class="col-md-4"><div class="card-mission text-center"><i class="fas fa-bullseye fa-3x mb-3" style="color:var(--accent-gold);"></i><h4 class="fw-bold">Mission</h4><p>Improve productivity & competitiveness while ensuring conservation and sustainable use of natural resources.</p></div></div>
            <div class="col-md-4"><div class="card-goal text-center"><i class="fas fa-chart-simple fa-3x mb-3" style="color:var(--primary-dark);"></i><h4 class="fw-bold">Goal</h4><p>Boost production, commercialization, exports; reduce land degradation; achieve food security.</p></div></div>
        </div>
    </div>
</div>

<!-- Organizational Structure & Stats (like MoA reference) -->
<div class="container py-5">
    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <h3 class="fw-bold mb-3">Organizational Structure</h3>
            <p>The Bureau is structured to deliver efficient agricultural services, from research and extension to market linkages. The main organizational chart ensures streamlined coordination.</p>
            <div class="bg-white rounded-3 p-3 text-center border shadow-sm"><i class="fas fa-sitemap fa-3x text-primary mb-2"></i><div class="small text-muted">[ Organizational Chart Preview ]</div><img src="https://placehold.co/500x200/d9e3d5/2e5c31?text=OBA+Structure" class="img-fluid mt-2 rounded" alt="org chart"></div>
        </div>
        <div class="col-md-6">
            <div class="row g-3">
                <div class="col-6"><div class="p-3 bg-white rounded-4 shadow-sm text-center"><div class="fs-2 fw-bold text-primary">10.8M</div><div>Country Area (Ha)</div><small>Agricultural land</small></div></div>
                <div class="col-6"><div class="p-3 bg-white rounded-4 shadow-sm text-center"><div class="fs-2 fw-bold text-primary">6.4M</div><div>Agriculture Area (Ha)</div><small>Irrigated + rain-fed</small></div></div>
                <div class="col-6"><div class="p-3 bg-white rounded-4 shadow-sm text-center"><div class="fs-2 fw-bold text-primary">28%</div><div>Forest Coverage</div><small>+5% increase since 2020</small></div></div>
                <div class="col-6"><div class="p-3 bg-white rounded-4 shadow-sm text-center"><div class="fs-2 fw-bold text-primary">48+</div><div>Woredas Supported</div><small>Intensive extension</small></div></div>
            </div>
        </div>
    </div>
</div>

<!-- Latest News Grid (mirroring MoA Recent News) -->
<div class="bg-light py-5">
    <div class="container">
        <div class="row mb-4 align-items-end">
            <div class="col"><h2 class="section-title mb-0">Our Recent News</h2><p class="text-muted mt-2">Updates from Oromia Bureau of Agriculture</p></div>
            <div class="col-auto"><a href="#" class="btn btn-outline-primary rounded-pill">All News <i class="fas fa-arrow-right ms-1"></i></a></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="news-card"><img src="https://placehold.co/600x400/d9e6d3/2b5a2e?text=Feed+Development" class="news-img"><div class="p-3"><span class="badge bg-success mb-2">Job Creation</span><h5 class="fw-bold">Feed development is becoming a driver of job creation</h5><p class="small text-secondary">“Bounty of the Basket” initiative ensures food security, import substitution, and livestock export earnings...</p><a href="#" class="fw-semibold text-decoration-none">Read More →</a></div></div></div>
            <div class="col-md-4"><div class="news-card"><img src="https://placehold.co/600x400/cbe0c3/1e5629?text=Crop+Development" class="news-img"><div class="p-3"><span class="badge bg-warning text-dark mb-2">Productivity</span><h5 class="fw-bold">ምርትና ምርታማነት ለምግብ ሉዓላዊነት!</h5><p class="small text-secondary">የ2018/19 ሀገራዊ የሰብል ልማት ንቅናቄ ዙሪያ የክልል የስራ ኃላፊዎች ውይይት አድርገዋል።</p><a href="#" class="fw-semibold text-decoration-none">Read More →</a></div></div></div>
            <div class="col-md-4"><div class="news-card"><img src="https://placehold.co/600x400/d4e2cb/2c6133?text=Sorghum+Innovation" class="news-img"><div class="p-3"><span class="badge bg-primary mb-2">Research</span><h5 class="fw-bold">የማሽላ ምርታማነትን ለማሳደግ ትኩረት ተደርጓል!</h5><p class="small text-secondary">ማሽላ ለሀገራችን የምግብ ዋስትና አራተኛ ደረጃ ላይ የሚገኝ ጠቃሚ ሰብል ነው።</p><a href="#" class="fw-semibold text-decoration-none">Read More →</a></div></div></div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="pt-5 pb-4 mt-2">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5"><h5 class="fw-bold text-white"><i class="fas fa-seedling me-2 text-warning"></i>Oromia Bureau of Agriculture</h5><p class="small opacity-75">Committed to agricultural transformation, food security and sustainable livelihoods for Oromia region.</p><div class="d-flex gap-3"><a href="#" class="text-white-50"><i class="fab fa-facebook-f"></i></a><a href="#" class="text-white-50"><i class="fab fa-twitter"></i></a><a href="#" class="text-white-50"><i class="fab fa-linkedin-in"></i></a></div></div>
            <div class="col-md-3"><h6 class="fw-bold text-white">Quick Links</h6><ul class="list-unstyled small"><li><a href="#" class="text-white-50 text-decoration-none">Vacancies</a></li><li><a href="#" class="text-white-50 text-decoration-none">News & Media</a></li><li><a href="#" class="text-white-50 text-decoration-none">Contact</a></li></ul></div>
            <div class="col-md-4"><h6 class="fw-bold text-white">Contact Info</h6><ul class="list-unstyled small text-white-50"><li><i class="fas fa-map-marker-alt me-2"></i> Finfinnee, Oromia</li><li><i class="fas fa-phone-alt me-2"></i> +251-115-578-900</li><li><i class="fas fa-envelope me-2"></i> info@oromiaboagri.gov.et</li></ul></div>
        </div>
        <hr class="opacity-25 mt-4"><div class="text-center small opacity-50">© 2025 Oromia Bureau of Agriculture | Beyond Production! ከማምረት በላይ!</div>
    </div>
</footer>

<script>
    // Hero slider logic
    const slides = document.querySelectorAll('.hero-slide');
    let current = 0;
    const total = slides.length;
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    const counterSpan = document.getElementById('slideCounter');

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.style.display = i === index ? 'flex' : 'none';
        });
        counterSpan.innerText = `Slide ${index+1} / ${total}`;
    }
    function next() { current = (current + 1) % total; showSlide(current); }
    function prev() { current = (current - 1 + total) % total; showSlide(current); }
    if(prevBtn && nextBtn) {
        prevBtn.addEventListener('click', prev);
        nextBtn.addEventListener('click', next);
    }
    showSlide(0);
    setInterval(() => { next(); }, 7000);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>