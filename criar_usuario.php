<?php

include 'includes/conexao.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome  = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $nivel = trim($_POST['nivel']);

    // Verificar campos vazios
    if (empty($nome) || empty($email) || empty($senha) || empty($nivel)) {

        $msg = "Preencha todos os campos.";

    } else {

        // Verificar se email já existe
        $sql_verifica = "SELECT id FROM usuarios WHERE email = ?";

        $stmt_verifica = mysqli_prepare($conn, $sql_verifica);

        mysqli_stmt_bind_param($stmt_verifica, "s", $email);

        mysqli_stmt_execute($stmt_verifica);

        $resultado = mysqli_stmt_get_result($stmt_verifica);

        if (mysqli_num_rows($resultado) > 0) {

            $msg = "Este email já está cadastrado.";

        } else {

            // Criptografar senha
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            // Inserir usuário
            $sql = "INSERT INTO usuarios(nome,email,senha,nivel)
                    VALUES(?,?,?,?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $nome,
                $email,
                $senha_hash,
                $nivel
            );

            if (mysqli_stmt_execute($stmt)) {

                $msg = "Usuário cadastrado com sucesso!";

            } else {

                $msg = "Erro ao cadastrar usuário.";

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Criar Usuário</title>

    <style>

        body{
            font-family: Arial;
            background:#f4f4f4;
        }

        .container{
            width:400px;
            margin:50px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            color:#2e7d32;
        }

        input, select{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:12px;
            background:#2e7d32;
            color:#fff;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#1b5e20;
        }

        .msg{
            text-align:center;
            margin-bottom:15px;
            color:#d32f2f;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>Criar Usuário</h2>

    <?php if(!empty($msg)) { ?>
        <div class="msg">
            <?php echo $msg; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <input type="text"
               name="nome"
               placeholder="Nome completo"
               required>

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               name="senha"
               placeholder="Senha"
               required>

        <select name="nivel" required>

            <option value="">Selecione o nível</option>

            <option value="Administrador">
                Administrador
            </option>

            <option value="Funcionario">
                Funcionário
            </option>

        </select>

        <button type="submit">
            Criar Usuário
        </button>

    </form>

</div>

</body>
</html>