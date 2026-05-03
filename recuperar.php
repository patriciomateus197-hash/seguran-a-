<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
<title>Recuperar senha</title>

<style>
body{
  margin:0;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  font-family:'Poppins', Arial, sans-serif;
  background: url(imagens/night.jpg) no-repeat center center/cover;
}

/* ESCURECIMENTO DO FUNDO */
body::before{
  content:"";
  position:absolute;
  top:0; left:0;
  width:100%; height:100%;
  background: rgba(0,0,0,0.55);
}

/* CARD */
.login-box{
  position:relative;
  width:420px;
  padding:40px;
  border-radius:20px;
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  box-shadow: 0 20px 50px rgba(0,0,0,0.4);
  border: 1px solid rgba(255,255,255,0.15);
  animation: zoomIn 0.6s ease;
  z-index:1;
  text-align:center;
}

/* ICON */
.login-box img{
  width:70px;
  margin-bottom:10px;
}

/* TITULO */
.login-box h2{
  color:#fff;
  margin-bottom:20px;
  font-size:22px;
}

/* INPUTS */
.login-box input{
  width:100%;
  padding:14px;
  margin-top:12px;
  border:none;
  border-radius:10px;
  outline:none;
  background: rgba(255,255,255,0.15);
  color:#fff;
  font-size:14px;
  transition:0.3s;
}

.login-box input::placeholder{
  color:#ddd;
}

.login-box input:focus{
  background: rgba(255,255,255,0.25);
  transform: scale(1.02);
}

/* BOTÃO */
.login-box button{
  width:100%;
  padding:14px;
  margin-top:20px;
  background: linear-gradient(135deg,#facc15,#eab308);
  color:#000;
  border:none;
  border-radius:10px;
  font-size:16px;
  font-weight:bold;
  cursor:pointer;
  transition:0.3s;
}

.login-box button:hover{
  transform: scale(1.05);
  box-shadow:0 10px 20px rgba(250,204,21,0.4);
}

/* LINK */
.al{
  display:block;
  margin-top:15px;
  color:#fff;
  text-decoration:none;
  font-size:13px;
  opacity:0.8;
}

.al:hover{
  opacity:1;
  text-decoration:underline;
}

/* ANIMAÇÕES */
@keyframes zoomIn{
  from{transform:scale(0.7); opacity:0;}
  to{transform:scale(1); opacity:1;}
}

/* RESPONSIVO */
@media(max-width:500px){
  .login-box{
    width:90%;
    padding:30px;
  }
}
</style>
</head>

<body>

<div class="login-box">

  <img src="imagens/user_50px.png" alt="">
  <h2>Recuperar Senha</h2>

  <form action="gerar_codigo.php" method="POST">

    <input type="text" name="identificacao"
           placeholder="Número de identificação (Agt-00000)"
           pattern="Agt-[0-9]{5}" maxlength="9" required>



    <button type="submit">Enviar</button>

  </form>

  <a class="al" href="login de conta.php">Voltar ao login</a>

</div>

</body>
</html>