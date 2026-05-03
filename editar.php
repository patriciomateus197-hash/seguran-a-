<?php
$ligacao = new mysqli("localhost", "root", "", "sistema_rodo");

if ($ligacao->connect_error) {
    die("Erro de conexão: " . $ligacao->connect_error);
}

// Recebe o ID via GET
$id = intval($_GET['id']);

$sql = "SELECT * FROM cadastro WHERE id = $id";
$resultado = $ligacao->query($sql);

if ($resultado->num_rows == 1) {
    $dados = $resultado->fetch_assoc();
} else {
    die("Registro não encontrado!");
}

$ligacao->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
    <title>Editar Usuário</title>
    <style>
        /* Container do formulário */
        body {
            font-family: Arial, sans-serif;
            background-color: #576aa0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 400px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-container label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .form-container input[type="text"],
        .form-container input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .form-container input[type="text"]:focus,
        .form-container input[type="password"]:focus {
            border-color: #007BFF;
            outline: none;
        }

        .form-container button {
            width: 100%;
            padding: 12px;
            background-color: #007BFF;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .form-container button:hover {
            background-color: #0056b3;
        }

        .form-container .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007BFF;
            text-decoration: none;
        }

        .form-container .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
<h2>Editar Cadastro</h2>
<form action="actualizar.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $dados['id']; ?>">

    Nome: 
    <input type="text" name="nome" value="<?php echo $dados['nome']; ?>"><br><br>
    Identificação:
    <input type="text" name="identificacao" value="<?php echo $dados['identificacao']; ?>"><br><br>
    Posto: 
    <input type="text" name="posto" value="<?php echo $dados['posto']; ?>"><br><br>
    Sexo:
     <input type="text" name="sexo" value="<?php echo $dados['sexo']; ?>"><br><br>
    Usuário:
     <input type="text" name="usuario" value="<?php echo $dados['usuario']; ?>"><br><br>
    Senha:
    <input type="text" name="senha" value="<?php echo $dados['senha']; ?>"><br><br>

    <button type="submit">Atualizar</button>
</form>
</div>

</body>
</html>