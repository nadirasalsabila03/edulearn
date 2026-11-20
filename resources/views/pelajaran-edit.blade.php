<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pelajaran - EduLearn</title>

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

        .card {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 13px;
            padding: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d8e1ea;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            border-color: #2d8bea;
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

        .cancel-button {
            background: #eef2f6;
            color: #173b57;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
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

        <div class="header">

            <div>
                <h1>Tambah Pelajaran</h1>

                <p>
                    Tambahkan pelajaran baru ke EduLearn.
                </p>
            </div>

            <a
                href="{{ route('admin.subjects') }}"
                class="back-button"
            >
                ← Kembali
            </a>

        </div>


        @if($errors->any())

            <div class="error">

                <strong>Ada kesalahan:</strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="card">

            <form
                action="{{ route('admin.subjects.store') }}"
                method="POST"
            >

                @csrf

                <div class="form-group">

                    <label for="name">
                        Nama Pelajaran
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Matematika"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="description">
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan deskripsi pelajaran"
                    >{{ old('description') }}</textarea>

                </div>


                <div class="button-area">

                    <button
                        type="submit"
                        class="save-button"
                    >
                        Simpan Pelajaran
                    </button>

                    <a
                        href="{{ route('admin.subjects') }}"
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