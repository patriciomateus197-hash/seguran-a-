<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['tipo'] != "usuario"){
    header("Location: login de conta.php");
    exit();
}
include("conexao.php");

$sql = "SELECT COUNT(*) as total FROM alerta WHERE visto = 0";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$alertas = $row['total'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
  <!-- REMOVIDO: link do font-awesome para funcionar offline -->
  <title>Security RODO | Agente</title>
  
 <style>
    :root {
        --primary: #0f172a;
        --secondary: #1e293b;
        --accent: #3b82f6;
        --text-light: #f8fafc;
        --text-dark: #334155;
        --bg-body: #f1f5f9;
        --white: #ffffff;
        --danger: #ef4444;
    }

    * { box-sizing: border-box; }

    body { 
        margin: 0; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: var(--bg-body);
        color: var(--text-dark);
        display: flex;
        flex-direction: row; 
    }

    /* Sidebar */
    .bar {
        width: 260px;
        height: 100vh;
        background: var(--primary);
        color: var(--text-light);
        position: fixed;
        display: flex;
        flex-direction: column;
        transition: all 0.3s;
        z-index: 1000;
    }

    .bar-header {
        padding: 30px 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .bar-header h1 {
        font-size: 20px;
        margin: 0;
        color: #60a5fa;
    }

    .bar-menu {
        flex: 1;
        padding: 20px 0;
    }

    .bar-menu a {
        display: flex;
        align-items: center;
        color: #cbd5e1;
        padding: 12px 25px;
        text-decoration: none;
        transition: 0.2s;
        font-size: 15px;
    }

    .bar-menu a span.emoji {
        margin-right: 12px;
        font-size: 18px;
    }

    .bar-menu a:hover, .bar-menu a.active {
        background: var(--secondary);
        color: var(--accent);
        border-left: 4px solid var(--accent);
    }

    .btn {
        background: #991b1b;
        padding: 15px;
        text-align: center;
        text-decoration: none;
        color: white;
        font-weight: bold;
    }

    /* Área Principal */
    .menu {
        flex: 1;
        margin-left: 260px; 
        min-height: 100vh;
        padding: 40px;
        transition: margin-left 0.3s;
    }

    header.top-bar {
        background: var(--white);
        padding: 20px 40px;
        margin: -40px -40px 40px -40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .user-info { font-weight: 600; color: var(--primary); }

    /* Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: var(--white);
        padding: 25px;
        border-radius: 12px;
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: center;
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid #e2e8f0;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 24px;
        flex-shrink: 0;
    }

    .bg-blue { background: #dbeafe; color: #1e40af; }
    .bg-green { background: #dcfce7; color: #166534; }
    .bg-orange { background: #fef3c7; color: #92400e; }

    /* Consulta */
    .search-section {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .search-box {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .search-box input {
        flex: 1;
        padding: 12px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 16px;
        outline: none;
        width: 100%;
    }

    .search-box button {
        background: var(--accent);
        color: white;
        padding: 0 30px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .result-display {
        margin-top: 25px;
        padding: 20px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px dashed #cbd5e1;
    }

    /* Alerta Flutuante */
    #alerta-flutuante {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: var(--danger);
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 10px 15px rgba(0,0,0,0.2);
        display: none;
        z-index: 10000;
        animation: slideIn 0.5s ease-out;
        max-width: 90%;
    }

    @keyframes slideIn {
        from { transform: translateX(100%); }
        to { transform: translateX(0); }
    }

    /* MOBILE */
    @media (max-width: 768px) {
        body { flex-direction: column; }
        .bar { width: 100%; height: auto; position: relative; border-bottom: 2px solid var(--accent); }
        .bar-header { padding: 15px; }
        .bar-menu { display: flex; overflow-x: auto; padding: 0; }
        .bar-menu a {
            padding: 15px 20px;
            white-space: nowrap;
            flex-direction: column;
            gap: 5px;
            font-size: 13px;
            border-left: none;
            border-bottom: 3px solid transparent;
        }
        .bar-menu a.active { border-left: none; border-bottom: 3px solid var(--accent); }
        .menu { margin-left: 0; padding: 20px; }
        header.top-bar { margin: -20px -20px 20px -20px; padding: 15px 20px; flex-direction: column; gap: 10px; text-align: center; }
        .search-box { flex-direction: column; }
        .search-box button { padding: 15px; }
    }
</style>
</head>
<body>

<aside class="bar">
    <div class="bar-header">
        <h1>SECURITY <strong>RODO</strong></h1>
    </div>
    <nav class="bar-menu">
        <a href="tela principal.php" class="active"><span class="emoji">📈</span>Tela Inicial</a>
        <a href="infrações.php"><span class="emoji">📑</span> Infrações</a>
        <a href="Consultar-altomoblitas.php"><span class="emoji">🪪</span> Condutores</a>
        <a href="rela.php"><span class="emoji">📊</span> Relatórios</a>
        <a href="operações.php"><span class="emoji">🛡️</span> Operações</a>
        <a href="Alerta.php"><span class="emoji">🔔</span> Alertas <span style="background:red; padding:2px 6px; border-radius:50%; font-size:10px; margin-left:5px"><?php echo $alertas; ?></span></a>
    </nav>
    <a href="tela principal.php" class="btn">🚪 SAIR</a>
</aside>

<main class="menu">
    <header class="top-bar">
        <div class="page-title">Bem-vindo ao Sistema Agente</div>
        <div class="user-info">
            👮 <?php echo $_SESSION['user_name']; ?>
        </div>
    </header>

    <div class="stats-container">
        <a href="lleis de transito.php" class="stat-card">
            <div class="stat-icon bg-blue">📖</div>
            <div>
                <h2>Leis</h2>
                <small>Consultar Legislação</small>
            </div>
        </a>
        <a href="sinais.php" class="stat-card">
            <div class="stat-icon bg-green">🚦</div>
            <div>
                <h2>Sinais</h2>
                <small>Código de Trânsito</small>
            </div>
        </a>
        <a href="informacao.php" class="stat-card">
            <div class="stat-icon bg-orange">ℹ️</div>
            <div>
                <h2>Informações</h2>
                <small>Dados do Sistema </small>
            </div>
        </a>
    </div>

    <section class="search-section">
        <h2>🔍 Consulta de Matrícula</h2>
        <p>Insira a placa do veículo para verificar a situação do condutor.</p>
        <div class="search-box">
            <input type="text" id="matricula" placeholder="Ex: AB-12-34-CD">
            <button onclick="consultar()">BUSCAR</button>
        </div>
        <div class="result-display" id="resultado">
            <span style="color: #94a3b8;">Aguardando consulta...</span>
        </div>
    </section>
</main>

<div id="alerta-flutuante"></div>

<script>
  const automobilistas = [
    { matricula:"AB-10-3-CD", condutor:"Carlos Pardo", carta:"B", infracoes:2},
    { matricula:"CD5678", condutor:"Milena Toudora", carta:"A", infracoes:1 },
    { matricula:"AB3456", condutor:"Manuel Mutunda", carta:"C", infracoes:1}
  ];

  function consultar() {
    const mat = document.getElementById("matricula").value.toUpperCase().replace(/\s/g, '');
    const res = document.getElementById("resultado");
    const encontrado = automobilistas.find(a => a.matricula === mat);
    
    if(encontrado){
      res.innerHTML = `
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <p><strong>👤 Condutor:</strong> ${encontrado.condutor}</p>
            <p><strong>🪪 Carta:</strong> ${encontrado.carta}</p>
            <p><strong>⚠️ Infrações:</strong> <span style="color:red">${encontrado.infracoes}</span></p>
        </div>`;
    } else {
      res.innerHTML = "<span style='color:red'>❌ Veículo não encontrado na base de dados.</span>";
    }
  }

  let ultimoId = 0;
  function mostrarAlerta() {
    fetch('buscar_alerta.php')
      .then(res => res.json())
      .then(data => {
        if(data.length > 0 && data[0].id != ultimoId){
          ultimoId = data[0].id;
          const alertaDiv = document.getElementById('alerta-flutuante');
          alertaDiv.innerHTML = `⚠️ <strong>ALERTA:</strong> ${data[0].mensagem}`;
          alertaDiv.style.display = 'block';
          setTimeout(() => { alertaDiv.style.display = 'none'; }, 6000);
        }
      }).catch(e => console.log("Aguardando serviço de alertas..."));
  }

  setInterval(mostrarAlerta, 5000);
</script>

</body>
</html>