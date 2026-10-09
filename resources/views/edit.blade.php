<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit User - EduLearn</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f8fc;
            color: #173b57;
        }

        .container {
            min-height: 100vh;
            padding: 30px;
        }

        .content {
            max-width: 800px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .back-button {
            background: #173b57;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 14px;
        }

        .back-button:hover {
            background: #24577f;
        }

        .card {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 13px;
            padding: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d8e1ea;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2d8bea;
        }

        .hint {
            display: block;
            margin-top: 6px;
            color: #64748b;
            font-size: 12px;
        }

        .error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #f0c2c2;
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .error ul {
            padding-left: 18px;
        }

        .button-area {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .save-button {
            border: none;
            background: #2d8bea;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .save-button:hover {
            background: #1877d1;
        }

        .cancel-button {
            background: #eef2f6;
            color: #173b57;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
        }

        .cancel-button:hover {
            background: #e2e8ef;
        }

        @media (max-width: 600px) {

            .container {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .button-area {
                flex-direction: column;
            }

            .save-button,
            .cancel-button {
                text-align: center;
            }

        }

    </style>

</head>


<body>

<div class="container">

    <div class="content">


        <!-- HEADER -->

        <div class="header">

            <div>

                <h1>
                    Edit User
                </h1>

                <p>
                    Ubah data pengguna EduLearn.
                </p>

            </div>

            <a
                href="{{ route('admin.users') }}"
                class="back-button"
            >
                ← Kembali
            </a>

        </div>


        <!-- ERROR -->

        @if($errors->any())

            <div class="error">

                <strong>
                    Ada kesalahan:
                </strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <!-- FORM -->

        <div class="card">

            <form
                action="{{ route('admin.users.update', $user->id) }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                <!-- NAMA -->

                <div class="form-group">

                    <label for="name">
                        Nama
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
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
                        value="{{ old('email', $user->email) }}"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Kosongkan jika tidak ingin mengubah"
                    >

                    <span class="hint">
                        Biarkan kosong jika password tidak ingin diubah.
                    </span>

                </div>


                <!-- KONFIRMASI PASSWORD -->

                <div class="form-group">

                    <label for="password_confirmation">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                    >

                </div>


                <!-- ROLE -->

                <div class="form-group">

                    <label for="role">
                        Role
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                    >

                        <option
                            value="user"
                            {{ old('role', $user->role) === 'user' ? 'selected' : '' }}
                        >
                            User
                        </option>

                        <option
                            value="admin"
                            {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}
                        >
                            Admin
                        </option>

                    </select>

                </div>


                <!-- BUTTON -->

                <div class="button-area">

                    <button
                        type="submit"
                        class="save-button"
                    >
                        Simpan Perubahan
                    </button>

                    <a
                        href="{{ route('admin.users') }}"
                        class="cancel-button"
                    >
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>

</html>