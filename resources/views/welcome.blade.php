<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>কাশিপুর সমাজ উন্নয়ন সংসদ</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Hind Siliguri', sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1f2937;
            overflow-x: hidden;
        }

        .navbar {
            background: linear-gradient(90deg, #0f766e, #15803d);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 28px;
            font-weight: 700;
            color: #fff !important;
        }

        .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin-left: 12px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #facc15 !important;
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            min-height: 78vh;
            display: flex;
            align-items: center;
            color: white;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 700;
            line-height: 1.3;
        }

        .hero p {
            font-size: 18px;
            margin-top: 20px;
            color: #e5e7eb;
        }

        .btn-custom {
            background: #facc15;
            color: #000;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #fff;
            transform: translateY(-3px);
        }

        /* election */

        #election {
            padding-top: 40px !important;
            padding-bottom: 40px !important;
        }

        .election-section .card-box {
            padding: 18px;
        }

        .election-section p {
            font-size: 15px !important;
            line-height: 1.6;
        }

        .search-box {
            padding: 20px;
        }

        /* election */


        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 42px;
            font-weight: 700;
            color: #0f766e;
        }

        .section-title p {
            color: #6b7280;
            margin-top: 10px;
        }

        .card-box {
            background: white;
            border-radius: 25px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: 0.4s;
            height: 100%;
        }

        .card-box:hover {
            transform: translateY(-10px);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: #15803d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .stats {
            margin-top: -80px;
            position: relative;
            z-index: 10;
        }

        .stats .card-box {
            text-align: center;
        }

        .stats h3 {
            font-size: 40px;
            color: #15803d;
            font-weight: 700;
        }

        .message-box img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .gallery img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 20px;
            transition: 0.4s;
        }

        .gallery img:hover {
            transform: scale(1.05);
        }

        .election-section {
            background: linear-gradient(90deg, #0f766e, #15803d);
            color: white;
        }

        .search-box {
            background: white;
            border-radius: 25px;
            padding: 35px;
            color: #111827;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .notice-box {
            border-left: 5px solid #15803d;
        }

        footer {
            background: #0f172a;
            color: #cbd5e1;
            padding-top: 80px;
        }

        footer h4 {
            color: white;
            margin-bottom: 25px;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            background: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-right: 10px;
            color: white;
            transition: 0.3s;
            text-decoration: none;
        }

        .footer-social a:hover {
            background: #15803d;
        }

        .footer-bottom {
            border-top: 1px solid #334155;
            margin-top: 40px;
            padding: 20px 0;
        }

        .committee-member img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .contact-info {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        }

        @media(max-width: 991px) {
            .hero {
                text-align: center;
                padding: 100px 0 70px;
                min-height: auto;
            }

            .hero h1 {
                font-size: 38px;
                line-height: 1.4;
            }

            .hero p {
                font-size: 17px;
            }

            .section-title h2 {
                font-size: 30px;
            }

            .navbar-collapse {
                background: rgba(0, 0, 0, 0.2);
                padding: 15px;
                border-radius: 15px;
                margin-top: 15px;
            }

            .stats {
                margin-top: 20px;
            }

            .card-box {
                padding: 20px;
            }

            .search-box {
                padding: 25px;
            }
        }

        .hero h1 {
            font-size: 40px;
        }

        .section-title h2 {
            font-size: 32px;
        }
        }

        @media(max-width: 576px) {
            .hero {
                padding: 90px 0 60px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .hero p {
                font-size: 15px;
                line-height: 1.8;
            }

            .navbar-brand {
                font-size: 18px;
                width: 75%;
                line-height: 1.5;
            }

            .section-title h2 {
                font-size: 26px;
            }

            .btn-custom,
            .btn-outline-light {
                width: 100%;
            }

            .stats h3 {
                font-size: 28px;
            }

            .gallery img {
                height: 220px;
            }

            .committee-member img {
                width: 90px;
                height: 90px;
            }

            footer {
                text-align: center;
            }
        }

        .hero p {
            font-size: 17px;
        }

        .navbar-brand {
            font-size: 20px;
        }
        }

        /* ===== Mobile Navbar Fix ===== */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(15, 118, 110, 0.98);
                padding: 15px;
                border-radius: 15px;
                margin-top: 12px;
            }

            .navbar-nav {
                text-align: left;
            }

            .navbar-nav .nav-link {
                padding: 12px 10px;
                display: block;
            }

            .dropdown-menu {
                position: static;
                float: none;
                width: 100%;
                margin-top: 5px;
                background: #ffffff;
                border-radius: 10px;
            }

            .navbar-brand span {
                font-size: 16px;
                line-height: 1.3;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand span {
                font-size: 14px;
            }

            .navbar-toggler {
                border: none;
            }
        }

        /* ===== FINAL MOBILE FIX (OVERFLOW + HEADER) ===== */
        html,
        body {
            overflow-x: hidden;
            max-width: 100%;
        }

        .navbar .container {
            flex-wrap: nowrap;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            max-width: 75%;
        }

        .navbar-brand span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .navbar-toggler {
            flex-shrink: 0;
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(15, 118, 110, 0.98);
                padding: 15px;
                border-radius: 15px;
                margin-top: 12px;
                width: 100%;
            }

            .navbar-nav {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar-nav .nav-link {
                padding: 10px 5px;
                width: 100%;
            }

            .dropdown-menu {
                position: static;
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand span {
                font-size: 14px;
            }
        }

        /* ===== FINAL MOBILE NAVBAR FIX (UPDATED) ===== */

        html,
        body {
            overflow-x: hidden !important;
            max-width: 100% !important;
        }

        .navbar .container {
            flex-wrap: nowrap;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            max-width: 70%;
        }

        .navbar-brand span {
            font-size: 15px;
            line-height: 1.2;
            white-space: normal;
        }

        @media (max-width: 991px) {

            .navbar-collapse {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(15, 118, 110, 0.98);
                padding: 15px;
                border-radius: 0 0 15px 15px;
                z-index: 9999;
                display: none;
            }

            .navbar-collapse.show {
                display: block !important;
            }

            .navbar-nav {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar-nav .nav-link {
                padding: 10px 5px;
                width: 100%;
            }

            .dropdown-menu {
                position: static;
                width: 100%;
                background: #fff;
                border-radius: 10px;
            }

            .navbar-toggler {
                border: none;
                outline: none;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand span {
                font-size: 13px;
            }
        }


        /* ===== FIXED STICKY NAVBAR (DESKTOP + MOBILE) ===== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 99999;
        }

        body {
            padding-top: 80px;
        }

        /* ===== MOBILE BRAND SMALL TEXT FIX ===== */
        @media (max-width: 991px) {
            .navbar-brand span {
                font-size: 13px !important;
                line-height: 1.2;
                max-width: 180px;
                display: inline-block;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand span {
                font-size: 12px !important;
                max-width: 150px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <img src="https://ui-avatars.com/api/?name=KSUS&background=0f766e&color=fff" width="42"
                    height="42" style="border-radius:10px;">
                <span style="font-size:20px;font-weight:700;">কাশিপুর সমাজ উন্নয়ন সংসদ</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#about">পরিচিতি</a></li>
                    <li class="nav-item"><a class="nav-link" href="#activities">কার্যক্রম</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">গ্যালারি</a></li>
                    <li class="nav-item"><a class="nav-link" href="#committee">কমিটি</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">রক্তযোদ্ধা</a></li>
                    <li class="nav-item"><a class="nav-link" href="#election">নির্বাচন</a></li>

                    <!-- Dropdown Menu -->
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            মেনু
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#budget">বাজেট</a></li>
                            <li><a class="dropdown-item" href="#notice">নোটিশ বোর্ড</a></li>
                            <li><a class="dropdown-item" href="#contact">যোগাযোগ</a></li>
                            <li><a class="dropdown-item" href="{{ route('backend.dashoard') }}">অ্যাডমিন প্যানেল</a></li>
                        </ul>
                    </li>

                    <li class="nav-item ms-3">
                        <a class="btn btn-light btn-sm rounded-pill px-3" href="{{ route('login') }}">লগইন</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1>ঐক্যবদ্ধ সমাজ গঠনে <br> কাশিপুর সমাজ উন্নয়ন সংসদ</h1>
                    <p>
                        সমাজ উন্নয়ন, শিক্ষা সহায়তা, মানবিক কার্যক্রম, সাংস্কৃতিক চর্চা ও তরুণ নেতৃত্ব তৈরিতে নিরলসভাবে
                        কাজ করছে আমাদের সংগঠন।
                    </p>

                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <button class="btn btn-custom">সদস্য হোন</button>
                        <button class="btn btn-outline-light rounded-pill px-4 py-3">আরও জানুন</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="stats pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="card-box">
                        <h3>৫০০+</h3>
                        <p>সক্রিয় সদস্য</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card-box">
                        <h3>৫০+</h3>
                        <p>বছরের ঐতিহ্য</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card-box">
                        <h3>৭০+</h3>
                        <p>সামাজিক কার্যক্রম</p>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="card-box">
                        <h3>১৩৮৭</h3>
                        <p>ভোটার সদস্য</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="py-4">
        <div class="container py-4">
            <div class="section-title">
                {{-- <span class="badge bg-success px-3 py-2 mb-3 fs-6">About Us</span> --}}
                <h2>আমাদের পরিচিতি</h2>
                <p>
                    কাশিপুর সমাজ উন্নয়ন সংসদ একটি সামাজিক ও মানবিক সংগঠন,
                    যা সমাজ উন্নয়ন, শিক্ষা সহায়তা, ক্রীড়া, সংস্কৃতি এবং মানবসেবামূলক কাজে নিয়োজিত।
                </p>
            </div>

            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1522202222206-b75004a7a4b9?q=80&w=1200&auto=format&fit=crop"
                        class="img-fluid rounded-4 shadow-lg" alt="about">
                </div>

                <div class="col-lg-6">
                    <span class="badge bg-success mb-3 px-3 py-2 fs-6">আমাদের ক্লাব সম্পর্কে</span>

                    <h3 class="fw-bold mb-4">সমাজ উন্নয়নে নিবেদিত</h3>

                    <p class="text-secondary lh-lg">
                        কাশিপুর সমাজ উন্নয়ন সংসদ একটি অরাজনৈতিক সামাজিক সংগঠন।
                        এলাকার শিক্ষা, ক্রীড়া, সংস্কৃতি ও মানবিক উন্নয়নে কাজ করাই
                        এই সংগঠনের মূল লক্ষ্য।
                    </p>

                    <p class="text-secondary lh-lg">
                        তরুণ সমাজকে ঐক্যবদ্ধ করে সমাজের ইতিবাচক পরিবর্তন আনার লক্ষ্যে
                        সংগঠনটি দীর্ঘদিন ধরে কাজ করে যাচ্ছে। বিভিন্ন সামাজিক,
                        মানবিক ও সাংস্কৃতিক কার্যক্রমের মাধ্যমে সংগঠনটি মানুষের আস্থা অর্জন করেছে।
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4 mb-4">
                        <div class="bg-light rounded-pill px-4 py-2 fw-semibold">
                            <i class="fa-solid fa-users text-success me-2"></i> ৫০০+ সদস্য
                        </div>

                        <div class="bg-light rounded-pill px-4 py-2 fw-semibold">
                            <i class="fa-solid fa-award text-success me-2"></i> ৫০ বছরের ঐতিহ্য
                        </div>
                    </div>

                    <div class="row mt-4 g-4">
                        <div class="col-md-6">
                            <div class="card-box">
                                <div class="icon-box">
                                    <i class="fa-solid fa-bullseye"></i>
                                </div>
                                <h5>আমাদের লক্ষ্য</h5>
                                <p>সুন্দর ও সচেতন সমাজ গঠন।</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card-box">
                                <div class="icon-box">
                                    <i class="fa-solid fa-eye"></i>
                                </div>
                                <h5>আমাদের ভিশন</h5>
                                <p>তরুণ নেতৃত্বে উন্নত সমাজ প্রতিষ্ঠা।</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- History -->
    <section class="py-4 bg-white">
        <div class="container py-4">
            <div class="section-title">
                <h2>প্রতিষ্ঠার ইতিহাস</h2>
                <p>শুরু থেকে আজ পর্যন্ত আমাদের পথচলা</p>
            </div>

            <div class="card-box">
                <p class="lh-lg text-secondary fs-5">
                    কাশিপুর সমাজ উন্নয়ন সংসদ এলাকার তরুণদের উদ্যোগে প্রতিষ্ঠিত হয়।
                    সমাজ উন্নয়ন, শিক্ষা সহায়তা, অসহায় মানুষের পাশে দাঁড়ানো,
                    রক্তদান কর্মসূচি, ক্রীড়া ও সাংস্কৃতিক কার্যক্রম পরিচালনার মাধ্যমে
                    সংগঠনটি আজ একটি সুপরিচিত সামাজিক সংগঠনে পরিণত হয়েছে।
                </p>
            </div>
        </div>
    </section>

    <!-- Messages -->
    <section class="py-4">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card-box message-box text-center">
                        <img src="https://randomuser.me/api/portraits/men/35.jpg" alt="advisor">
                        <h3 class="fw-bold">প্রধান উপদেষ্টার বাণী</h3>
                        <p class="text-secondary mt-4 lh-lg">
                            “সমাজ উন্নয়নে তরুণদের অংশগ্রহণ অত্যন্ত গুরুত্বপূর্ণ।
                            এই সংগঠন মানবিক কাজের মাধ্যমে দৃষ্টান্ত স্থাপন করছে।”
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card-box message-box text-center">
                        <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="president">
                        <h3 class="fw-bold">সভাপতির বাণী</h3>
                        <p class="text-secondary mt-4 lh-lg">
                            “আমাদের লক্ষ্য একটি শিক্ষিত, সচেতন ও মানবিক সমাজ গঠন করা।”
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Activities -->
    <section id="activities" class="py-4 bg-white">
        <div class="container py-4">
            <div class="section-title">
                <h2>আমাদের কার্যক্রম</h2>
                <p>সমাজ উন্নয়নে চলমান উদ্যোগ</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card-box">
                        <img src="https://images.unsplash.com/photo-1615461066841-6116e61058f4?q=80&w=1200&auto=format&fit=crop"
                            class="img-fluid rounded-4 mb-4" alt="activity">

                        <div class="icon-box"><i class="fa-solid fa-droplet"></i></div>
                        <h4>রক্তদান কর্মসূচি</h4>
                        <p class="text-secondary">নিয়মিত রক্তদান কার্যক্রম পরিচালনা করা হয়।</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-box">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1200&auto=format&fit=crop"
                            class="img-fluid rounded-4 mb-4" alt="activity">

                        <div class="icon-box"><i class="fa-solid fa-book"></i></div>
                        <h4>শিক্ষা সহায়তা</h4>
                        <p class="text-secondary">গরীব শিক্ষার্থীদের সহায়তা প্রদান।</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-box">
                        <img src="https://images.unsplash.com/photo-1499092346589-b9b6be3e94b2?q=80&w=1200&auto=format&fit=crop"
                            class="img-fluid rounded-4 mb-4" alt="activity">

                        <div class="icon-box"><i class="fa-solid fa-tree"></i></div>
                        <h4>বৃক্ষরোপণ</h4>
                        <p class="text-secondary">পরিবেশ রক্ষায় বৃক্ষরোপণ অভিযান।</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Committee -->
    <section id="committee" class="py-4">
        <div class="container py-4">
            <div class="section-title">
                <h2>কার্যনির্বাহী কমিটি</h2>
                <p>বর্তমান কমিটি সদস্যবৃন্দ</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card-box text-center committee-member">
                        <img src="https://randomuser.me/api/portraits/men/20.jpg" alt="member">
                        <h5 class="fw-bold">মোঃ আব্দুল করিম</h5>
                        <p class="text-success">সভাপতি</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-box text-center committee-member">
                        <img src="https://randomuser.me/api/portraits/men/21.jpg" alt="member">
                        <h5 class="fw-bold">মোঃ জাকির হোসেন</h5>
                        <p class="text-success">সাধারণ সম্পাদক</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-box text-center committee-member">
                        <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="member">
                        <h5 class="fw-bold">মোঃ সোহেল রানা</h5>
                        <p class="text-success">অর্থ সম্পাদক</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-box text-center committee-member">
                        <img src="https://randomuser.me/api/portraits/men/23.jpg" alt="member">
                        <h5 class="fw-bold">মোঃ ইমরান হোসেন</h5>
                        <p class="text-success">সাংগঠনিক সম্পাদক</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery -->
    <section id="gallery" class="py-4 bg-white">
        <div class="container py-4">
            <div class="section-title">
                <h2>অনুষ্ঠানের গ্যালারি</h2>
                <p>আমাদের বিভিন্ন আয়োজনের মুহূর্ত</p>
            </div>

            <div class="row g-4 gallery">
                <div class="col-md-6 col-lg-4">
                    <div class="card-box p-3">
                        <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=1200&auto=format&fit=crop"
                            alt="gallery">
                        <h5 class="fw-bold mt-3">বার্ষিক ক্রীড়া প্রতিযোগিতা</h5>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-box p-3">
                        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=1200&auto=format&fit=crop"
                            alt="gallery">
                        <h5 class="fw-bold mt-3">শীতবস্ত্র বিতরণ</h5>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-box p-3">
                        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1200&auto=format&fit=crop"
                            alt="gallery">
                        <h5 class="fw-bold mt-3">সাংস্কৃতিক অনুষ্ঠান</h5>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button class="btn btn-success px-5 py-3 rounded-pill fw-bold shadow">
                    সকল গ্যালারি দেখুন
                </button>
            </div>
        </div>
    </section>

    <!-- VOTER & ELECTION SYSTEM -->
    <section id="election" class="election-section py-5">

        <div class="container py-2">

            <!-- TITLE -->
            <div class="section-title text-center mb-5">
                <h2 class="text-white fw-bold">নির্বাচন ও ভোটার সিস্টেম</h2>
                <p class="text-light">
                    অনলাইনে ভোটার তথ্য যাচাই ও নির্বাচন সম্পর্কিত তথ্য দেখুন
                </p>
            </div>

            <div class="row g-4 align-items-stretch">

                <!-- LEFT SIDE -->
                <div class="col-lg-6">
                    <div class="card-box h-100 border-0 shadow-lg"
                        style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px); color:white;">

                        <span class="badge bg-warning text-dark px-3 py-2 mb-3 fs-6">
                            আসন্ন নির্বাচন ২০২৬
                        </span>

                        <h2 class="fw-bold mb-4">
                            গণতান্ত্রিক ও স্বচ্ছ নির্বাচন ব্যবস্থা
                        </h2>

                        <p class="lh-lg text-light fs-5">
                            কাশিপুর সমাজ উন্নয়ন সংসদের নির্বাচন কার্যক্রম এখন আরও আধুনিক ও ডিজিটাল।
                            ভোটাররা অনলাইনে তাদের তথ্য যাচাই ও ফলাফল দেখতে পারবেন।
                        </p>

                        <div class="row mt-4 g-3">

                            <div class="col-sm-6">
                                <div class="bg-white text-dark rounded-4 p-4 h-100">
                                    <i class="fa-solid fa-users fs-1 text-success mb-3"></i>
                                    <h5 class="fw-bold">ভোটার তালিকা</h5>
                                    <p class="mb-0 text-secondary">অনলাইনে ভোটার তথ্য যাচাই</p>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="bg-white text-dark rounded-4 p-4 h-100">
                                    <i class="fa-solid fa-user-check fs-1 text-success mb-3"></i>
                                    <h5 class="fw-bold">প্রার্থী তথ্য</h5>
                                    <p class="mb-0 text-secondary">প্রার্থীদের তথ্য দেখুন</p>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="bg-white text-dark rounded-4 p-4 h-100">
                                    <i class="fa-solid fa-square-poll-vertical fs-1 text-success mb-3"></i>
                                    <h5 class="fw-bold">লাইভ ফলাফল</h5>
                                    <p class="mb-0 text-secondary">দ্রুত ফলাফল প্রকাশ</p>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="bg-white text-dark rounded-4 p-4 h-100">
                                    <i class="fa-solid fa-shield-halved fs-1 text-success mb-3"></i>
                                    <h5 class="fw-bold">নিরাপদ সিস্টেম</h5>
                                    <p class="mb-0 text-secondary">ডেটা সুরক্ষিত</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- RIGHT SIDE (VOTER SEARCH) -->
                <div class="col-lg-6">

                    <div class="search-box">

                        <div class="text-center mb-4">
                            {{-- <div class="icon-box mx-auto">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </div> --}}

                            <h3 class="fw-bold mt-3">ভোটার অনুসন্ধান</h3>
                            <p class="text-secondary">ভোটার আইডি দিয়ে তথ্য খুঁজুন</p>
                        </div>

                        <!-- SEARCH -->
                        <div class="mb-3">
                            <label class="fw-bold mb-2">ভোটার আইডি লিখুন</label>
                            <input type="text" id="voterInput" class="form-control form-control-lg rounded-pill"
                                placeholder="যেমন: VTR-1025">
                        </div>

                        <button onclick="searchVoter()" class="btn btn-success w-100 py-3 rounded-pill fw-bold">
                            🔍 সার্চ করুন
                        </button>

                        <!-- RESULT -->
                        <div id="voterResult" class="mt-4 d-none">

                            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                                <div class="card-body text-center p-4">

                                    <img id="voterImg" class="rounded-circle mb-3" width="120" height="120"
                                        style="object-fit:cover;">

                                    <h4 id="voterName" class="fw-bold"></h4>

                                    <p class="mb-1"><b>ভোটার আইডি:</b> <span id="voterId"></span></p>
                                    <p class="mb-1"><b>পিতার নাম:</b> <span id="voterFather"></span></p>
                                    <p class="mb-0"><b>ঠিকানা:</b> <span id="voterAddress"></span></p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Notice -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="section-title">
                <h2>নোটিশ বোর্ড</h2>
                <p>সাম্প্রতিক ঘোষণা ও আপডেট (তারিখসহ)</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card-box notice-box">
                        <small class="text-success fw-bold">২৩ মে ২০২৬</small>
                        <h4 class="mt-2">বার্ষিক সাধারণ সভা</h4>
                        <p class="text-secondary mt-3">আগামী মাসে অনুষ্ঠিতব্য সাধারণ সভা সম্পর্কে বিজ্ঞপ্তি প্রকাশ করা
                            হয়েছে।</p>
                        <button class="btn btn-success rounded-pill mt-3 px-4">বিস্তারিত দেখুন</button>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-box notice-box">
                        <small class="text-success fw-bold">২০ মে ২০২৬</small>
                        <h4 class="mt-2">রক্তদান কর্মসূচি</h4>
                        <p class="text-secondary mt-3">আগামী শুক্রবার রক্তদান কর্মসূচিতে অংশগ্রহণ করুন।</p>
                        <button class="btn btn-success rounded-pill mt-3 px-4">বিস্তারিত দেখুন</button>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-box notice-box">
                        <small class="text-success fw-bold">১৮ মে ২০২৬</small>
                        <h4 class="mt-2">নতুন সদস্য নিবন্ধন</h4>
                        <p class="text-secondary mt-3">নতুন সদস্য নিবন্ধন কার্যক্রম শুরু হয়েছে।</p>
                        <button class="btn btn-success rounded-pill mt-3 px-4">বিস্তারিত দেখুন</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-4">
        <div class="container py-4">
            <div class="section-title">
                <h2>যোগাযোগ করুন</h2>
                <p>যেকোনো তথ্যের জন্য যোগাযোগ করুন</p>
            </div>

            <div class="row g-5">
                <div class="col-lg-5">
                    <div class="contact-info">
                        <h5><i class="fa-solid fa-location-dot text-success me-2"></i> ঠিকানা</h5>
                        <p class="mt-2 text-secondary">কাশিপুর, ফতুল্লা, নারায়ণগঞ্জ</p>
                    </div>

                    <div class="contact-info">
                        <h5><i class="fa-solid fa-phone text-success me-2"></i> মোবাইল</h5>
                        <p class="mt-2 text-secondary">+8801XXXXXXXXX</p>
                    </div>

                    <div class="contact-info">
                        <h5><i class="fa-solid fa-envelope text-success me-2"></i> ইমেইল</h5>
                        <p class="mt-2 text-secondary">info@kashipurclub.com</p>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card-box">
                        <h3 class="fw-bold mb-4">মেসেজ পাঠান</h3>

                        <form>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <input type="text" class="form-control form-control-lg"
                                        placeholder="আপনার নাম">
                                </div>

                                <div class="col-md-6">
                                    <input type="email" class="form-control form-control-lg"
                                        placeholder="ইমেইল ঠিকানা">
                                </div>

                                <div class="col-12">
                                    <textarea rows="5" class="form-control form-control-lg" placeholder="আপনার বার্তা লিখুন"></textarea>
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-success px-5 py-3 rounded-pill fw-bold">
                                        মেসেজ পাঠান
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h4>কাশিপুর সমাজ উন্নয়ন সংসদ</h4>
                    <p>
                        কাশিপুর, ফতুল্লা, নারায়ণগঞ্জ
                    </p>
                    <p>
                        একটি আধুনিক সমাজ উন্নয়নমূলক সংগঠন যা সমাজ ও মানুষের কল্যাণে কাজ করে যাচ্ছে।
                    </p>
                </div>

                <div class="col-lg-2">
                    <h4>লিংক</h4>
                    <p>হোম</p>
                    <p>গ্যালারি</p>
                    <p>নির্বাচন</p>
                    <p>যোগাযোগ</p>
                </div>

                <div class="col-lg-3">
                    <h4>কার্যক্রম</h4>
                    <p>রক্তদান</p>
                    <p>সামাজিক উন্নয়ন</p>
                    <p>শিক্ষা সহায়তা</p>
                    <p>ক্রীড়া ও সংস্কৃতি</p>
                </div>

                <div class="col-lg-3">
                    <h4>সোশ্যাল মিডিয়া</h4>
                    <div class="footer-social mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom text-center">
                <p class="mb-0">
                    © 2026 কাশিপুর সমাজ উন্নয়ন সংসদ | Developed By <span class="text-warning fw-bold">Ekram
                        Shethil</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>

    <script>
        // ===== CLOSE MOBILE MENU ON CLICK =====
        document.addEventListener('DOMContentLoaded', function() {
            const menu = document.querySelector('.navbar-collapse');

            document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
                link.addEventListener('click', function() {

                    // dropdown toggle হলে কিছু করবে না
                    if (this.classList.contains('dropdown-toggle')) return;

                    if (menu.classList.contains('show')) {
                        new bootstrap.Collapse(menu).hide();
                    }
                });
            });
        });
    </script>

    {{-- voter search --}}
    <!-- JS SCRIPT -->
    <script>
        function searchVoter() {

            let id = document.getElementById("voterInput").value;

            // DEMO DATA (পরবর্তীতে database থেকে আনবে)
            let data = {
                "VTR-1025": {
                    name: "মোঃ আব্দুল্লাহ",
                    father: "মোঃ ইউসুফ আলী",
                    address: "কাশিপুর, ফতুল্লা, নারায়ণগঞ্জ",
                    image: "https://randomuser.me/api/portraits/men/35.jpg"
                },

                "VTR-1001": {
                    name: "মোঃ রাকিব হোসেন",
                    father: "মোঃ জাহাঙ্গীর আলম",
                    address: "কাশিপুর, নারায়ণগঞ্জ",
                    image: "https://randomuser.me/api/portraits/men/45.jpg"
                }
            };

            if (data[id]) {

                document.getElementById("voterResult").classList.remove("d-none");

                document.getElementById("voterImg").src = data[id].image;
                document.getElementById("voterName").innerText = data[id].name;
                document.getElementById("voterId").innerText = id;
                document.getElementById("voterFather").innerText = data[id].father;
                document.getElementById("voterAddress").innerText = data[id].address;

            } else {
                alert("কোনো ভোটার পাওয়া যায়নি!");
                document.getElementById("voterResult").classList.add("d-none");
            }
        }
    </script>
</body>

</html>
