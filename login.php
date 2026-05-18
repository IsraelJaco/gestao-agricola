<?php session_start(); ?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">

</head>
<body>

<form action="processa_login.php" method="POST">

    <input type="email"
           name="email"
           placeholder="Email"
           required>

    <input type="password"
           name="senha"
           placeholder="Senha"
           required>

    <button type="submit">
        Entrar
    </button>

</form>

</body>
</html><?php session_start(); ?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body{
            margin:0;
            padding:0;
            font-family:Arial;
            background:#2e7d32;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .login-box{
            background:#fff;
            padding:40px;
            width:350px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.3);
        }

        .login-box h2{
            text-align:center;
            color:#2e7d32;
            margin-bottom:20px;
        }

        .login-box input{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
            outline:none;
        }

        .login-box input:focus{
            border-color:#2e7d32;
        }

        .login-box button{
            width:100%;
            padding:12px;
            background:#2e7d32;
            color:#fff;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }

        .login-box button:hover{
            background:#1b5e20;
        }
    </style>

</head>
<body>

<div class="login-box">

    <h2>Gestão Agrícola</h2>

    <form action="processa_login.php" method="POST">

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               name="senha"
               placeholder="Senha"
               required>

        <button type="submit">
            Entrar
        </button>

    </form>

</div>

</body>
</html>