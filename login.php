<?php
session_start(); // iniciar sessão

// Conexão com o banco
$ligacao = new mysqli("localhost", "root", "", "sistema_rodo");
if ($ligacao->connect_error) {
    die("Erro de conexão: " . $ligacao->connect_error);
}

// Recebe dados do formulário
$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

// Consulta no banco para verificar usuário
$sql = "SELECT * FROM cadastro WHERE usuario='$usuario' AND senha='$senha' LIMIT 1";
$resultado = $ligacao->query($sql);

if ($resultado->num_rows == 1){
    // Usuário encontrado, inicia sessão
    $dados = $resultado->fetch_assoc();
    $_SESSION['id'] = $dados['id'];
    $_SESSION['usuario'] = $dados['usuario'];
       // 🔹 Guardar dados na sessão
    $_SESSION['usuario'] = $dados['usuario']; // login
    // Redireciona para página do agente
    header("Location: agente.php");
    exit();
// ... código de login

} else {
    // Usuário não encontrado
    echo '<p style="color: red; 
    font-weight: bold; background-color: #ffe0e0;
     padding: 10px; border: 1px solid red; 
     margin-left:40%;
     margin-top:20%;
     font-size:30px;                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
    border-radius: 5px; width: fit-content;">Usuário ou senha incorretos!</p>';
}
$ligacao->close();
?>