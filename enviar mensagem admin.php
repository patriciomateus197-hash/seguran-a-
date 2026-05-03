<?php
include("conexao.php");
session_start();

// Feedback
$feedback = "";

// Enviar mensagem
if(isset($_POST['enviar'])){
    $remetente = $_SESSION['usuario']; // Admin logado
    $destinatario = $_POST['destinatario'];
    $mensagem = $_POST['mensagem'];

    $sql = "INSERT INTO mensagens (remetente, destinatario, mensagem) 
            VALUES ('$remetente', '$destinatario', '$mensagem')";

    if(mysqli_query($con, $sql)){
        $feedback = "Mensagem enviada com sucesso!";
    } else {
        $feedback = "Erro ao enviar mensagem!";
    }
}

// Buscar últimas mensagens do admin
$usuario = $_SESSION['usuario'];
$sql_mensagens = "SELECT * FROM mensagens WHERE remetente='$usuario' OR destinatario='$usuario' ORDER BY id DESC";
$result_mensagens = mysqli_query($con, $sql_mensagens);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
    <title>Chat Admin</title>
    <style>
        /* Reset básico */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            padding: 50px 0;
        }

        .chat-container {
            background: #f9f9f9;
            width: 500px;
            max-height: 80vh;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            background: #007BFF;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        .chat-body {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column-reverse;
        }

        .message {
            max-width: 70%;
            padding: 12px 18px;
            margin: 8px 0;
            border-radius: 20px;
            position: relative;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .message.admin {
            background: #007BFF;
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 0;
        }

        .message.user {
            background: #e5e5ea;
            color: #333;
            align-self: flex-start;
            border-bottom-left-radius: 0;
        }

        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .chat-form {
            padding: 15px 20px;
            background: #f1f1f1;
            display: flex;
            gap: 10px;
        }

        .chat-form input, .chat-form textarea {
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: 0.3s;
        }

        .chat-form input:focus, .chat-form textarea:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }

        .chat-form button {
            background: #007BFF;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .chat-form button:hover {
            background: #0056b3;
        }

        .feedback {
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .success { 
            color: #155724;
         }
        .error { 
            color: #721c24;
     }

        /* Scroll bonito */
        .chat-body::-webkit-scrollbar { 
            width: 8px; 
    }
        .chat-body::-webkit-scrollbar-thumb { 
            background: rgba(0,0,0,0.2); 
            border-radius: 10px; 
        }
        .chat-body::-webkit-scrollbar-track {
             background: transparent;
             }
    </style>
</head>
<body>

<div class="chat-container">

    <div class="chat-header">Chat Admin</div>

    <?php if($feedback != ""): ?>
        <div class="feedback <?php echo (strpos($feedback,'sucesso')!==false) ? 'success' : 'error'; ?>">
            <?php echo $feedback; ?>
        </div>
    <?php endif; ?>

    <div class="chat-body">
        <?php while($msg = mysqli_fetch_assoc($result_mensagens)): ?>
            <?php 
                $tipo = ($msg['remetente'] == $usuario) ? 'admin' : 'user';
            ?>
            <div class="message <?php echo $tipo; ?>">
                <strong><?php echo $msg['remetente']; ?>:</strong> <?php echo $msg['mensagem']; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <form class="chat-form" method="POST">
        <input type="text" name="destinatario" placeholder="Destinatário" required>
        <textarea name="mensagem" rows="2" placeholder="Mensagem..." required></textarea>
        <button type="submit" name="enviar">Enviar</button>
    </form>

</div>

</body>
</html>