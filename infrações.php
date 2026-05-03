
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="imagens/icons8_ok.ico" type="image/x-icon">
    <title>Agente de Trânsito</title>
    <style>
       body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;

    /*  IMAGEM + MELHOR VISIBILIDADE */
    background: 
        linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url("imagens/rt6.jpg");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;

    color: #fff;
}
/*  HEADER */
header {
    background: rgba(0, 68, 204, 0.9);
    color: white;
    padding: 5px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

/* NAV */
nav {
    background: rgba(0, 102, 255, 0.9);
    padding: 0px;
    text-align: center;
}

nav a {
    color: white;
    margin: 0 15px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

nav a:hover {
    color: #ffdd57;
}

/*  FORM CARD */
.form-section {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    max-width: 650px;
    margin: 40px auto;
    animation: zoomIn 0.6s ease;
}
/* TÍTULO */
h2 {
    text-align: center;
    color: #ffffff;
    margin-bottom: 20px;
}

/* CAMPOS */
input, select, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0 15px 0;
    border: none;
    border-radius: 10px;
    outline: none;
    font-size: 15px;
    transition: 0.3s;
}

input:focus, select:focus, textarea:focus {
    transform: scale(1.02);
    box-shadow: 0 0 10px rgba(255,255,255,0.3);
}

/*  BOTÃO PRINCIPAL */
button {
    width: 100%;
    padding: 12px;
    background: #0044cc;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #003399;
    transform: scale(1.03);
}

/*  BOTÃO CANCELAR */
.btn {
    background: #cc0000;
    margin-top: 10px;
}

.btn:hover {
    background: #981b1b;
}

/*  MENSAGEM */
#mensagem {
    text-align: center;
    margin-top: 10px;
}

/* ✨ ANIMAÇÃO */
@keyframes zoomIn {
    from { transform: scale(0.7); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

/*  RESPONSIVO */
@media (max-width: 768px){
    .form-section{
        margin: 20px;
        padding: 20px;
    }
}

    </style>
</head>
<body>

    <header>
        <h1>Agente de Trânsito</h1>
    </header>

    <nav>
        <a href="agente.php">VOLTAR</a>
     
    </nav>

    <main>
        

        <section id="registrar" class="form-section">
            <h2 align="center">Registrar Infração</h2>
            <form id="infracaoForm" action="salv.php" method="post">
                <label for="nomeMotorista">Nome do Motorista:</label>
                <input type="text" name="nome" id="nomeMotorista" required>

                <label for="placa">Placa do Veículo:</label>
                <input type="text" name="placa" id="placa" required>

                <label for="infracao">Tipo de Infração:</label>
                <select id="infracao" name="infracao" required>
                    <option value="">Selecione</option>
                    <option value="excesso_velocidade">Excesso de Velocidade</option>
                    <option value="estacionamento">Estacionamento Indevido</option>
                    <option value="sem_cinto">Sem Cinto de Segurança</option>
                    <option value="consumo álcool">consumo de álcool</option>
                </select>
                
                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao" rows="4" placeholder="Detalhes da infração..."   maxlength="30"></textarea>
                
                  <label for="agente">Nome do agente:</label>
                <input type="text" name="agente" id="agente" required>


                <button type="submit">Registrar</button>
            </form>
               <form action="">
               <button class="btn" type="submit" name="cancelar">Cancelar</button>
                   </form>
            <p id="mensagem"></p>
        </section>

        <section id="consultar">
          
        </section>
    </main>

</body>
</html>
