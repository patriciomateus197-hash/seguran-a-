<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security RODO | Inteligência em Segurança</title>
    <link rel="icon" href="imagens/vida.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --cor-primaria: #020617;
            --cor-destaque: #fbbf24;
            --cor-brilho: rgba(251, 191, 36, 0.4);
            --cor-superficie: #0f172a;
            --fundo-cartao: rgba(30, 41, 59, 0.7);
            --texto-prata: #94a3b8;
            --transicao-suave: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }

        * {
             margin: 0;
         padding: 0;
          box-sizing: border-box; 
          font-family: 'Plus Jakarta Sans', sans-serif; 
          scroll-behavior: smooth;
         }
        
        body { 
            background: var(--cor-primaria); 
            color: #f8fafc; 
            overflow-x: hidden;
            background-image: radial-gradient(circle at 0% 0%, #1e293b 0%, transparent 50%),
                              radial-gradient(circle at 100% 100%, #0f172a 0%, transparent 50%);
        }

        /* NAVEGAÇÃO */
        .barra-navegacao {
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 10%; height: 90px;
            background: rgba(20, 28, 62, 0.95);
            backdrop-filter: blur(15px);
            position: fixed; width: 100%; top: 0; z-index: 2000;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .logotipo {
             font-size: 24px; 
             font-weight: 800; 
             color: white;
              text-decoration: none; 
              display: flex;
               align-items: center;
                gap: 8px; 
            }
        .logotipo span { 
            color: var(--cor-destaque); 
        }

        .lista-menu {
             display: flex; 
             gap: 40px; 
             list-style: none; 
             align-items: center; 
            }
        .lista-menu a { 
            text-decoration: none; 
            color: white;
             font-size: 14px; 
             font-weight: 600; 
             transition: var(--transicao-suave);
              opacity: 0.7; 
            }
        .lista-menu a:hover { 
            opacity: 1; 
            color: var(--cor-destaque); 
        }

        /* DROPDOWN PORTAL */
        .item-com-dropdown { 
            position: relative;
             height: 90px; 
             display: flex; 
             align-items: center;
             }
        .botao-portal { 
            background: rgba(251, 191, 36, 0.1); 
            border: 1px solid var(--cor-destaque); 
            color: var(--cor-destaque) !important;
             padding: 10px 22px;
              border-radius: 12px;
               opacity: 1 !important;
             }
        
        .dropdown-portal {
            position: absolute;
             top: 80px; 
             right: 0;
              width: 240px;
               background: var(--cor-superficie);
            border: 1px solid rgba(251, 191, 36, 0.3); 
            border-radius: 15px; padding: 10px 0;
            opacity: 0; 
            visibility: hidden;
             transform: translateY(15px); 
             transition: all 0.3s ease;
              z-index: 2100;
        }
        .item-com-dropdown:hover .dropdown-portal {
             opacity: 1;
              visibility: visible; 
              transform: translateY(0); 
            }
        .dropdown-portal a {
             display: block; 
             padding: 14px 20px; 
             color: #f8fafc !important; 
             border-bottom: 1px solid rgba(255,255,255,0.05); 
            }
        .dropdown-portal a:hover { 
            background: rgba(251, 191, 36, 0.15);
             color: var(--cor-destaque) !important; 
             padding-left: 28px; 
            }

        /* HERO SECTION */
        .sessao-principal { 
            display: flex;
             min-height: 100vh; 
             align-items: center; 
             padding: 120px 10% 50px;
              gap: 60px;
             }
        .info-principal { 
            flex: 1; 
        }
        .info-principal h1 { 
            font-size: 4rem;
             font-weight: 800; 
             line-height: 1.1;
              margin-bottom: 25px;
             }
        .info-principal span {
             color: var(--cor-destaque);
             }
        
        .visual-principal {
             flex: 1.3; 
             height: 550px;
              position: relative; 
              border-radius: 40px; 
              overflow: hidden;
               box-shadow: 0 40px 80px rgba(0,0,0,0.6);
                border: 1px solid rgba(255,255,255,0.1); 
            }
        .container-slides img {
             position: absolute; 
             width: 100%; 
             height: 100%; 
             object-fit: cover;
              opacity: 0; 
              transition: opacity 1.2s ease; 
              transform: scale(1.1); 
            }
        .container-slides img.ativo {
             opacity: 1;
              transform: scale(1);
             }

        /* EFEITO DE REVEAL (ANIMAÇÃO AO ROLAR) */
        .revelar { 
            opacity: 0; 
            transform: translateY(50px); 
            transition: all 1s ease-out;
         }
        .revelar.ativo {
             opacity: 1;
              transform: translateY(0);
             }

        /* SEÇÃO ESTATÍSTICAS */
        .sessao-stats {
             padding: 80px 10%; 
             display: grid; 
             grid-template-columns: repeat(4, 1fr); 
             gap: 20px; 
             background: rgba(15, 23, 42, 0.5);
              text-align: center; 
            }
        .stat-item h2 {
             font-size: 3rem; 
             color: var(--cor-destaque); 
             margin-bottom: 5px; 
            }
        .stat-item p {
             color: var(--texto-prata); 
             font-size: 0.9rem;
              text-transform: uppercase; 
              letter-spacing: 2px;
             }

        /* SEÇÃO TECNOLOGIA (NOVO CONTEÚDO) */
        .sessao-tecnologia { 
            padding: 100px 10%; 
            display: flex; 
            align-items: center; 
            gap: 80px;
         }
        .texto-tec {
             flex: 1;
             }
        .texto-tec h2 {
             font-size: 2.5rem;
              margin-bottom: 20px;
             }
        .lista-tec {
             list-style: none; 
            }
        .lista-tec li { 
            margin-bottom: 20px;
             display: flex; 
             gap: 15px;
              align-items: flex-start;
             }
        .lista-tec i { 
            color: var(--cor-destaque); 
            font-size: 1.5rem;
         }

        /* CARDS */
        .sessao-cards { 
            padding: 100px 10%; }

        .grade-cards {
             display: grid;
              grid-template-columns: repeat(3, 1fr);
               gap: 30px; 
            }
        .cartao-premium { 
            background: var(--fundo-cartao); 
            border-radius: 32px; 
            border: 1px solid rgba(255,255,255,0.05); 
            overflow: hidden;
             transition: var(--transicao-suave); 
            }
        .cartao-premium:hover {
             transform: translateY(-15px) scale(1.02);
              border-color: var(--cor-destaque); 
              box-shadow: 0 30px 60px rgba(0,0,0,0.4);
             }
        .imagem-cartao { 
            width: 100%; 
            height: 220px;
             object-fit: cover;
             }
        .corpo-cartao {

             padding: 35px; 
            }

        /* RODAPÉ */
        footer { 
            background: #010409; 
            padding: 100px 10% 50px;
             border-top: 1px solid rgba(255,255,255,0.05);
             }
        .grade-rodape { 
            display: grid; 
            grid-template-columns: 2fr 1fr 1fr 1fr; 
            gap: 50px; 
            margin-bottom: 50px; 
        }
        .col-rodape h3 { 
            color: var(--cor-destaque);
             margin-bottom: 25px;
             }
        .col-rodape ul { 
            list-style: none;
         }
        .col-rodape ul li {
             margin-bottom: 12px;
              color: var(--texto-prata); 
              font-size: 14px; 
            }

        @media (max-width: 1000px) {
            .sessao-principal, .sessao-tecnologia { 
                flex-direction: column; 
                text-align: center;
             }
            .sessao-stats, .grade-cards, .grade-rodape {
                 grid-template-columns: 1fr;
                 }
            .visual-principal { 
                width: 100%;
                 height: 350px;
                 }
        }
        

    .menu-toggle {
    display: none;
    font-size: 28px;
    cursor: pointer;
    color: white;
}

















/* ===== MENU MOBILE ===== */
@media (max-width: 900px){

    .menu-toggle{
        display:block;
    }

    .lista-menu{
        position:absolute;
        top:90px;
        right:0;
        width:100%;
        background:#020617;
        flex-direction:column;
        align-items:center;
        gap:20px;
        padding:20px 0;

        /* escondido */
        display:none;
    }

    .lista-menu.show{
        display:flex;
        animation: slideDown 0.3s ease;
    }

    .lista-menu li{
        width:100%;
        text-align:center;
    }

    .item-com-dropdown{
        height:auto;
        flex-direction:column;
    }

    /* DROPDOWN MOBILE */
    .dropdown-portal{
        position:static;
        width:100%;
        opacity:1;
        visibility:visible;
        transform:none;
        display:none;
        border:none;
        background:#0f172a;
    }

    .item-com-dropdown.active .dropdown-portal{
        display:block;
    }

    /* HERO RESPONSIVO */
    .sessao-principal{
        flex-direction:column;
        text-align:center;
    }

    .info-principal h1{
        font-size:2.2rem;
    }

    .visual-principal{
        width:100%;
        height:320px;
    }

    /* TECNOLOGIA */
    .sessao-tecnologia{
        flex-direction:column;
        text-align:center;
    }

    /* GRID */
    .sessao-stats{
        grid-template-columns:1fr;
    }

    .grade-cards{
        grid-template-columns:1fr;
    }

    .grade-rodape{
        grid-template-columns:1fr;
        text-align:center;
    }
}

/* animação suave */
@keyframes slideDown{
    from{
        opacity:0;
        transform:translateY(-10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
@media (max-width: 900px){

    .dropdown-portal{
        display:none;
        position:static;
        width:100%;
    }

    .item-com-dropdown.active .dropdown-portal{
        display:block;
    }
}

    </style>
</head>
<body>

<nav class="barra-navegacao">
    <a href="#" class="logotipo">SECURITY<span>RODO</span></a>
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
    <ul class="lista-menu" id="lista-menu">
        <li><a href="#">Home</a></li>
        <li><a href="#tecnologia">Sobre</a></li>
        <li><a href="#pilares">Pilares</a></li>
     <li class="item-com-dropdown" id="portalAgente">
    <a href="#" class="botao-portal">🔐 Portal do Agente</a>

    <div class="dropdown-portal">
        <a href="login de conta.php">👤 Login de conta</a>
        <a href="cadastro.php">📋 Criar Conta</a>
    </div>
</li>
    </ul>
</nav>

<section class="sessao-principal">
    <div class="info-principal revelar">
        <h1>Sua Viagem, Nossa <span>Missão</span></h1>
        <h2>Mantendo a Segurança e a Fisclização na vias Públicas</h2>
        <div style="display: flex; gap: 15px;"><br>
        <form action="cadastro.php">
            <button style="padding: 18px 35px; border-radius: 12px; background: var(--cor-destaque); border: none; font-weight: 800; cursor: pointer;">Explorar Plataforma</button>
            </form>
        </div>
    </div>
    <div class="visual-principal revelar">
        <div class="container-slides" id="carrossel">
            <img src="imagens/rt1.jpg" class="ativo">
            <img src="imagens/agente2.jpg">
            <img src="imagens/rt3.jpg">
            <img src="imagens/rt5.jpg">
        </div>
    </div>
</section>

<section class="sessao-stats revelar">
    <div class="stat-item">
        <h2>+15k</h2>
        <p>Vias Monitoradas</p>
    </div>
    <div class="stat-item">
        <h2>24/7</h2>
        <p>Suporte Ativo</p>
    </div>
    <div class="stat-item">
        <h2>-40%</h2>
        <p>Índice de Acidentes</p>
    </div>
    <div class="stat-item">
        <h2>100%</h2>
        <p>Tecnologia Própria</p>
    </div>
</section>

<section class="sessao-tecnologia" id="tecnologia">
    <div class="visual-tec revelar" style="flex: 1;">
        <img src="imagens/rt.jpg" style="width: 100%; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
    </div>
    <div class="texto-tec revelar">
        <h2>Engenharia de Segurança de <span>Ponta</span></h2>
        <p style="color: var(--texto-prata); margin-bottom: 30px;">Não apenas observamos; nós antecipamos riscos através de uma infraestrutura robusta.</p>
        <ul class="lista-tec">
            <li>
                <span>🛡️</span>
                <div>
                    <strong>Controle</strong>
                    <p style="font-size: 14px; color: var(--texto-prata);">Controlamos os Automoblitas irregulares.</p>
                </div>
            </li>
            <li>
                <span>🛰️</span>
                <div>
                    <strong>Comunicação</strong>
                    <p style="font-size: 14px; color: var(--texto-prata);">Comunicação direta com alerta no sistema .</p>
                </div>
            </li>
        </ul>
    </div>
</section>

<section class="sessao-cards" id="pilares">
    <div class="titulo-sessao revelar" style="text-align: center; margin-bottom: 60px;">
        <h2>Nossa Atuação Estratégica</h2>
        <div style="width: 60px; height: 4px; background: var(--cor-destaque); margin: 15px auto;"></div>
    </div>
    <div class="grade-cards">
        <div class="cartao-premium revelar">
            <img src="imagens/acidente.jpg" class="imagem-cartao">
            <div class="corpo-cartao">
                <h3>Prevenção de Acidentes</h3>
                <p>Reduz riscos e salva vidas através de educação e fiscalização..</p>
            </div>
        </div>
        <div class="cartao-premium revelar">
            <img src="imagens/cinto2.jfif" class="imagem-cartao">
            <div class="corpo-cartao">
                <h3>Excesso de Velocidade</h3>
                <p>Uma das principais causas de acidentes graves</p>
            </div>
        </div>
        <div class="cartao-premium revelar">
            <img src="imagens/velor.jpg" class="imagem-cartao">
            <div class="corpo-cartao">
                <h3>Cinto de Segurança</h3>
                <p>Proteção essencial para todos os ocupantes do veículo.</p>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="grade-rodape revelar">
        <div class="col-rodape">
            <h3>SECURITY RODO</h3>
            <p style="color: var(--texto-prata); line-height: 1.6;">Líder em soluções de segurança viária em Angola. Protegendo o caminho de milhares de famílias todos os dias.</p>
        </div>
        <div class="col-rodape">
            <h4>Links</h4>
            <ul>
                <li>Sobre Nós</li>
                <li>Tecnologia</li>
                <li>Carreiras</li>
            </ul>
        </div>
        <div class="col-rodape">
            <h4>Suporte</h4>
            <ul>
                <li>Centro de Ajuda</li>
                <li>Contato</li>
                <li>Denúncias</li>
            </ul>
        </div>
        <div class="col-rodape">
            <h4>Sede</h4>
            <p style="color: var(--texto-prata); font-size: 14px;">Luanda, Angola</p>
        </div>
    </div>
    <div style="text-align: center; opacity: 0.3; font-size: 12px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 30px;">
        © 2026 SECURITY RODO. TODOS OS DIREITOS RESERVADOS.
    </div>
</footer>

<script>
    // Carrossel
    const imagens = document.querySelectorAll('#carrossel img');
    let index = 0;
    function moverSlider() {
        imagens[index].classList.remove('ativo');
        index = (index + 1) % imagens.length;
        imagens[index].classList.add('ativo');
    }
    setInterval(moverSlider, 5000);

    // Efeito de Revelar ao Rolar (Scroll Reveal)
    const observador = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('ativo');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.revelar').forEach(el => observador.observe(el));

    function toggleMenu(){
    document.getElementById("lista-menu").classList.toggle("show");
}

/* MOBILE DROPDOWN CORRETO */
document.querySelectorAll('.item-com-dropdown > a').forEach(botao => {

    botao.addEventListener('click', function(e){

        if(window.innerWidth <= 900){
            e.preventDefault();
            this.parentElement.classList.toggle("active");
        }

    });

});
</script>

</body>
</html>