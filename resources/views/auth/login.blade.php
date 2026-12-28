
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Finance Management</title>

    <!-- Menggunakan Bootstrap 5 melalui CDN. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f5f9;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
        }

        .login-icon {
            width: 55px;
            height: 55px;
            background: #e8efff;
            color: #2457c5;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: auto;
        }

        .btn-primary {
            background: #2457c5;
            border-color: #2457c5;
        }
    </style>
</head>

<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="card login-card shadow-sm p-4">

        <div class="text-center mb-4">

            <!-- Ikon identitas aplikasi. -->
            <div class="login-icon mb-3">
                ₨
            </div>

            <h4 class="fw-bold">Finance Management</h4>

            <p class="text-secondary small">
                Silakan login untuk melanjutkan.
            </p>

        </div>

        <!-- Menampilkan notifikasi jika login berhasil atau logout. -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Menampilkan pesan kesalahan validasi. -->
        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form untuk mengirim email dan password ke AuthController. -->
        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >

            </div>

            <div class="mb-4">

                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >

            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                Login
            </button>

        </form>

        <p class="text-center text-secondary small mt-4 mb-0">
            Finance Management System &copy; {{ date('Y') }}
        </p>

    </div>

</div>

</body>
</html>
