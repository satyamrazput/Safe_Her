<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" id="html-tag">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gender Wage Gap & Discrimination | SafeHer</title>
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
            background: linear-gradient(rgba(75, 60, 167, 0.85), rgba(182, 180, 193, 0.95)), url('https://images.pexels.com/photos/3521353/pexels-photo-3521353.jpeg') no-repeat center center/cover;
            padding: 100px 0 10px 0;
            border-radius: 0 0 50px 50px;
            box-shadow: 0 10px 40px rgba(106, 90, 205, 0.2);
            color: white;
            position: relative;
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
                <span class="badge-safety mb-3" data-i18n="hero_badge"><i class="fas fa-scale-unbalanced me-2"></i>Economic Rights & Equality</span>
                <h1 class="hero-title" data-i18n="hero_title">Gender Wage Gap: Equal Work, Equal Pay</h1>
                <p class="lead mt-3 fw-medium fs-5 opacity-75" data-i18n="hero_desc">Discrimination in pay, promotions, or opportunities based on gender is illegal. Understand your right to equal remuneration and how to fight workplace bias.</p>
                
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
            <h2 class="section-title" data-i18n="chart_title">Closing the Gap</h2>
            <p class="section-subtitle" data-i18n="chart_sub">With increased legal awareness, more women are successfully challenging discriminatory pay structures and reclaiming lost wages.</p>
        </div>
        <div class="row">
            <div class="col-md-8 mx-auto card-modern">
                <div style="position: relative; height: 350px; width: 100%;">
                    <canvas id="dataChart"></canvas>
                </div>
                <p class="text-muted small text-center mt-4"><em data-i18n="chart_note">* Note: This graph displays illustrative data regarding resolved wage discrimination disputes.</em></p>
            </div>
        </div>
    </div>
</section>

<section id="rights" class="js-fadeIn">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title" data-i18n="rights_title">Know Your Legal Shield</h2>
            <p class="section-subtitle" data-i18n="rights_sub">The law strictly prohibits paying women less than men for the same work.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-modern">
                    <div class="card-icon"><i class="fas fa-balance-scale"></i></div>
                    <h4 class="fw-bold mb-3" data-i18n="rights_const_title">Equal Remuneration Act, 1976</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_14">Duty of Employer:</strong> <span class="text-muted" data-i18n="art_14_d">Employers must pay equal remuneration to men and women workers for same or similar nature of work.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_15">No Recruitment Bias:</strong> <span class="text-muted" data-i18n="art_15_d">Employers cannot discriminate against women while recruiting, training, or promoting.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_21">No Wage Reduction:</strong> <span class="text-muted" data-i18n="art_21_d">An employer cannot reduce the wages of a male worker just to equalize the pay with a female worker.</span></div></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-modern">
                    <div class="card-icon"><i class="fas fa-gavel"></i></div>
                    <h4 class="fw-bold mb-3" data-i18n="rights_bns_title">Constitutional Protections</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="bns_63">Article 39(d):</strong> <span class="text-muted" data-i18n="bns_63_d">Directs the State to secure equal pay for equal work for both men and women.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="bns_74">Article 15 & 16:</strong> <span class="text-muted" data-i18n="bns_74_d">Prohibits discrimination on grounds of sex and guarantees equality of opportunity in public employment.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="more_rights_2_p1">Minimum Wages Act:</strong> <span class="text-muted" data-i18n="more_rights_2_p2">Ensures that baseline statutory wages are paid without any gender discrimination.</span></div></li>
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
            <p class="section-subtitle" data-i18n="abuse_sub">Wage discrimination can be direct or hidden in company policies.</p>
        </div>
        <div class="row">
            <div class="col-md-10 mx-auto card-modern">
                <div class="row g-4">
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-money-bill-wave text-danger fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_1" class="d-block mb-1">Unequal Pay</strong>
                            <span class="text-muted small" data-i18n="abuse_1_d">Being paid a lower base salary or hourly rate than a male colleague performing the exact same duties.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-chart-line text-warning fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_2" class="d-block mb-1">Promotion Bias</strong>
                            <span class="text-muted small" data-i18n="abuse_2_d">Consistently being passed over for leadership roles or promotions in favor of less qualified male peers.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-user-tie text-success fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_3" class="d-block mb-1">Hiring Discrimination</strong>
                            <span class="text-muted small" data-i18n="abuse_3_d">Job postings or interview processes that explicitly or implicitly prefer male candidates for certain roles.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-layer-group text-primary fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_4" class="d-block mb-1">Role Segregation</strong>
                            <span class="text-muted small" data-i18n="abuse_4_d">Systematically pushing women into "support" or "administrative" roles that have lower pay ceilings.</span>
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
            <h2 class="section-title" data-i18n="guide_title">Corporate Action Protocol</h2>
            <p class="section-subtitle" data-i18n="guide_sub">Follow these crucial steps to challenge wage discrimination legally and professionally.</p>
        </div>
        
        <div class="visual-flow-section">
            <div class="flow-grid">
                <div class="flow-item">
                    <span class="step-number">1</span>
                    <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=600&q=80" alt="Gather Data">
                    <p class="flow-desc" data-i18n="step1_title">Gather Evidence</p>
                    <p class="text-muted small" data-i18n="step1_desc">Document your job description, performance reviews, achievements, and legally obtained market or peer salary data.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">2</span>
                    <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=600&q=80" alt="Internal Dialogue">
                    <p class="flow-desc" data-i18n="step2_title">Internal Dialogue</p>
                    <p class="text-muted small" data-i18n="step2_desc">Raise the issue formally in writing with your HR department or management, citing the Equal Remuneration Act.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">3</span>
                    <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=600&q=80" alt="Legal Notice">
                    <p class="flow-desc" data-i18n="step3_title">Send Legal Notice</p>
                    <p class="text-muted small" data-i18n="step3_desc">If the company ignores your request or retaliates, have a labor lawyer draft and send a formal legal notice.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">4</span>
                    <img src="https://images.unsplash.com/photo-1505664177941-10f1c1f4e1f7?auto=format&fit=crop&w=600&q=80" alt="Labor Court">
                    <p class="flow-desc" data-i18n="step4_title">File with Labor Court</p>
                    <p class="text-muted small" data-i18n="step4_desc">Lodge a formal complaint with the Labour Commissioner or the relevant Labor Court to demand your rightful arrears.</p>
                </div>
            </div>
            <p class="text-center text-slate-400 text-sm mt-10 font-medium" data-i18n="guide_note">*Look at all the steps carefully. Creating a paper trail is vital in corporate disputes.*</p>
        </div>
    </div>
</section>

<section id="resources" class="js-fadeIn pb-0">
    <div class="container text-center">
        <div class="card-modern bg-light border border-light p-5">
            <h2 class="section-title mb-3" data-i18n="support_title">Official Intervention</h2>
            <p class="section-subtitle lead mb-5" data-i18n="support_sub">Government portals for labor disputes and women's rights.</p>
            
            <div class="d-flex justify-content-center flex-wrap gap-4">
                <a href="https://samadhan.labour.gov.in/" target="_blank" class="btn-emergency-pill">
                    <i class="fas fa-balance-scale me-2"></i> <span data-i18n="btn_112">SAMADHAN (Labour Portal)</span>
                </a>
                <a href="tel:7827170170" class="btn-emergency-pill" style="background-color: var(--text-main);">
                    <i class="fas fa-phone-alt me-2"></i> <span data-i18n="btn_1091">NCW Helpline: 7827170170</span>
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
                <a href="#resources" class="btn btn-outline-light btn-sm rounded-pill px-4" data-i18n="footer_emg">Labour Dispute Portal</a>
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
                    <a href="https://samadhan.labour.gov.in/" target="_blank" class="btn btn-dark btn-sm rounded-pill border-secondary text-light" data-i18n="gov_btn1">Ministry of Labour (Samadhan)</a>
                    <a href="http://ncwapps.nic.in/onlinecomplaintsv2/frmInstructions.aspx" target="_blank" class="btn btn-dark btn-sm rounded-pill border-secondary text-light" data-i18n="gov_btn2">NCW Online Complaint</a>
                </div>
            </div>
        </div>
        <hr class="mt-5 border-secondary">
        <div class="text-center small">
            &copy; 2026 SafeHer. <span data-i18n="footer_copy">Informational infrastructure, not a substitute for active legal counsel. Dial 112 for immediate emergencies.</span>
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
            hero_badge: "Economic Rights & Equality",
            hero_title: "Gender Wage Gap: Equal Work, Equal Pay",
            hero_desc: "Discrimination in pay, promotions, or opportunities based on gender is illegal. Understand your right to equal remuneration and how to fight workplace bias.",
            btn_listen: "Listen Audio Guide",
            btn_listen_sub: "*(If you cannot read, click this button to listen)*",
            btn_listen_stop: "Stop Audio Guide",
            chart_title: "Closing the Gap",
            chart_sub: "With increased legal awareness, more women are successfully challenging discriminatory pay structures and reclaiming lost wages.",
            chart_label: "Resolved Wage Discrimination Cases (illustrative)",
            chart_y: "Cases Resolved",
            chart_note: "* Note: This graph displays illustrative data regarding resolved wage disputes.",
            rights_title: "Know Your Legal Shield",
            rights_sub: "The law strictly prohibits paying women less than men for the same work.",
            rights_const_title: "Equal Remuneration Act, 1976",
            art_14: "Duty of Employer:", art_14_d: "Employers must pay equal remuneration to men and women workers for same or similar nature of work.",
            art_15: "No Recruitment Bias:", art_15_d: "Employers cannot discriminate against women while recruiting, training, or promoting.",
            art_21: "No Wage Reduction:", art_21_d: "An employer cannot reduce the wages of a male worker just to equalize the pay with a female worker.",
            rights_bns_title: "Constitutional Protections",
            bns_63: "Article 39(d):", bns_63_d: "Directs the State to secure equal pay for equal work for both men and women.",
            bns_74: "Article 15 & 16:", bns_74_d: "Prohibits discrimination on grounds of sex and guarantees equality of opportunity in public employment.",
            more_rights_2_p1: "Minimum Wages Act:", more_rights_2_p2: "Ensures that baseline statutory wages are paid without any gender discrimination.",
            abuse_title: "Identify the Violations",
            abuse_sub: "Wage discrimination can be direct or hidden in company policies.",
            abuse_1: "Unequal Pay", abuse_1_d: "Being paid a lower base salary or hourly rate than a male colleague performing the exact same duties.",
            abuse_2: "Promotion Bias", abuse_2_d: "Consistently being passed over for leadership roles or promotions in favor of less qualified male peers.",
            abuse_3: "Hiring Discrimination", abuse_3_d: "Job postings or interview processes that explicitly or implicitly prefer male candidates for certain roles.",
            abuse_4: "Role Segregation", abuse_4_d: "Systematically pushing women into 'support' or 'administrative' roles that have lower pay ceilings.",
            guide_title: "Corporate Action Protocol",
            guide_sub: "Follow these crucial steps to challenge wage discrimination legally and professionally.",
            step1_title: "Gather Evidence", step1_desc: "Document your job description, performance reviews, achievements, and legally obtained market or peer salary data.",
            step2_title: "Internal Dialogue", step2_desc: "Raise the issue formally in writing with your HR department or management, citing the Equal Remuneration Act.",
            step3_title: "Send Legal Notice", step3_desc: "If the company ignores your request or retaliates, have a labor lawyer draft and send a formal legal notice.",
            step4_title: "File with Labor Court", step4_desc: "Lodge a formal complaint with the Labour Commissioner or the relevant Labor Court to demand your rightful arrears.",
            guide_note: "*Look at all the steps carefully. Creating a paper trail is vital in corporate disputes.*",
            support_title: "Official Intervention",
            support_sub: "Government portals for labor disputes and women's rights.",
            btn_112: "SAMADHAN (Labour Portal)",
            btn_1091: "NCW Helpline: 7827170170",
            footer_desc: "Engineering a safer society through technology, legal literacy, and immediate response infrastructure.",
            footer_emg: "Labour Dispute Portal",
            footer_links_title: "Quick Links",
            f_link1: "My Profile", f_link2: "Q & A", f_link3: "Know the Laws",
            footer_gov_title: "Official Govt Portals",
            footer_gov_desc: "Direct access to official complaint portals.",
            gov_btn1: "Ministry of Labour (Samadhan)",
            gov_btn2: "NCW Online Complaint",
            footer_copy: "Informational infrastructure, not a substitute for active legal counsel. Dial 112 for immediate emergencies."
        },
        hi: {
            nav_profile: "मेरा प्रोफाइल",
            nav_logout: "लॉग आउट",
            nav_login: "लॉग इन",
            hero_badge: "आर्थिक अधिकार और समानता",
            hero_title: "वेतन भेदभाव: समान काम, समान वेतन",
            hero_desc: "लिंग के आधार पर वेतन, पदोन्नति या अवसरों में भेदभाव गैरकानूनी है। समान पारिश्रमिक के अपने अधिकार को समझें और कार्यस्थल पर भेदभाव से कैसे लड़ें।",
            btn_listen: "ऑडियो गाइड सुनें",
            btn_listen_sub: "*(अगर आप पढ़ नहीं सकती हैं, तो यह बटन दबाकर सुनें)*",
            btn_listen_stop: "ऑडियो रोकें",
            chart_title: "अंतर को पाटना",
            chart_sub: "बढ़ी हुई कानूनी जागरूकता के साथ, अधिक महिलाएं भेदभावपूर्ण वेतन संरचनाओं को चुनौती दे रही हैं और अपना खोया हुआ वेतन वापस पा रही हैं।",
            chart_label: "सुलझाए गए वेतन विवाद (illustrative)",
            chart_y: "सुलझाए गए मामले",
            chart_note: "* नोट: यह ग्राफ केवल Functional Demo के लिए काल्पनिक डेटा दिखाता है।",
            rights_title: "अपना कानूनी ढाल जानें",
            rights_sub: "कानून महिलाओं को उसी काम के लिए पुरुषों से कम भुगतान करने पर सख्त रोक लगाता है।",
            rights_const_title: "समान पारिश्रमिक अधिनियम, 1976",
            art_14: "नियोक्ता का कर्तव्य:", art_14_d: "नियोक्ताओं को समान या समान प्रकृति के काम के लिए पुरुष और महिला श्रमिकों को समान पारिश्रमिक देना होगा।",
            art_15: "भर्ती में कोई पूर्वाग्रह नहीं:", art_15_d: "नियोक्ता भर्ती, प्रशिक्षण या पदोन्नति करते समय महिलाओं के साथ भेदभाव नहीं कर सकते।",
            art_21: "वेतन में कोई कमी नहीं:", art_21_d: "नियोक्ता महिला कर्मचारी के वेतन को बराबर करने के लिए पुरुष कर्मचारी के वेतन को कम नहीं कर सकता।",
            rights_bns_title: "संवैधानिक सुरक्षा",
            bns_63: "अनुच्छेद 39(d):", bns_63_d: "राज्य को निर्देश देता है कि वह पुरुषों और महिलाओं दोनों के लिए समान काम के लिए समान वेतन सुनिश्चित करे।",
            bns_74: "अनुच्छेद 15 और 16:", bns_74_d: "लिंग के आधार पर भेदभाव को रोकता है और सार्वजनिक रोजगार में अवसर की समानता की गारंटी देता है।",
            more_rights_2_p1: "न्यूनतम मजदूरी अधिनियम:", more_rights_2_p2: "यह सुनिश्चित करता है कि बिना किसी लैंगिक भेदभाव के आधारभूत वैधानिक मजदूरी का भुगतान किया जाए।",
            abuse_title: "उल्लंघनों को पहचानें",
            abuse_sub: "वेतन भेदभाव प्रत्यक्ष हो सकता है या कंपनी की नीतियों में छिपा हो सकता है।",
            abuse_1: "असमान वेतन", abuse_1_d: "समान कर्तव्यों का पालन करने वाले पुरुष सहकर्मी की तुलना में कम आधार वेतन या प्रति घंटा दर का भुगतान किया जाना।",
            abuse_2: "पदोन्नति में भेदभाव", abuse_2_d: "कम योग्य पुरुष साथियों के पक्ष में नेतृत्व की भूमिकाओं या पदोन्नति के लिए लगातार नज़रअंदाज़ किया जाना।",
            abuse_3: "भर्ती में भेदभाव", abuse_3_d: "नौकरी के विज्ञापन या साक्षात्कार प्रक्रियाएं जो स्पष्ट या परोक्ष रूप से कुछ भूमिकाओं के लिए पुरुष उम्मीदवारों को पसंद करती हैं।",
            abuse_4: "भूमिका अलगाव", abuse_4_d: "व्यवस्थित रूप से महिलाओं को 'समर्थन' या 'प्रशासनिक' भूमिकाओं में धकेलना जिनकी वेतन सीमा कम है।",
            guide_title: "कॉर्पोरेट एक्शन प्रोटोकॉल",
            guide_sub: "वेतन भेदभाव को कानूनी और पेशेवर रूप से चुनौती देने के लिए इन महत्वपूर्ण कदमों का पालन करें।",
            step1_title: "सबूत इकट्ठा करें", step1_desc: "अपनी नौकरी का विवरण, प्रदर्शन समीक्षा, उपलब्धियां, और कानूनी रूप से प्राप्त बाजार या सहकर्मी वेतन डेटा का दस्तावेजीकरण करें।",
            step2_title: "आंतरिक संवाद", step2_desc: "समान पारिश्रमिक अधिनियम का हवाला देते हुए, अपने HR विभाग या प्रबंधन के साथ लिखित रूप में औपचारिक रूप से मुद्दा उठाएं।",
            step3_title: "कानूनी नोटिस भेजें", step3_desc: "यदि कंपनी आपके अनुरोध को नज़रअंदाज़ करती है, तो एक श्रम वकील से औपचारिक कानूनी नोटिस का मसौदा तैयार करवाएं और भेजें।",
            step4_title: "श्रम न्यायालय में जाएं", step4_desc: "अपने हक का बकाया मांगने के लिए श्रम आयुक्त या संबंधित श्रम न्यायालय में औपचारिक शिकायत दर्ज करें।",
            guide_note: "*सभी कदमों को ध्यान से देखें। कॉर्पोरेट विवादों में लिखित रिकॉर्ड बनाना महत्वपूर्ण है।*",
            support_title: "आधिकारिक हस्तक्षेप",
            support_sub: "श्रम विवादों और महिलाओं के अधिकारों के लिए सरकारी पोर्टल।",
            btn_112: "समाधान (श्रम पोर्टल)",
            btn_1091: "NCW हेल्पलाइन: 7827170170",
            footer_desc: "प्रौद्योगिकी, कानूनी साक्षरता और त्वरित प्रतिक्रिया ढांचे के माध्यम से एक सुरक्षित समाज का निर्माण।",
            footer_emg: "श्रम विवाद पोर्टल",
            footer_links_title: "त्वरित लिंक",
            f_link1: "मेरा प्रोफाइल", f_link2: "सवाल-जवाब", f_link3: "कानून जानें",
            footer_gov_title: "आधिकारिक सरकारी पोर्टल",
            footer_gov_desc: "सीधे सरकारी शिकायत पोर्टल तक पहुँच।",
            gov_btn1: "श्रम मंत्रालय (समाधान)",
            gov_btn2: "NCW ऑनलाइन शिकायत",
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
                    data: [150, 190, 260, 340, 420],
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
        en: "Welcome to SafeHer. Discrimination in pay, promotions, or opportunities based on gender is strictly illegal. The Equal Remuneration Act of 1976 and the Constitution of India guarantee equal pay for equal work. Employers cannot pay you less than a male colleague for doing the same job, nor can they discriminate against you during hiring or promotions. Wage discrimination can be direct, like unequal pay, or hidden, like systematically pushing women into lower-paying administrative roles. If you are facing this issue, first document everything. Gather your performance reviews, job description, and any legally obtained market salary data. Raise the issue formally in writing with HR. If the company ignores your request, have a labor lawyer send a legal notice. As a final step, you can lodge a formal complaint with the Labour Commissioner to demand your rightful arrears. You have the right to economic equality.",
        hi: "सेफ हर में आपका स्वागत है। लिंग के आधार पर वेतन, पदोन्नति या अवसरों में भेदभाव पूरी तरह से गैरकानूनी है। 1976 का समान पारिश्रमिक अधिनियम और भारत का संविधान समान काम के लिए समान वेतन की गारंटी देता है। नियोक्ता आपको एक ही काम करने के लिए पुरुष सहकर्मी से कम भुगतान नहीं कर सकते हैं, न ही वे भर्ती या पदोन्नति के दौरान आपके साथ भेदभाव कर सकते हैं। वेतन भेदभाव प्रत्यक्ष हो सकता है, जैसे असमान वेतन, या छिपा हुआ, जैसे महिलाओं को कम वेतन वाली भूमिकाओं में धकेलना। यदि आप इस समस्या का सामना कर रहे हैं, तो सबसे पहले सब कुछ दस्तावेज़ करें। अपनी प्रदर्शन समीक्षा, नौकरी का विवरण और वेतन डेटा इकट्ठा करें। एचआर के साथ लिखित रूप में औपचारिक रूप से मुद्दा उठाएं। यदि कंपनी आपके अनुरोध को नज़रअंदाज़ करती है, तो एक श्रम वकील से कानूनी नोटिस भिजवाएं। अंतिम कदम के रूप में, आप अपने बकाया की मांग के लिए श्रम आयुक्त के पास औपचारिक शिकायत दर्ज कर सकते हैं। आपको आर्थिक समानता का अधिकार है।"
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