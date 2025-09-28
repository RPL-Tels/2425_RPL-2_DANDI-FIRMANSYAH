<?php
require 'function.php';

// cek login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM login WHERE email='$email' AND password='$password'");
    $count = mysqli_num_rows($query);

    if ($count > 0) {
        // Menyimpan role ke session
        $data = mysqli_fetch_array($query);
        $_SESSION['log'] = 'True';
        $_SESSION['role'] = $data['role'];  // Menyimpan role pengguna (admin atau user)

        if($data['role'] == 'admin')
        {
            header('location:index.php');
        } else {
            header('Location: user.php');
        }

        exit();
    } else {
        $_SESSION['error'] = 'Email atau password salah!';
    }
}


if (isset($_SESSION['log'])) {
    header('location:index.php');
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script> -->
    <style>
        /* Background */
            body {
                background-color: #f0f0f0; /* Warna abu-abu */
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                margin: 0;
            }

        /* Card container */
        .card {
            background-color: #fff; /* Background putih */
            color: #333;            /* Warna teks */
            border-radius: 8px;     /* Sudut membulat */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); /* Efek bayangan */
            padding: 20px;
            width: 100%;
            max-width: 400px;
        }

        .card-header {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-floating {
            margin-bottom: 15px;
        }

        /* Input fields */
        .form-control {
            border: 1px solid #ddd; /* Warna border */
            border-radius: 5px;
        }

        .form-control:focus {
            border-color: #007bff; /* Biru pada focus */
            box-shadow: none;
        }

        /* Buttons */
        .btn-primary {
            width: 100%;
            background-color: #007bff; /* Warna biru */
            border: none;
        }

        .btn-primary:hover {
            background-color: #0056b3; /* Biru lebih gelap saat hover */
        }

        /* Footer links */
        .footer-links {
            text-align: center;
            margin-top: 15px;
        }

        .footer-links a {
            color: #007bff;
            text-decoration: none;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="card">

    <div class="text-center mb-3">
        <img src="Landhep.jpg" alt="Logo" style="max-width: 100px;">
    </div>

    <div class="card-header">
        Login Inventory
    </div>
        <?php
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger" role="alert">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>
        <form method="POST">
            <div class="form-floating">
                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                <label for="email"><i class="fas fa-user"></i> Email</label>
            </div>
            <div class="form-floating">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                <label for="password"><i class="fas fa-lock"></i> Password</label>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="rememberMe">
                <label class="form-check-label" for="rememberMe">Remember me</label>
            </div>
            <button type="submit" name="login" class="btn btn-primary">Log In</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
