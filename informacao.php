<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Segurança Rodoviária</title>
<link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">

<style>
/* RESET */
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, sans-serif;
}

/* FUNDO */
body{
  min-height:100vh;
  background: url("imagens/rt1.jpg") no-repeat center center/cover;
  position:relative;
  color:#fff;
}

/* overlay escuro para melhorar leitura */
body::before{
  content:"";
  position:absolute;
  inset:0;
  background:rgba(0,0,0,0.65);
  z-index:0;
}

/* CONTEÚDO */
header, main, footer{
  position:relative;
  z-index:1;
}

/* HEADER */
header{
  text-align:center;
  padding:40px 20px 20px;
}

header h1{
  font-size:2.5rem;
  margin-bottom:10px;
  letter-spacing:1px;
}

header p{
  opacity:0.9;
  font-size:1.1rem;
}

/* GRID */
.container{
  max-width:1100px;
  margin:40px auto;
  padding:20px;
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
  gap:20px;
}

/* CARD */
.card{
  background:rgba(255,255,255,0.1);
  backdrop-filter:blur(10px);
  border:1px solid rgba(255,255,255,0.2);
  border-radius:15px;
  padding:20px;
  transition:0.3s;
  animation:fadeIn 0.8s ease;
}

.card:hover{
  transform:translateY(-5px);
  background:rgba(255,255,255,0.15);
}

.card h2{
  font-size:1.3rem;
  margin-bottom:10px;
  color:#00d4ff;
}

.card p{
  font-size:0.95rem;
  line-height:1.6;
  color:#eaeaea;
}

/* BOTÃO */
.btn{
  display:inline-block;
  margin-top:15px;
  padding:10px 18px;
  border:none;
  border-radius:10px;
  background:#00aaff;
  color:#fff;
  cursor:pointer;
  transition:0.3s;
  text-decoration:none;
}

.btn:hover{
  background:#0088cc;
  transform:scale(1.05);
}

/* FOOTER */
footer{
  text-align:center;
  padding:20px;
  font-size:0.9rem;
  opacity:0.8;
}

/* ANIMAÇÃO */
@keyframes fadeIn{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>

<header>
  <h1>Segurança Rodoviária</h1>
  <p>Informação, disciplina e responsabilidade nas estradas</p>
</header>

<main class="container">

  <div class="card">
    <h2>👮 Agentes de Trânsito</h2>
    <p>
      Os agentes de trânsito são responsáveis por garantir a ordem nas vias,
      fiscalizar infrações e proteger a vida dos cidadãos.
    </p>
  </div>

  <div class="card">
    <h2>🚦 Regras de Condução</h2>
    <p>
      Respeitar sinais, limites de velocidade e normas de circulação reduz acidentes
      e salva vidas diariamente.
    </p>
  </div>

  <div class="card">
    <h2>🚗 Infrações Rodoviárias</h2>
    <p>
      Excesso de velocidade, uso de telemóvel e condução sob álcool são as principais
      causas de acidentes graves.
    </p>
  </div>

  <div class="card">
    <h2>📡 Fiscalização</h2>
    <p>
      A fiscalização garante que todos cumpram a lei, promovendo segurança e
      responsabilidade nas estradas.
    </p>
  </div>

  <div class="card">
    <h2>🛑 Educação Rodoviária</h2>
    <p>
      A educação é essencial para formar condutores conscientes e reduzir comportamentos de risco.
    </p>
  </div>

  <div class="card">
    <h2>📊 Objetivo do Sistema</h2>
    <p>
      Este sistema ajuda no registo de infrações, controlo de agentes e melhoria da segurança rodoviária.
    </p>

    <a href="agente.php" class="btn">Entrar no Sistema</a>
  </div>

</main>

<footer>
  © 2026 Segurança Rodoviária - Sistema de Gestão de Trânsito
</footer>

</body>
</html>