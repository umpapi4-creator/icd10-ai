<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ICD-10 AI</title>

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
            min-height: 100vh;
            overflow: hidden;
            color: var(--text-main);
            background:
                radial-gradient(circle at 84% 18%, rgba(34, 211, 238, .18), transparent 25%),
                radial-gradient(circle at 35% 10%, rgba(37, 99, 235, .13), transparent 25%),
                linear-gradient(135deg, #f7fbff 0%, #edf6ff 48%, #f8fbff 100%);
        }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.08fr .92fr;
            position: relative;
            overflow: hidden;
        }

        .page::before {
            content: "";
            position: fixed;
            right: -110px;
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

        .page::after {
            content: "ICD-10";
            position: absolute;
            left: 5%;
            bottom: 4%;
            font-size: 145px;
            font-weight: 900;
            letter-spacing: -9px;
            color: rgba(37, 99, 235, .055);
            pointer-events: none;
            transform: rotate(-8deg);
        }

        .hero {
            position: relative;
            z-index: 2;
            padding: 54px 66px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            border-radius: 20px;
            background: linear-gradient(135deg, #1d4ed8, #06b6d4);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
            border: 1px solid rgba(255, 255, 255, .35);
            box-shadow:
                0 18px 30px rgba(37, 99, 235, .30),
                inset 0 0 0 4px rgba(255, 255, 255, .16);
        }

        .brand-title {
            font-size: 23px;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -.4px;
            color: #0f172a;
        }

        .brand-subtitle {
            margin-top: 4px;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
        }

        .hero-card {
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            min-height: 430px;
            padding: 38px 42px;
            color: #ffffff;
            display: flex;
            align-items: center;
            box-shadow: 0 25px 55px rgba(37, 99, 235, .25);
            border: 1px solid rgba(255, 255, 255, .35);
            background:
                radial-gradient(circle at 92% 40%, rgba(34, 211, 238, .88), transparent 26%),
                radial-gradient(circle at 75% 35%, rgba(59, 130, 246, .40), transparent 24%),
                linear-gradient(110deg, #040b36 0%, #0b2e8f 52%, #08c7dc 100%);
        }

        .hero-card::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: .22;
            background:
                linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, .28) 48%, transparent 51%),
                radial-gradient(circle at 80% 42%, rgba(255, 255, 255, .35) 1px, transparent 2px);
            background-size: 100% 100%, 34px 34px;
        }

        .hero-card::after {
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
            max-width: 660px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 10px;
            background: linear-gradient(135deg, #1d4ed8, #06b6d4);
            border: 1px solid rgba(255, 255, 255, .25);
            color: #ffffff;
            font-weight: 900;
            font-size: 13px;
            margin-bottom: 17px;
            box-shadow: 0 10px 20px rgba(2, 6, 23, .16);
        }

        .hero h1 {
            margin: 0;
            max-width: 680px;
            font-size: 43px;
            line-height: 1.15;
            letter-spacing: -1.3px;
            color: #ffffff;
            font-weight: 900;
            text-shadow: 0 4px 18px rgba(0, 0, 0, .25);
        }

        .hero h1 span {
            color: #a5f3fc;
        }

        .hero-desc {
            max-width: 650px;
            margin-top: 17px;
            font-size: 15px;
            line-height: 1.7;
            color: #e0f2fe;
            font-weight: 500;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        .feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .13);
            border: 1px solid rgba(255, 255, 255, .24);
            color: #ffffff;
            border-radius: 999px;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 900;
            backdrop-filter: blur(10px);
        }

        .hero-plus {
            position: absolute;
            right: 58px;
            bottom: 44px;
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

        .login-side {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 42px 54px 42px 28px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: rgba(255, 255, 255, .90);
            border: 1px solid rgba(226, 232, 240, .95);
            border-radius: 28px;
            padding: 30px;
            box-shadow: 0 22px 52px rgba(15, 23, 42, .12);
            backdrop-filter: blur(18px);
        }

        .login-icon {
            width: 58px;
            height: 58px;
            border-radius: 21px;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            box-shadow: 0 16px 28px rgba(37, 99, 235, .25);
            margin-bottom: 18px;
        }

        .login-card h2 {
            margin: 0;
            font-size: 27px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -.6px;
        }

        .login-card .subtitle {
            margin: 8px 0 22px;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.6;
        }

        .alert {
            border-radius: 15px;
            padding: 11px 13px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 800;
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #bbf7d0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #0f172a;
            font-size: 13px;
            font-weight: 900;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 15px;
        }

        .form-input {
            width: 100%;
            height: 50px;
            border: 1px solid #dbeafe;
            border-radius: 16px;
            padding: 0 16px 0 44px;
            background: #f8fbff;
            outline: none;
            color: #0f172a;
            font-size: 14px;
            font-weight: 700;
            transition: .18s ease;
        }

        .form-input:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .09);
        }

        .login-btn {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 17px;
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            color: #ffffff;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            margin-top: 5px;
            box-shadow: 0 16px 28px rgba(37, 99, 235, .24);
            transition: .18s ease;
        }

        .login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 34px rgba(37, 99, 235, .30);
        }

        .demo-box {
            margin-top: 18px;
            background: #f8fbff;
            border: 1px dashed #bfdbfe;
            border-radius: 17px;
            padding: 13px 14px;
        }

        .demo-box strong {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            color: #0f172a;
            margin-bottom: 6px;
            font-weight: 900;
        }

        .demo-box p {
            margin: 0;
            font-size: 12px;
            color: #475569;
            line-height: 1.7;
            font-weight: 700;
        }

        @media (max-width: 1000px) {
            body {
                overflow: auto;
            }

            .page {
                grid-template-columns: 1fr;
                min-height: 100vh;
            }

            .hero {
                padding: 28px 20px 10px;
            }

            .hero-card {
                min-height: auto;
                padding: 28px 24px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero-desc {
                font-size: 14px;
            }

            .hero-plus {
                display: none;
            }

            .login-side {
                padding: 18px 20px 34px;
            }

            .login-card {
                max-width: 100%;
                padding: 26px;
                border-radius: 24px;
            }

            .page::after {
                font-size: 82px;
                left: 7%;
                bottom: 2%;
            }
        }

        @media (max-width: 560px) {
            .brand-logo {
                width: 52px;
                height: 52px;
                font-size: 25px;
            }

            .brand-title {
                font-size: 21px;
            }

            .hero-card {
                border-radius: 24px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .features {
                gap: 8px;
            }

            .feature-pill {
                font-size: 11px;
                padding: 8px 11px;
            }
        }
    </style>
</head>

<body>

    <main class="page">

        <section class="hero">
            <div class="brand">
                <div class="brand-logo">
                    <i class="bi bi-plus-square-fill"></i>
                </div>
                <div>
                    <div class="brand-title">ICD-10 AI</div>
                    <div class="brand-subtitle">Sistem Coding Medis</div>
                </div>
            </div>

            <div class="hero-card">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="bi bi-cpu"></i>
                        AI-POWERED MEDICAL CODING
                    </div>

                    <h1>
                        Sistem Coding <span>ICD-10</span> Berbasis Artificial Intelligence
                    </h1>

                    <p class="hero-desc">
                        Sistem ini membantu proses pencarian dan rekomendasi kode diagnosis ICD-10
                        melalui database kode diagnosis dan dukungan artificial intelligence.
                    </p>

                    <div class="features">
                        <div class="feature-pill">
                            <i class="bi bi-robot"></i>
                            Chatbot AI
                        </div>

                        <div class="feature-pill">
                            <i class="bi bi-database-check"></i>
                            Database ICD-10
                        </div>

                        <div class="feature-pill">
                            <i class="bi bi-shield-check"></i>
                            Verifikasi Kode
                        </div>
                    </div>
                </div>

                <div class="hero-plus"></div>
            </div>
        </section>

        <section class="login-side">
            <div class="login-card">
                <div class="login-icon">
                    <i class="bi bi-person-lock"></i>
                </div>

                <h2>Masuk Sistem</h2>
                <p class="subtitle">
                    Silakan login untuk mengakses dashboard dan fitur rekomendasi kode ICD-10.
                </p>

                @if(session('error'))
                <div class="alert alert-error">
                    <i class="bi bi-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
                @endif

                @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i>
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <div class="input-wrap">
                            <i class="bi bi-person-fill"></i>
                            <input type="text" name="username" class="form-input" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-wrap">
                            <i class="bi bi-lock-fill"></i>
                            <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login ke Dashboard
                    </button>
                </form>

                <div class="demo-box">
                    <strong>
                        <i class="bi bi-key-fill"></i>
                        Akun Demo
                    </strong>
                    <p>
                        Username: admin<br>
                        Password: admin123
                    </p>
                </div>
            </div>
        </section>

    </main>

</body>

</html>