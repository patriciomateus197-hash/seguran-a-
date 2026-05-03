
<?php
// Conexão com o banco
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistema_rodo";
$con = new mysqli($host, $user, $pass, $db);

if($con->connect_error){
    die("Erro de conexão: " . $con->connect_error);
}

// Pega todos os alertas
$result = $con->query("SELECT * FROM alerta ORDER BY criado_em DESC");
?>
<?php
session_start();
include("conexao.php");

// marca todos como vistos quando entra na página
$sql = "UPDATE alerta SET visto = 1 WHERE visto = 0";
mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
    <title>Alertas para Agentes</title>
    <style>
       body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  padding: 0;

  /*fundo profissional */
  background:
    linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
    url("imagens/rt5.jpg");

  background-size: cover;
  background-position: center;
  background-attachment: fixed;

  color: #fff;
}

/*TÍTULO */
h2 {
  text-align: center;
  margin: 30px 0;
  font-size: 28px;
  text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
}

/* 📦 CONTAINER ALERTA */
.alerta {
  width: 90%;
  max-width: 700px;
  margin: 15px auto;

  padding: 15px 20px;
  border-radius: 12px;

  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(10px);

  border-left: 5px solid #00aaff;
  box-shadow: 0 10px 20px rgba(0,0,0,0.3);

  animation: slideIn 0.5s ease;
  transition: 0.3s;
}

/* hover moderno */
.alerta:hover {
  transform: translateX(5px);
  background: rgba(255,255,255,0.12);
}

/* DATA */
.alerta strong {
  color: #00d4ff;
}

/* ANIMAÇÃO */
@keyframes slideIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* RESPONSIVO */
@media (max-width: 768px){
  .alerta{
    width: 95%;
  }

  h2{
    font-size: 22px;
  }
}
    </style>
</head>
<body>

    <h2>Alertas Ativos</h2>

    <?php
    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<div class='alerta'>";
            echo "<strong>" . date("d/m/Y H:i", strtotime($row['criado_em'])) . ":</strong> ";
            echo htmlspecialchars($row['mensagem']);
            echo "</div>";
        }
    } else {
        echo "<p>Nenhum alerta ativo.</p>";
    }
    ?>

</body>
</html>