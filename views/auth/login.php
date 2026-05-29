<?php
$token = CSRF::generateToken();
?>
    
<!DOCTYPE html>
<html>
<head>
    <title>Login - ClinicDesk</title>
    <link rel="stylesheet" href="public/assets/adminlte/dist/css/adminlte.min.css">
</head>

<body class="login-page">

<div class="login-box">
    <div class="card">
        <div class="card-body login-card-body">

            <p class="login-box-msg">Login to ClinicDesk</p>

            <form method="POST" action="index.php?page=auth&action=login">

                <input type="hidden" name="csrf_token"
                       value="<?= $token ?>">

                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email">
                </div>

                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div>

                <button class="btn btn-primary btn-block">Login</button>

            </form>

        </div>
    </div>
</div>

</body>
</html>