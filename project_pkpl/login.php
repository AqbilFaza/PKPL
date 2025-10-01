<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Login & Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #e91e63, #9c27b0);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
        }
        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #9c27b0, #e91e63);
            color: #fff !important;
            border-radius: 20px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #e91e63, #9c27b0);
            color: #fff;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="card p-4" style="width: 380px;">
    <h3 class="text-center mb-4">Form Login</h3>
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#login">Login</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#register">Registrasi</a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- LOGIN -->
        <div id="login" class="tab-pane fade show active">
            <form action="proses_login.php" method="post">
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Masukan Email" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Masukan Password" required>
                </div>
                <p><a href="#">Lupa password?</a></p>
                <button type="submit" class="btn btn-custom btn-block">Login</button>
            </form>
        </div>

        <!-- REGISTER -->
        <div id="register" class="tab-pane fade">
            <form action="proses_register.php" method="post">
                <div class="form-group">
                    <input type="text" name="nama" class="form-control" placeholder="Masukan Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Masukan Email" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Masukan Password" required>
                </div>
                <button type="submit" class="btn btn-custom btn-block">Daftar</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
