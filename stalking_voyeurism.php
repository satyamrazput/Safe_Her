<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" id="html-tag">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stalking & Voyeurism Rights | SafeHer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --brand: #6a5acd;
            --muted-bg: #f8f9fc;
            --card-radius: 16px;
            --text-main: #2d3748;
            --accent-warm: #ff4d4f;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--muted-bg);
            color: var(--text-main);
            overflow-x: hidden;
            scroll-behavior: smooth;
            padding-top: 76px;
        }

        .custom-navbar {
            background: linear-gradient(135deg, #4b3ca7, #6a5acd);
            padding: 12px 0;
        }
        .brand-text {
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: 1px;
            color: #ffffff !important;
        }
        .brand-accent { color: #ffd700; }
        
        .btn-glass {
            background: rgba(255,255,255,0.15);
            color: #ffffff;
            border: 1px solid rgba(255,255,255,0.25);
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
        }
        .btn-glass:hover {
            background: rgba(255,255,255,0.25);
            color: #ffffff;
        }

        .lang-toggle {
            background: rgba(255, 215, 0, 0.2);
            color: #ffd700;
            border-color: rgba(255, 215, 0, 0.4);
            font-weight: bold;
        }
        .lang-toggle:hover {
            background: rgba(255, 215, 0, 0.3);
            color: #ffffff;
        }

      .hero-section {
    position: relative;
    padding: 100px 0 10px 0;
    border-radius: 0 0 50px 50px;
    box-shadow: 0 10px 40px rgba(106, 90, 205, 0.2);
    color: white;
    overflow: hidden; /* critical for blur edges */
}

/* Blurred background image */
.hero-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: url('https://images.pexels.com/photos/3820281/pexels-photo-3820281.jpeg') center/cover no-repeat;
    filter: blur(10px);
    transform: scale(1.1); /* prevents white edges */
    z-index: -2;
}

/* Gradient overlay (optional but keeps readability) */
.hero-section::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(rgba(75, 60, 167, 0.6), rgba(171, 166, 205, 0.7));
    z-index: -1;
}
        .hero-title {
            font-weight: 800;
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .badge-safety {
            background-color: rgba(255,255,255,0.2);
            backdrop-filter: blur(5px);
            color: white;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 50px;
            border: 1px solid rgba(255,255,255,0.3);
            display: inline-block;
        }

        .tts-btn {
            background: #ffffff;
            color: var(--brand);
            border-radius: 50px;
            padding: 14px 35px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 30px;
        }
        .tts-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            background: #f8f9fc;
        }

        section { padding: 80px 0; }
        
        .section-title {
            font-weight: 800;
            margin-bottom: 15px;
            color: var(--brand);
        }

        .section-subtitle {
            color: var(--text-muted);
            margin-bottom: 50px;
            font-weight: 400;
            font-size: 1.1rem;
        }

        .card-modern {
            background: #fff;
            border: none;
            border-radius: var(--card-radius);
            padding: 40px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            transition: 0.3s ease;
            height: 100%;
        }
        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(106, 90, 205, 0.1);
        }

        .card-icon {
            font-size: 2.8rem;
            color: var(--brand);
            margin-bottom: 25px;
            background: rgba(106, 90, 205, 0.1);
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
        }

        .visual-flow-section {
            background: #fff;
            border-radius: var(--card-radius);
            padding: 60px 40px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }

        .flow-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
        }

        .flow-item {
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            background: var(--muted-bg);
            position: relative;
            transition: 0.3s ease;
        }
        .flow-item:hover {
            background: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .flow-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .step-number {
            position: absolute;
            top: -15px;
            left: 20px;
            background-color: var(--brand);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(106, 90, 205, 0.4);
        }

        .flow-desc { font-weight: 700; color: var(--text-main); margin-top: 10px; font-size: 1.1rem; }

        .footer-modern {
            background: #1a202c;
            color: #a0aec0;
            padding: 60px 0 30px 0;
            margin-top: 60px;
        }
        .footer-modern h5 { color: #fff; font-weight: 600; margin-bottom: 20px; }
        .footer-modern a { color: #a0aec0; text-decoration: none; transition: color 0.3s; }
        .footer-modern a:hover { color: var(--brand); }

        .btn-emergency-pill {
            background-color: var(--accent-warm);
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 77, 79, 0.3);
        }
        .btn-emergency-pill:hover {
            background-color: #e6352b;
            color: white;
            transform: scale(1.05);
        }

        .js-fadeIn { opacity: 0; transform: translateY(30px); transition: 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .js-fadeIn.visible { opacity: 1; transform: translateY(0); }
    
        #scrollTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: var(--text-main);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: background-color 0.3s;
        }
        #scrollTop:hover { background-color: var(--brand); }

        @media (max-width: 768px) {
            .hero-section { border-radius: 0 0 30px 30px; padding: 60px 0; }
            .hero-title { font-size: 2.5rem; }
            .visual-flow-section { padding: 40px 20px; }
        }
    </style>
</head>
<body>

<button id="scrollTop" onclick="scrollToTop()"><i class="fas fa-arrow-up"></i></button>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand brand-text" href="../index.php">
            Safe<span class="brand-accent">Her</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mobileMenu">
            <div class="navbar-nav ms-auto d-flex flex-column flex-lg-row gap-2 align-items-lg-center mt-3 mt-lg-0 text-center">
                
                <button onclick="toggleLanguage()" class="btn btn-glass lang-toggle" id="langToggleBtn">
                    <i class="fas fa-language me-1"></i> <span id="currentLangText">A/अ</span>
                </button>

                

                <?php if(isset($_SESSION['user_id'])): ?>
                    <a class="btn btn-danger px-4 rounded-pill fw-bold" href="../logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-primary px-4 rounded-pill fw-bold" href="../login.php" style="background: #ffffff; color: var(--brand);">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 js-fadeIn">
                <span class="badge-safety mb-3" data-i18n="hero_badge"><i class="fas fa-eye-slash me-2"></i>Privacy & Legal Rights</span>
                <h1 class="hero-title" data-i18n="hero_title">Stalking & Voyeurism: Your Right to Privacy</h1>
                <p class="lead mt-3 fw-medium fs-5 opacity-75" data-i18n="hero_desc">Persistent unwanted attention, following, or secretly recording a woman are severe criminal offenses. Understand your right to live without fear and how the law protects your private space.</p>
                
                <div class="mt-5">
                    <button class="tts-btn" onclick="toggleSpeak()">
                        <i class="fas fa-volume-up me-2"></i> <span id="speakBtnText" data-i18n="btn_listen">Listen Audio Guide</span>
                    </button>
                    <p class="text-white small mt-3 opacity-75" data-i18n="btn_listen_sub">*(If you cannot read, click this button to listen)*</p>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="data-insights" class="js-fadeIn">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title" data-i18n="chart_title">Breaking the Stalking Cycle</h2>
            <p class="section-subtitle" data-i18n="chart_sub">Early reporting prevents escalation. Data shows that taking immediate legal action significantly reduces the risk of further harm.</p>
        </div>
        <div class="row">
            <div class="col-md-8 mx-auto card-modern">
                <div style="position: relative; height: 350px; width: 100%;">
                    <canvas id="dataChart"></canvas>
                </div>
                <p class="text-muted small text-center mt-4"><em data-i18n="chart_note">* Note: This graph displays illustrative reporting trends for functional demonstration.</em></p>
            </div>
        </div>
    </div>
</section>

<section id="rights" class="js-fadeIn">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title" data-i18n="rights_title">Know Your Legal Shield</h2>
            <p class="section-subtitle" data-i18n="rights_sub">The legal system criminalizes unwanted surveillance and privacy breaches.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-modern">
                    <div class="card-icon"><i class="fas fa-shield-halved"></i></div>
                    <h4 class="fw-bold mb-3" data-i18n="rights_const_title">Constitutional Rights</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_14">Article 21 (Right to Privacy):</strong> <span class="text-muted" data-i18n="art_14_d">Guarantees the right to live with dignity and personal liberty.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_15">Article 19 (Free Movement):</strong> <span class="text-muted" data-i18n="art_15_d">The right to move freely across the country without intimidation.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_21">Zero FIR:</strong> <span class="text-muted" data-i18n="art_21_d">You can report stalking or voyeurism at any police station regardless of jurisdiction.</span></div></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-modern">
                    <div class="card-icon"><i class="fas fa-gavel"></i></div>
                    <h4 class="fw-bold mb-3" data-i18n="rights_bns_title">Strict Penal Laws (BNS)</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="bns_63">BNS Section 78 (Stalking):</strong> <span class="text-muted" data-i18n="bns_63_d">Following a woman or contacting her repeatedly despite a clear indication of disinterest.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="bns_74">BNS Section 77 (Voyeurism):</strong> <span class="text-muted" data-i18n="bns_74_d">Watching or capturing images of a woman engaging in a private act without consent.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="more_rights_2_p1">Digital Protection:</strong> <span class="text-muted" data-i18n="more_rights_2_p2">Stalking laws explicitly cover monitoring a woman's internet, email, or digital communications.</span></div></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="invasion" class="js-fadeIn">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title" data-i18n="abuse_title">Identify the Violations</h2>
            <p class="section-subtitle" data-i18n="abuse_sub">Recognize the behaviors that constitute illegal stalking and voyeurism.</p>
        </div>
        <div class="row">
            <div class="col-md-10 mx-auto card-modern">
                <div class="row g-4">
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-shoe-prints text-danger fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_1" class="d-block mb-1">Physical Stalking</strong>
                            <span class="text-muted small" data-i18n="abuse_1_d">Following you home, to work, or deliberately loitering near your frequent locations.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-laptop-code text-warning fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_2" class="d-block mb-1">Cyberstalking</strong>
                            <span class="text-muted small" data-i18n="abuse_2_d">Relentless online monitoring, messaging, or interacting with your digital footprint.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-camera text-success fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_3" class="d-block mb-1">Voyeurism</strong>
                            <span class="text-muted small" data-i18n="abuse_3_d">Hidden cameras or peeping to capture you in private spaces like washrooms or changing rooms.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-gift text-primary fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_4" class="d-block mb-1">Unwanted Approaches</strong>
                            <span class="text-muted small" data-i18n="abuse_4_d">Repeatedly sending gifts, flowers, or messages despite clear rejection or requests to stop.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="action-flow" class="js-fadeIn">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title" data-i18n="guide_title">Emergency Protocol Flow</h2>
            <p class="section-subtitle" data-i18n="guide_sub">Visual action guide. Follow these crucial steps if you suspect you are being watched or followed.</p>
        </div>
        
        <div class="visual-flow-section">
            <div class="flow-grid">
                <div class="flow-item">
                    <span class="step-number">1</span>
                    <img src="https://images.unsplash.com/photo-1555448248-2571daf6344b?auto=format&fit=crop&w=600&q=80" alt="Document Everything">
                    <p class="flow-desc" data-i18n="step1_title">Document Everything</p>
                    <p class="text-muted small" data-i18n="step1_desc">Keep a secure log of dates, times, screenshots, caller IDs, or physical gifts as concrete evidence.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">2</span>
                    <img src="https://images.unsplash.com/photo-1591522810850-58128c5fb089?auto=format&fit=crop&w=600&q=80" alt="Establish Boundaries">
                    <p class="flow-desc" data-i18n="step2_title">Establish Boundaries</p>
                    <p class="text-muted small" data-i18n="step2_desc">Give one clear, unambiguous "No." After that, do not engage or respond to the stalker further.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">3</span>
                    <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=600&q=80" alt="Inform Others">
                    <p class="flow-desc" data-i18n="step3_title">Inform Your Network</p>
                    <p class="text-muted small" data-i18n="step3_desc">Tell family, friends, and workplace or building security. Share a photo of the stalker to create a protective barrier.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">4</span>
                    <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=600&q=80" alt="File FIR">
                    <p class="flow-desc" data-i18n="step4_title">File Police Complaint</p>
                    <p class="text-muted small" data-i18n="step4_desc">Call 112 or visit the nearest police station to file an FIR under anti-stalking or voyeurism laws.</p>
                </div>
            </div>
            <p class="text-center text-slate-400 text-sm mt-10 font-medium" data-i18n="guide_note">*Look at all the steps carefully. These images demonstrate the legal path to safety.*</p>
        </div>
    </div>
</section>

<section id="resources" class="js-fadeIn pb-0">
    <div class="container text-center">
        <div class="card-modern bg-light border border-light p-5">
            <h2 class="section-title mb-3" data-i18n="support_title">Immediate Intervention</h2>
            <p class="section-subtitle lead mb-5" data-i18n="support_sub">Official government dispatch lines. Available 24/7/365.</p>
            
            <div class="d-flex justify-content-center flex-wrap gap-4">
                <a href="tel:112" class="btn-emergency-pill">
                    <i class="fas fa-phone-alt me-2"></i> <span data-i18n="btn_112">Emergency: 112</span>
                </a>
                <a href="tel:1091" class="btn-emergency-pill" style="background-color: var(--text-main);">
                    <i class="fas fa-female me-2"></i> <span data-i18n="btn_1091">Women Helpline: 1091</span>
                </a>
            </div>
        </div>
    </div>
</section>

<footer class="footer-modern">
    <div class="container">
        <div class="row g-5 js-fadeIn">
            <div class="col-lg-4 col-md-12">
                <h3 class="fw-bold text-white mb-3">Safe<span class="brand-accent">Her</span></h3>
                <p class="small text-muted mb-4" data-i18n="footer_desc">Our mission is to inform, secure, and empower every Indian woman. Your voice matters. Break the silence, become the power.</p>
                <a href="#resources" class="btn btn-outline-light btn-sm rounded-pill px-4" data-i18n="footer_emg">Get Emergency Help (112)</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 data-i18n="footer_links_title">Quick Links</h5>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="../basic_info.php"><i class="fas fa-user text-primary me-2"></i><span data-i18n="f_link1">My Profile</span></a></li>
                    <li><a href="../basic_info.php#faq"><i class="fas fa-question-circle text-primary me-2"></i><span data-i18n="f_link2">Q & A</span></a></li>
                    <li><a href="../basic_info.php#know-laws"><i class="fas fa-book text-primary me-2"></i><span data-i18n="f_link3">Know the Laws</span></a></li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6">
                <h5 data-i18n="footer_gov_title">Official Govt Portals</h5>
                <p class="small text-muted" data-i18n="footer_gov_desc">Direct access to official complaint portals.</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="http://ncwapps.nic.in/onlinecomplaintsv2/frmInstructions.aspx" target="_blank" class="btn btn-dark btn-sm rounded-pill border-secondary text-light" data-i18n="gov_btn1">NCW Online Complaint</a>
                    <a href="https://wcd.nic.in/" target="_blank" class="btn btn-dark btn-sm rounded-pill border-secondary text-light" data-i18n="gov_btn2">Ministry of WCD</a>
                    <a href="https://wcd.nic.in/schemes/one-stop-centre-scheme" target="_blank" class="btn btn-dark btn-sm rounded-pill border-secondary text-light" data-i18n="gov_btn3">One Stop Center Locator</a>
                </div>
            </div>
        </div>
        <hr class="mt-5 border-secondary">
        <div class="text-center small">
            &copy; 2026 SafeHer. <span data-i18n="footer_copy">Informational infrastructure, not a substitute for active law enforcement. Dial 112 for immediate emergencies.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const translations = {
        en: {
            nav_profile: "My Space",
            nav_logout: "Logout",
            nav_login: "Login",
            hero_badge: "Privacy & Legal Rights",
            hero_title: "Stalking & Voyeurism: Your Right to Privacy",
            hero_desc: "Persistent unwanted attention, following, or secretly recording a woman are severe criminal offenses. Understand your right to live without fear and how the law protects your private space.",
            btn_listen: "Listen Audio Guide",
            btn_listen_sub: "*(If you cannot read, click this button to listen)*",
            btn_listen_stop: "Stop Audio Guide",
            chart_title: "Breaking the Stalking Cycle",
            chart_sub: "Early reporting prevents escalation. Data shows that taking immediate legal action significantly reduces the risk of further harm.",
            chart_label: "Reported Stalking/Voyeurism Cases (illustrative)",
            chart_y: "Cases (in thousands)",
            chart_note: "* Note: This graph displays illustrative reporting trends for functional demonstration.",
            rights_title: "Know Your Legal Shield",
            rights_sub: "The legal system criminalizes unwanted surveillance and privacy breaches.",
            rights_const_title: "Constitutional Rights",
            art_14: "Article 21 (Right to Privacy):", art_14_d: "Guarantees the right to live with dignity and personal liberty.",
            art_15: "Article 19 (Free Movement):", art_15_d: "The right to move freely across the country without intimidation.",
            art_21: "Zero FIR:", art_21_d: "You can report stalking or voyeurism at any police station regardless of jurisdiction.",
            rights_bns_title: "Strict Penal Laws (BNS)",
            bns_63: "BNS Section 78 (Stalking):", bns_63_d: "Following a woman or contacting her repeatedly despite a clear indication of disinterest.",
            bns_74: "BNS Section 77 (Voyeurism):", bns_74_d: "Watching or capturing images of a woman engaging in a private act without consent.",
            more_rights_2_p1: "Digital Protection:", more_rights_2_p2: "Stalking laws explicitly cover monitoring a woman's internet, email, or digital communications.",
            abuse_title: "Identify the Violations",
            abuse_sub: "Recognize the behaviors that constitute illegal stalking and voyeurism.",
            abuse_1: "Physical Stalking", abuse_1_d: "Following you home, to work, or deliberately loitering near your frequent locations.",
            abuse_2: "Cyberstalking", abuse_2_d: "Relentless online monitoring, messaging, or interacting with your digital footprint.",
            abuse_3: "Voyeurism", abuse_3_d: "Hidden cameras or peeping to capture you in private spaces like washrooms or changing rooms.",
            abuse_4: "Unwanted Approaches", abuse_4_d: "Repeatedly sending gifts, flowers, or messages despite clear rejection or requests to stop.",
            guide_title: "Emergency Protocol Flow",
            guide_sub: "Visual action guide. Follow these crucial steps if you suspect you are being watched or followed.",
            step1_title: "Document Everything", step1_desc: "Keep a secure log of dates, times, screenshots, caller IDs, or physical gifts as concrete evidence.",
            step2_title: "Establish Boundaries", step2_desc: "Give one clear, unambiguous \"No.\" After that, do not engage or respond to the stalker further.",
            step3_title: "Inform Your Network", step3_desc: "Tell family, friends, and workplace or building security. Share a photo of the stalker to create a protective barrier.",
            step4_title: "File Police Complaint", step4_desc: "Call 112 or visit the nearest police station to file an FIR under anti-stalking or voyeurism laws.",
            guide_note: "*Look at all the steps carefully. These images demonstrate the legal path to safety.*",
            support_title: "Immediate Intervention",
            support_sub: "Official government dispatch lines. Available 24/7/365.",
            btn_112: "Emergency: 112",
            btn_1091: "Women Helpline: 1091",
            footer_desc: "Engineering a safer society through technology, legal literacy, and immediate response infrastructure.",
            footer_emg: "Get Emergency Help (112)",
            footer_links_title: "Quick Links",
            f_link1: "My Profile", f_link2: "Q & A", f_link3: "Know the Laws",
            footer_gov_title: "Official Govt Portals",
            footer_gov_desc: "Direct access to official complaint portals.",
            gov_btn1: "NCW Online Complaint",
            gov_btn2: "Ministry of WCD",
            gov_btn3: "One Stop Center Locator",
            footer_copy: "Informational infrastructure, not a substitute for active law enforcement. Dial 112 for immediate emergencies."
        },
        hi: {
            nav_profile: "मेरा प्रोफाइल",
            nav_logout: "लॉग आउट",
            nav_login: "लॉग इन",
            hero_badge: "गोपनीयता और कानूनी अधिकार",
            hero_title: "स्टॉकिंग और वोयूरिज्म: निजता का अधिकार",
            hero_desc: "किसी महिला का पीछा करना, अनचाहा ध्यान देना, या छुपकर रिकॉर्डिंग करना गंभीर अपराध हैं। बिना डर के जीने के अपने अधिकार को समझें।",
            btn_listen: "ऑडियो गाइड सुनें",
            btn_listen_sub: "*(अगर आप पढ़ नहीं सकती हैं, तो यह बटन दबाकर सुनें)*",
            btn_listen_stop: "ऑडियो रोकें",
            chart_title: "स्टॉकिंग के चक्र को तोड़ें",
            chart_sub: "जल्दी रिपोर्ट करने से खतरा कम होता है। डेटा दिखाता है कि तत्काल कानूनी कार्रवाई करने से आगे के नुकसान का जोखिम काफी कम हो जाता है।",
            chart_label: "दर्ज स्टॉकिंग/वोयूरिज्म अपराध (illustrative)",
            chart_y: "मामले (thousands में)",
            chart_note: "* नोट: यह ग्राफ केवल Functional Demo के लिए काल्पनिक डेटा दिखाता है।",
            rights_title: "अपना कानूनी ढाल जानें",
            rights_sub: "कानूनी व्यवस्था अनचाही निगरानी और गोपनीयता भंग को अपराध मानती है।",
            rights_const_title: "संवैधानिक अधिकार",
            art_14: "अनुच्छेद 21 (निजता का अधिकार):", art_14_d: "गरिमा और व्यक्तिगत स्वतंत्रता के साथ जीने के अधिकार की गारंटी।",
            art_15: "अनुच्छेद 19 (स्वतंत्र आवाजाही):", art_15_d: "बिना किसी डर के देश भर में स्वतंत्र रूप से घूमने का अधिकार।",
            art_21: "जीरो FIR:", art_21_d: "आप अधिकार क्षेत्र की परवाह किए बिना किसी भी पुलिस स्टेशन में शिकायत दर्ज कर सकती हैं।",
            rights_bns_title: "सख्त दंड कानून (BNS)",
            bns_63: "BNS धारा 78 (स्टॉकिंग):", bns_63_d: "मना करने के बावजूद किसी महिला का पीछा करना या बार-बार संपर्क करना।",
            bns_74: "BNS धारा 77 (वोयूरिज्म):", bns_74_d: "बिना सहमति के किसी निजी कार्य में शामिल महिला को देखना या तस्वीरें लेना।",
            more_rights_2_p1: "डिजिटल सुरक्षा:", more_rights_2_p2: "स्टॉकिंग कानूनों में महिला के इंटरनेट, ईमेल या संचार की निगरानी भी स्पष्ट रूप से शामिल है।",
            abuse_title: "उल्लंघनों को पहचानें",
            abuse_sub: "उन व्यवहारों को पहचानें जो अवैध स्टॉकिंग और वोयूरिज्म का गठन करते हैं।",
            abuse_1: "शारीरिक स्टॉकिंग", abuse_1_d: "आपके घर, काम तक आपका पीछा करना, या जानबूझकर आपके आस-पास घूमना।",
            abuse_2: "साइबर स्टॉकिंग", abuse_2_d: "लगातार ऑनलाइन निगरानी, संदेश भेजना, या आपके डिजिटल फुटप्रिंट पर नज़र रखना।",
            abuse_3: "वोयूरिज्म (ताक-झांक)", abuse_3_d: "वॉशरूम या चेंजिंग रूम जैसी निजी जगहों पर आपको कैद करने के लिए छिपे हुए कैमरे।",
            abuse_4: "अनचाहे संपर्क", abuse_4_d: "स्पष्ट रूप से मना करने के बावजूद बार-बार उपहार, फूल या संदेश भेजना।",
            guide_title: "आपातकालीन प्रोटोकॉल",
            guide_sub: "विज़ुअल एक्शन गाइड। यदि आपको लगता है कि कोई आपका पीछा कर रहा है तो इन कदमों का पालन करें।",
            step1_title: "सबूत सुरक्षित रखें", step1_desc: "ठोस सबूत के रूप में तारीखों, समय, स्क्रीनशॉट, कॉलर आईडी, या उपहारों का सुरक्षित लॉग रखें।",
            step2_title: "सीमाएं निर्धारित करें", step2_desc: "एक स्पष्ट 'ना' कहें। उसके बाद, स्टॉकर के साथ कोई बातचीत या प्रतिक्रिया न करें।",
            step3_title: "नेटवर्क को सूचित करें", step3_desc: "परिवार, दोस्तों और कार्यस्थल की सुरक्षा को बताएं। सुरक्षा कवच बनाने के लिए स्टॉकर की तस्वीर साझा करें।",
            step4_title: "पुलिस शिकायत दर्ज करें", step4_desc: "स्टॉकिंग या वोयूरिज्म कानूनों के तहत FIR दर्ज करने के लिए 112 पर कॉल करें या पुलिस स्टेशन जाएं।",
            guide_note: "*सभी कदमों को ध्यान से देखें। यह तस्वीरें सुरक्षा का कानूनी रास्ता दिखाती हैं।*",
            support_title: "तत्काल हस्तक्षेप",
            support_sub: "आधिकारिक सरकारी प्रेषण लाइनें। 24/7/365 उपलब्ध।",
            btn_112: "आपातकालीन: 112",
            btn_1091: "महिला हेल्पलाइन: 1091",
            footer_desc: "प्रौद्योगिकी, कानूनी साक्षरता और त्वरित प्रतिक्रिया ढांचे के माध्यम से एक सुरक्षित समाज का निर्माण।",
            footer_emg: "आपातकालीन मदद लें (112)",
            footer_links_title: "त्वरित लिंक",
            f_link1: "मेरा प्रोफाइल", f_link2: "सवाल-जवाब", f_link3: "कानून जानें",
            footer_gov_title: "आधिकारिक सरकारी पोर्टल",
            footer_gov_desc: "सीधे सरकारी शिकायत पोर्टल तक पहुँच।",
            gov_btn1: "NCW ऑनलाइन शिकायत",
            gov_btn2: "WCD मंत्रालय",
            gov_btn3: "वन स्टॉप सेंटर खोजें",
            footer_copy: "सूचनात्मक ढांचा, कानूनी सलाह नहीं। आपात स्थिति के लिए 112 डायल करें।"
        }
    };

    let currentLanguage = 'en';

    function toggleLanguage() {
        currentLanguage = currentLanguage === 'en' ? 'hi' : 'en';
        document.getElementById('html-tag').setAttribute('lang', currentLanguage);
        document.getElementById('currentLangText').innerText = currentLanguage === 'en' ? 'हिन्दी' : 'English';
        
        const elements = document.querySelectorAll('[data-i18n]');
        elements.forEach(element => {
            const key = element.getAttribute('data-i18n');
            if (translations[currentLanguage][key]) {
                element.innerText = translations[currentLanguage][key];
            }
        });

        if (window.dataChartInstance) {
            window.dataChartInstance.data.datasets[0].label = translations[currentLanguage].chart_label;
            window.dataChartInstance.options.scales.y.title.text = translations[currentLanguage].chart_y;
            window.dataChartInstance.update();
        }

        if(isSpeaking) {
            stopSpeechUI();
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        const faders = document.querySelectorAll('.js-fadeIn');
        const appearOptions = { threshold: 0.1, rootMargin: "0px 0px -50px 0px" };

        const appearOnScroll = new IntersectionObserver(function(entries, appearOnScroll) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    appearOnScroll.unobserve(entry.target);
                }
            });
        }, appearOptions);

        faders.forEach(fader => appearOnScroll.observe(fader));
        setupChart();
    });

    window.onscroll = function() { scrollFunction(); };
    function scrollFunction() {
        const btn = document.getElementById("scrollTop");
        if (document.body.scrollTop > 500 || document.documentElement.scrollTop > 500) {
            btn.style.display = "flex";
        } else {
            btn.style.display = "none";
        }
    }
    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function setupChart() {
        const ctx = document.getElementById('dataChart').getContext('2d');
        window.dataChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['2021', '2022', '2023', '2024', '2025 (Est.)'],
                datasets: [{
                    label: translations['en'].chart_label,
                    data: [15, 23, 31, 45, 58],
                    backgroundColor: 'rgba(106, 90, 205, 0.2)',
                    borderColor: '#6a5acd',
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#6a5acd',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: translations['en'].chart_y }
                    }
                },
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    }

    const ttsContent = {
        en: "Welcome to SafeHer. Persistent unwanted attention, following, or secretly recording a woman are severe criminal offenses known as stalking and voyeurism. Under the Bharatiya Nyaya Sanhita, Section 78 and Section 77, these acts are strictly punishable by law. This includes physical stalking, cyberstalking, hidden cameras, and ignoring clear boundaries. If you suspect you are being watched or followed, do not ignore it. First, document everything. Keep logs of times, take screenshots, and save messages. Second, give one clear 'No' and then cut off all contact. Third, inform your family, friends, and building security to create a protective barrier. Finally, dial 112 or visit the nearest police station to file a complaint. You have the fundamental right to privacy and free movement. You are not alone.",
        hi: "सेफ हर में आपका स्वागत है। किसी महिला का लगातार पीछा करना, अनचाहा ध्यान देना, या छुपकर रिकॉर्डिंग करना गंभीर अपराध हैं जिन्हें स्टॉकिंग और वोयूरिज्म कहा जाता है। भारतीय न्याय संहिता की धारा 78 और 77 के तहत, ये कृत्य कानून द्वारा दंडनीय हैं। इसमें शारीरिक स्टॉकिंग, साइबर स्टॉकिंग, और छिपे हुए कैमरे शामिल हैं। यदि आपको लगता है कि कोई आपका पीछा कर रहा है, तो इसे नज़रअंदाज़ न करें। सबसे पहले, सब कुछ दस्तावेज़ करें। समय का लॉग रखें, स्क्रीनशॉट लें, और संदेश सहेजें। दूसरा, एक स्पष्ट 'ना' कहें और फिर सभी संपर्क काट दें। तीसरा, सुरक्षा कवच बनाने के लिए अपने परिवार, दोस्तों और सुरक्षा गार्डों को सूचित करें। अंत में, शिकायत दर्ज करने के लिए 112 डायल करें या पुलिस स्टेशन जाएं। आपको निजता और स्वतंत्र रूप से घूमने का अधिकार है। आप अकेली नहीं हैं।"
    };

    let speech = new SpeechSynthesisUtterance();
    let isSpeaking = false;

    function toggleSpeak() {
        window.speechSynthesis.cancel();
        
        if (!isSpeaking) {
            speech.text = ttsContent[currentLanguage];
            speech.lang = currentLanguage === 'en' ? 'en-IN' : 'hi-IN';
            speech.rate = 0.9;
            window.speechSynthesis.speak(speech);
            document.getElementById('speakBtnText').innerText = translations[currentLanguage].btn_listen_stop;
            isSpeaking = true;
            speech.onend = stopSpeechUI;
        } else {
            stopSpeechUI();
        }
    }

    function stopSpeechUI() {
        window.speechSynthesis.cancel();
        document.getElementById('speakBtnText').innerText = translations[currentLanguage].btn_listen;
        isSpeaking = false;
    }
</script>

</body>
</html>