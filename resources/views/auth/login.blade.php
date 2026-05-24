<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | কাশিপুর সমাজ উন্নয়ন সংসদ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Hind Siliguri', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f766e, #15803d);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        /* CARD */
        .auth-card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #0f766e, #15803d);
            color: #fff;
            text-align: center;
            padding: 28px 20px;
        }

        .header .badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            margin-bottom: 10px;
            display: inline-block;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        .header p {
            margin-top: 5px;
            font-size: 14px;
            opacity: 0.9;
        }

        /* FORM */
        .form-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #334155;
        }

        .form-control {
            border-radius: 10px;
            padding: 11px 12px;
        }

        .form-control:focus {
            border-color: #15803d;
            box-shadow: none;
        }

        /* OPTIONS */
        .form-options {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .form-options a {
            color: #15803d;
            text-decoration: none;
            font-weight: 500;
        }

        .form-options a:hover {
            text-decoration: underline;
        }

        /* BUTTON */
        .btn-login {
            background: linear-gradient(135deg, #0f766e, #15803d);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }

        .btn-login:hover {
            opacity: 0.9;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            padding: 14px;
            border-top: 1px solid #f1f5f9;
        }

        .register-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .register-link a {
            color: #15803d;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media(max-width:768px) {
            .form-body {
                padding: 22px;
            }

            .header h2 {
                font-size: 22px;
            }
        }
    </style>

</head>

<body>

    <div class="auth-card">

        <!-- HEADER -->
        <div class="header">
            <div class="badge">
                <i class="fa-solid fa-users"></i> কাশিপুর সমাজ উন্নয়ন সংসদ
            </div>

            <h2>লগইন করুন</h2>
            <p>সদস্য / ভোটার / অ্যাডমিন প্যানেলে প্রবেশ করুন</p>
        </div>

        <!-- FORM -->
        <div class="form-body">

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">ইমেইল অথবা মোবাইল নাম্বার</label>
                    <input type="text" name="login" class="form-control"
                        placeholder="example@gmail.com / 01XXXXXXXXX" required>
                </div>

                <div class="mb-2">
                    <label class="form-label">পাসওয়ার্ড</label>
                    <input type="password" name="password" class="form-control" placeholder="********" required>
                </div>

                <div class="form-options">
                    <label>
                        <input type="checkbox"> মনে রাখুন
                    </label>

                    <a href="#">পাসওয়ার্ড ভুলে গেছেন?</a>
                </div>

                <button type="submit" class="btn btn-login w-100 mt-2">
                    <i class="fa-solid fa-right-to-bracket"></i> লগইন
                </button>

                <div class="register-link">
                    নতুন সদস্য?
                    <a href="/register">রেজিস্ট্রেশন করুন</a>
                </div>

            </form>

        </div>

        <!-- FOOTER -->
        <div class="footer">
            © 2026 কাশিপুর সমাজ উন্নয়ন সংসদ
            <br>
            <small>
                Developed by
                <a href="https://www.facebook.com/ekram.shethil" style="color:#15803d; font-weight:600; text-decoration:none;">
                    Ekram Shethil
                </a>
            </small>
        </div>

    </div>

</body>

</html>
