<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Desa Mekarbuana</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assetss/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assetss/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assetss/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assetss/css/pages/auth.css') }}">
</head>

<body>
    <div id="auth">
        <div class="container d-flex justify-content-center align-items-center min-vh-100">
            <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img src="{{ asset('assetss/images/LAMBANG_KABUPATEN_KARAWANG.svg') }}" alt="Logo" style="height: 80px;">
                        <h3 class="mt-3">Login</h3>
                        <p class="text-muted">Login menggunakan akun yang sudah disediakan</p>
                    </div>

                    <form action="dashboard">
                        <div class="form-group position-relative has-icon-left mb-3">
                            <input type="text" class="form-control form-control-xl" placeholder="Username">
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        <div class="form-group position-relative has-icon-left mb-3">
                            <input type="password" class="form-control form-control-xl" placeholder="Password">
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>
                        <div class="form-check form-check-lg d-flex align-items-center mb-3">
                            <input class="form-check-input me-2" type="checkbox" id="flexCheckDefault">
                            <label class="form-check-label text-gray-600" for="flexCheckDefault">
                                Keep me logged in
                            </label>
                        </div>
                        <button class="btn btn-primary btn-block btn-lg w-100 shadow-sm">Log in</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-gray-600 mb-1">Don't have an account? <a href="auth-register.html" class="font-bold">Sign up</a></p>
                        <p><a class="font-bold" href="auth-forgot-password.html">Forgot password?</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>