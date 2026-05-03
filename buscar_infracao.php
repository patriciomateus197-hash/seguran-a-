
<?php
include("conexao.php");

if(isset($_GET['nome'])){
    $nome = $_GET['nome'];

    // Busca com LIKE para funcionar com parte do nome
    $sql = "SELECT * FROM infracao WHERE Nome LIKE ?";
    $stmt = mysqli_prepare($con, $sql);
    $like = "%$nome%";
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($resultado) > 0){
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>Nome Completo</th>";
        echo "<th>Infração</th>";
        echo "<th>Placa</th>";
        echo "<th>Descição</th>";
        echo "<th>Nome do agente</th>";
          echo "<th>Data/Hora</th>";
        
          
        echo "</tr>";

        while($dados = mysqli_fetch_assoc($resultado)){
            echo "<tr>";
            echo "<td>".htmlspecialchars($dados['nome'])."</td>";
            echo "<td>".htmlspecialchars($dados['infracao'])."</td>";
            echo "<td>".htmlspecialchars($dados['placa'])."</td>";
            echo "<td>".htmlspecialchars($dados['descricao'])."</td>";
            echo "<td>".htmlspecialchars($dados['agente'])."</td>";
              echo "<td>".htmlspecialchars($dados['criado_em'])."</td>";
           
       
          
            echo "</tr>";
        }

        echo "</table>";
    } else {
      echo "<div class='alerta-erro'>Pessoa não encontrada.</div>";
    }

} 
?>
<link rel="stylesheet" href="style.css">