<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>রেজিস্ট্রেশন | কাশিপুর সমাজ উন্নয়ন সংসদ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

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

        .register-card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
        }

        .header {
            background: linear-gradient(90deg, #0f766e, #15803d);
            color: white;
            text-align: center;
            padding: 26px 20px;
        }

        .header .badge {
            background: rgba(255, 255, 255, 0.15);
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
            font-size: 13px;
            opacity: 0.9;
        }

        .form-body {
            padding: 28px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #334155;
        }

        .form-control {
            border-radius: 10px;
            padding: 11px 12px;
            border: 1px solid #e2e8f0;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #15803d;
            box-shadow: 0 0 0 0.2rem rgba(21,128,61,.15);
        }

        .btn-register {
            background: linear-gradient(90deg, #0f766e, #15803d);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-register:hover {
            opacity: 0.92;
        }

        .login-link {
            text-align: center;
            margin-top: 14px;
            font-size: 14px;
        }

        .login-link a {
            color: #15803d;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            padding: 14px;
            border-top: 1px solid #f1f5f9;
        }

        @media (max-width: 480px) {
            .form-body {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <div class="register-card">

        <!-- HEADER -->
        <div class="header">
            <div class="badge">
                <i class="fa-solid fa-users"></i> কাশিপুর সমাজ উন্নয়ন সংসদ
            </div>

            <h2>কর্তৃপক্ষ নিবন্ধন ফরম</h2>
            <p>কর্তৃপক্ষ সদস্য হতে নিচের তথ্য পূরণ করুন</p>
        </div>

        <!-- FORM -->
        <div class="form-body">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">পূর্ণ নাম</label>
                    <input type="text" name="name" class="form-control" placeholder="আপনার নাম লিখুন" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ইমেইল (ঐচ্ছিক)</label>
                    <input type="email" name="email" class="form-control" placeholder="example@gmail.com">
                </div>

                <div class="mb-3">
                    <label class="form-label">মোবাইল নাম্বার</label>
                    <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">পাসওয়ার্ড</label>
                    <input type="password" name="password" class="form-control" placeholder="********" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">পাসওয়ার্ড নিশ্চিত করুন</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="********" required>
                </div>

                <button type="submit" class="btn btn-register w-100 mt-2">
                    <i class="fa-solid fa-user-plus"></i> নিবন্ধন করুন
                </button>

                <div class="login-link">
                    ইতিমধ্যে অ্যাকাউন্ট আছে?
                    <a href="{{ route('login') }}">লগইন করুন</a>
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
