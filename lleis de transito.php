<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
  <title>Leis da Estrada</title>
  <style>
   body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  padding: 0;

  /* 🌄 fundo profissional */
  background:
    linear-gradient(rgba(0,0,0,0.70), rgba(0,0,0,0.70)),
    url("imagens/roupa.webp");

  background-size: cover;
  background-position: center;
  background-attachment: fixed;

  color: #fff;
}

/* 🔝 HEADER */
header {
  text-align: center;
  padding: 30px 15px;

  background: rgba(21, 50, 89, 0.85);
  backdrop-filter: blur(10px);

  box-shadow: 0 5px 20px rgba(0,0,0,0.4);
}

header h1 {
  margin: 0;
  font-size: 28px;
  letter-spacing: 1px;
}

header p {
  margin-top: 8px;
  opacity: 0.8;
}

/* 📦 MAIN */
main {
  max-width: 900px;
  margin: 40px auto;
  padding: 0 20px;
}

/* 📘 CARD MODERNO */
.law-card {
  background: rgba(255,255,255,0.07);
  backdrop-filter: blur(12px);

  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 16px;

  margin-bottom: 18px;
  overflow: hidden;

  transition: 0.3s;
  cursor: pointer;

  box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.law-card:hover {
  transform: translateY(-5px);
  border-color: rgba(255,255,255,0.25);
}

/* 🔷 TÍTULO */
.law-title {
  background: linear-gradient(90deg, #0066ff, #0044aa);
  color: white;

  padding: 16px 20px;
  font-size: 16px;
  font-weight: 600;
}

/* 📄 CONTEÚDO */
.law-content {
  padding: 18px 20px;
  display: none;

  color: #eaeaea;
  line-height: 1.6;

  animation: fadeIn 0.4s ease;
}

/* ativo */
.law-card.active .law-content {
  display: block;
}

/* ✨ animação */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* 🔘 BOTÃO VOLTAR */
button {
  padding: 12px 40px;
  border-radius: 25px;

  border: none;
  cursor: pointer;

  background: linear-gradient(135deg, #ffffff, #d9d9d9);
  color: #222;

  font-weight: 600;

  display: block;
  margin: 30px auto 0 auto;

  transition: 0.3s;
}

button:hover {
  background: linear-gradient(135deg, #0066ff, #003399);
  color: white;

  transform: scale(1.05);
}

/* 📱 RESPONSIVO */
@media (max-width: 768px){
  main{
    margin: 20px auto;
  }

  header h1{
    font-size: 22px;
  }
}

  </style>
</head>
<body>

  <header>
    <h1>Leis de Trânsito</h1>
    <p>Conheça as principais regras da estrada</p>
  </header>

  <main>
    <div class="law-card" onclick="toggleLaw(this)">
      <div class="law-title">Artigo 1: Limite de Velocidade</div>
      <div class="law-content">
        É obrigatório respeitar os limites de velocidade nas vias urbanas e estradas interurbanas, sendo a velocidade máxima de 60 km/h em zonas urbanas e 120 km/h nas autoestradas, salvo indicação contrária.
      </div>
    </div>

    <div class="law-card" onclick="toggleLaw(this)">
      <div class="law-title">Artigo 2: Uso do Cinto de Segurança</div>
      <div class="law-content">
        Todos os ocupantes do veículo devem usar cinto de segurança, inclusive no banco traseiro. O não cumprimento desta regra implica multa e pontuação na carteira.
      </div>
    </div>

    <div class="law-card" onclick="toggleLaw(this)">
      <div class="law-title">Artigo 3: Proibição de Uso de Celular</div>
      <div class="law-content">
        É proibido utilizar dispositivos móveis enquanto se conduz, exceto se o veículo estiver parado ou utilizando sistema mãos-livres.
      </div>
    </div>


  
 <div class="law-card" onclick="toggleLaw(this)">
      <div class="law-title">Artigo 4: Condução Sob Efeito de Álcool</div>
      <div class="law-content">
        É proibida a condução de veículos sob influência de álcool ou drogas. O limite legal de álcool no sangue é 0,5 g/l. Infrações podem resultar em multa, detenção e suspensão da carta de condução.
      </div>
    </div>


    <div class="law-card" onclick="toggleLaw(this)">
      <div class="law-title">Artigo 5: Sinais de Trânsito</div>
      <div class="law-content">
        O condutor deve respeitar todos os sinais de trânsito verticais, horizontais e luminosos, incluindo placas de pare, cedência de passagem e semáforos.
      </div>
    </div>

   <form action="agente.php" method="post">
    <button>VOLTAR</button>
   </form>
  </main>


  <script>
    function toggleLaw(card) {
      card.classList.toggle('active');
    }
  </script>

</body>
</html>