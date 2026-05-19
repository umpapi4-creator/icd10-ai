<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICD-10 Library</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700;800;900&display=swap');

        :root {
            --navy: #020b2d;
            --navy-2: #03164d;
            --blue: #2563eb;
            --blue-2: #1d4ed8;
            --cyan: #22d3ee;
            --primary: #2563eb;
            --border: #e2e8f0;
            --text-main: #071126;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            color: var(--text-main);
            overflow: hidden;
            background:
                radial-gradient(circle at 84% 18%, rgba(34, 211, 238, .18), transparent 25%),
                radial-gradient(circle at 35% 10%, rgba(37, 99, 235, .13), transparent 25%),
                linear-gradient(135deg, #f7fbff 0%, #edf6ff 48%, #f8fbff 100%);
        }

        .font-serif-lux {
            font-family: 'Playfair Display', serif;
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
            position: relative;
            background:
                radial-gradient(circle at 84% 18%, rgba(34, 211, 238, .18), transparent 25%),
                radial-gradient(circle at 35% 10%, rgba(37, 99, 235, .13), transparent 25%),
                linear-gradient(135deg, #f7fbff 0%, #edf6ff 48%, #f8fbff 100%);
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

        .content-wrap {
            position: relative;
            z-index: 1;
            max-width: 1220px;
            margin: 0 auto;
            padding: 18px 32px 40px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(226, 232, 240, 0.92);
        }

        .hero-card {
            border-radius: 26px;
            padding: 24px 30px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: "";
            position: absolute;
            right: -60px;
            top: -90px;
            width: 230px;
            height: 230px;
            background: rgba(37, 99, 235, .15);
            border-radius: 999px;
            filter: blur(36px);
        }

        .hero-card::after {
            content: "";
            position: absolute;
            left: -80px;
            bottom: -100px;
            width: 230px;
            height: 230px;
            background: rgba(20, 184, 166, .12);
            border-radius: 999px;
            filter: blur(36px);
        }

        .hero-inner {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .header-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 999px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            border: 1px solid #dbeafe;
            margin-bottom: 8px;
        }

        .hero-title {
            margin: 0;
            font-size: 38px;
            line-height: 1.1;
            font-weight: 900;
            letter-spacing: -.8px;
            color: #0f172a;
        }

        .hero-desc {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
            font-weight: 600;
        }

        .search-form {
            max-width: 760px;
            margin: 18px auto 0;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 14px 28px rgba(15, 23, 42, .08);
            border: 1px solid #dbeafe;
            padding: 7px;
            transition: .18s ease;
        }

        .search-box:focus-within {
            box-shadow: 0 0 0 5px rgba(37, 99, 235, .09), 0 14px 28px rgba(15, 23, 42, .08);
            border-color: #93c5fd;
        }

        .search-icon {
            padding-left: 14px;
            color: #94a3b8;
        }

        .search-input {
            flex: 1;
            border: none;
            outline: none;
            padding: 13px 14px;
            font-size: 14px;
            background: transparent;
            color: #0f172a;
        }

        .search-input::placeholder {
            color: #94a3b8;
            font-weight: 600;
        }

        .search-btn {
            border: none;
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            color: white;
            padding: 12px 25px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 12px 24px rgba(37, 99, 235, .25);
            transition: .18s ease;
        }

        .search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 26px rgba(37, 99, 235, .28);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
            margin-top: 14px;
        }

        .info-card {
            border-radius: 22px;
            padding: 18px 20px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, .06);
        }

        .info-flex {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .info-icon {
            width: 46px;
            height: 46px;
            border-radius: 17px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
        }

        .status-icon {
            background: #dcfce7;
            color: #059669;
        }

        .info-title {
            font-size: 16px;
            font-weight: 900;
            margin: 0;
            color: #0f172a;
        }

        .info-text {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            font-weight: 600;
            margin: 6px 0 0;
        }

        .who-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #2563eb;
            font-weight: 900;
            text-decoration: none;
            margin-top: 10px;
            font-size: 13px;
        }

        .result-card {
            margin-top: 16px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(15, 23, 42, .07);
        }

        .result-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .result-title {
            margin: 0;
            font-size: 19px;
            font-weight: 900;
            color: #0f172a;
        }

        .result-sub {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .result-sub span {
            color: #2563eb;
            font-weight: 900;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .result-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .result-table thead tr {
            background: #f8fafc;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
        }

        .result-table th {
            padding: 16px;
            text-align: left;
            font-weight: 900;
        }

        .result-table td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            background: rgba(255, 255, 255, .75);
        }

        .result-table tbody tr:hover td {
            background: #eff6ff;
        }

        .code-pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 900;
        }

        .empty-state {
            margin-top: 16px;
            border-radius: 24px;
            padding: 36px 26px;
            text-align: center;
            box-shadow: 0 14px 30px rgba(15, 23, 42, .06);
        }

        .empty-icon {
            width: 76px;
            height: 76px;
            border-radius: 26px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 30px;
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
            }

            .content-wrap {
                padding: 16px;
            }

            .hero-card {
                padding: 22px 18px;
            }

            .hero-title {
                font-size: 32px;
            }

            .search-box {
                flex-direction: column;
                align-items: stretch;
                border-radius: 20px;
            }

            .search-icon {
                display: none;
            }

            .search-btn {
                width: 100%;
            }

            .info-grid {
                grid-template-columns: 1fr;
                margin-top: 12px;
            }
        }

        @media (max-width: 640px) {
            .side-menu {
                grid-template-columns: 1fr;
            }

            .hero-title {
                font-size: 28px;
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
                    <a href="{{ route('dashboard') }}" class="side-link">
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

                    <a href="{{ route('icd10.library') }}" class="side-link active">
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

                    <a href="{{ route('icd10.library') }}" class="side-link active">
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

            <div class="content-wrap">

                <div class="hero-card glass-card">
                    <div class="hero-inner">
                        <div class="header-badge">
                            <i class="fas fa-database"></i>
                            ICD-10 Code Library
                        </div>

                        <h2 class="font-serif-lux hero-title">
                            ICD-10 CODE LIBRARY
                        </h2>

                        <p class="hero-desc">
                            Cari kode ICD-10 berdasarkan kode diagnosis, nama penyakit, atau istilah klinis.
                        </p>

                        <form method="GET" action="{{ route('icd10.library') }}" class="search-form">
                            <div class="search-box">
                                <div class="search-icon">
                                    <i class="fas fa-search"></i>
                                </div>

                                <input type="text" name="q" value="{{ request('q') }}"
                                    placeholder="Contoh: A00 / diabetes / pneumonia"
                                    class="search-input">

                                <button class="search-btn">
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="info-grid">

                    <div class="glass-card info-card">
                        <div class="info-flex">
                            <div class="info-icon">
                                <i class="fas fa-circle-info"></i>
                            </div>

                            <div>
                                <h3 class="info-title">Jika kode tidak ditemukan</h3>
                                <p class="info-text">
                                    Gunakan pencarian manual melalui ICD WHO sebagai referensi tambahan ketika kode diagnosis tidak tersedia di database sistem.
                                </p>

                                <a href="https://icd.who.int/browse10/2019/en" target="_blank"
                                    class="who-link">
                                    Buka ICD WHO
                                    <i class="fas fa-arrow-up-right-from-square text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card info-card">
                        <div class="info-flex">
                            <div class="info-icon status-icon">
                                <i class="fas fa-check-double"></i>
                            </div>

                            <div>
                                <p class="info-text" style="margin:0;">Status</p>
                                <h3 class="info-title">Database Ready</h3>
                            </div>
                        </div>
                    </div>

                </div>

                @if(request('q'))

                <div class="glass-card result-card">

                    <div class="result-header">
                        <div>
                            <h3 class="result-title">Hasil Pencarian</h3>
                            <p class="result-sub">
                                Menampilkan hasil untuk:
                                <span>"{{ request('q') }}"</span>
                            </p>
                        </div>

                        <div class="hidden md:flex w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 items-center justify-center">
                            <i class="fas fa-list-check"></i>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="result-table">
                            <thead>
                                <tr>
                                    <th style="width: 170px;">Kode ICD-10</th>
                                    <th>Diagnosis</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($data as $row)
                                <tr>
                                    <td>
                                        <span class="code-pill">
                                            {{ $row->code }}
                                        </span>
                                    </td>
                                    <td style="font-weight: 600; color:#334155;">
                                        {{ $row->description }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" style="padding: 40px; text-align:center;">
                                        <div class="flex flex-col items-center">
                                            <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                                <i class="fas fa-magnifying-glass text-xl"></i>
                                            </div>
                                            <h4 class="font-bold text-slate-800">Data tidak ditemukan</h4>
                                            <p class="text-slate-500 text-sm mt-1">
                                                Coba gunakan kata kunci lain atau buka referensi ICD WHO.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                @else

                <div class="glass-card empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-notes-medical"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Mulai cari kode ICD-10</h3>
                    <p class="text-slate-500 mt-2 max-w-xl mx-auto">
                        Masukkan kode atau diagnosis pada kolom pencarian di atas untuk menampilkan data ICD-10 dari database.
                    </p>
                </div>

                @endif

            </div>
        </main>

    </div>

    <script>
        const STORAGE_KEY = "icd_app_state";

        function getState() {
            try {
                return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {
                    chat: [],
                    search: []
                };
            } catch (e) {
                return {
                    chat: [],
                    search: []
                };
            }
        }

        function saveState(state) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        }

        window.addEventListener('load', function() {
            getState();
        });
    </script>

</body>

</html>