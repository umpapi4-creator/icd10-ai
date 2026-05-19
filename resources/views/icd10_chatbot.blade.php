<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Coding ICD-10 Berbasis AI</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        :root {
            --blue: #2563eb;
            --cyan: #22d3ee;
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
            box-shadow: 0 18px 30px rgba(37, 99, 235, .32), inset 0 0 0 4px rgba(255, 255, 255, .16);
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

        .sidebar-content::-webkit-scrollbar,
        .chat-history-list::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-content::-webkit-scrollbar-thumb,
        .chat-history-list::-webkit-scrollbar-thumb {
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

        .new-chat-btn {
            width: calc(100% - 20px);
            margin: 0 10px 10px;
            border: 1px solid rgba(255, 255, 255, .20);
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            color: #ffffff;
            border-radius: 15px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 14px 26px rgba(37, 99, 235, .22);
            transition: .18s ease;
        }

        .new-chat-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 32px rgba(37, 99, 235, .28);
        }

        .chat-history-list {
            margin: 0 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 250px;
            overflow-y: auto;
            padding-right: 3px;
        }

        .history-item {
            border: 1px solid rgba(147, 197, 253, .18);
            background: rgba(255, 255, 255, .055);
            color: #dbeafe;
            border-radius: 14px;
            padding: 11px 12px;
            display: grid;
            grid-template-columns: 1fr 26px;
            gap: 8px;
            align-items: center;
            cursor: pointer;
            transition: .18s ease;
        }

        .history-item:hover {
            background: rgba(255, 255, 255, .10);
            border-color: rgba(147, 197, 253, .32);
        }

        .history-item.active {
            background: rgba(37, 99, 235, .38);
            border-color: rgba(255, 255, 255, .25);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .08);
        }

        .history-title {
            font-size: 13px;
            font-weight: 800;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .history-time {
            margin-top: 3px;
            font-size: 10.5px;
            color: #a8b7da;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .history-delete-btn {
            width: 26px;
            height: 26px;
            border: none;
            border-radius: 9px;
            background: rgba(255, 255, 255, .08);
            color: #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .18s ease;
        }

        .history-delete-btn:hover {
            color: #ffffff;
            background: rgba(239, 68, 68, .72);
        }

        .empty-history {
            margin: 0 10px;
            padding: 12px;
            border-radius: 13px;
            background: rgba(255, 255, 255, .045);
            border: 1px dashed rgba(147, 197, 253, .22);
            color: #a8b7da;
            font-size: 12px;
            line-height: 1.5;
            font-weight: 600;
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

        .main-content {
            flex: 1;
            height: 100vh;
            overflow: hidden;
            position: relative;
            background:
                radial-gradient(circle at 84% 18%, rgba(34, 211, 238, .18), transparent 25%),
                radial-gradient(circle at 35% 10%, rgba(37, 99, 235, .13), transparent 25%),
                linear-gradient(135deg, #f7fbff 0%, #edf6ff 48%, #f8fbff 100%);
        }

        .main-content::before {
            content: "";
            position: absolute;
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

        .content {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100vh;
            padding: 18px 32px 28px;
            overflow: hidden;
        }

        .chat-shell {
            width: 100%;
            max-width: 1360px;
            height: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(226, 232, 240, 0.92);
        }

        .chatbot-panel {
            width: 100%;
            height: 100%;
            overflow: hidden;
            border-radius: 26px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
            display: flex;
            flex-direction: column;
        }

        .chatbot-header {
            flex-shrink: 0;
            background:
                radial-gradient(circle at 88% 35%, rgba(34, 211, 238, .72), transparent 30%),
                linear-gradient(110deg, #040b36 0%, #0b2e8f 58%, #08c7dc 100%);
            color: #fff;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .22);
        }

        .bot-identity {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .bot-avatar {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .28);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: inset 0 0 22px rgba(255, 255, 255, .12);
        }

        .bot-identity h5 {
            margin: 0;
            font-weight: 900;
            font-size: 18px;
        }

        .bot-identity small {
            color: #dbeafe;
            font-weight: 600;
            font-size: 12px;
        }

        .history-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .history-btn {
            border: 1px solid rgba(255, 255, 255, .25);
            background: rgba(255, 255, 255, .14);
            color: #fff;
            border-radius: 999px;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .18s ease;
        }

        .history-btn:hover {
            background: rgba(255, 255, 255, .22);
            transform: translateY(-1px);
        }

        .chat-area {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 24px 6%;
            display: flex;
            flex-direction: column;
            gap: 14px;
            background:
                radial-gradient(circle at 20% 20%, rgba(37, 99, 235, .08), transparent 25%),
                radial-gradient(circle at 80% 30%, rgba(20, 184, 166, .08), transparent 25%),
                rgba(248, 251, 255, .88);
            scroll-behavior: smooth;
            position: relative;
        }

        .chat-area::before {
            content: "ICD-10 AI";
            position: absolute;
            left: 50%;
            top: 48%;
            transform: translate(-50%, -50%);
            font-size: 78px;
            font-weight: 900;
            color: rgba(15, 23, 42, .035);
            pointer-events: none;
            white-space: nowrap;
        }

        .chat-area::-webkit-scrollbar {
            width: 8px;
        }

        .chat-area::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 999px;
        }

        .message-row {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .message-row.user {
            justify-content: flex-end;
        }

        .message-avatar {
            width: 36px !important;
            height: 36px !important;
            border-radius: 10px !important;
            background: #0f766e !important;
            color: #ffffff !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            letter-spacing: .4px !important;
            box-shadow: none !important;
            flex-shrink: 0 !important;
        }

        .message-bubble {
            max-width: 78%;
            padding: 15px 17px;
            border-radius: 20px;
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: 0 12px 26px rgba(15, 23, 42, .06);
            line-height: 1.65;
            font-size: 14px;
        }

        .message-row.user .message-bubble {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            border: none;
        }

        .message-bubble strong {
            display: block;
            margin-bottom: 4px;
        }

        .tag-ai {
            display: inline-block;
            padding: 7px 12px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 999px;
            font-size: 12px;
            margin: 4px 4px 4px 0;
            font-weight: 800;
        }

        .recommendation-card {
            margin-top: 10px;
            border: 1px solid rgba(16, 185, 129, .35);
            border-radius: 18px;
            padding: 15px;
            background: linear-gradient(90deg, rgba(16, 185, 129, .10), #fff);
        }

        .recommendation-card .code {
            font-weight: 900;
            font-size: 26px;
            color: #059669;
        }

        .confidence {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 700;
            margin-top: 8px;
        }

        .confidence span {
            background: #dcfce7;
            color: #059669;
            padding: 6px 11px;
            border-radius: 999px;
            font-weight: 900;
        }

        .chat-input-area {
            flex-shrink: 0;
            padding: 14px 6% 16px;
            border-top: 1px solid var(--border);
            background: rgba(255, 255, 255, .96);
        }

        .chat-form {
            display: grid;
            grid-template-columns: 1fr 56px;
            gap: 12px;
            align-items: end;
        }

        .chat-form textarea {
            width: 100%;
            min-height: 58px;
            max-height: 165px;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 16px 18px;
            resize: vertical;
            outline: none;
            line-height: 1.5;
            font-size: 14px;
            background: #f8fbff;
        }

        .chat-form textarea:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .09);
            background: #fff;
        }

        .send-btn {
            width: 56px;
            height: 56px;
            border-radius: 20px;
            border: none;
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            color: #fff;
            font-size: 21px;
            box-shadow: 0 14px 24px rgba(37, 99, 235, .25);
            cursor: pointer;
            transition: .18s ease;
        }

        .send-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 30px rgba(37, 99, 235, .30);
        }

        .quick-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 11px;
        }

        .quick-actions button {
            border: 1px solid var(--border);
            background: #fff;
            color: #334155;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            transition: .18s ease;
        }

        .quick-actions button:hover {
            background: #eff6ff;
            color: #2563eb;
            border-color: #bfdbfe;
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

            .chat-history-list {
                max-height: 150px;
            }

            .main-content {
                height: calc(100vh - 360px);
            }

            .content {
                padding: 16px;
                height: 100%;
            }

            .chatbot-panel {
                border-radius: 22px;
            }

            .chatbot-header {
                padding: 14px 15px;
                align-items: flex-start;
            }

            .bot-avatar {
                width: 44px;
                height: 44px;
                font-size: 21px;
                border-radius: 15px;
            }

            .bot-identity h5 {
                font-size: 15px;
            }

            .bot-identity small {
                font-size: 11px;
            }

            .history-btn {
                padding: 8px 10px;
                font-size: 11px;
            }

            .chat-area {
                padding: 18px 14px;
            }

            .chat-area::before {
                font-size: 48px;
            }

            .message-bubble {
                max-width: 88%;
                font-size: 13px;
            }

            .chat-input-area {
                padding: 12px 12px 14px;
            }

            .chat-form {
                grid-template-columns: 1fr 54px;
                gap: 10px;
            }

            .chat-form textarea {
                min-height: 56px;
                border-radius: 18px;
                padding: 14px 15px;
            }

            .send-btn {
                width: 54px;
                height: 54px;
                border-radius: 18px;
            }
        }

        @media (max-width: 640px) {
            .side-menu {
                grid-template-columns: 1fr;
            }

            .main-content {
                height: calc(100vh - 450px);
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

                    <a href="{{ route('icd10.chatbot') }}" class="side-link active">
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
                    <a href="{{ route('icd10.chatbot') }}" class="side-link active">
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

                <div class="side-divider"></div>

                <div class="side-section-title">Riwayat Chat</div>

                <button type="button" class="new-chat-btn" id="newChatBtn">
                    <i class="bi bi-plus-circle"></i>
                    Chat Baru
                </button>

                <div class="chat-history-list" id="chatHistoryList"></div>

                <div class="note-card">
                    <div class="note-title">
                        <i class="bi bi-clipboard2-pulse"></i>
                        <span>Catatan:</span>
                    </div>
                    <p>
                        Riwayat chat tersimpan lokal di browser/laptop ini menggunakan localStorage.
                    </p>
                </div>
            </div>
        </aside>

        <main class="main-content">
            <section class="content">
                <div class="chat-shell">
                    <div class="chatbot-panel glass-card">

                        <div class="chatbot-header">
                            <div class="bot-identity">
                                <div class="bot-avatar">
                                    <i class="bi bi-robot"></i>
                                </div>
                                <div>
                                    <h5>ICD-10 AI Assistant</h5>
                                    <small>Asisten percakapan untuk coding diagnosis pasien</small>
                                </div>
                            </div>

                            <div class="history-actions">
                                <button type="button" class="history-btn" id="clearStorageBtn">
                                    <i class="bi bi-trash3"></i> Hapus Riwayat
                                </button>

                                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="history-btn">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="chat-area" id="chatMessages"></div>

                        <div class="chat-input-area">
                            <form method="POST" action="{{ url('/icd10/chat') }}" class="chat-form" id="chatForm">
                                @csrf
                                <textarea name="q" id="chatInput" placeholder="Ketik diagnosis, gejala, atau kode ICD-10 di sini, misalnya: dengue / A90 / hipertensi / diabetes melitus tipe 2...">{{ old('q') }}</textarea>
                                <button type="submit" class="send-btn" title="Kirim">
                                    <i class="bi bi-send-fill"></i>
                                </button>
                            </form>

                            <div class="quick-actions">
                                <button type="button" id="quickExampleDbd">
                                    <i class="bi bi-cpu"></i> Contoh DBD
                                </button>

                                <button type="button" id="quickExampleDm">
                                    <i class="bi bi-activity"></i> Contoh Diabetes
                                </button>

                                <button type="button" id="resetChat">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Tampilan
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>

    </div>

    <script>
        const chatForm = document.getElementById('chatForm');
        const chatInput = document.getElementById('chatInput');
        const chatMessages = document.getElementById('chatMessages');
        const resetChat = document.getElementById('resetChat');
        const clearStorageBtn = document.getElementById('clearStorageBtn');
        const quickExampleDbd = document.getElementById('quickExampleDbd');
        const quickExampleDm = document.getElementById('quickExampleDm');
        const newChatBtn = document.getElementById('newChatBtn');
        const chatHistoryList = document.getElementById('chatHistoryList');

        const STORAGE_KEY = "icd10_ai_chat_sessions_v1";

        const welcomeMessage = {
            sender: "bot",
            html: `
                <strong>Halo, saya siap membantu coding ICD-10.</strong>
                Silakan ketik diagnosis pasien, keluhan utama, hasil pemeriksaan fisik, kode ICD-10, atau ringkasan rekam medis.
                <br><br>
                <span style="color:#64748b;">
                    Sistem akan membantu memberikan rekomendasi kode ICD-10 berdasarkan input yang kamu tulis.
                </span>
            `
        };

        function getDefaultState() {
            const firstSessionId = createId();

            return {
                activeSessionId: firstSessionId,
                sessions: [{
                    id: firstSessionId,
                    title: "Chat Baru",
                    messages: [],
                    createdAt: new Date().toISOString(),
                    updatedAt: new Date().toISOString()
                }]
            };
        }

        function createId() {
            return "chat_" + Date.now() + "_" + Math.random().toString(16).slice(2);
        }

        function getState() {
            try {
                const state = JSON.parse(localStorage.getItem(STORAGE_KEY));

                if (!state || !Array.isArray(state.sessions) || state.sessions.length === 0) {
                    const defaultState = getDefaultState();
                    saveState(defaultState);
                    return defaultState;
                }

                if (!state.activeSessionId) {
                    state.activeSessionId = state.sessions[0].id;
                    saveState(state);
                }

                return state;
            } catch (e) {
                const defaultState = getDefaultState();
                saveState(defaultState);
                return defaultState;
            }
        }

        function saveState(state) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        }

        function getActiveSession() {
            const state = getState();
            let session = state.sessions.find(item => item.id === state.activeSessionId);

            if (!session) {
                session = state.sessions[0];
                state.activeSessionId = session.id;
                saveState(state);
            }

            return session;
        }

        function setActiveSession(sessionId) {
            const state = getState();
            const exists = state.sessions.some(item => item.id === sessionId);

            if (!exists) return;

            state.activeSessionId = sessionId;
            saveState(state);
            renderChatHistoryList();
            loadActiveChat();
            chatInput.focus();
        }

        function createNewChat() {
            const state = getState();
            const newSession = {
                id: createId(),
                title: "Chat Baru",
                messages: [],
                createdAt: new Date().toISOString(),
                updatedAt: new Date().toISOString()
            };

            state.sessions.unshift(newSession);
            state.activeSessionId = newSession.id;
            saveState(state);

            renderChatHistoryList();
            loadActiveChat();
            chatInput.focus();
        }

        function deleteChatSession(sessionId) {
            const state = getState();

            state.sessions = state.sessions.filter(item => item.id !== sessionId);

            if (state.sessions.length === 0) {
                const defaultState = getDefaultState();
                saveState(defaultState);
            } else {
                if (state.activeSessionId === sessionId) {
                    state.activeSessionId = state.sessions[0].id;
                }

                saveState(state);
            }

            renderChatHistoryList();
            loadActiveChat();
            chatInput.focus();
        }

        function clearAllChatHistory() {
            localStorage.removeItem(STORAGE_KEY);
            const defaultState = getDefaultState();
            saveState(defaultState);
        }

        function getSessionTitle(session) {
            if (session.title && session.title !== "Chat Baru") {
                return session.title;
            }

            const firstUserMessage = (session.messages || []).find(item => item.sender === "user");

            if (firstUserMessage && firstUserMessage.text) {
                return firstUserMessage.text.length > 32 ?
                    firstUserMessage.text.substring(0, 32) + "..." :
                    firstUserMessage.text;
            }

            return "Chat Baru";
        }

        function formatDateTime(dateString) {
            const date = new Date(dateString);

            if (isNaN(date.getTime())) {
                return "Baru saja";
            }

            return date.toLocaleString("id-ID", {
                day: "2-digit",
                month: "short",
                hour: "2-digit",
                minute: "2-digit"
            });
        }

        function renderChatHistoryList() {
            const state = getState();
            const sessions = state.sessions || [];

            chatHistoryList.innerHTML = "";

            if (sessions.length === 0) {
                chatHistoryList.innerHTML = `
                    <div class="empty-history">
                        Belum ada riwayat chat.
                    </div>
                `;
                return;
            }

            sessions.forEach(session => {
                const item = document.createElement("div");
                item.className = "history-item" + (session.id === state.activeSessionId ? " active" : "");

                item.innerHTML = `
                    <div class="history-main">
                        <div class="history-title">${escapeHtml(getSessionTitle(session))}</div>
                        <div class="history-time">${formatDateTime(session.updatedAt || session.createdAt)}</div>
                    </div>
                    <button type="button" class="history-delete-btn" title="Hapus chat">
                        <i class="bi bi-x-lg"></i>
                    </button>
                `;

                item.addEventListener("click", function() {
                    setActiveSession(session.id);
                });

                const deleteBtn = item.querySelector(".history-delete-btn");
                deleteBtn.addEventListener("click", function(e) {
                    e.stopPropagation();

                    if (confirm("Hapus chat ini?")) {
                        deleteChatSession(session.id);
                    }
                });

                chatHistoryList.appendChild(item);
            });
        }

        function saveChatMessage(messageObj) {
            const state = getState();
            const activeSession = state.sessions.find(item => item.id === state.activeSessionId);

            if (!activeSession) return;

            activeSession.messages.push({
                ...messageObj,
                time: new Date().toISOString()
            });

            if (messageObj.sender === "user" && activeSession.title === "Chat Baru") {
                activeSession.title = messageObj.text.length > 32 ?
                    messageObj.text.substring(0, 32) + "..." :
                    messageObj.text;
            }

            activeSession.updatedAt = new Date().toISOString();

            state.sessions = [
                activeSession,
                ...state.sessions.filter(item => item.id !== activeSession.id)
            ];

            state.activeSessionId = activeSession.id;

            saveState(state);
            renderChatHistoryList();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.innerText = text;
            return div.innerHTML;
        }

        function scrollToBottom() {
            setTimeout(() => {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 80);
        }

        function renderUserMessage(text, save = true) {
            const row = document.createElement('div');
            row.className = 'message-row user';
            row.innerHTML = `<div class="message-bubble">${escapeHtml(text)}</div>`;
            chatMessages.appendChild(row);

            if (save) {
                saveChatMessage({
                    sender: "user",
                    text: text
                });
            }

            scrollToBottom();
        }

        function renderBotMessage(html, save = true) {
            const row = document.createElement('div');
            row.className = 'message-row';
            row.innerHTML = `
        <div class="message-avatar">ICD</div>
        <div class="message-bubble">${html}</div>
    `;
            chatMessages.appendChild(row);

            if (save) {
                saveChatMessage({
                    sender: "bot",
                    html: html
                });
            }

            scrollToBottom();
        }

        function renderWelcomeOnly() {
            chatMessages.innerHTML = "";
            renderBotMessage(welcomeMessage.html, false);
        }

        function loadActiveChat() {
            const session = getActiveSession();
            const chat = session.messages || [];

            chatMessages.innerHTML = "";

            if (chat.length === 0) {
                renderWelcomeOnly();
                return;
            }

            chat.forEach(item => {
                if (item.sender === "user") {
                    renderUserMessage(item.text || "", false);
                }

                if (item.sender === "bot") {
                    renderBotMessage(item.html || "", false);
                }
            });

            scrollToBottom();
        }

        function addTyping() {
            const row = document.createElement('div');
            row.className = 'message-row';
            row.id = 'typingBubble';
            row.innerHTML = `
        <div class="message-avatar">ICD</div>
        <div class="message-bubble">
            <strong>Sistem sedang memproses...</strong>
            <span style="color:#64748b;">Mohon tunggu sebentar.</span>
        </div>
    `;
            chatMessages.appendChild(row);
            scrollToBottom();
        }

        function removeTyping() {
            const typing = document.getElementById('typingBubble');
            if (typing) typing.remove();
        }

        function localIcd10DemoReply(message) {
            const lower = message.toLowerCase();
            let code = 'R69';
            let title = 'Penyakit tidak diketahui dan tidak spesifik';
            let desc = 'Illness, unspecified';
            let confidence = '60%';
            let keywords = [];
            let note = 'Data klinis masih umum. Tambahkan diagnosis dokter, hasil pemeriksaan fisik, hasil lab/radiologi, dan diagnosis kerja agar kode lebih tepat.';

            if (lower === 'a90' || lower.includes('dengue')) {
                code = 'A90';
                title = 'Demam dengue';
                desc = 'Dengue fever';
                confidence = '82%';
                keywords = ['dengue', 'A90'];
                note = 'Jika diagnosis tertulis DBD atau dengue haemorrhagic fever, kode yang lebih sesuai adalah A91.';
            } else if (lower === 'a91' || lower.includes('dbd') || lower.includes('demam berdarah')) {
                code = 'A91';
                title = 'Demam berdarah dengue';
                desc = 'Dengue haemorrhagic fever';
                confidence = '86%';
                keywords = ['DBD', 'A91'];
                note = 'Sistem tidak menambahkan gejala lain karena gejala tidak ditulis pada input.';
            } else if (lower === 'j18.9' || lower.includes('batuk') || lower.includes('sesak') || lower.includes('pneumonia')) {
                code = 'J18.9';
                title = 'Pneumonia, tidak spesifik';
                desc = 'Pneumonia, unspecified';
                confidence = '88%';
                keywords = ['pneumonia', 'J18.9'];
                note = 'Pertimbangkan kode lain bila diagnosis akhir bukan pneumonia.';
            } else if (lower === 'i10' || lower.includes('hipertensi') || lower.includes('tekanan darah')) {
                code = 'I10';
                title = 'Hipertensi esensial primer';
                desc = 'Essential primary hypertension';
                confidence = '86%';
                keywords = ['hipertensi', 'I10'];
                note = 'Pastikan tidak ada komplikasi jantung/ginjal atau hipertensi sekunder sebelum memilih kode final.';
            } else if (lower === 'e11.9' || lower.includes('diabetes') || lower.includes('gula darah')) {
                code = 'E11.9';
                title = 'Diabetes melitus tipe 2 tanpa komplikasi';
                desc = 'Type 2 diabetes mellitus without complications';
                confidence = '84%';
                keywords = ['diabetes', 'E11.9'];
                note = 'Jika ada komplikasi, gunakan kode E11 dengan subkategori komplikasi yang sesuai.';
            } else if (lower === 'k29.7' || lower.includes('gastritis') || lower.includes('nyeri ulu hati') || lower.includes('mual')) {
                code = 'K29.7';
                title = 'Gastritis, tidak spesifik';
                desc = 'Gastritis, unspecified';
                confidence = '82%';
                keywords = ['gastritis', 'K29.7'];
                note = 'Konfirmasi apakah akut/kronis dan apakah ada perdarahan untuk menentukan kode lebih spesifik.';
            } else if (lower.includes('kanker')) {
                code = 'C80.9';
                title = 'Neoplasma ganas, tidak spesifik';
                desc = 'Malignant neoplasm, unspecified';
                confidence = '66%';
                keywords = ['kanker', 'neoplasma'];
                note = 'Input masih terlalu umum. Untuk kode kanker, lokasi/topografi tumor harus ditulis.';
            }

            const tagHtml = keywords.length ?
                keywords.map(k => `<span class="tag-ai">${escapeHtml(k)}</span>`).join('') :
                '<span class="tag-ai">diagnosis umum</span>';

            return `
                <strong>Baik, saya analisis input diagnosisnya.</strong>
                Kata kunci yang terbaca:
                <div style="margin-top:8px; margin-bottom:10px;">${tagHtml}</div>

                Rekomendasi kode ICD-10 sementara:
                <div class="recommendation-card">
                    <div class="code">${code}</div>
                    <strong>${title}</strong>
                    <small style="color:#64748b;">${desc}</small><br>
                    <div class="confidence"><span>${confidence}</span> Estimasi keyakinan</div>
                </div>

                <div style="margin-top:12px;">${note}</div>
                <div style="margin-top:8px; color:#64748b;">
                    <small>Catatan: hasil ini perlu diverifikasi oleh petugas koding/dokter penanggung jawab.</small>
                </div>
            `;
        }

        chatForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const message = chatInput.value.trim();
            if (!message) return;

            renderUserMessage(message, true);
            chatInput.value = '';
            chatInput.style.height = 'auto';
            addTyping();

            try {
                const response = await fetch(chatForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({
                        q: message
                    })
                });

                removeTyping();

                if (response.ok) {
                    const data = await response.json();
                    const reply = data.reply_html || "";

                    if (
                        reply.toLowerCase().includes("api error") ||
                        reply.toLowerCase().includes("error code") ||
                        data.error
                    ) {
                        renderBotMessage(localIcd10DemoReply(message), true);
                    } else {
                        renderBotMessage(reply || localIcd10DemoReply(message), true);
                    }
                } else {
                    renderBotMessage(localIcd10DemoReply(message), true);
                }
            } catch (error) {
                removeTyping();
                renderBotMessage(localIcd10DemoReply(message), true);
            }
        });

        chatInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                chatForm.dispatchEvent(new Event('submit'));
            }
        });

        chatInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 170) + 'px';
        });

        newChatBtn.addEventListener('click', function() {
            createNewChat();
        });

        resetChat.addEventListener('click', function() {
            loadActiveChat();
            chatInput.focus();
        });

        clearStorageBtn.addEventListener('click', function() {
            if (confirm('Hapus semua riwayat chat di browser ini?')) {
                clearAllChatHistory();
                renderChatHistoryList();
                loadActiveChat();
                chatInput.focus();
            }
        });

        quickExampleDbd.addEventListener('click', function() {
            chatInput.value = 'DBD';
            chatInput.focus();
        });

        quickExampleDm.addEventListener('click', function() {
            chatInput.value = 'Diabetes melitus tipe 2';
            chatInput.focus();
        });

        window.addEventListener('load', function() {
            renderChatHistoryList();
            loadActiveChat();
        });
    </script>

</body>

</html>