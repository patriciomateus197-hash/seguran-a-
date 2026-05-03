
<?php
 include("conexao.php");
$sql="SELECT*FROM administrador";
$consultar=mysqli_query($con,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
    <title>Document</title>


    <style>
      body {
  margin: 0;
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #cfdbe8, #e6eef7);
  animation: zoomIn 0.6s ease;
  padding: 40px;
}

/* ✨ ANIMAÇÃO */
@keyframes zoomIn{
  from{transform:scale(0.8); opacity:0;}
  to{transform:scale(1); opacity:1;}
}

/* 📦 CARD */
.card {
  background: rgba(101, 12, 12, 0.64);
  padding: 25px;
  border-radius: 12px;
  width: 90%;
  margin: auto;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  animation: zoomIn 0.6s ease;
}

/* 🧠 TÍTULO */
h2{
  text-align:center;
  color:white;
  margin-bottom:20px;
  font-size:28px;
}

/* 📊 TABELA */
table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
  background: white;
}

/* 🔴 HEADER */
th {
  background: #e71818;
  color: white;
  padding: 14px;
  text-align: left;
  font-size: 14px;
}

/* 📄 LINHAS */
td {
  padding: 12px;
  border-bottom: 1px solid #eee;
  font-size: 14px;
}

/* ✨ HOVER LINHAS */
tr:hover td {
  background: #f5f5f5;
  transition: 0.3s;
}

/* 🔘 BOTÃO EXCLUIR */
.ex {
  background: #e63946;
  color: #fff;
  padding: 6px 12px;
  text-decoration: none;
  border-radius: 6px;
  transition: 0.3s;
  display: inline-block;
}

.ex:hover {
  background: #b71c1c;
  transform: scale(1.05);
}

/* 📱 RESPONSIVO */
@media (max-width: 768px){
  .card{
    width: 100%;
    padding: 15px;
  }

  table{
    font-size: 12px;
  }
}
    </style>
</head>
<body>
   


    <!-- AÇÕES -->
   <div class="card">
    <h2>Administradores</h2>
    <table>
            <tr>
                <th>Usuário</th>
                <th>Senha</th>
                <th>Data/hora</th>
                <th>Ação</th>

               
            </tr>
            <?php while($administrador=mysqli_fetch_assoc($consultar)){ 
                ?>
                <tr>
                    <td><?=$administrador['usuario']?></td>
                    <td><?=$administrador['senha']?></td>
                     <td><?= date("d/m/Y H:i", strtotime($administrador['criado_em'])) ?></td>
                  <td><a class="ex" href="excluir.php?id=<?php echo $administrador['id'];?>">Excluir</a></td> 
              <!---    <td><a class="ex1"href="atualizar.php?id=<?$registro['id'];>?>">Actualizar</a></td>--->
                   </tr>
                
                
           <?php
            }
            
            ?>
        </table>
        </div>


</body>
</html>
