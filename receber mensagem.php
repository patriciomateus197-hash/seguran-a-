<?php
include("conexao.php");
session_start();

$usuario = $_SESSION['usuario'];

// Buscar mensagens recebidas
$sql = "SELECT * FROM mensagens WHERE destinatario = '$usuario' ORDER BY data_envio DESC";
$resultado = mysqli_query($con, $sql);
?>

<h2>Minhas Mensagens</h2>

<?php while($msg = mysqli_fetch_assoc($resultado)) { ?>
<div style="background:#eee; padding:10px; margin:10px; position:relative;">
    <strong>De:</strong> <?php echo $msg['remetente']; ?><br>
    <strong>Mensagem:</strong> <?php echo $msg['mensagem']; ?><br>
    <small><?php echo $msg['data_envio']; ?></small>

    <!-- Botão de apagar -->
    <a href="apagar_mensagem.php?id=<?php echo $msg['id']; ?>" 
       style="color:red; text-decoration:none; position:absolute; top:10px; right:10px;"
       onclick="return confirm('Tem certeza que deseja apagar esta mensagem?');">
       Apagar
    </a>
</div>
<?php } ?>