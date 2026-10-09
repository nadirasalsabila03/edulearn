<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EduLearn - Register</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #eef4fa;
            min-height: 100vh;
            color: #16385d;
        }

        .container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .left {
            width: 520px;
            min-height: 620px;
            background: #e7f2ff;
            padding: 55px;
            border-radius: 14px 0 0 14px;
            position: relative;
            overflow: hidden;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 26px;
            font-weight: bold;
            color: #12365d;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: #1976d2;
            color: white;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 21px;
        }

        .left-content {
            margin-top: 95px;
        }

        .left-content h1 {
            font-size: 38px;
            line-height: 1.25;
            color: #102f52;
            margin-bottom: 22px;
        }

        .left-content p {
            font-size: 16px;
            line-height: 1.7;
            color: #60758c;
        }

        .books {
            position: absolute;
            bottom: 35px;
            left: 55px;
            font-size: 100px;
        }

        .right {
            width: 520px;
            min-height: 620px;
            background: white;
            padding: 55px 65px;
            border-radius: 0 14px 14px 0;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        .right h2 {
            font-size: 28px;
            color: #16385d;
            margin-bottom: 10px;
        }

        .welcome {
            color: #7b8998;
            font-size: 14px;
            margin-bottom: 28px;
        }

        /* PESAN ERROR */

        .error-message {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #334e68;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #d7e0e8;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #1976d2;
        }

        .register-btn {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 7px;
            background: #1976d2;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
        }

        .register-btn:hover {
            background: #125fa8;
        }

        .or {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
            color: #9aa7b5;
            font-size: 13px;
        }

        .or::before,
        .or::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e0e5ea;
        }

        .google-btn {
            width: 100%;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: white;
            border: 1px solid #d7e0e8;
            border-radius: 7px;
            color: #334e68;
            font-size: 14px;
            cursor: pointer;
        }

        .google-btn:hover {
            background: #f7f9fb;
        }

        .google-icon {
            width: 20px;
            height: 20px;
        }

        .login {
            text-align: center;
            margin-top: 22px;
            color: #718096;
            font-size: 13px;
        }

        .login a {
            color: #1976d2;
            font-weight: bold;
            text-decoration: none;
        }

        .login a:hover {
            text-decoration: underline;
        }

        @media (max-width: 900px) {

            .container {
                padding: 20px;
            }

            .left {
                display: none;
            }

            .right {
                width: 100%;
                max-width: 500px;
                border-radius: 14px;
                padding: 45px 35px;
            }
        }

    </style>
</head>


<body>

<div class="container">


    <!-- BAGIAN KIRI -->

    <section class="left">

        <div class="logo">

            <div class="logo-icon">
                🎓
            </div>

            <span>
                EduLearn
            </span>

        </div>


        <div class="left-content">

            <h1>
                Mulai Perjalanan
                <br>
                Belajarmu Sekarang
            </h1>

            <p>
                Daftar dan akses berbagai
                <br>
                kursus menarik di EduLearn.
            </p>

        </div>


        <div class="books">
            📚
        </div>

    </section>



    <!-- BAGIAN KANAN -->

    <section class="right">

        <h2>
            Buat Akun Baru
        </h2>

        <p class="welcome">
            Bergabung dengan EduLearn
        </p>


        <!-- PESAN ERROR -->

        @if ($errors->any())

            <div class="error-message">

                {{ $errors->first() }}

            </div>

        @endif



        <!-- FORM REGISTER -->

        <form
            action="{{ route('register.process') }}"
            method="POST"
        >

            @csrf


            <!-- NAMA -->

            <div class="form-group">

                <label for="name">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >

            </div>

            


            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

            </div>


            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

            </div>


            <!-- KONFIRMASI PASSWORD -->

            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan kembali password"
                    required
                >

            </div>


            <!-- DAFTAR -->

            <button
                class="register-btn"
                type="submit"
            >
                Daftar
            </button>

        </form>



        <!-- PEMISAH -->

        <div class="or">
            atau
        </div>



        <!-- GOOGLE -->

        <button
            class="google-btn"
            type="button"
        >

            <svg
                class="google-icon"
                viewBox="0 0 24 24"
            >

                <path
                    fill="#4285F4"
                    d="M21.35 12.27c0-.71-.06-1.39-.18-2.05H12v3.88h5.24a4.48 4.48 0 0 1-1.94 2.94v2.45h3.14c1.84-1.69 2.91-4.18 2.91-7.22z"
                />

                <path
                    fill="#34A853"
                    d="M12 21.5c2.63 0 4.84-.87 6.45-2.36l-3.14-2.45c-.87.58-1.98.92-3.31.92-2.55 0-4.71-1.72-5.49-4.04H3.27v2.53A9.75 9.75 0 0 0 12 21.5z"
                />

                <path
                    fill="#FBBC05"
                    d="M6.51 13.57A5.86 5.86 0 0 1 6.2 12c0-.54.1-1.07.31-1.57V7.9H3.27A9.76 9.76 0 0 0 2.25 12c0 1.57.38 3.05 1.02 4.1l3.24-2.53z"
                />

                <path
                    fill="#EA4335"
                    d="M12 6.39c1.43 0 2.71.49 3.72 1.45l2.79-2.79C16.84 3.43 14.63 2.5 12 2.5a9.75 9.75 0 0 0-8.73 5.4l3.24 2.53C7.29 8.11 9.45 6.39 12 6.39z"
                />

            </svg>

            Daftar dengan Google

        </button>



        <!-- KEMBALI KE LOGIN -->

        <div class="login">

            Sudah punya akun?

            <a href="{{ route('login') }}">
                Masuk sekarang
            </a>

        </div>


    </section>

</div>

</body>
</html>