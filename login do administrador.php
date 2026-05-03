<?php
session_start();
include("conexao.php");

$erro = "";

if(isset($_POST['usuario']) && isset($_POST['senha'])){

    $usuario = trim($_POST['usuario']);
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM administrador WHERE usuario=? AND senha=? LIMIT 1";

    $stmt = mysqli_prepare($con, $sql);

    if($stmt){

        mysqli_stmt_bind_param($stmt, "ss", $usuario, $senha);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if($dados = mysqli_fetch_assoc($resultado)){

            // 🔐 sessão mais segura e sem conflito
            $_SESSION['admin_id'] = $dados['id'];
            $_SESSION['admin_user'] = $dados['usuario'];
            $_SESSION['tipo'] = "admin";

            header("Location: administrador.php");
            exit();

        } else {
            $erro = "❌ Usuário ou senha incorretos!";
        }

        mysqli_stmt_close($stmt);

    } else {
        $erro = "❌ Erro na preparação da consulta!";
    }
}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
<title>Login do Administrador</title>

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

/* escurecimento profissional do fundo */
body::before{
  content:"";
  position:absolute;
  top:0; left:0;
  width:100%; height:100%;
  background: rgba(0,0,0,0.55);
}

/* LOGIN CARD */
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
  filter: drop-shadow(0 5px 10px rgba(0,0,0,0.4));
}

/* TITULO */
.login-box h2{
  color:#fff;
  margin-bottom:20px;
  font-size:22px;
  letter-spacing:1px;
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

/* ERRO */
.error{
  color:#ff4d4d;
  text-align:center;
  margin-top:15px;
  font-weight:bold;
  animation:shake 0.4s;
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

@keyframes shake{
  0%{transform:translateX(0);}
  25%{transform:translateX(-5px);}
  50%{transform:translateX(5px);}
  75%{transform:translateX(-5px);}
  100%{transform:translateX(0);}
}
</style>
</head>

<body>

<div class="login-box">
  <form action="" method="POST">
  <img src="imagens/user_50px.png" alt="">
  <h2>Login do Administrador</h2>

  <input type="text" id="usuario"  name="usuario" placeholder="Nome do admin" required><br><br>
  <input type="password" id="senha" name="senha" placeholder="Senha" required>

  <button onclick="login()">Entrar</button>
  </form>
  <?php if($erro != ""){ echo "<p class='error'>$erro</p>"; } ?>
</div>

</body>
</html>
