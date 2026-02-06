<<<<<<< HEAD
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Penjualan</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
    <script type="text/javascript" src="assets/js/jquery.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.js"></script>

    <!-- Custom Style -->
    <style>
        body {
            background: #eef4f1; /* sage green background */
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        h2 {
            color: #4f6f64;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .panel {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border: none;
        }

        .panel-body {
            padding: 30px;
            background-color: #ffffff;
        }

        label {
            color: #4f6f64;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #c7d8d1;
        }

        .form-control:focus {
            border-color: #7da89b;
            box-shadow: none;
        }

        .btn-primary {
            background-color: #7da89b;
            border: none;
            border-radius: 8px;
            width: 100%;
            padding: 10px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #6a9689;
        }
    </style>
</head>

<body>

<br><br><br>

<center>
    <h2>SISTEM INFORMASI PENJUALAN</h2>
</center>

<div class="container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <form method="post" action="login.php">
                <div class="panel">
                    <div class="panel-body">

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Masukkan username">
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan password">
                        </div>

                        <input type="submit" class="btn btn-primary" value="Log In">

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
=======
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Penjualan</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
    <script type="text/javascript" src="assets/js/jquery.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.js"></script>

    <!-- Custom Style -->
    <style>
        body {
            background: #fdecef; /* pink soft background */
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        h2 {
            color: #c2185b;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .panel {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border: none;
        }

        .panel-body {
            padding: 30px;
        }

        label {
            color: #ad1457;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #f8bbd0;
        }

        .form-control:focus {
            border-color: #ec407a;
            box-shadow: none;
        }

        .btn-primary {
            background-color: #ec407a;
            border: none;
            border-radius: 8px;
            width: 100%;
            padding: 10px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #d81b60;
        }
    </style>
</head>

<body>

<br><br><br>

<center>
    <h2>SISTEM INFORMASI PENJUALAN</h2>
</center>

<div class="container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <form method="post" action="login.php">
                <div class="panel">
                    <div class="panel-body">

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Masukkan username">
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan password">
                        </div>

                        <input type="submit" class="btn btn-primary" value="Log In">

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
>>>>>>> a43ce5d27de7b1080f230c54956b3895962d0487
