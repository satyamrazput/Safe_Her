<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" id="html-tag">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safety & Legal Awareness | SafeHer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --brand: #6a5acd;
            --brand-dark: #4b3ca7;
            --muted-bg: #f8f9fc;
            --card-radius: 20px;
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
            text-decoration: none;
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

        .hero-section {
            background: linear-gradient(rgba(75, 60, 167, 0.85), rgba(106, 90, 205, 0.95)), url('https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover fixed;
            padding: 120px 0 140px 0;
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

        .section-title {
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 4px;
            background: var(--brand);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .card-modern {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: var(--card-radius);
            box-shadow: 0 15px 35px rgba(0,0,0,0.04);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            height: 100%;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .card-modern:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(106, 90, 205, 0.15);
            border-color: #cbd5e1;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .card-modern:hover .card-img-top {
            transform: scale(1.05);
        }

        .card-body {
            padding: 30px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            z-index: 2;
            background: white;
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: rgba(106, 90, 205, 0.1);
            color: var(--brand);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-top: -60px;
            margin-bottom: 20px;
            border: 4px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .card-modern:hover .icon-circle {
            background: var(--brand);
            color: white;
            transform: rotate(10deg);
        }

        .btn-read-more {
            margin-top: auto;
            background: #f8fafc;
            color: var(--brand);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 20px;
            font-weight: 700;
            transition: all 0.3s;
            text-align: center;
            width: 100%;
        }
        .btn-read-more:hover {
            background: var(--brand);
            color: white;
            border-color: var(--brand);
        }

        .stats-banner {
            background: linear-gradient(135deg, #1a202c, #2d3748);
            border-radius: var(--card-radius);
            padding: 50px;
            color: white;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
            margin-top: -60px;
            z-index: 10;
        }
        .stats-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,75,139,0.1) 0%, transparent 60%);
            animation: pulse 10s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 900;
            color: #ffd700;
            line-height: 1;
            margin-bottom: 10px;
        }

        .flow-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px;
        }

        .flow-item {
            background: white;
            border-radius: var(--card-radius);
            padding: 40px 30px;
            text-align: center;
            border: 1px solid #e2e8f0;
            position: relative;
            transition: 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            height: 100%;
        }
        .flow-item:hover {
            border-color: var(--brand);
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(106, 90, 205, 0.1);
        }

        .step-number {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--brand);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.5rem;
            box-shadow: 0 4px 15px rgba(106, 90, 205, 0.4);
            border: 4px solid white;
        }

        .modal-content {
            border-radius: var(--card-radius);
            border: none;
            overflow: hidden;
        }
        .modal-header {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-bottom: 1px solid #e2e8f0;
            padding: 25px;
        }
        .modal-body {
            padding: 30px;
            font-size: 1.05rem;
            line-height: 1.7;
            color: #4a5568;
        }
        .modal-body h5 {
            color: var(--brand);
            font-weight: 800;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .modal-body ul li {
            margin-bottom: 10px;
        }

       /* --- Advanced Footer Styles --- */

/* --- Advanced Footer Styles --- */
.footer-advanced {
    background: #000000; /* Solid Black Background */
    color: #a0aec0; /* Light gray text */
    padding-top: 80px;
    border-top: 1px solid #1f2937; /* Dark border to blend well */
    position: relative;
    overflow: hidden;
    margin-top: 80px;
}
.footer-heading {
    color: #ffffff; /* Force white headings */
    font-weight: 800;
    margin-bottom: 1.5rem;
    font-size: 1.15rem;
    letter-spacing: 0.5px;
}
.footer-links {
    padding: 0;
    list-style: none;
}
.footer-links li {
    margin-bottom: 14px;
}
.footer-links a {
    color: #a0aec0; /* Light gray links */
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    font-weight: 500;
}
.footer-links a i {
    font-size: 0.75rem;
    margin-right: 10px;
    color: var(--brand);
    transition: transform 0.3s ease;
    opacity: 0;
    transform: translateX(-10px);
}
.footer-links a:hover {
    color: var(--brand-light);
    transform: translateX(8px);
}
.footer-links a:hover i {
    opacity: 1;
    transform: translateX(0);
}
.social-links {
    display: flex;
    gap: 15px;
}
.social-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(106, 90, 205, 0.15);
    color: var(--brand-light);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid rgba(106, 90, 205, 0.2);
    font-size: 1.2rem;
}
.social-icon:hover {
    background: var(--brand);
    color: white;
    transform: translateY(-5px) scale(1.1);
    box-shadow: 0 10px 20px rgba(106, 90, 205, 0.3);
    border-color: var(--brand);
}
.emergency-link {
    display: flex;
    align-items: center;
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    padding: 14px 18px;
    border-radius: 16px;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(8px);
}
.emergency-link:hover {
    background: rgba(239, 68, 68, 0.2);
    border-color: rgba(239, 68, 68, 0.4);
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(239, 68, 68, 0.2);
}
.e-icon {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #ef4444, #b91c1c);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    margin-right: 15px;
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
}
.e-text {
    display: flex;
    flex-direction: column;
}
.e-title {
    font-size: 0.75rem;
    color: #ef4444;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.e-number {
    font-size: 1.5rem;
    font-weight: 900;
    color: #ffffff; /* Force white text */
    line-height: 1;
    margin-top: 2px;
}

.footer-divider {
    border-color: rgba(255, 255, 255, 0.1);
    margin: 0;
}
.animate-pulse-red {
    animation: pulse-red 2s infinite;
}
@keyframes pulse-red {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.3); opacity: 0.6; }
    100% { transform: scale(1); opacity: 1; }
}

        .js-fadeIn { opacity: 0; transform: translateY(40px); transition: 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .js-fadeIn.visible { opacity: 1; transform: translateY(0); }

        #scrollTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: var(--brand);
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            border: none;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            box-shadow: 0 8px 20px rgba(106, 90, 205, 0.4);
            transition: all 0.3s;
            font-size: 1.2rem;
        }
        #scrollTop:hover { background-color: var(--brand-dark); transform: translateY(-5px); }
    </style>
</head>
<body>

<button id="scrollTop" onclick="scrollToTop()"><i class="fas fa-arrow-up"></i></button>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand brand-text" href="index.php">
            Safe<span class="brand-accent">Her</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mobileMenu">
            <div class="navbar-nav ms-auto d-flex flex-column flex-lg-row gap-2 align-items-lg-center mt-3 mt-lg-0 text-center">
                <a class="btn btn-glass active" href="basic_info.php">Basic Information</a>
                <a class="btn btn-glass" href="add_place.php">Add Place</a>
                <a class="btn btn-glass text-warning fw-bold" href="legal_aid.php"><i class="fas fa-scale-balanced me-2"></i>Legal Aid</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a class="btn btn-danger px-4 rounded-pill fw-bold" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-primary px-4 rounded-pill fw-bold" href="login.php" style="background: #ffffff; color: var(--brand);">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="hero-section text-center">
    <div class="container js-fadeIn">
        <span class="badge bg-white text-dark bg-opacity-25 px-3 py-2 rounded-pill mb-3 fw-bold backdrop-blur"><i class="fas fa-book-open me-2"></i>Empowerment Through Knowledge</span>
        <h1 class="hero-title">Women Safety & Legal Awareness</h1>
        <p class="lead mt-3 fw-medium fs-5 opacity-75 max-w-2xl mx-auto">Knowledge is protection. Awareness is power. Explore your constitutional rights, protective laws, and immediate action protocols designed to secure your independence.</p>
    </div>
</div>

<div class="container">
    <div class="stats-banner js-fadeIn">
        <div class="row text-center g-4 position-relative z-1">
            <div class="col-md-4 border-end border-secondary">
                <div class="stat-number">400K+</div>
                <div class="fw-bold text-uppercase tracking-wider opacity-75">Crimes Reported Annually</div>
            </div>
            <div class="col-md-4 border-end border-secondary">
                <div class="stat-number">#1</div>
                <div class="fw-bold text-uppercase tracking-wider opacity-75">Weapon is Legal Literacy</div>
            </div>
            <div class="col-md-4">
                <div class="stat-number">112</div>
                <div class="fw-bold text-uppercase tracking-wider opacity-75">National Emergency Line</div>
            </div>
        </div>
    </div>
</div>

<section class="py-5 mt-5">
    <div class="container">
        <div class="text-center mb-5 js-fadeIn">
            <h2 class="section-title">Your Legal Shield in India</h2>
            <p class="text-muted fs-5 mt-3">The Constitution and Statutory Laws provide powerful mechanisms for your protection. Know them.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 js-fadeIn">
                <div class="card-modern">
                    <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Law">
                    <div class="card-body">
                        <div class="icon-circle"><i class="fas fa-house-chimney-crack"></i></div>
                        <h4 class="fw-bold mb-3">Domestic Violence Act</h4>
                        <p class="text-muted small mb-4">Protection of Women from Domestic Violence Act, 2005 covers physical, emotional, verbal, and economic abuse within a shared household.</p>
                        <button class="btn-read-more" data-bs-toggle="modal" data-bs-target="#modalDV">Deep Dive Analysis</button>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 js-fadeIn" style="animation-delay: 0.1s;">
                <div class="card-modern">
                    <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Workplace">
                    <div class="card-body">
                        <div class="icon-circle"><i class="fas fa-briefcase"></i></div>
                        <h4 class="fw-bold mb-3">POSH Act (Workplace)</h4>
                        <p class="text-muted small mb-4">The Sexual Harassment of Women at Workplace Act, 2013 mandates every organization to have an Internal Complaints Committee (ICC).</p>
                        <button class="btn-read-more" data-bs-toggle="modal" data-bs-target="#modalPOSH">Deep Dive Analysis</button>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 js-fadeIn" style="animation-delay: 0.2s;">
                <div class="card-modern">
                    <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Finance">
                    <div class="card-body">
                        <div class="icon-circle"><i class="fas fa-scale-unbalanced"></i></div>
                        <h4 class="fw-bold mb-3">Equal Remuneration</h4>
                        <p class="text-muted small mb-4">Under the Equal Remuneration Act, women hold the absolute legal right to receive equal pay for equal work without gender discrimination.</p>
                        <button class="btn-read-more" data-bs-toggle="modal" data-bs-target="#modalPay">Deep Dive Analysis</button>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 js-fadeIn" style="animation-delay: 0.3s;">
                <div class="card-modern">
                    <img src="https://images.unsplash.com/photo-1505664177941-10f1c1f4e1f7?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Privacy">
                    <div class="card-body">
                        <div class="icon-circle"><i class="fas fa-user-shield"></i></div>
                        <h4 class="fw-bold mb-3">Right to Privacy & Arrest</h4>
                        <p class="text-muted small mb-4">Strict legal guidelines protect women regarding arrests. A woman cannot be arrested after sunset and before sunrise under normal circumstances.</p>
                        <button class="btn-read-more" data-bs-toggle="modal" data-bs-target="#modalArrest">Deep Dive Analysis</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5 js-fadeIn">
            <h2 class="section-title">Preventive Safety Protocols</h2>
            <p class="text-muted fs-5 mt-3">Tactical strategies to mitigate risk in physical and digital environments.</p>
        </div>

        <div class="row g-4 align-items-center">
            <div class="col-lg-6 js-fadeIn">
                <img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow-lg" alt="Safety">
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-md-6 js-fadeIn">
                        <div class="p-4 bg-light rounded-4 border h-100 transition-hover">
                            <i class="fas fa-eye text-primary fs-2 mb-3"></i>
                            <h5 class="fw-bold">Situational Awareness</h5>
                            <p class="small text-muted mb-0">Stay alert in public spaces. Avoid constant phone use while walking. Trust your instinct—if an environment feels wrong, leave immediately.</p>
                        </div>
                    </div>
                    <div class="col-md-6 js-fadeIn" style="animation-delay: 0.1s;">
                        <div class="p-4 bg-light rounded-4 border h-100 transition-hover">
                            <i class="fas fa-mobile-screen text-danger fs-2 mb-3"></i>
                            <h5 class="fw-bold">Digital Security</h5>
                            <p class="small text-muted mb-0">Never overshare live locations. Audit social media privacy settings. Do not accept unknown ride-shares without verifying license plates.</p>
                        </div>
                    </div>
                    <div class="col-md-6 js-fadeIn" style="animation-delay: 0.2s;">
                        <div class="p-4 bg-light rounded-4 border h-100 transition-hover">
                            <i class="fas fa-route text-success fs-2 mb-3"></i>
                            <h5 class="fw-bold">Transit Safety</h5>
                            <p class="small text-muted mb-0">Share live trip tracking with trusted contacts. In public transport, position yourself near the driver or exit. Avoid isolated routes.</p>
                        </div>
                    </div>
                    <div class="col-md-6 js-fadeIn" style="animation-delay: 0.3s;">
                        <div class="p-4 bg-light rounded-4 border h-100 transition-hover">
                            <i class="fas fa-hand-back-fist text-warning fs-2 mb-3"></i>
                            <h5 class="fw-bold">Tactical Defense</h5>
                            <p class="small text-muted mb-0">Your primary goal is escape, not combat. Target vulnerable points (eyes, throat) only to create space to run. Be loud to attract bystanders.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 my-5">
    <div class="container">
        <div class="text-center mb-5 js-fadeIn">
            <h2 class="section-title text-danger">Immediate Danger Action Plan</h2>
            <p class="text-muted fs-5 mt-3">If you are facing an active threat, execute these steps sequentially.</p>
        </div>

        <div class="flow-grid js-fadeIn">
            <div class="flow-item">
                <span class="step-number">1</span>
                <i class="fas fa-bullhorn text-danger fs-1 mb-3 mt-4"></i>
                <h4 class="fw-bold">Stay Verbal</h4>
                <p class="text-muted">Do not remain silent. Command attention. Use sharp, clear words like "HELP", "FIRE", or "STOP" to break the attacker's psychological control and attract public witnesses.</p>
            </div>
            <div class="flow-item">
                <span class="step-number">2</span>
                <i class="fas fa-person-running text-warning fs-1 mb-3 mt-4"></i>
                <h4 class="fw-bold">Create Space</h4>
                <p class="text-muted">Do not freeze. Push away and sprint toward heavily populated, well-lit, or publicly visible areas (shops, ATMs, crowds). Movement creates opportunity.</p>
            </div>
            <div class="flow-item">
                <span class="step-number">3</span>
                <i class="fas fa-phone-volume text-primary fs-1 mb-3 mt-4"></i>
                <h4 class="fw-bold">Contact Authorities</h4>
                <p class="text-muted">Once space is created, immediately dial the National Emergency line (112) or the Women Helpline (181). State your exact location first before describing the event.</p>
            </div>
            <div class="flow-item">
                <span class="step-number">4</span>
                <i class="fas fa-file-contract text-success fs-1 mb-3 mt-4"></i>
                <h4 class="fw-bold">Document & Report</h4>
                <p class="text-muted">Preserve all evidence (clothing, digital messages, location history). If physical contact occurred, insist on a medical examination immediately to strengthen the FIR.</p>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalDV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-bold text-dark"><i class="fas fa-house-chimney-crack text-danger me-2"></i>Protection from Domestic Violence Act, 2005</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>The Protection of Women from Domestic Violence Act (PWDVA) is a civil law meant to provide immediate emergency relief to women facing violence in a domestic setup.</p>
                <h5>What Constitutes Domestic Violence?</h5>
                <ul>
                    <li><strong>Physical Abuse:</strong> Any act causing bodily pain, harm, or danger to life/health.</li>
                    <li><strong>Sexual Abuse:</strong> Any sexual nature conduct that abuses, humiliates, degrades, or violates dignity.</li>
                    <li><strong>Verbal & Emotional Abuse:</strong> Insults, ridicule, name-calling (especially regarding not having a child or a male child), or repeated threats.</li>
                    <li><strong>Economic Abuse:</strong> Depriving the woman of financial resources, selling her Stridhan, or restricting access to the shared household.</li>
                </ul>
                <h5>Key Reliefs Available to You:</h5>
                <ul>
                    <li><strong>Protection Orders:</strong> Court orders prohibiting the abuser from committing further violence or contacting you.</li>
                    <li><strong>Residence Orders:</strong> You cannot be evicted from the shared household, even if the house is not in your name.</li>
                    <li><strong>Monetary Relief:</strong> Compensation for expenses incurred and losses suffered (medical bills, maintenance).</li>
                    <li><strong>Custody Orders:</strong> Temporary custody of children to prevent them from being used as leverage.</li>
                </ul>
                <div class="p-3 bg-light rounded mt-4 border-start border-4 border-danger">
                    <strong>Action Step:</strong> You can approach a Protection Officer, a Service Provider (NGO), or directly file an application before a Magistrate to seek these reliefs.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPOSH" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-bold text-dark"><i class="fas fa-briefcase text-primary me-2"></i>POSH Act (Workplace Harassment)</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>The Sexual Harassment of Women at Workplace (Prevention, Prohibition and Redressal) Act, 2013 is designed to create safe working environments across India.</p>
                <h5>What is Workplace Sexual Harassment?</h5>
                <ul>
                    <li>Physical contact and advances.</li>
                    <li>A demand or request for sexual favors (Quid Pro Quo).</li>
                    <li>Making sexually colored remarks or showing pornography.</li>
                    <li>Any other unwelcome physical, verbal, or non-verbal conduct of sexual nature.</li>
                    <li>Hostile work environment (retaliation for refusing advances).</li>
                </ul>
                <h5>The ICC (Internal Complaints Committee)</h5>
                <p>Every organization with 10 or more employees <strong>must</strong> constitute an ICC. The committee must be headed by a senior female employee and have an external member (NGO/legal expert) to ensure fairness.</p>
                <h5>Your Rights:</h5>
                <ul>
                    <li>You have the right to request a transfer or paid leave (up to 3 months) while the inquiry is ongoing.</li>
                    <li>Absolute confidentiality must be maintained regarding your identity.</li>
                    <li>If the employer fails to act, they are liable for heavy financial penalties and cancellation of business licenses.</li>
                </ul>
                <div class="p-3 bg-light rounded mt-4 border-start border-4 border-primary">
                    <strong>Action Step:</strong> Submit a written complaint to the ICC within 3 months of the incident. If the company has less than 10 employees, complain to the Local Complaints Committee (LCC) set up by the district officer.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPay" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-bold text-dark"><i class="fas fa-scale-unbalanced text-success me-2"></i>Equal Remuneration Act</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Economic independence is the foundation of empowerment. The Equal Remuneration Act, 1976 guarantees that gender cannot be a basis for wage disparity.</p>
                <h5>Core Provisions:</h5>
                <ul>
                    <li><strong>Equal Pay:</strong> Employers must pay equal remuneration to men and women workers for performing the "same work or work of a similar nature."</li>
                    <li><strong>No Discrimination in Hiring:</strong> Employers cannot discriminate against women while recruiting for the same or similar work (except where employment of women is prohibited/restricted by law).</li>
                    <li><strong>No Reduction of Wages:</strong> An employer cannot reduce the wages of a male employee to bring them down to the female employee's level to comply with the act; wages must be leveled up.</li>
                </ul>
                <h5>How to Identify a Violation:</h5>
                <p>If you and a male colleague share the same job title, responsibilities, working conditions, and required skill level, but he is receiving a higher base salary, bonuses, or benefits, your rights are being violated.</p>
                <div class="p-3 bg-light rounded mt-4 border-start border-4 border-success">
                    <strong>Action Step:</strong> You can file a complaint with the Labour Commissioner in your district. Trade unions and registered voluntary organizations can also file complaints on your behalf.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalArrest" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-bold text-dark"><i class="fas fa-user-shield text-warning me-2"></i>Rights Regarding Arrest & Privacy</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>The Criminal Procedure Code (CrPC) and the new Bharatiya Nagarik Suraksha Sanhita lay down strict protocols protecting women from police harassment and illegal detention.</p>
                <h5>Arrest Protocols (Section 46 CrPC / BNS equivalent):</h5>
                <ul>
                    <li><strong>No Night Arrests:</strong> A woman cannot be arrested after sunset and before sunrise. Under exceptional circumstances, the police must obtain written permission from a Judicial Magistrate First Class.</li>
                    <li><strong>Female Officers Only:</strong> Only a female police officer has the authority to arrest or search a woman. Male officers cannot touch a woman's person while making an arrest.</li>
                    <li><strong>Right to Privacy:</strong> During search operations in a house, women residing there who do not appear in public by custom have the right to be given notice and allowed to withdraw before the search begins.</li>
                </ul>
                <h5>Interrogation Protocols:</h5>
                <ul>
                    <li>Women, children under 15, and individuals over 65 cannot be summoned to a police station solely for interrogation. The police must record their statement at their residence.</li>
                    <li><strong>Zero FIR:</strong> A woman has the right to file an FIR at ANY police station, regardless of where the crime occurred. The police must register it as a "Zero FIR" and transfer it to the correct jurisdiction.</li>
                </ul>
                <div class="p-3 bg-light rounded mt-4 border-start border-4 border-warning">
                    <strong>Action Step:</strong> If a male officer attempts to arrest you at night without a female officer or a Magistrate's warrant, you have the legal right to refuse to accompany him and immediately call 112 or a legal representative.
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer-advanced">
    <div class="container">
        <div class="row g-5 mb-5 js-fadeIn">
            
            <div class="col-lg-4 col-md-6">
                <a href="index.php" class="text-decoration-none">
                    <h3 class="brand-text mb-3">Safe<span class="brand-accent">Her</span></h3>
                </a>
               <p class="text-white pe-lg-4 lh-lg" style="font-size: 0.95rem;">
    Empowering women through crowdsourced intelligence, legal literacy, and immediate response infrastructure. Knowledge is your strongest shield.
</p>
                <div class="social-links mt-4">
                    <a href="#" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Platform</h5>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="fas fa-arrow-right"></i> Intelligence Map</a></li>
                    <li><a href="add_place.php"><i class="fas fa-arrow-right"></i> Add Safe Zone</a></li>
                    <li><a href="city_reviews.php"><i class="fas fa-arrow-right"></i> Community Reviews</a></li>
                    <li><a href="basic_info.php"><i class="fas fa-arrow-right"></i> Know Your Rights</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Support & Action</h5>
                <ul class="footer-links">
                    <li><a href="legal_aid.php"><i class="fas fa-arrow-right"></i> Request Pro-Bono Aid</a></li>
                    <li><a href="domestic_violence.php"><i class="fas fa-arrow-right"></i> Report Violence</a></li>
                    <li><a href="#"><i class="fas fa-arrow-right"></i> Data Privacy Policy</a></li>
                    <li><a href="#"><i class="fas fa-arrow-right"></i> Terms of Service</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading text-danger d-flex align-items-center">
                    <i class="fas fa-tower-broadcast animate-pulse-red me-2"></i> Active Response
                </h5>
                <div class="emergency-box mt-3 d-flex flex-column gap-3">
                    <a href="tel:112" class="emergency-link">
                        <div class="e-icon"><i class="fas fa-phone-volume"></i></div>
                        <div class="e-text">
                            <span class="e-title">National Emergency</span>
                            <span class="e-number">112</span>
                        </div>
                    </a>
                    <a href="tel:1091" class="emergency-link">
                        <div class="e-icon"><i class="fas fa-shield-heart"></i></div>
                        <div class="e-text">
                            <span class="e-title">Women Helpline</span>
                            <span class="e-number">1091</span>
                        </div>
                    </a>
                </div>
            </div>

        </div>

        <hr class="footer-divider">
        
        <div class="row align-items-center pt-4 pb-4">
            <div class="col-md-6 text-center text-md-start text-muted small fw-medium">
                &copy; <?php echo date("Y"); ?> SafeHer. Engineered for Safety. All Rights Reserved.
            </div>
            <div class="col-md-6 text-center text-md-end text-muted small mt-3 mt-md-0">
                <span class="text-danger fw-bold px-3 py-2 rounded-pill" style="background: rgba(239, 68, 68, 0.1);">
                    <i class="fas fa-exclamation-triangle me-1"></i> Not a substitute for formal legal counsel.
                </span>
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-primary:hover { color: var(--brand) !important; }
    .transition-hover { transition: all 0.3s ease; }
    .transition-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); border-color: var(--brand) !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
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

        window.onscroll = function() { scrollFunction(); };
        function scrollFunction() {
            const btn = document.getElementById("scrollTop");
            if (document.body.scrollTop > 400 || document.documentElement.scrollTop > 400) {
                btn.style.display = "flex";
            } else {
                btn.style.display = "none";
            }
        }
    });

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>

</body>
</html>