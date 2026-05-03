<?php
include("conexao.php");

// Consultas originais
$sql_agentes = "SELECT * FROM cadastro";
$consultar_agentes = mysqli_query($con, $sql_agentes);

$sql_registros = "SELECT * FROM registro";
$consultar_registros = mysqli_query($con, $sql_registros);

$sql_infracoes = "SELECT * FROM infracao";
$consultar_infracoes = mysqli_query($con, $sql_infracoes);

$sql_recuperar = "SELECT * FROM recuperar";
$consultar_recuperar = mysqli_query($con, $sql_recuperar);

session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['tipo'] != "admin"){
    header("Location: login de conta.php");
    exit();
}

// Contagens para o Dashboard
$total_cadastro = $con->query("SELECT COUNT(*) AS total FROM cadastro")->fetch_assoc()['total'];
$total_registro = $con->query("SELECT COUNT(*) AS total FROM registro")->fetch_assoc()['total'];
$total_infracao = $con->query("SELECT COUNT(*) AS total FROM infracao")->fetch_assoc()['total'];
$total_recuperar = $con->query("SELECT COUNT(*) AS total FROM recuperar")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
<title>Painel do Administrador</title>

<style>
/* --- SEUS ESTILOS ORIGINAIS MANTIDOS --- */
body {
  margin: 0;
  font-family: Arial, sans-serif;
  background: #f4f6f8;
}

header {
  background: #0d47a1;
  color: white;
  padding: 15px 30px;
  display: flex; 
  justify-content: space-between;
  align-items: center;
}

.container {
  display: flex;
}

aside {
  width: 220px;
  background: #1a237e;
  min-height: 100vh;
  color: white;
  flex-shrink: 0;
}

aside a {
  display: block;
  padding: 15px;
  color: white;
  text-decoration: none;
  cursor: pointer;
}

aside a:hover {
  background: #3949ab;
}

main {
  flex: 1;
  padding: 30px;
  animation: fade 0.5s ease;
  min-width: 0;
}

.card {
  background: white;
  padding: 20px;
  margin-bottom: 20px;
  border-radius: 8px;
  width: 100%;
  box-sizing: border-box;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  padding: 8px;
  border-bottom: 1px solid #ddd;
  text-align: left;
}

th {
  background: #eeeeee;
}

.counter-box {
  background: linear-gradient(135deg, #e3f2fd, #ffffff);
  padding: 20px;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.counter {
  font-size: 32px;
  font-weight: bold;
  color:#0d47a1;
  margin-top: 10px;
}

.ex { background:red; color:#fff; padding:5px 10px; text-decoration:none; border-radius:5px; }
.ex1 { text-decoration: none; color:blue; font-size:19px; border: 1px solid blue; padding: 2px 5px; border-radius:5px; }

.login-box {
  background:#ffffff1c;
  width:400px;
  padding:20px;
  border-radius:20px;
  box-shadow:0 15px 30px rgba(0,0,0,0.3);
  margin-top:50px;
}

/* --- REGRAS DE RESPONSIVIDADE (ADICIONADO) --- */
.table-responsive {
  width: 100%;
  overflow-x: auto;
}

@media (max-width: 768px) {
  header { flex-direction: column; text-align: center; padding: 10px; }
  .container { flex-direction: column; }
  aside { width: 100%; min-height: auto; display: flex; overflow-x: auto; }
  aside a { padding: 10px 15px; font-size: 14px; border-right: 1px solid rgba(255,255,255,0.1); }
  main { padding: 15px; }
  #dashboard { grid-template-columns: 1fr !important; }
  .login-box { width: 90% !important; margin: 20px auto !important; background: #fff; color: #000; }
  textarea, .int { width: 100% !important; }
}

#dashboard {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}

@keyframes fade { from {opacity: 0;} to {opacity: 1;} }
</style>
</head>
<body>

<header>
  <h2>Janela Administrativa</h2>
  <div class="agente"> Bem vindo Admin: <?php echo $_SESSION['admin_user']; ?></div>
</header>

<div class="container">
  <aside>
    <a href="tela principal.php">🏠Inicio</a>
    <a onclick="mostrar('dashboard')">📊 Dashboard</a>
    <a onclick="mostrar('agentes')">👮 Agentes</a>
    <a onclick="mostrar('acoes')">📝 Relatórios</a>
    <a onclick="mostrar('infracoes')">🚫 Infrações</a>
    <a onclick="mostrar('recuperar')">🔑 Recuperação</a>
    <a href="Alerta admin.php">📢 Alerta</a>
    <a onclick="mostrar('adicionar')">➕ Novo Admin</a>
    <a href="ver admins.php">👮 Ver Admins</a>
  </aside>

  <main>
    <!-- DASHBOARD -->
    <div id="dashboard" class="card">
      <div class="counter-box"><h4>Agentes</h4><div class="counter" data-count="<?= $total_cadastro ?>">0</div></div>
      <div class="counter-box"><h4>Relatórios</h4><div class="counter" data-count="<?= $total_registro ?>">0</div></div>
      <div class="counter-box"><h4>Infrações</h4><div class="counter" data-count="<?= $total_infracao ?>">0</div></div>
      <div class="counter-box"><h4>Recuperação</h4><div class="counter" data-count="<?= $total_recuperar ?>">0</div></div>
    </div>

    <!-- AGENTES -->
    <div id="agentes" class="card" style="display:none">
      <h3>Agentes Registrados</h3>
      <div class="table-responsive">
        <table>
          <tr><th>Nome</th>
          <th>Número de identificação</th>
          <th>Posto</th>
          <th>Usuário</th>
          <th>Ações</th></tr>
          <?php while($ag = mysqli_fetch_assoc($consultar_agentes)) { ?>
          <tr>
            <td><?= $ag['nome'] ?></td>
            <td><?= $ag['identificacao'] ?></td>
            <td><?= $ag['posto'] ?></td>
            <td><?= $ag['usuario'] ?></td>
            <td><a class="ex" href="excluir.php?id=<?= $ag['id'] ?>">Excluir</a></td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </div>

    <!-- RELATÓRIOS -->
    <div id="acoes" class="card" style="display:none">
      <h3>Relatórios</h3>
      <div class="table-responsive">
        <table>
          <tr>
            <th>Nome</th>
          <th>Descrição</th>
          <th>Data</th>
          <th>Ação</th>
        </tr>
          <?php while($reg = mysqli_fetch_assoc($consultar_registros)) { ?>
          <tr>
            <td><?= $reg['nome'] ?></td>
            <td><?= $reg['descricao'] ?></td>
            <td><?= date("d/m/Y", strtotime($reg['criado_em'])) ?></td>
            <td><a class="ex" href="excluir.php?id=<?= $reg['id'] ?>">Excluir</a></td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </div>

    <!-- INFRAÇÕES -->
    <div id="infracoes" class="card" style="display:none">
      <h3>Infrações</h3>
      <div class="table-responsive">
        <table>
          <tr><th>Placa</th>
          <th>Infração</th>
          <th>Agente</th>
          <th>Ação</th>
        </tr>
          <?php while($inf = mysqli_fetch_assoc($consultar_infracoes)) { ?>
          <tr>
            <td><?= $inf['placa'] ?></td>
            <td><?= $inf['infracao'] ?></td>
            <td><?= $inf['agente'] ?></td>
            <td><a class="ex" href="excluir.php?id=<?= $inf['id'] ?>">Excluir</a></td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </div>

    <!-- RECUPERAÇÃO -->
    <div id="recuperar" class="card" style="display:none">
      <h3>Pedidos de Recuperação</h3>
      <div class="table-responsive">
        <table>
          <tr><th>Número de Identificação</th>
          <th>Ação</th>
        </tr>
          <?php while($rec = mysqli_fetch_assoc($consultar_recuperar)) { ?>
          <tr>
            <td><?= $rec['identificacao'] ?></td>
            <td><a class="ex" href="excluir.php?id=<?= $rec['id'] ?>">Excluir</a></td>
          </tr>
          <?php } ?>
        </table>
    

    <!-- ADICIONAR ADMIN -->
    <div id="adicionar" class="login-box" style="display:none; margin: 0 auto; float: none;">
      <form action="sal.php" method="POST" style="color: #000;">
        <h2 style="text-align:center">Novo Admin</h2>
        <input type="text" name="usuario" placeholder="Usuário" style="width:100%; padding:10px; margin-bottom:10px;" required>
        <input type="password" name="senha" placeholder="Senha" style="width:100%; padding:10px; margin-bottom:10px;" required>
        <button type="submit" style="width:100%; padding:10px; background:#0d47a1; color:white; border:none; border-radius:10px;">Adicionar</button>
      </form>
    </div>
  </main>
</div>

<script>
function mostrar(id){
  document.querySelectorAll('main .card').forEach(c => c.style.display = "none");
  document.getElementById('adicionar').style.display = "none";
  document.getElementById(id).style.display = "block";
}

function animateCounters() {
  document.querySelectorAll('.counter').forEach(counter => {
    const target = +counter.getAttribute('data-count');
    let count = 0;
    const inc = target / 50;
    const update = () => {
      count += inc;
      if(count < target) {
        counter.innerText = Math.ceil(count);
        setTimeout(update, 20);
      } else { counter.innerText = target; }
    };
    update();
  });
}
window.onload = animateCounters;
</script>
</body>
</html>