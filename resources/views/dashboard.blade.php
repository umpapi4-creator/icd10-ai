<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ICD-10 AI</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        :root {
            --navy: #020b2d;
            --navy-2: #03164d;
            --blue: #2563eb;
            --blue-2: #1d4ed8;
            --cyan: #22d3ee;
            --text-main: #071126;
            --text-muted: #52637f;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            color: var(--text-main);
            overflow: hidden;
            min-height: 100vh;
            background:
                radial-gradient(circle at 84% 18%, rgba(34, 211, 238, .18), transparent 25%),
                radial-gradient(circle at 35% 10%, rgba(37, 99, 235, .13), transparent 25%),
                linear-gradient(135deg, #f7fbff 0%, #edf6ff 48%, #f8fbff 100%);
        }

        .app-wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 310px;
            height: 100vh;
            flex-shrink: 0;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(circle at 24% 12%, rgba(37, 99, 235, .42), transparent 24%),
                radial-gradient(circle at 78% 95%, rgba(14, 165, 233, .28), transparent 34%),
                linear-gradient(180deg, #030b2f 0%, #020923 55%, #020617 100%);
            border-right: 1px solid rgba(147, 197, 253, .22);
            box-shadow: 16px 0 38px rgba(2, 6, 23, .22);
        }

        .sidebar::before {
            content: "";
            position: absolute;
            left: -90px;
            bottom: -80px;
            width: 410px;
            height: 240px;
            opacity: .34;
            background: radial-gradient(circle, rgba(37, 99, 235, .65) 1px, transparent 1.7px);
            background-size: 16px 16px;
            transform: rotate(-12deg);
            pointer-events: none;
        }

        .brand {
            position: relative;
            z-index: 1;
            padding: 26px 24px 18px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-logo {
            width: 54px;
            height: 54px;
            border-radius: 19px;
            background: linear-gradient(135deg, #1d4ed8, #06b6d4);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            border: 1px solid rgba(255, 255, 255, .35);
            box-shadow:
                0 18px 30px rgba(37, 99, 235, .32),
                inset 0 0 0 4px rgba(255, 255, 255, .16);
        }

        .brand-title {
            font-size: 22px;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -.4px;
        }

        .brand-subtitle {
            margin-top: 4px;
            color: #b8c7e8;
            font-size: 13px;
            font-weight: 500;
        }

        .sidebar-content {
            position: relative;
            z-index: 1;
            flex: 1;
            padding: 14px 16px;
            overflow-y: auto;
        }

        .sidebar-content::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-content::-webkit-scrollbar-thumb {
            background: rgba(147, 197, 253, .35);
            border-radius: 999px;
        }

        .side-section-title {
            margin: 12px 12px 10px;
            font-size: 11px;
            font-weight: 900;
            color: #a8b7da;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .side-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            text-decoration: none;
            color: #e5efff;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            transition: .18s ease;
            border: 1px solid transparent;
        }

        .side-link:hover {
            background: rgba(255, 255, 255, .08);
            border-color: rgba(147, 197, 253, .25);
            color: #ffffff;
        }

        .side-link.active {
            background: linear-gradient(135deg, #2563eb, #1d70ff);
            box-shadow: 0 14px 26px rgba(37, 99, 235, .30);
            border-color: rgba(255, 255, 255, .18);
            color: #ffffff;
        }

        .side-icon {
            width: 30px;
            height: 30px;
            border-radius: 11px;
            color: #dbeafe;
            background: rgba(255, 255, 255, .06);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .side-link.active .side-icon {
            background: rgba(255, 255, 255, .16);
            color: #ffffff;
        }

        .side-divider {
            height: 1px;
            background: rgba(226, 232, 240, .18);
            margin: 18px 10px;
        }

        .note-card {
            margin-top: 20px;
            border-radius: 15px;
            padding: 15px 16px;
            background: rgba(15, 23, 42, .42);
            border: 1px solid rgba(147, 197, 253, .25);
            color: #dbeafe;
            box-shadow: inset 0 0 30px rgba(37, 99, 235, .06);
        }

        .note-title {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #93c5fd;
            font-weight: 900;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .note-card p {
            margin: 0;
            font-size: 13px;
            line-height: 1.55;
            color: #cbd5e1;
            font-weight: 500;
        }

        /* MAIN */
        .main-content {
            flex: 1;
            height: 100vh;
            overflow-y: auto;
            padding: 18px 32px 28px;
            position: relative;
        }

        .main-content::before {
            content: "";
            position: fixed;
            right: -100px;
            top: 0;
            width: 540px;
            height: 100%;
            opacity: .16;
            pointer-events: none;
            background:
                linear-gradient(135deg, transparent 15%, rgba(59, 130, 246, .26) 16%, transparent 17%),
                linear-gradient(45deg, transparent 15%, rgba(14, 165, 233, .22) 16%, transparent 17%);
            background-size: 44px 44px;
        }

        .dashboard {
            position: relative;
            z-index: 1;
            max-width: 1360px;
            margin: 0 auto;
        }

        .top-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .admin-pill {
            min-width: 220px;
            height: 52px;
            padding: 7px 12px;
            border-radius: 20px;
            border: 1px solid rgba(226, 232, 240, .86);
            background: rgba(255, 255, 255, .84);
            backdrop-filter: blur(18px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, .07);
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 18px;
            flex-shrink: 0;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.1;
        }

        .admin-role {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-top: 3px;
        }

        .admin-chevron {
            margin-left: auto;
            color: #335078;
            font-size: 13px;
        }

        .logout-btn {
            height: 52px;
            border: none;
            border-radius: 20px;
            padding: 0 22px;
            background: rgba(255, 255, 255, .88);
            color: #dc2626;
            border: 1px solid rgba(226, 232, 240, .9);
            box-shadow: 0 10px 25px rgba(15, 23, 42, .07);
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            transition: .18s ease;
        }

        .logout-btn:hover {
            transform: translateY(-1px);
            background: #fff5f5;
            box-shadow: 0 16px 30px rgba(220, 38, 38, .12);
        }

        .welcome-card {
            background: rgba(255, 255, 255, .88);
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 24px;
            padding: 20px 26px;
            display: flex;
            align-items: center;
            gap: 22px;
            box-shadow: 0 15px 38px rgba(15, 23, 42, .06);
            backdrop-filter: blur(18px);
        }

        .welcome-icon {
            width: 64px;
            height: 64px;
            border-radius: 21px;
            background: linear-gradient(135deg, #2563eb, #0f5be8);
            color: #ffffff;
            box-shadow: 0 15px 30px rgba(37, 99, 235, .24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            flex-shrink: 0;
        }

        .welcome-card h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -.7px;
            color: #0b1228;
        }

        .welcome-card p {
            margin: 7px 0 0;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
        }

        .hero-banner {
            margin-top: 18px;
            min-height: 235px;
            border-radius: 27px;
            overflow: hidden;
            position: relative;
            color: #ffffff;
            padding: 30px 38px;
            display: flex;
            align-items: center;
            box-shadow: 0 22px 45px rgba(37, 99, 235, .22);
            border: 1px solid rgba(255, 255, 255, .35);
            background:
                radial-gradient(circle at 92% 40%, rgba(34, 211, 238, .88), transparent 26%),
                radial-gradient(circle at 75% 35%, rgba(59, 130, 246, .40), transparent 24%),
                linear-gradient(110deg, #040b36 0%, #0b2e8f 52%, #08c7dc 100%);
        }

        .hero-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: .22;
            background:
                linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, .28) 48%, transparent 51%),
                radial-gradient(circle at 80% 42%, rgba(255, 255, 255, .35) 1px, transparent 2px);
            background-size: 100% 100%, 34px 34px;
        }

        .hero-banner::after {
            content: "";
            position: absolute;
            right: -35px;
            top: -95px;
            width: 395px;
            height: 395px;
            opacity: .25;
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='500' height='500' viewBox='0 0 500 500'%3E%3Cg fill='none' stroke='white' stroke-width='12' stroke-linecap='round'%3E%3Cpath d='M105 70c90 60 200 60 290 0M105 430c90-60 200-60 290 0M140 95c70 45 150 45 220 0M140 405c70-45 150-45 220 0'/%3E%3Cpath d='M150 120h200M130 180h240M115 250h270M130 320h240M150 380h200' opacity='.65'/%3E%3Cpath d='M105 70c90 100 90 260 0 360M395 70c-90 100-90 260 0 360' opacity='.85'/%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 740px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            padding: 7px 15px;
            border-radius: 10px;
            background: linear-gradient(135deg, #1d4ed8, #06b6d4);
            border: 1px solid rgba(255, 255, 255, .25);
            color: #ffffff;
            font-weight: 900;
            font-size: 13px;
            margin-bottom: 14px;
            box-shadow: 0 10px 20px rgba(2, 6, 23, .16);
        }

        .hero-banner h2 {
            margin: 0;
            max-width: 700px;
            font-size: 34px;
            line-height: 1.18;
            letter-spacing: -1.2px;
            font-weight: 900;
            text-shadow: 0 4px 18px rgba(0, 0, 0, .25);
        }

        .hero-banner p {
            margin: 14px 0 0;
            max-width: 690px;
            font-size: 15px;
            line-height: 1.6;
            color: #e0f2fe;
            font-weight: 500;
        }

        .hero-plus {
            position: absolute;
            right: 66px;
            bottom: 38px;
            z-index: 2;
            width: 76px;
            height: 76px;
            opacity: .90;
            filter: drop-shadow(0 0 14px rgba(255, 255, 255, .60));
        }

        .hero-plus::before,
        .hero-plus::after {
            content: "";
            position: absolute;
            background: rgba(255, 255, 255, .86);
            border: 3px solid rgba(34, 211, 238, .90);
            box-shadow: 0 0 20px rgba(34, 211, 238, .70);
        }

        .hero-plus::before {
            width: 30px;
            height: 76px;
            left: 23px;
            top: 0;
        }

        .hero-plus::after {
            width: 76px;
            height: 30px;
            left: 0;
            top: 23px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 18px;
        }

        .stat-card,
        .menu-card {
            background: rgba(255, 255, 255, .90);
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 22px;
            padding: 20px 22px;
            box-shadow: 0 15px 34px rgba(15, 23, 42, .06);
            backdrop-filter: blur(18px);
            transition: .2s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover,
        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 22px 45px rgba(37, 99, 235, .13);
            border-color: #bfdbfe;
        }

        .stat-card {
            min-height: 125px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .card-icon {
            width: 64px;
            height: 64px;
            border-radius: 21px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 31px;
            flex-shrink: 0;
            box-shadow: 0 15px 28px rgba(37, 99, 235, .20);
        }

        .icon-ai {
            background: linear-gradient(135deg, #22d3ee, #1d4ed8);
        }

        .icon-icd {
            background: linear-gradient(135deg, #2563eb, #0f4fd1);
        }

        .icon-check {
            background: linear-gradient(135deg, #22c7d7, #0f9aaa);
        }

        .icon-chat {
            background: linear-gradient(135deg, #6366f1, #4338ca);
        }

        .icon-book {
            background: linear-gradient(135deg, #38bdf8, #1d4ed8);
        }

        .icon-info {
            background: linear-gradient(135deg, #6366f1, #3730a3);
        }

        .stat-card h3,
        .menu-card h3 {
            margin: 0;
            color: #0f172a;
            font-size: 20px;
            font-weight: 900;
            letter-spacing: -.5px;
        }

        .stat-card p,
        .menu-card p {
            margin: 7px 0 0;
            color: #475569;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.55;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 16px;
        }

        .menu-card {
            min-height: 135px;
            text-decoration: none;
            color: inherit;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .arrow-circle {
            margin-left: auto;
            width: 31px;
            height: 31px;
            border-radius: 999px;
            border: 2px solid #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: .18s ease;
            font-size: 13px;
        }

        .menu-card:hover .arrow-circle {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
            transform: translateX(2px);
        }

        @media (max-width: 1100px) {
            body {
                overflow: auto;
            }

            .app-wrapper {
                flex-direction: column;
                height: auto;
                min-height: 100vh;
            }

            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .brand {
                padding: 18px;
            }

            .sidebar-content {
                padding: 12px;
            }

            .side-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .side-divider,
            .side-section-title,
            .note-card {
                display: none;
            }

            .main-content {
                height: auto;
                min-height: 100vh;
                padding: 16px;
            }

            .top-actions {
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .welcome-card {
                align-items: flex-start;
            }

            .hero-banner h2 {
                font-size: 29px;
            }

            .stats-grid,
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .hero-plus {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .side-menu {
                grid-template-columns: 1fr;
            }

            .welcome-card {
                padding: 18px;
                gap: 14px;
            }

            .welcome-icon {
                width: 54px;
                height: 54px;
                font-size: 24px;
                border-radius: 17px;
            }

            .welcome-card h1 {
                font-size: 23px;
            }

            .hero-banner {
                padding: 24px 20px;
                min-height: auto;
            }

            .hero-banner h2 {
                font-size: 25px;
            }

            .stat-card,
            .menu-card {
                padding: 18px;
            }

            .card-icon {
                width: 58px;
                height: 58px;
                font-size: 27px;
                border-radius: 18px;
            }
        }
    </style>
</head>

<body>

    <div class="app-wrapper">

        <aside class="sidebar">
            <div class="brand">
                <div class="brand-logo">
                    <i class="bi bi-plus-square-fill"></i>
                </div>
                <div>
                    <div class="brand-title">ICD-10 AI</div>
                    <div class="brand-subtitle">Sistem Coding Medis</div>
                </div>
            </div>

            <div class="sidebar-content">
                <div class="side-section-title">Menu Utama</div>

                <div class="side-menu">
                    <a href="{{ route('dashboard') }}" class="side-link active">
                        <span class="side-icon">
                            <i class="bi bi-house-door"></i>
                        </span>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('icd10.chatbot') }}" class="side-link">
                        <span class="side-icon">
                            <i class="bi bi-chat-dots"></i>
                        </span>
                        <span>Chatbot AI</span>
                    </a>

                    <a href="{{ route('icd10.library') }}" class="side-link">
                        <span class="side-icon">
                            <i class="bi bi-card-list"></i>
                        </span>
                        <span>ICD-10</span>
                    </a>

                    <a href="{{ route('tentang') }}" class="side-link">
                        <span class="side-icon">
                            <i class="bi bi-info-circle"></i>
                        </span>
                        <span>Tentang</span>
                    </a>
                </div>

                <div class="side-divider"></div>

                <div class="side-section-title">GPT</div>

                <div class="side-menu">
                    <a href="{{ route('icd10.chatbot') }}" class="side-link">
                        <span class="side-icon">
                            <i class="bi bi-cpu"></i>
                        </span>
                        <span>ICD-10 Coding GPT</span>
                    </a>

                    <a href="{{ route('icd10.library') }}" class="side-link">
                        <span class="side-icon">
                            <i class="bi bi-book"></i>
                        </span>
                        <span>Jelajahi ICD</span>
                    </a>
                </div>

                <div class="note-card">
                    <div class="note-title">
                        <i class="bi bi-clipboard2-pulse"></i>
                        <span>Catatan:</span>
                    </div>
                    <p>
                        Sistem pencarian kode diagnosis ICD-10 berbasis database dan dukungan AI.
                    </p>
                </div>
            </div>
        </aside>

        <main class="main-content">
            <section class="dashboard">

                <div class="top-actions">
                    <div class="admin-pill">
                        <div class="admin-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                            <div class="admin-name">{{ session('name', 'Administrator') }}</div>
                            <div class="admin-role">Administrator</div>
                        </div>
                        <i class="bi bi-chevron-down admin-chevron"></i>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                </div>

                <div class="welcome-card">
                    <div class="welcome-icon">
                        <i class="bi bi-grid-fill"></i>
                    </div>
                    <div>
                        <h1>Dashboard</h1>
                        <p>
                            Selamat datang, {{ session('name', 'Administrator') }}. Silakan pilih fitur sistem yang ingin digunakan.
                        </p>
                    </div>
                </div>

                <div class="hero-banner">
                    <div class="hero-content">
                        <div class="hero-badge">AI-POWERED</div>
                        <h2>Sistem Coding ICD-10 Berbasis Artificial Intelligence</h2>
                        <p>
                            Dashboard ini digunakan untuk mengakses fitur rekomendasi kode diagnosis,
                            pencarian library ICD-10, dan informasi sistem.
                        </p>
                    </div>

                    <div class="hero-plus"></div>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="card-icon icon-ai">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <div>
                            <h3>AI</h3>
                            <p>Asisten rekomendasi kode diagnosis berdasarkan input pengguna.</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="card-icon icon-icd">
                            <i class="bi bi-journal-medical"></i>
                        </div>
                        <div>
                            <h3>ICD-10</h3>
                            <p>Library kode diagnosis untuk membantu proses pencarian kode.</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="card-icon icon-check">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h3>Verifikasi</h3>
                            <p>Hasil rekomendasi tetap perlu diverifikasi oleh petugas koding.</p>
                        </div>
                    </div>
                </div>

                <div class="menu-grid">
                    <a href="{{ route('icd10.chatbot') }}" class="menu-card">
                        <div class="card-icon icon-chat">
                            <i class="bi bi-chat-dots-fill"></i>
                        </div>
                        <div>
                            <h3>Chatbot AI</h3>
                            <p>Masukkan diagnosis, keluhan, atau ringkasan rekam medis.</p>
                        </div>
                        <div class="arrow-circle">
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>

                    <a href="{{ route('icd10.library') }}" class="menu-card">
                        <div class="card-icon icon-book">
                            <i class="bi bi-book"></i>
                        </div>
                        <div>
                            <h3>Library ICD-10</h3>
                            <p>Cari dan lihat daftar kode diagnosis ICD-10 secara lengkap.</p>
                        </div>
                        <div class="arrow-circle">
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>

                    <a href="{{ route('tentang') }}" class="menu-card">
                        <div class="card-icon icon-info">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <div>
                            <h3>Tentang Sistem</h3>
                            <p>Lihat informasi singkat mengenai tujuan, fungsi, dan teknologi sistem.</p>
                        </div>
                        <div class="arrow-circle">
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>
                </div>

            </section>
        </main>

    </div>

</body>

</html>