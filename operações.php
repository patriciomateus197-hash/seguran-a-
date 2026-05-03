<?php
include("conexao.php");
$sql="SELECT*FROM infracao";
$consultar=mysqli_query($con,$sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
    <title>Operações</title>

    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url("imagens/rt1.jpg");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: #fff;
        animation: zoomIn 0.6s ease;
    }

    @keyframes zoomIn{
        from{transform:scale(0.7); opacity:0;}
        to{transform:scale(1); opacity:1;}
    }

    header {
        background: rgba(13, 71, 161, 0.85);
        backdrop-filter: blur(8px);
        color: white;
        padding: 15px 30px;
        display:flex;
        justify-content: space-between;
        align-items:center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    button {
        padding: 10px 15px;
        background:#ffffff;
        border:none;
        border-radius:8px;
        cursor:pointer;
        transition:0.3s;
    }

    button:hover{
        background:#ccc;
        transform: scale(1.05);
    }

    .pesquisa {
        width: 90%;
        max-width: 700px;
        margin: 30px auto;
        text-align:center;
    }

    .pesquisa input {
        width: 70%;
        padding: 12px;
        border-radius: 10px;
        border:none;
        outline:none;
        margin-bottom: 10px;
    }

    .btn {
        padding: 12px 18px;
        border:none;
        border-radius:10px;
        background:#0d47a1;
        color:white;
        cursor:pointer;
        transition:0.3s;
    }

    .operation {
        width: 95%;
        max-width: 1200px;
        margin: 20px auto;
        padding: 20px;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        box-sizing: border-box;
    }

    /* --- AJUSTE PARA TABELA RESPONSIVA --- */
    .table-container {
        width: 100%;
        overflow-x: auto; /* Cria scroll lateral se a tabela for maior que a tela */
        border-radius: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        color: black;
        min-width: 600px; /* Garante que os dados não fiquem apertados no mobile */
    }

    th {
        background: #0d47a1;
        color: white;
        padding: 14px;
        text-align: left;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    tr:hover td {
        background: #f5f5f5;
        transition:0.3s;
    }

    /* --- MEDIA QUERIES --- */
    @media (max-width: 768px) {
        header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
            padding: 20px;
        }

        .pesquisa input {
            width: 100%;
        }

        .operation {
            padding: 10px;
            width: 98%;
        }
        
        h1 { font-size: 1.5rem; }
    }
    </style>
</head>
<body>
  
<header>
    <h2>Verificar Operações</h2>
    <form action="agente.php">
        <button type="submit">Voltar</button>
    </form>
</header>

<div class="pesquisa">
    <form action="buscar_infracao.php" method="GET">
        <h1>Pesquisar Automobilistas</h1>
        <input type="text" id="search" name="nome" placeholder="Pesquisar automobilistas..." required>
        <button type="submit" class="btn">Procurar</button>
    </form>
</div>

<div class="operation">
    <div class="table-container"> <!-- DIV ADICIONADA PARA RESPONSIVIDADE -->
        <table>
            <thead>
                <tr>
                    <th>Nome do Automobilista</th>
                    <th>Placa</th>
                    <th>Infrações/Multa</th>
                    <th>Agente</th>
                    <th>Descrição</th>
                </tr>
            </thead>
            <tbody>
                <?php while($infracao=mysqli_fetch_assoc($consultar)){ ?>
                <tr>
                    <td><?=$infracao['nome']?></td>
                    <td><?=$infracao['placa']?></td>
                    <td><?=$infracao['infracao']?></td>
                    <td><?=$infracao['agente']?></td>
                    <td><?=$infracao['descricao']?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>