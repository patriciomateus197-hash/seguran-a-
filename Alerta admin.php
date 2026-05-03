<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistema_rodo";

$con = new mysqli($host, $user, $pass, $db);

if($con->connect_error){
    die("Erro de conexão: " . $con->connect_error);
}

$mensagem = "";
$sucesso = "";
$erro = "";

// ENVIAR ALERTA
if(isset($_POST['enviar'])){
    $mensagem = trim($_POST['mensagem']);

    if(!empty($mensagem)){
        $mensagem = $con->real_escape_string($mensagem);

        $sql = "INSERT INTO alerta (mensagem) VALUES ('$mensagem')";

        if($con->query($sql)){
            $sucesso = "✔ Alerta enviado com sucesso!";
            $mensagem = "";
        } else {
            $erro = "Erro: " . $con->error;
        }
    } else {
        $erro = "A mensagem não pode estar vazia.";
    }
}

// EXCLUIR
if(isset($_GET['excluir'])){
    $id = intval($_GET['excluir']);
    $con->query("DELETE FROM alerta WHERE id=$id");
}

// LISTAR
$sql_alertas = "SELECT * FROM alerta ORDER BY criado_em DESC";
$result = $con->query($sql_alertas);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão de Alertas</title>

<style>

/* 🌐 BASE */
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e3a8a);
    color:#fff;
}

/* 📦 CONTAINER */
.container{
    max-width:1000px;
    margin:auto;
    padding:30px;
}

/* 🧠 TÍTULO */
h2{
    text-align:center;
    margin-bottom:20px;
    animation: zoomIn 0.6s ease;
}

/* ✨ ANIMAÇÃO ZOOM */
@keyframes zoomIn{
    from{
        transform:scale(0.6);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}

/* 🧾 FORM */
form{
    background:#ffffff10;
    padding:20px;
    border-radius:15px;
    backdrop-filter: blur(10px);
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    animation: zoomIn 0.6s ease;
}

textarea{
    width:100%;
    height:120px;
    padding:12px;
    border:none;
    border-radius:10px;
    outline:none;
    resize:none;
    font-size:16px;
}

/* 🔘 BOTÃO */
button{
    margin-top:10px;
    padding:12px 20px;
    border:none;
    border-radius:10px;
    background:#22c55e;
    color:white;
    cursor:pointer;
    font-size:16px;
    transition:0.3s;
}

button:hover{
    background:#16a34a;
    transform:scale(1.05);
}

/* 🔔 ALERTA CARD */
.alerta{
    background:#ffffff15;
    padding:15px;
    margin-top:15px;
    border-radius:12px;
    border-left:5px solid #3b82f6;
    animation: zoomIn 0.5s ease;
    transition:0.3s;
}

.alerta:hover{
    transform:scale(1.02);
    background:#ffffff25;
}

/* 🗑 BOTÃO EXCLUIR */
.excluir{
    display:inline-block;
    margin-top:10px;
    background:#ef4444;
    color:white;
    padding:6px 12px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.excluir:hover{
    background:#b91c1c;
    transform:scale(1.05);
}

/* ✔ MENSAGENS */
.sucesso{
    color:#22c55e;
    text-align:center;
}

.erro{
    color:#ef4444;
    text-align:center;
}

</style>
</head>

<body>

<div class="container">

<h2>Enviar  Alertas</h2>

<?php if($sucesso) echo "<p class='sucesso'>$sucesso</p>"; ?>
<?php if($erro) echo "<p class='erro'>$erro</p>"; ?>

<form method="post">
    <textarea name="mensagem" placeholder="Digite a mensagem do alerta..." required><?php echo htmlspecialchars($mensagem); ?></textarea>
    <button type="submit" name="enviar">Enviar Alerta</button>
</form>

<h2>🔔Alertas Ativos</h2>

<?php
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>
    <div class="alerta">
        <strong>📅 <?php echo date("d/m/Y H:i", strtotime($row['criado_em'])); ?></strong><br><br>
        <?php echo htmlspecialchars($row['mensagem']); ?>

        <br>
        <a class="excluir" href="?excluir=<?php echo $row['id']; ?>" onclick="return confirm('Excluir este alerta?')">
            🗑 Excluir
        </a>
    </div>
<?php
    }
} else {
    echo "<p style='text-align:center;'>Nenhum alerta ativo.</p>";
}
?>

</div>

</body>
</html>