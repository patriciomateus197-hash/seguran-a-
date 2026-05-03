
<?php
include("conexao.php");

if(isset($_GET['nome'])){
    $nome = $_GET['nome'];

    // Busca com LIKE para funcionar com parte do nome
    $sql = "SELECT * FROM consulta WHERE Nome LIKE ?";
    $stmt = mysqli_prepare($con, $sql);
    $like = "$nome%";
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($resultado) > 0){
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>Nome Completo</th>";
        echo "<th>Data de Nascimento</th>";
        echo "<th>Nª da Carta</th>";
        echo "<th>Emitido em</th>";
        echo "<th>Válido até</th>";
         echo "<th>Modelo do carro</th>";
          echo "<th>Matrícula</th>";
        echo "<th>Tipo do carro</th>";
         echo "<th>Cor do carro</th>";
        echo "<th>Tipo da infração</th>";
         
        echo "</tr>";

        while($dados = mysqli_fetch_assoc($resultado)){
            echo "<tr>";
            echo "<td>".htmlspecialchars($dados['Nome'])."</td>";
            echo "<td>".htmlspecialchars($dados['Data de nascimento'])."</td>";
            echo "<td>".htmlspecialchars($dados['Nª da Carta'])."</td>";
            echo "<td>".htmlspecialchars($dados['emitido em'])."</td>";
            echo "<td>".htmlspecialchars($dados['valido até'])."</td>";
            echo "<td>".htmlspecialchars($dados['Modelo_carro'])."</td>";
             echo "<td>".htmlspecialchars($dados['matricula'])."</td>";
            echo "<td>".htmlspecialchars($dados['Tipo_carro'])."</td>";
            echo "<td>".htmlspecialchars($dados['Cor_carro'])."</td>";
            echo "<td>".htmlspecialchars($dados['Tipo_Infrações'])."</td>";
          
            echo "</tr>";
        }

        echo "</table>";
    } else {
      echo "<div class='alerta-erro'>Pessoa não encontrada.</div>";
    }

} 
?>
<link rel="stylesheet" href="style.css">