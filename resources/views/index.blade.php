<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data User - EduLearn</title>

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
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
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

        .alert {
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .success {
            background: #e8f7ee;
            color: #18794e;
            border: 1px solid #bde5cd;
        }

        .error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #f0c2c2;
        }

        .card {
            background: white;
            border: 1px solid #e3eaf2;
            border-radius: 13px;
            padding: 25px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-header h2 {
            font-size: 20px;
        }

        .add-button {
            background: #2d8bea;
            color: white;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 14px;
        }

        .add-button:hover {
            background: #1877d1;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f5f8fc;
            text-align: left;
            padding: 14px;
            font-size: 13px;
            border-bottom: 1px solid #e3eaf2;
        }

        td {
            padding: 14px;
            font-size: 14px;
            border-bottom: 1px solid #e8edf2;
        }

        .role {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .role-admin {
            background: #e8f4ff;
            color: #1877d1;
        }

        .role-user {
            background: #edf8f1;
            color: #18794e;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .edit-button {
            background: #e8f4ff;
            color: #1877d1;
            text-decoration: none;
            padding: 7px 11px;
            border-radius: 7px;
            font-size: 12px;
        }

        .delete-button {
            background: #fff0f0;
            color: #b42318;
            border: none;
            padding: 7px 11px;
            border-radius: 7px;
            font-size: 12px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        @media (max-width: 700px) {

            .container {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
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
                    Data User
                </h1>

                <p>
                    Kelola pengguna EduLearn.
                </p>

            </div>

            <a
                href="{{ route('admin') }}"
                class="back-button"
            >
                ← Kembali ke Admin
            </a>

        </div>


        <!-- PESAN BERHASIL -->

        @if(session('success'))

            <div class="alert success">
                {{ session('success') }}
            </div>

        @endif


        <!-- PESAN ERROR -->

        @if(session('error'))

            <div class="alert error">
                {{ session('error') }}
            </div>

        @endif


        <!-- DATA -->

        <div class="card">

            <div class="card-header">

                <h2>
                    Daftar Pengguna
                </h2>

                <a
                    href="{{ route('admin.users.create') }}"
                    class="add-button"
                >
                    + Tambah User
                </a>

            </div>


            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>
                                No
                            </th>

                            <th>
                                Nama
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Role
                            </th>

                            <th>
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>

                                    @if($user->role === 'admin')

                                        <span class="role role-admin">
                                            Admin
                                        </span>

                                    @else

                                        <span class="role role-user">
                                            User
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route('admin.users.edit', $user->id) }}"
                                            class="edit-button"
                                        >
                                            Edit
                                        </a>


                                        <form
                                            action="{{ route('admin.users.destroy', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus user ini?');"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-button"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="empty"
                                >
                                    Belum ada data user.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>

</html>