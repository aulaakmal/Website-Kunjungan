<?php
require 'function.php';

if (isset($_POST["register"])) {
    if (registrasi($_POST) > 0) {
        echo "<script>alert('User baru berhasil ditambahkan');</script>";
    } else {
        echo mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Righteous&display=swap" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            background: linear-gradient(
                rgba(74, 52, 40, 0.82),
                rgba(255, 255, 255, 0.41)
            );
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        /* CARD REGISTER */
        .register-card {
            background: rgba(59, 47, 47, 0.93);
            border-radius: 25px;
            padding: 45px 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 45px rgba(74, 52, 40, 0.45);
            text-align: center;
        }

        .register-card h3 {
            color: #fff;
            letter-spacing: 3px;
            margin-bottom: 35px;
            font-family: 'Righteous', cursive;
        }

        .register-card label {
            color: #F5F1E8;
            font-size: 13px;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .register-card .form-control {
            border-radius: 14px;
            border: none;
            padding: 10px 15px;
            margin-top: 5px;
        }

        .btn-register {
            background-color: #8B5E3C;
            border: none;
            border-radius: 14px;
            padding: 8px 22px;
            font-weight: 600;
            color: #fff;
        }

        .btn-register:hover {
            background-color: #A47148;
        }

        .btn-login {
            background-color: #5A3E2B;
            border: none;
            border-radius: 14px;
            padding: 8px 22px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
        }

        .btn-login:hover {
            background-color: #7A5235;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <h3>REGISTER</h3>

        <form action="" method="post">
            <div class="mb-3 text-start">
                <label>USERNAME</label>
                <input type="text" name="username" class="form-control" autocomplete="off" required>
            </div>

            <div class="mb-3 text-start">
                <label>PASSWORD</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-4 text-start">
                <label>KONFIRMASI PASSWORD</label>
                <input type="password" name="password2" class="form-control" required>
            </div>

            <button type="submit" name="register" class="btn btn-register me-2">
                REGISTER
            </button>

            <a href="login.php" class="btn btn-login">
                LOGIN
            </a>
        </form>
    </div>

</body>
</html>