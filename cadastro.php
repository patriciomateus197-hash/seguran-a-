<?php
session_start();
include("conexao.php"); // conexão com banco

$erro = "";
$sucesso = "";

// Se o botão cancelar foi clicado
if(isset($_POST['cancelar'])){
    header("Location: cadastro.php"); // ou qualquer página que queira redirecionar
    exit(); // interrompe o resto do código
}

// Verifica se o formulário foi enviado
if(isset($_POST['nome'], $_POST['identificacao'], $_POST['posto'], $_POST['sexo'], $_POST['usuario'], $_POST['senha'])){

    $nome = $_POST['nome'];
    $identificacao = $_POST['identificacao'];
    $posto = $_POST['posto'];
    $sexo = $_POST['sexo'];
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha']; // você pode usar md5($senha) se o banco estiver criptografado

    // 1️⃣ Verifica se o número de identificação já existe
    $sql_check = "SELECT * FROM cadastro WHERE identificacao=? LIMIT 1";
    $stmt_check = mysqli_prepare($con, $sql_check);
    if(!$stmt_check){
        die("Erro no prepare: " . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt_check, "s", $identificacao);
    mysqli_stmt_execute($stmt_check);
    $res_check = mysqli_stmt_get_result($stmt_check);

    if(mysqli_num_rows($res_check) > 0){
        $erro = " ❌ Número de identificação já cadastrado!";
    } else {
        // 2️⃣ Insere no banco
        $sql_insert = "INSERT INTO cadastro (nome, identificacao, posto, sexo, usuario, senha) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = mysqli_prepare($con, $sql_insert);
        if(!$stmt_insert){
            die("Erro no prepare: " . mysqli_error($con));
        }

        mysqli_stmt_bind_param($stmt_insert, "ssssss", $nome, $identificacao, $posto, $sexo, $usuario, $senha);

        if(mysqli_stmt_execute($stmt_insert)){
            $sucesso = " ✅ Cadastro realizado com sucesso! Você será redirecionado para login em 3 segundos.";
            header("refresh:3;url=login de conta.php");
        } else {
            $erro = "Erro ao cadastrar usuário!";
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
<title>Cadastro de Agente</title>

<style>
body{
  margin:0;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  font-family:'Poppins', sans-serif;
  background: linear-gradient(135deg, #0f172a, #1e3a8a);
  background-image:url(imagens/agentes.jpg);
  background-size:cover;
  background-position:center;
}

/* CARD PRINCIPAL */
.box{
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(10px);
  width:500px;
  padding:35px;
  border-radius:18px;
  box-shadow:0 20px 40px rgba(0,0,0,0.4);
  animation: zoomIn 0.8s ease;
  color:white;
}

/* TÍTULO */
.box h2{
  text-align:center;
  margin-bottom:20px;
  color:#facc15;
  font-size:26px;
  letter-spacing:1px;
}

/* LABEL */
label{
  margin-top:10px;
  display:block;
  font-size:13px;
  color:#e2e8f0;
}

/* INPUTS */
input, select{
  width:100%;
  padding:12px;
  margin-top:6px;
  border-radius:10px;
  border:none;
  outline:none;
  background: rgba(26, 11, 11, 0.15);
  color:white;
  transition:0.3s;
}

option {
  background: white;
  color: #0f172a;
}

input:focus, select:focus{
  background: rgba(255,255,255,0.25);
  transform: scale(1.02);
}

/* BOTÃO CADASTRAR */
button{
  width:100%;
  padding:12px;
  margin-top:20px;
  background: #facc15;
  color:#0f172a;
  border:none;
  border-radius:10px;
  font-size:16px;
  font-weight:bold;
  cursor:pointer;
  transition:0.3s;
}

button:hover{
  background:#eab308;
  transform: scale(1.03);
}

/* BOTÃO CANCELAR */
.btn{
  width:100%;
  padding:12px;
  margin-top:10px;
  background:#ef4444;
  color:white;
  border:none;
  border-radius:10px;
  font-size:16px;
  cursor:pointer;
  transition:0.3s;
}

.btn:hover{
  background:#b91c1c;
  transform: scale(1.03);
}

/* MENSAGENS */
.error{
  color:#f87171;
  text-align:center;
  margin-top:10px;
  font-weight:bold;
}

.success{
  color:#34d399;
  text-align:center;
  margin-top:10px;
  font-weight:bold;
}

/* ANIMAÇÃO */
@keyframes zoomIn{
  from{transform:scale(0.7); opacity:0;}
  to{transform:scale(1); opacity:1;}
}

/* RESPONSIVO */
@media(max-width:600px){
  .box{
    width:90%;
  }
}
</style>
</head>

<body>

<div class="box">

<h2>Cadastro de Agente</h2>

<form action="" method="post">

    <label>Nome Completo</label>
    <input type="text" name="nome" placeholder="Nome completo" required>

    <label>Número de Identificação</label>
    <input type="text" name="identificacao" placeholder="Agt-12345" pattern="Agt-[0-9]{5}" required>

    <label>Posto / Função</label>
    <select name="posto" required>
        <option value="">Selecione</option>
        <option>Agente</option>
        <option>Supervisor</option>
        <option>Chefe de Operações</option>
    </select>

    <label>Sexo</label>
    <select name="sexo" required>
        <option value="">Selecione</option>
        <option>Masculino</option>
        <option>Feminino</option>
    </select>

    <label>Usuário</label>
    <input type="text" name="usuario" placeholder="Usuário" required>

    <label>Senha</label>
    <input type="password" name="senha" placeholder="Senha" required>

    <button type="submit">Cadastrar</button>
</form>

<form method="post">
    <button class="btn" type="submit" name="cancelar">Cancelar</button>
</form>

<?php if($erro != ""){ echo "<p class='error'>$erro</p>"; } ?>
<?php if($sucesso != ""){ echo "<p class='success'>$sucesso</p>"; } ?>

</div>

</body>
</html>