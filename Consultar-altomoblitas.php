<?php
session_start(); // 🔹 Sempre no topo

// 🔹 Verificar se usuário está logado
(!isset($_SESSION['user_id']) || $_SESSION['tipo'] != "usuario")
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
<title>Segurança Rodoviária</title>
<style>/* RESET */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

/* 🌄 FUNDO PROFISSIONAL */
body {
  font-family: 'Segoe UI', sans-serif;

  background: 
    linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
    url("imagens/transito.jpg");

  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;

  min-height: 100vh;

  display: flex;
  flex-direction: column;
  align-items: center;

  color: #fff;
}

/* 🔝 HEADER MODERNO */
header {
  width: 100%;
  background: rgba(0, 51, 102, 0.85);
  backdrop-filter: blur(8px);
  padding: 15px 30px;

  display: flex;
  justify-content: space-between;
  align-items: center;

  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

header h1 {
  font-size: 26px;
  letter-spacing: 1px;
}

header .agente {
  font-size: 18px;
  font-weight: bold;
}

/* 🧠 TÍTULO */
h1 {
  margin-top: 40px;
  font-size: 2.2em;
  text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
}

/* 🔎 SEARCH BOX */
.search-container {
  position: relative;
  width: 90%;
  max-width: 650px;
  margin-top: 30px;

  animation: zoomIn 0.6s ease;
}

/* INPUT */
.search-container input {
  width: 100%;
  padding: 16px 20px;
  border-radius: 50px;
  border: none;
  outline: none;

  font-size: 16px;

  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  transition: 0.3s;
}

.search-container input:focus {
  transform: scale(1.02);
}

/* BOTÃO */
.search-container button {
  position: absolute;
  right: 6px;
  top: 50%;
  transform: translateY(-50%);

  background: #e74c3c;
  border: none;
  padding: 12px 16px;
  border-radius: 50%;

  cursor: pointer;
  transition: 0.3s;
}

.search-container button:hover {
  background: #c0392b;
  transform: translateY(-50%) scale(1.1);
}

/* 📦 RESULTADOS */
.results {
  width: 90%;
  max-width: 650px;
  margin-top: 30px;

  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(10px);

  border-radius: 15px;
  padding: 20px;

  animation: fadeIn 0.8s ease;
}

/* ITEM */
.result-item {
  padding: 12px;
  border-bottom: 1px solid rgba(255,255,255,0.2);
  cursor: pointer;
  transition: 0.3s;
}

.result-item:hover {
  background: rgba(255,255,255,0.15);
  transform: translateX(10px);
}

/* ✨ ANIMAÇÕES */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes zoomIn {
  from { transform: scale(0.7); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}

/* 📱 RESPONSIVO */
@media (max-width: 768px){
  header{
    flex-direction: column;
    text-align: center;
    gap: 5px;
  }

  h1{
    font-size: 1.8em;
  }
}
</style>
</head>
<body>

<header>
      <h1>Secuity RODO</h1>
      <div class="agente">Agente:<?php echo $_SESSION['user_name']; ?></div>
</header>
  <form action="buscar.php" method="GET">
<h1> Pesquisar Altomoblitas</h1>

<div class="search-container">
  <input type="text" id="search" name="nome" placeholder="Pesquisar automobilistas..." required>
  <button onclick="searchDriver()">🔍</button>
</div>
</form>
</body>
</html>
