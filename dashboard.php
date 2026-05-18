<?php

include 'includes/auth.php';

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- ÍCONES -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f4f6f9;
        }

        /* HEADER */
        .header{
            background:#2e7d32;
            color:#fff;
            padding:15px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .header h2{
            margin:0;
        }

        .logout{
            background:#d32f2f;
            color:#fff;
            padding:10px 15px;
            border-radius:5px;
            text-decoration:none;
        }

        .logout:hover{
            background:#b71c1c;
        }

        /* CONTEÚDO */
        .container{
            padding:20px;
        }

        .info{
            background:#fff;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        /* GRID DE MÓDULOS */
        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
        }

        .card{
            background:#fff;
            padding:20px;
            border-radius:10px;
            text-align:center;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:scale(1.05);
        }

        .card i{
            font-size:30px;
            color:#2e7d32;
            margin-bottom:10px;
        }

        .card a{
            display:block;
            margin-top:10px;
            text-decoration:none;
            background:#2e7d32;
            color:#fff;
            padding:10px;
            border-radius:5px;
        }

        .card a:hover{
            background:#1b5e20;
        }

    </style>

</head>
<body>

<!-- HEADER -->
<div class="header">

    <h2>Dashboard Agrícola</h2>

    <a class="logout" href="logout.php">
        <i class="fa fa-sign-out-alt"></i> Sair
    </a>

</div>

<!-- CONTEÚDO -->
<div class="container">

    <div class="info">
        <h3>Bem-vindo <?= $_SESSION['usuario_nome']; ?></h3>
        <p>Email: <?= $_SESSION['usuario_email']; ?></p>
        <p>Nível: <?= $_SESSION['usuario_nivel']; ?></p>
    </div>

    <!-- MÓDULOS -->
    <div class="grid">

        <div class="card">
            <i class="fa fa-users"></i>
            <h3>Agricultores</h3>
            <a href="agricultores/listar.php">Abrir</a>
        </div>

        <div class="card">
            <i class="fa fa-seedling"></i>
            <h3>Culturas</h3>
            <a href="culturas/listar.php">Abrir</a>
        </div>

        <div class="card">
            <i class="fa fa-box"></i>
            <h3>Estoque</h3>
            <a href="estoque/listar.php">Abrir</a>
        </div>

        <div class="card">
            <i class="fa fa-coins"></i>
            <h3>Financeiro</h3>
            <a href="financeiro/listar.php">Abrir</a>
        </div>

        <div class="card">
            <i class="fa fa-chart-line"></i>
            <h3>Relatórios</h3>
            <a href="relatorios/index.php">Abrir</a>
        </div>

        <div class="card">
            <i class="fa fa-cog"></i>
            <h3>Configurações</h3>
            <a href="configuracoes.php">Abrir</a>
        </div>

    </div>

</div>

</body>
</html>