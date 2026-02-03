<?php
session_start();
// Jika bisa login maka ke index.php
if (isset($_SESSION['login'])) {
    header('location:index.php');
    exit;
}

// Memanggil atau membutuhkan file function.php
require 'function.php';

// jika tombol yang bernama login diklik
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    // password menggunakan md5

    // mengambil data dari user dimana username yg diambil
    $result = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");

    $cek = mysqli_num_rows($result);

    // jika $cek lebih dari 0, maka berhasil login dan masuk ke index.php
    if ($cek > 0) {
        $_SESSION['login'] = true;

        // cek remember me
        if (isset($_POST['remember'])) {
            // buat cookie dan acak cookie

            setcookie('id', $row['id'], time() + 60);

            // mengacak $row dengan algoritma 'sha256'
            setcookie('key', hash('sha256', $row['username']), time() + 60);
        }

        header('location:index.php');
        exit;
    }
    // jika $cek adalah 0 maka tampilkan error
    $error = true;  
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(
                rgba(74, 52, 40, 0.82),
                rgba(255, 255, 255, 0.41)
            );
            background-repeat: no-repeat;
            background-attachment: fixed;
                }

        .login {
            background-color: #3B2F2F;
            border-radius: 15px;
            padding: 30px;
            margin: auto;
        }

                  .login h4 {
                     color: #F5F1E8;
                         text-transform: uppercase;
        }

        .login .form-control {
            background-color: #FFFDF8;
            border: none;
            border-radius: 8px;
            margin: auto;
        }

        .btn-outline-primary {
            color: #F5F1E8;
            border-color: #F5F1E8;
        }

        .btn-outline-primary:hover,
        .btn-check:checked + .btn-outline-primary {
            background-color: #5A3E36;
            border-color: #5A3E36;
            color: #FFFFFF;
        }

        .btn-primary {
            background-color: #5A3E36;
            border: none;
        }

        .btn-primary:hover {
            background-color: #3B2F2F;
        }

        .btn-danger {
            background-color: #8B3A3A;
            border: none;
        }

        .btn-danger:hover {
            background-color: #6F2E2E;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row my-5 justify-content-center">
        <div class="col-md-6 text-center login">
            <h4 class="fw-bold">Login</h4>

            <?php if (isset($error)) : ?>
                <script>alert("Username atau Password Salah!");</script>
            <?php endif; ?>

            <form action="" method="post">
                <div class="form-group my-3">
                    <input type="text" class="form-control w-75"
                        placeholder="Masukkan Username"
                        name="username" autocomplete="off" required>
                </div>

                <div class="form-group my-3">
                    <input type="password" class="form-control w-75"
                        placeholder="Masukkan Password"
                        name="password" autocomplete="off" required>
                </div>

                <button class="btn btn-primary text-uppercase fw-bold" type="submit" name="login">
                    Login
                </button>

                <a href="registrasi.php" class="btn btn-danger text-uppercase fw-bold">
                    Sign Up
                </a>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>




     <!-- Bootstrap -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous">
     </script>
</body>

</html>