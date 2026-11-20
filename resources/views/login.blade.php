<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EduLearn - Login</title>

    <style>

        /* =========================
           RESET
        ========================= */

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


        /* =========================
           CONTAINER
        ========================= */

        .container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }


        /* =========================
           BAGIAN KIRI
        ========================= */

        .left {
            width: 520px;
            min-height: 620px;
            background: #e7f2ff;
            padding: 55px;
            border-radius: 14px 0 0 14px;
            position: relative;
            overflow: hidden;
        }


        /* LOGO */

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


        /* TEKS KIRI */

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


        /* ILUSTRASI BUKU */

        .books {
            position: absolute;
            bottom: 35px;
            left: 55px;
            font-size: 100px;
        }


        /* =========================
           BAGIAN KANAN
        ========================= */

        .right {
            width: 520px;
            min-height: 620px;
            background: white;
            padding: 70px 65px;
            border-radius: 0 14px 14px 0;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }


        /* JUDUL */

        .right h2 {
            font-size: 28px;
            color: #16385d;
            margin-bottom: 10px;
        }

        .welcome {
            color: #7b8998;
            font-size: 14px;
            margin-bottom: 35px;
        }


        /* =========================
           PESAN SUCCESS / ERROR
        ========================= */

        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }


        /* =========================
           INPUT
        ========================= */

        .form-group {
            margin-bottom: 20px;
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
            height: 48px;
            padding: 0 14px;
            border: 1px solid #d7e0e8;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #1976d2;
        }


        /* =========================
           INGAT SAYA
        ========================= */

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #60758c;
        }

        .remember input {
            cursor: pointer;
        }

        .options a {
            color: #1976d2;
            text-decoration: none;
        }

        .options a:hover {
            text-decoration: underline;
        }


        /* =========================
           TOMBOL MASUK
        ========================= */

        .login-btn {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 7px;
            background: #1976d2;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #125fa8;
        }


        /* =========================
           REGISTER
        ========================= */

        .register {
            text-align: center;
            margin-top: 28px;
            color: #718096;
            font-size: 13px;
        }

        .register a {
            color: #1976d2;
            font-weight: bold;
            text-decoration: none;
        }

        .register a:hover {
            text-decoration: underline;
        }


        /* =========================
           RESPONSIVE HP
        ========================= */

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
            }
        }

    </style>
</head>


<body>

    <div class="container">


        <!-- =================================
             BAGIAN KIRI
        ================================== -->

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
                    Belajar Tanpa Batas,
                    <br>
                    Raih Masa Depanmu
                </h1>


                <p>
                    Platform pembelajaran online
                    <br>
                    untuk mengembangkan potensi diri
                    <br>
                    dan meraih masa depan yang lebih baik.
                </p>

            </div>


            <div class="books">
                📚
            </div>

        </section>



        <!-- =================================
             BAGIAN KANAN
        ================================== -->

        <section class="right">


            <h2>
                Masuk ke Akun Anda
            </h2>


            <p class="welcome">
                Selamat datang kembali di EduLearn
            </p>


            <!-- =============================
                 PESAN BERHASIL
            ============================== -->

            @if (session('success'))

                <div class="success-message">
                    {{ session('success') }}
                </div>

            @endif


            <!-- =============================
                 PESAN ERROR
            ============================== -->

            @if ($errors->any())

                <div class="error-message">

                    {{ $errors->first() }}

                </div>

            @endif



            <!-- =============================
                 FORM LOGIN
            ============================== -->

            <form
                action="{{ route('login.process') }}"
                method="POST"
            >

                @csrf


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



                <!-- OPTIONS -->

                <div class="options">


                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                        >

                        Ingat saya

                    </label>


                    <a href="#">
                        Lupa password?
                    </a>


                </div>



                <!-- LOGIN -->

                <button
                    class="login-btn"
                    type="submit"
                >
                    Masuk
                </button>


            </form>



            <!-- =============================
                 REGISTER
            ============================== -->

            <div class="register">

                Belum punya akun?

                <a href="{{ route('register') }}">
                    Daftar sekarang
                </a>

            </div>


        </section>

    </div>

</body>
</html>