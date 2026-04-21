<?php
session_start();
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Cek kecocokan data login
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password' AND role='$role'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Set session login
        $_SESSION = [
            'login'    => true,
            'username' => $username,
            'role'     => $role,
            'user_id'  => $user['id']
        ];

        // Redirect sesuai role
        $redirects = [
            'admin'    => 'admin_dashboard.php',
            'karyawan' => 'karyawan_dashboard.php',
        ];

        if (isset($redirects[$role])) {
            header("Location: " . $redirects[$role]);
            exit;
        }
    } else {
        $error = "Login gagal! Username, password, atau role salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Cafe Randzy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
  
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4f0fb 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: linear-gradient(90deg, #ff9a9e 0%, #fad0c4 100%);
        }
        
        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .login-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
            color: #333;
            position: relative;
        }
        
        .login-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #ff9a9e 0%, #fad0c4 100%);
            margin: 10px auto;
            border-radius: 2px;
        }
        
        .icon {
            font-size: 3rem;
            text-align: center;
            margin-bottom: 15px;
            color: #ff9a9e;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }
        
        .form-control:focus {
            border-color: #ff9a9e;
            box-shadow: 0 0 0 0.25rem rgba(255, 154, 158, 0.25);
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #555;
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            background: linear-gradient(90deg, #ff9a9e 0%, #fad0c4 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 154, 158, 0.4);
            color: white;
        }
        
        .input-group-text {
            background: white;
            border: 1px solid #e0e0e0;
            color: #777;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: none;
        }
        
        .input-group-text:hover {
            color: #ff9a9e;
        }
        
        .input-group .form-control {
            border-right: none;
        }
        
        .error {
            background: #fff0f0;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #ffcccc;
            color: #ff6b6b;
            font-weight: 500;
        }
        
        .form-select {
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
            margin-bottom: 15px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='%23ff9a9e' stroke='%23ff9a9e' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }
        
        .form-select:focus {
            border-color: #ff9a9e;
            box-shadow: 0 0 0 0.25rem rgba(255, 154, 158, 0.25);
        }
        
        .cafe-decoration {
            position: absolute;
            opacity: 0.1;
            z-index: -1;
        }
        
        .coffee-cup {
            top: 20px;
            right: 20px;
            font-size: 100px;
            color: #ff9a9e;
        }
        
        .coffee-beans {
            bottom: 20px;
            left: 20px;
            font-size: 80px;
            color: #fad0c4;
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Dekorasi cafe -->
        <div class="cafe-decoration coffee-cup floating">
            <i class="bi bi-cup-hot"></i>
        </div>
        <div class="cafe-decoration coffee-beans floating" style="animation-delay: 0.5s;">
            <i class="bi bi-cup-straw"></i>
        </div>
        
        <!-- icon and judul -->
        <div class="icon"><i class="bi bi-cup-hot-fill"></i></div>
        <div class="login-title">CAFE RANDZY</div>

        <!-- tampil error -->
        <?php if (isset($error)) echo "<div class='error'><i class='bi bi-exclamation-triangle-fill'></i> $error</div>"; ?>

        <!-- form login -->
        <form method="post" action="">
            <div class="mb-3">
                <label for="username" class="form-label"><i class="bi bi-person-fill me-2"></i>Username</label>
                <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label"><i class="bi bi-lock-fill me-2"></i>Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan password" required>
                    <span class="input-group-text" id="togglePasswordAdd">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
            </div>

            <div class="mb-4">
                <label for="role" class="form-label"><i class="bi bi-person-badge-fill me-2"></i>Role</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="karyawan">Karyawan</option>
                </select>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i> Login
            </button>
        </form>
    </div>

    <script>
        // Toggle password visibility
        document.querySelector("#togglePasswordAdd").addEventListener("click", function () {
            const password = document.querySelector("#password");
            const type = password.type === "password" ? "text" : "password";
            password.type = type;
            this.innerHTML = type === "password" ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
        });
    </script>
</body>
</html>