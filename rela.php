<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
<title>Sistema de Relatórios</title>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  padding: 0;

  /*  FUNDO PROFISSIONAL */
  background:
    linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
    url("imagens/rt3.jpg");

  background-size: cover;
  background-position: center;
  background-attachment: fixed;

  color: #fff;
}

/*  HEADER */
header {
  background: rgba(13, 71, 161, 0.85);
  backdrop-filter: blur(8px);
  padding: 18px;
  text-align: center;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

/* CONTAINER */
.container {
  max-width: 900px;
  margin: 40px auto;
  padding: 20px;
}

/*  FORM CARD */
form {
  background: rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(10px);
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.3);

  animation: zoomIn 0.6s ease;
}

/* TÍTULO */
form h2 {
  color: #ffffff;
  margin-bottom: 15px;
}

/* INPUTS */
input, select, textarea {
  width: 100%;
  padding: 12px;
  margin-top: 10px;
  border: none;
  border-radius: 10px;
  outline: none;
  font-size: 15px;
  transition: 0.3s;
}

input:focus, select:focus, textarea:focus {
  transform: scale(1.02);
  box-shadow: 0 0 10px rgba(255,255,255,0.2);
}

/*  BOTÃO ENVIAR */
form button {
  width: 100%;
  padding: 12px;
  margin-top: 15px;
  border: none;
  border-radius: 10px;
  background: #0d47a1;
  color: white;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
}

form button:hover {
  background: #1565c0;
  transform: scale(1.03);
}

/* BOTÃO CANCELAR */
.btn {
  background: #ce1010;
  margin-top: 10px;
}

.btn:hover {
  background: #981b1b;
}

/*  ANIMAÇÃO */
@keyframes zoomIn {
  from { transform: scale(0.7); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}

/*RESPONSIVO */
@media (max-width: 768px){
  .container{
    margin: 20px;
  }
}
</style>
</head>

<body>

<header>
  <h2>Relatórios</h2>
</header>


<div class="container">
  <!-- FORMULÁRIO PARA ENVIAR RELATÓRIO -->
  <form id="formRelatorio" action="salvo.php" method="post">
       <h2 align="center">Faz o teu relatório</h2>
  <input type="text" name="nome" id="nomeAgente" placeholder="Nome do Agente" required><br><br>
  <select name="posto" id="posto" required>
      <option value="">função/posto</option>
      <option>Agente</option>
      <option>Supervisor</option>
      <option>Chefe de Operações</option>
    </select><br><br>
    <textarea id="descricao" name="descricao" placeholder="Descreva o que foi feito" required></textarea>
    <button type="submit">Enviar Relatório</button>

      <form action="">
      <button class="btn" type="submit" name="cancelar">Cancelar</button>
    </form>
  </form>
 

</div>




</body>
</html>