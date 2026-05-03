<?php
session_start();
include("conexao.php");

$erro = "";
$tentativas = "";

if(isset($_POST['usuario']) && isset($_POST['senha'])){

    $usuario = trim($_POST['usuario']);
    $senha = $_POST['senha'];

    $agora = date("Y-m-d H:i:s");

    // 🔴 1. PRIMEIRO: tenta ADMIN
    $sqlAdmin = "SELECT * FROM administrador WHERE usuario=? LIMIT 1";
    $stmtAdmin = mysqli_prepare($con, $sqlAdmin);

    if($stmtAdmin){

        mysqli_stmt_bind_param($stmtAdmin, "s", $usuario);
        mysqli_stmt_execute($stmtAdmin);
        $resultAdmin = mysqli_stmt_get_result($stmtAdmin);

        if($dados = mysqli_fetch_assoc($resultAdmin)){

            // 🚫 BLOQUEIO PELO ADMIN (AQUI ESTÁ O QUE PEDISTE)
            if(isset($dados['bloqueado']) && $dados['bloqueado'] == 1){
                $erro = "🚫 A tua conta foi bloqueada pelo administrador!";
            }
            else {

                // 🔒 bloqueio por tentativas
                if(!empty($dados['bloqueado_ate']) && $dados['bloqueado_ate'] > $agora){

                    $erro = "⏳ Tenta novamente em alguns segundos (ADMIN bloqueado).";

                } else {

                    if($senha == $dados['senha']){

                        // ✔ login OK → reset
                        mysqli_query($con, "UPDATE administrador SET tentativas=0, bloqueado_ate=NULL WHERE id=".$dados['id']);

                        $_SESSION['admin_id'] = $dados['id'];
                        $_SESSION['admin_user'] = $dados['usuario'];
                        $_SESSION['tipo'] = "admin";

                        session_regenerate_id(true); // 🔐 segurança extra

                        header("Location: administrador.php");
                        exit();

                    } else {

                        // ❌ senha errada
                        $tentativas = $dados['tentativas'] + 1;

                        if($tentativas >= 3){

                            $bloqueio = date("Y-m-d H:i:s", strtotime("+30 seconds"));

                            mysqli_query($con, "
                                UPDATE administrador 
                                SET tentativas=0, bloqueado_ate='$bloqueio' 
                                WHERE id=".$dados['id']
                            );

                            $erro = "🚫 Muitas tentativas! Tenta novamente em 30 segundos.";

                        } else {

                            mysqli_query($con, "
                                UPDATE administrador 
                                SET tentativas=$tentativas 
                                WHERE id=".$dados['id']
                            );

                            $erro = "❌ Senha errada. Tentativa $tentativas de 3.";
                        }
                    }
                }
            }
        }

        mysqli_stmt_close($stmtAdmin);
    }

    // 🟢 2. DEPOIS: tenta USUÁRIO NORMAL
    if(empty($erro)){

        $sqlUser = "SELECT * FROM cadastro WHERE usuario=? LIMIT 1";
        $stmtUser = mysqli_prepare($con, $sqlUser);

        if($stmtUser){

            mysqli_stmt_bind_param($stmtUser, "s", $usuario);
            mysqli_stmt_execute($stmtUser);
            $resultUser = mysqli_stmt_get_result($stmtUser);

            if($dados = mysqli_fetch_assoc($resultUser)){

                // 🚫 BLOQUEIO PELO ADMIN (AGENTE)
                if(isset($dados['bloqueado']) && $dados['bloqueado'] == 1){
                    $erro = "🚫 A tua conta foi bloqueada pelo administrador!";
                }
                else {

                    // 🔒 bloqueio por tentativas
                    if(!empty($dados['bloqueado_ate']) && $dados['bloqueado_ate'] > $agora){

                        $erro = "⏳ Tenta novamente em alguns segundos.";

                    } else {

                        if($senha == $dados['senha']){

                            // ✔ login OK → reset
                            mysqli_query($con, "UPDATE cadastro SET tentativas=0, bloqueado_ate=NULL WHERE id=".$dados['id']);

                            $_SESSION['user_id'] = $dados['id'];
                            $_SESSION['user_name'] = $dados['usuario'];
                            $_SESSION['tipo'] = "usuario";

                            session_regenerate_id(true); // 🔐 segurança

                            header("Location: agente.php");
                            exit();

                        } else {

                            $tentativas = $dados['tentativas'] + 1;

                            if($tentativas >= 3){

                                $bloqueio = date("Y-m-d H:i:s", strtotime("+30 seconds"));

                                mysqli_query($con, "
                                    UPDATE cadastro 
                                    SET tentativas=0, bloqueado_ate='$bloqueio' 
                                    WHERE id=".$dados['id']
                                );

                                $erro = "🚫 Muitas tentativas! Tenta novamente em 30 segundos.";

                            } else {

                                mysqli_query($con, "
                                    UPDATE cadastro 
                                    SET tentativas=$tentativas 
                                    WHERE id=".$dados['id']
                                );

                                $erro = "❌ Senha errada. Tentativa $tentativas de 3.";
                            }
                        }
                    }
                }

            } else {
                $erro = "❌ Usuário ou senha incorretos!";
            }

            mysqli_stmt_close($stmtUser);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
<title>Login de conta</title>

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
  <img src="imagens/user_50px.png"alt=""><br>
  <h2>Iniciar Sessão</h2>
<form action="" method="POST"><br><br>

  <input type="text" id="usuario" name="usuario" placeholder="Nome do Usuário" required><br><br>
  <input type="password" id="senha" name="senha" placeholder=" Insira a sua Senha" required><br>
  <button type="submit">Entrar</button>
   
 </form><br><br>



  <a class="al" href="recuperar.php">esquece a senha!</a>


  <?php if($erro != ""){ echo "<p class='error'>$erro</p>"; } ?>
</div>


</body>
</html>
