<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" id="html-tag">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mental Health & Social Stigma | SafeHer</title>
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
            background: linear-gradient(rgba(75, 60, 167, 0.85), rgba(175, 171, 198, 0.95)), url('https://images.unsplash.com/photo-1493836512294-502baa1986e2?auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover;
            padding: 100px 0 100px 0;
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

                <a class="btn btn-glass" href="../basic_info.php">Basic Information</a>
                <a class="btn btn-glass" href="../add_place.php">Add Place</a>
                
                <div class="dropdown">
                    <button class="btn btn-glass dropdown-toggle w-100" type="button" id="womenProblemsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Select an Issue
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width: 250px;" aria-labelledby="womenProblemsDropdown">
                        <li><h6 class="dropdown-header">Safety & Legal Crimes</h6></li>
                        <li><a class="dropdown-item" href="../domestic_violence.php">Domestic Violence & Cruelty</a></li>
                        <li><a class="dropdown-item" href="../sexual_assault.php">Sexual Assault & Rape</a></li>
                        <li><a class="dropdown-item" href="cyber_crime.php">Cyber Crime & Deepfakes</a></li>
                        <li><a class="dropdown-item" href="stalking_voyeurism.php">Stalking & Voyeurism</a></li>
                        <li><a class="dropdown-item" href="dowry_harassment.php">Dowry Harassment</a></li>
                        <li><a class="dropdown-item" href="human_trafficking.php">Human Trafficking</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header">Workplace & Economics</h6></li>
                        <li><a class="dropdown-item" href="workplace_harassment.php">Workplace Harassment (POSH)</a></li>
                        <li><a class="dropdown-item" href="wage_gap.php">Gender Wage Gap & Discrimination</a></li>
                        <li><a class="dropdown-item" href="maternity_rights.php">Maternity & Pregnancy Rights</a></li>
                        <li><a class="dropdown-item" href="property_rights.php">Inheritance & Property Rights</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header">Health & Social Issues</h6></li>
                        <li><a class="dropdown-item" href="child_marriage.php">Child Marriage</a></li>
                        <li><a class="dropdown-item" href="reproductive_health.php">Reproductive Health & Abortion Rights</a></li>
                        <li><a class="dropdown-item" href="mental_health.php">Mental Health & Social Stigma</a></li>
                        <li><a class="dropdown-item" href="education_bias.php">Access to Education</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-bold text-danger" href="../emergency_contacts.php">Emergency Helpline Numbers</a></li>
                        <li><a class="dropdown-item fw-bold text-primary" href="../legal_aid.php">Find Free Legal Aid</a></li>
                    </ul>
                </div>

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
                <span class="badge-safety mb-3" data-i18n="hero_badge"><i class="fas fa-brain me-2"></i>Health & Social Rights</span>
                <h1 class="hero-title" data-i18n="hero_title">Mental Health: Break the Stigma</h1>
                <p class="lead mt-3 fw-medium fs-5 opacity-75" data-i18n="hero_desc">Mental health is a universal human right, not a weakness. You have the legal right to access confidential care without discrimination. The law protects you from forced institutionalization and social stigma.</p>
                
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
            <h2 class="section-title" data-i18n="chart_title">Ending the Silence</h2>
            <p class="section-subtitle" data-i18n="chart_sub">The stigma is breaking. More women are actively seeking professional counseling and utilizing government tele-mental health services.</p>
        </div>
        <div class="row">
            <div class="col-md-8 mx-auto card-modern">
                <div style="position: relative; height: 350px; width: 100%;">
                    <canvas id="dataChart"></canvas>
                </div>
                <p class="text-muted small text-center mt-4"><em data-i18n="chart_note">* Note: This graph displays illustrative data regarding women accessing mental health counseling.</em></p>
            </div>
        </div>
    </div>
</section>

<section id="rights" class="js-fadeIn">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title" data-i18n="rights_title">Know Your Legal Shield</h2>
            <p class="section-subtitle" data-i18n="rights_sub">The Mental Healthcare Act (MHCA), 2017 protects your dignity, privacy, and autonomy.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-modern">
                    <div class="card-icon"><i class="fas fa-file-medical"></i></div>
                    <h4 class="fw-bold mb-3" data-i18n="rights_const_title">Mental Healthcare Act, 2017</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_14">Right to Access:</strong> <span class="text-muted" data-i18n="art_14_d">Every person has the right to access mental healthcare and treatment from government-funded services.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_15">Right to Confidentiality:</strong> <span class="text-muted" data-i18n="art_15_d">Mental health status, photographs, or treatment details cannot be disclosed to anyone without your explicit consent.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-check-circle text-success mt-1 me-3"></i><div><strong data-i18n="art_21">Decriminalization of Suicide:</strong> <span class="text-muted" data-i18n="art_21_d">Section 115 presumes severe stress in cases of attempted suicide, effectively decriminalizing it and mandating government care.</span></div></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-modern">
                    <div class="card-icon"><i class="fas fa-shield-halved"></i></div>
                    <h4 class="fw-bold mb-3" data-i18n="rights_bns_title">Protection Against Discrimination</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="bns_63">No Forced Admission:</strong> <span class="text-muted" data-i18n="bns_63_d">You cannot be forced into a mental health facility without due medical process and the right to appeal to a Mental Health Review Board.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="bns_74">Right to Equality:</strong> <span class="text-muted" data-i18n="bns_74_d">It is illegal to discriminate against a person with mental illness in the workplace, housing, or society.</span></div></li>
                        <li class="mb-3 d-flex"><i class="fas fa-gavel text-primary mt-1 me-3"></i><div><strong data-i18n="more_rights_2_p1">Insurance Coverage:</strong> <span class="text-muted" data-i18n="more_rights_2_p2">IRDAI mandates that health insurance policies must cover mental illnesses exactly as they cover physical illnesses.</span></div></li>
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
            <p class="section-subtitle" data-i18n="abuse_sub">Social stigma often leads to illegal discrimination and emotional abuse. Recognize the signs.</p>
        </div>
        <div class="row">
            <div class="col-md-10 mx-auto card-modern">
                <div class="row g-4">
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-comment-slash text-danger fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_1" class="d-block mb-1">Domestic Gaslighting</strong>
                            <span class="text-muted small" data-i18n="abuse_1_d">Family members manipulating you into doubting your sanity, or using a mental health diagnosis to deny you child custody.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-user-xmark text-warning fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_2" class="d-block mb-1">Workplace Discrimination</strong>
                            <span class="text-muted small" data-i18n="abuse_2_d">Being fired, demoted, or subjected to hostile behavior solely because you disclosed a mental health condition or sought therapy.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-unlock-keyhole text-success fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_3" class="d-block mb-1">Breach of Privacy</strong>
                            <span class="text-muted small" data-i18n="abuse_3_d">Doctors, HR personnel, or family members sharing your private medical records or therapy details without your written consent.</span>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="p-3 bg-light rounded-3 w-100 border border-light">
                            <i class="fas fa-hospital-user text-primary fs-4 mb-2 d-block"></i>
                            <strong data-i18n="abuse_4" class="d-block mb-1">Medical Coercion</strong>
                            <span class="text-muted small" data-i18n="abuse_4_d">Being forced to take medication, undergo electroconvulsive therapy without anesthesia, or being locked in an institution against your will.</span>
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
            <h2 class="section-title" data-i18n="guide_title">Support & Action Protocol</h2>
            <p class="section-subtitle" data-i18n="guide_sub">Follow these steps to seek confidential help and protect your rights.</p>
        </div>
        
        <div class="visual-flow-section">
            <div class="flow-grid">
                <div class="flow-item">
                    <span class="step-number">1</span>
                    <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=600&q=80" alt="Seek Certified Care">
                    <p class="flow-desc" data-i18n="step1_title">Seek Certified Care</p>
                    <p class="text-muted small" data-i18n="step1_desc">Reach out to a certified clinical psychologist or psychiatrist. You can start confidentially via the national Tele-MANAS helpline.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">2</span>
                    <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=600&q=80" alt="Protect Your Data">
                    <p class="flow-desc" data-i18n="step2_title">Protect Your Data</p>
                    <p class="text-muted small" data-i18n="step2_desc">Explicitly state to your healthcare provider that your records are confidential and must not be shared with family members.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">3</span>
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=600&q=80" alt="Document Abuse">
                    <p class="flow-desc" data-i18n="step3_title">Document Harassment</p>
                    <p class="text-muted small" data-i18n="step3_desc">If facing workplace discrimination or domestic gaslighting, document the incidents, emails, and exact quotes for legal use.</p>
                </div>

                <div class="flow-item">
                    <span class="step-number">4</span>
                    <img src="https://images.unsplash.com/photo-1505664177941-10f1c1f4e1f7?auto=format&fit=crop&w=600&q=80" alt="Legal Recourse">
                    <p class="flow-desc" data-i18n="step4_title">Appeal to Authorities</p>
                    <p class="text-muted small" data-i18n="step4_desc">If you are unlawfully detained or discriminated against, you have the right to appeal to the State Mental Health Review Board.</p>
                </div>
            </div>
            <p class="text-center text-slate-400 text-sm mt-10 font-medium" data-i18n="guide_note">*Look at all the steps carefully. Seeking help is a sign of strength, and the law guarantees your privacy.*</p>
        </div>
    </div>
</section>

<section id="resources" class="js-fadeIn pb-0">
    <div class="container text-center">
        <div class="card-modern bg-light border border-light p-5">
            <h2 class="section-title mb-3" data-i18n="support_title">Immediate Intervention</h2>
            <p class="section-subtitle lead mb-5" data-i18n="support_sub">Free, confidential 24/7 mental health and emergency support.</p>
            
            <div class="d-flex justify-content-center flex-wrap gap-4">
                <a href="tel:14416" class="btn-emergency-pill">
                    <i class="fas fa-headset me-2"></i> <span data-i18n="btn_112">Tele-MANAS: 14416</span>
                </a>
                <a href="tel:181" class="btn-emergency-pill" style="background-color: var(--text-main);">
                    <i class="fas fa-phone-alt me-2"></i> <span data-i18n="btn_1091">Women Helpline: 181</span>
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
                <a href="#resources" class="btn btn-outline-light btn-sm rounded-pill px-4" data-i18n="footer_emg">Call Tele-MANAS (14416)</a>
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
                <p class="small text-muted" data-i18n="footer_gov_desc">Direct access to official health and protection portals.</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="https://telemanas.mohfw.gov.in/" target="_blank" class="btn btn-dark btn-sm rounded-pill border-secondary text-light" data-i18n="gov_btn1">National Tele Mental Health</a>
                    <a href="https://wcd.nic.in/" target="_blank" class="btn btn-dark btn-sm rounded-pill border-secondary text-light" data-i18n="gov_btn2">Ministry of WCD</a>
                </div>
            </div>
        </div>
        <hr class="mt-5 border-secondary">
        <div class="text-center small">
            &copy; 2026 SafeHer. <span data-i18n="footer_copy">Informational infrastructure, not a substitute for active medical counsel. Dial 112 for immediate emergencies.</span>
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
            hero_badge: "Health & Social Rights",
            hero_title: "Mental Health: Break the Stigma",
            hero_desc: "Mental health is a universal human right, not a weakness. You have the legal right to access confidential care without discrimination. The law protects you from forced institutionalization and social stigma.",
            btn_listen: "Listen Audio Guide",
            btn_listen_sub: "*(If you cannot read, click this button to listen)*",
            btn_listen_stop: "Stop Audio Guide",
            chart_title: "Ending the Silence",
            chart_sub: "The stigma is breaking. More women are actively seeking professional counseling and utilizing government tele-mental health services.",
            chart_label: "Women Seeking Mental Health Counseling (illustrative)",
            chart_y: "Individuals Accessing Care",
            chart_note: "* Note: This graph displays illustrative data regarding women accessing mental health counseling.",
            rights_title: "Know Your Legal Shield",
            rights_sub: "The Mental Healthcare Act (MHCA), 2017 protects your dignity, privacy, and autonomy.",
            rights_const_title: "Mental Healthcare Act, 2017",
            art_14: "Right to Access:", art_14_d: "Every person has the right to access mental healthcare and treatment from government-funded services.",
            art_15: "Right to Confidentiality:", art_15_d: "Mental health status, photographs, or treatment details cannot be disclosed to anyone without your explicit consent.",
            art_21: "Decriminalization of Suicide:", art_21_d: "Section 115 presumes severe stress in cases of attempted suicide, effectively decriminalizing it and mandating government care.",
            rights_bns_title: "Protection Against Discrimination",
            bns_63: "No Forced Admission:", bns_63_d: "You cannot be forced into a mental health facility without due medical process and the right to appeal to a Mental Health Review Board.",
            bns_74: "Right to Equality:", bns_74_d: "It is illegal to discriminate against a person with mental illness in the workplace, housing, or society.",
            more_rights_2_p1: "Insurance Coverage:", more_rights_2_p2: "IRDAI mandates that health insurance policies must cover mental illnesses exactly as they cover physical illnesses.",
            abuse_title: "Identify the Violations",
            abuse_sub: "Social stigma often leads to illegal discrimination and emotional abuse. Recognize the signs.",
            abuse_1: "Domestic Gaslighting", abuse_1_d: "Family members manipulating you into doubting your sanity, or using a mental health diagnosis to deny you child custody.",
            abuse_2: "Workplace Discrimination", abuse_2_d: "Being fired, demoted, or subjected to hostile behavior solely because you disclosed a mental health condition or sought therapy.",
            abuse_3: "Breach of Privacy", abuse_3_d: "Doctors, HR personnel, or family members sharing your private medical records or therapy details without your written consent.",
            abuse_4: "Medical Coercion", abuse_4_d: "Being forced to take medication, undergo electroconvulsive therapy without anesthesia, or being locked in an institution against your will.",
            guide_title: "Support & Action Protocol",
            guide_sub: "Follow these steps to seek confidential help and protect your rights.",
            step1_title: "Seek Certified Care", step1_desc: "Reach out to a certified clinical psychologist or psychiatrist. You can start confidentially via the national Tele-MANAS helpline.",
            step2_title: "Protect Your Data", step2_desc: "Explicitly state to your healthcare provider that your records are confidential and must not be shared with family members.",
            step3_title: "Document Harassment", step3_desc: "If facing workplace discrimination or domestic gaslighting, document the incidents, emails, and exact quotes for legal use.",
            step4_title: "Appeal to Authorities", step4_desc: "If you are unlawfully detained or discriminated against, you have the right to appeal to the State Mental Health Review Board.",
            guide_note: "*Look at all the steps carefully. Seeking help is a sign of strength, and the law guarantees your privacy.*",
            support_title: "Immediate Intervention",
            support_sub: "Free, confidential 24/7 mental health and emergency support.",
            btn_112: "Tele-MANAS: 14416",
            btn_1091: "Women Helpline: 181",
            footer_desc: "Engineering a safer society through technology, legal literacy, and immediate response infrastructure.",
            footer_emg: "Call Tele-MANAS (14416)",
            footer_links_title: "Quick Links",
            f_link1: "My Profile", f_link2: "Q & A", f_link3: "Know the Laws",
            footer_gov_title: "Official Govt Portals",
            footer_gov_desc: "Direct access to official health and protection portals.",
            gov_btn1: "National Tele Mental Health",
            gov_btn2: "Ministry of WCD",
            footer_copy: "Informational infrastructure, not a substitute for active medical counsel. Dial 112 for immediate emergencies."
        },
        hi: {
            nav_profile: "मेरा प्रोफाइल",
            nav_logout: "लॉग आउट",
            nav_login: "लॉग इन",
            hero_badge: "स्वास्थ्य और सामाजिक अधिकार",
            hero_title: "मानसिक स्वास्थ्य: कलंक को तोड़ें",
            hero_desc: "मानसिक स्वास्थ्य एक सार्वभौमिक मानवाधिकार है, कमजोरी नहीं। आपको बिना किसी भेदभाव के गोपनीय देखभाल प्राप्त करने का कानूनी अधिकार है। कानून आपको जबरन संस्थागतकरण और सामाजिक कलंक से बचाता है।",
            btn_listen: "ऑडियो गाइड सुनें",
            btn_listen_sub: "*(अगर आप पढ़ नहीं सकती हैं, तो यह बटन दबाकर सुनें)*",
            btn_listen_stop: "ऑडियो रोकें",
            chart_title: "चुप्पी को तोड़ना",
            chart_sub: "कलंक टूट रहा है। अधिक महिलाएं सक्रिय रूप से पेशेवर परामर्श की मांग कर रही हैं और सरकारी टेली-मानसिक स्वास्थ्य सेवाओं का उपयोग कर रही हैं।",
            chart_label: "परामर्श लेने वाली महिलाएं (illustrative)",
            chart_y: "देखभाल प्राप्त करने वाले व्यक्ति",
            chart_note: "* नोट: यह ग्राफ केवल Functional Demo के लिए काल्पनिक डेटा दिखाता है।",
            rights_title: "अपना कानूनी ढाल जानें",
            rights_sub: "मानसिक स्वास्थ्य देखभाल अधिनियम (MHCA), 2017 आपकी गरिमा, गोपनीयता और स्वायत्तता की रक्षा करता है।",
            rights_const_title: "मानसिक स्वास्थ्य देखभाल अधिनियम, 2017",
            art_14: "देखभाल तक पहुंच:", art_14_d: "प्रत्येक व्यक्ति को सरकार द्वारा वित्त पोषित सेवाओं से मानसिक स्वास्थ्य देखभाल और उपचार प्राप्त करने का अधिकार है।",
            art_15: "गोपनीयता का अधिकार:", art_15_d: "आपकी स्पष्ट सहमति के बिना मानसिक स्वास्थ्य की स्थिति, तस्वीरें, या उपचार विवरण किसी को नहीं बताया जा सकता है।",
            art_21: "आत्महत्या को अपराध से मुक्त करना:", art_21_d: "धारा 115 आत्महत्या के प्रयास के मामलों में गंभीर तनाव को मानती है, प्रभावी रूप से इसे अपराध की श्रेणी से हटाती है और सरकारी देखभाल अनिवार्य करती है।",
            rights_bns_title: "भेदभाव के खिलाफ संरक्षण",
            bns_63: "कोई जबरन प्रवेश नहीं:", bns_63_d: "उचित चिकित्सा प्रक्रिया और मानसिक स्वास्थ्य समीक्षा बोर्ड में अपील करने के अधिकार के बिना आपको जबरन मानसिक स्वास्थ्य सुविधा में नहीं रखा जा सकता।",
            bns_74: "समानता का अधिकार:", bns_74_d: "कार्यस्थल, आवास या समाज में मानसिक बीमारी वाले व्यक्ति के साथ भेदभाव करना अवैध है।",
            more_rights_2_p1: "बीमा कवरेज:", more_rights_2_p2: "IRDAI यह अनिवार्य करता है कि स्वास्थ्य बीमा पॉलिसियों को मानसिक बीमारियों को ठीक वैसे ही कवर करना चाहिए जैसे वे शारीरिक बीमारियों को कवर करती हैं।",
            abuse_title: "उल्लंघनों को पहचानें",
            abuse_sub: "सामाजिक कलंक अक्सर अवैध भेदभाव और भावनात्मक शोषण की ओर ले जाता है। संकेतों को पहचानें।",
            abuse_1: "घरेलू गैसलाइटिंग", abuse_1_d: "परिवार के सदस्यों द्वारा आपको अपनी मानसिक स्थिति पर संदेह करने के लिए हेरफेर करना, या बच्चे की कस्टडी से इनकार करने के लिए निदान का उपयोग करना।",
            abuse_2: "कार्यस्थल पर भेदभाव", abuse_2_d: "केवल इसलिए निकाल दिया जाना, पदावनत किया जाना, या शत्रुतापूर्ण व्यवहार किया जाना क्योंकि आपने मानसिक स्वास्थ्य स्थिति का खुलासा किया या चिकित्सा मांगी।",
            abuse_3: "गोपनीयता का उल्लंघन", abuse_3_d: "डॉक्टरों, एचआर कर्मियों, या परिवार के सदस्यों द्वारा आपकी लिखित सहमति के बिना आपके निजी मेडिकल रिकॉर्ड साझा करना।",
            abuse_4: "चिकित्सा जबरदस्ती", abuse_4_d: "दवा लेने के लिए मजबूर किया जाना, एनेस्थीसिया के बिना इलेक्ट्रोकोनवल्सीव थेरेपी से गुजरना, या आपकी इच्छा के विरुद्ध किसी संस्था में बंद किया जाना।",
            guide_title: "समर्थन और कार्रवाई प्रोटोकॉल",
            guide_sub: "गोपनीय मदद लेने और अपने अधिकारों की रक्षा के लिए इन चरणों का पालन करें।",
            step1_title: "प्रमाणित देखभाल लें", step1_desc: "एक प्रमाणित नैदानिक मनोवैज्ञानिक या मनोचिकित्सक से संपर्क करें। आप राष्ट्रीय टेली-मानस हेल्पलाइन के माध्यम से गोपनीय रूप से शुरू कर सकते हैं।",
            step2_title: "अपना डेटा सुरक्षित करें", step2_desc: "अपने स्वास्थ्य सेवा प्रदाता को स्पष्ट रूप से बताएं कि आपके रिकॉर्ड गोपनीय हैं और उन्हें परिवार के सदस्यों के साथ साझा नहीं किया जाना चाहिए।",
            step3_title: "उत्पीड़न का दस्तावेजीकरण करें", step3_desc: "यदि कार्यस्थल पर भेदभाव या घरेलू गैसलाइटिंग का सामना करना पड़ रहा है, तो कानूनी उपयोग के लिए घटनाओं, ईमेल और सटीक उद्धरणों का दस्तावेजीकरण करें।",
            step4_title: "अधिकारियों से अपील करें", step4_desc: "यदि आपको गैरकानूनी रूप से हिरासत में लिया जाता है या भेदभाव किया जाता है, तो आपको राज्य मानसिक स्वास्थ्य समीक्षा बोर्ड में अपील करने का अधिकार है।",
            guide_note: "*सभी कदमों को ध्यान से देखें। मदद मांगना ताकत की निशानी है, और कानून आपकी गोपनीयता की गारंटी देता है।*",
            support_title: "तत्काल हस्तक्षेप",
            support_sub: "मुफ्त, गोपनीय 24/7 मानसिक स्वास्थ्य और आपातकालीन सहायता।",
            btn_112: "टेली-मानस: 14416",
            btn_1091: "महिला हेल्पलाइन: 181",
            footer_desc: "प्रौद्योगिकी, कानूनी साक्षरता और त्वरित प्रतिक्रिया ढांचे के माध्यम से एक सुरक्षित समाज का निर्माण।",
            footer_emg: "टेली-मानस पर कॉल करें (14416)",
            footer_links_title: "त्वरित लिंक",
            f_link1: "मेरा प्रोफाइल", f_link2: "सवाल-जवाब", f_link3: "कानून जानें",
            footer_gov_title: "आधिकारिक सरकारी पोर्टल",
            footer_gov_desc: "सीधे सरकारी स्वास्थ्य और सुरक्षा पोर्टल तक पहुँच।",
            gov_btn1: "राष्ट्रीय टेली मानसिक स्वास्थ्य",
            gov_btn2: "WCD मंत्रालय",
            footer_copy: "सूचनात्मक ढांचा, चिकित्सा सलाह नहीं। आपात स्थिति के लिए 112 डायल करें।"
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
                    data: [15000, 22000, 35000, 52000, 75000],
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
        en: "Welcome to SafeHer. Mental health is a universal human right, not a weakness. Under the Mental Healthcare Act of 2017, you have the right to access confidential mental healthcare without facing discrimination. The law strictly protects your privacy; doctors cannot share your diagnosis with your family or employer without your consent. The law also decriminalizes attempted suicide, recognizing it as a sign of severe stress requiring medical care, not punishment. If you are facing workplace discrimination, being gaslit by your family, or threatened with forced institutionalization, you have legal rights to fight back. You can appeal to the State Mental Health Review Board. Seeking help is a sign of strength. If you need support, you can call the government's free and confidential Tele-MANAS helpline at 1 4 4 1 6 at any time. You are not alone.",
        hi: "सेफ हर में आपका स्वागत है। मानसिक स्वास्थ्य एक सार्वभौमिक मानवाधिकार है, कोई कमजोरी नहीं। 2017 के मानसिक स्वास्थ्य देखभाल अधिनियम के तहत, आपको बिना किसी भेदभाव के गोपनीय मानसिक स्वास्थ्य देखभाल प्राप्त करने का अधिकार है। कानून आपकी निजता की सख्ती से रक्षा करता है; डॉक्टर आपकी सहमति के बिना आपके परिवार या नियोक्ता के साथ आपके निदान को साझा नहीं कर सकते। यह कानून आत्महत्या के प्रयास को भी अपराध की श्रेणी से हटाता है, और इसे गंभीर तनाव का संकेत मानता है जिसके लिए सजा की नहीं, चिकित्सा देखभाल की आवश्यकता है। यदि आप कार्यस्थल पर भेदभाव का सामना कर रहे हैं, अपने परिवार द्वारा गैसलाइट किए जा रहे हैं, या जबरन संस्थागतकरण की धमकी दी जा रही है, तो आपके पास वापस लड़ने के कानूनी अधिकार हैं। आप राज्य मानसिक स्वास्थ्य समीक्षा बोर्ड में अपील कर सकते हैं। मदद मांगना ताकत की निशानी है। यदि आपको सहायता की आवश्यकता है, तो आप किसी भी समय सरकार की मुफ्त और गोपनीय टेली-मानस हेल्पलाइन 1 4 4 1 6 पर कॉल कर सकते हैं। आप अकेले नहीं हैं।"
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