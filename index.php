<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>REDE DE NEGÓCIOS ACIF</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
<link rel="icon" href="assets/img/favicon.png" type="image/png">

<!-- Metadados Open Graph -->
<meta property="og:title" content="Rede de Negócios ACIF - Conectando Empresários de Franca">
<meta property="og:description" content="A Rede de Negócios ACIF é a plataforma ideal para empresários da cidade de Franca se conectarem, trocarem experiências e crescerem juntos.">
<meta property="og:image" content="https://acifranca.com.br/rede/assets/img/ogimg.png">
<meta property="og:url" content="https://acifranca.com.br/rede/">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="Rede de Negócios ACIF">
<meta property="og:determiner" content="a">
<meta property="og:updated_time" content="2025-03-13T00:00:00Z">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<style>
html{
margin: 0px;
}

body{
font-family: "Montserrat", serif;
margin: 0px;
}

h1{
color: #ffffff;
font-size: 3em;
font-weight: 800;
}

/* Estilos padrões para desktop */
h2 {
font-size: 2.5rem; /* Tamanho para telas grandes */
}

p {
font-size: 1.2rem; /* Tamanho para telas grandes */
}

/* Media Query para dispositivos móveis */
@media (max-width: 576px) {
h2 {
font-size: 1.8rem; /* Reduz o tamanho da fonte em telas menores */
}

p {
font-size: 1rem; /* Reduz o tamanho da fonte em telas menores */
}
}

/* MENU */
.navbar{
background-color: #ffC200;
margin: 0;
padding-left: 15px;
padding-right: 15px;
}

.nav-link{
color: #ffffff;
}

.nav-link:hover{
color: #000;
}

.nav-link2{
color: #ffffff;
text-decoration: none; 
}

.nav-link2:hover{
color: #ffC200;
}


/* Fim MENU */

.btn-rede{
background-color: #FFC200;
color: #fff;
border: 1px solid #ffffff;
border-radius: 0px;
width: auto;
padding-left: 30px;
padding-right: 30px;
padding-top: 15px;
padding-bottom: 15px;
}

.btn-rede:hover{
background-color: #000;
color: #fff;
border: 1px solid #000000;
}
/* Fim MENU */

/* fim do banner */
.banner {
display: flex;
justify-content: flex-start; /* Alinhamento à esquerda por padrão */
align-items: center;
background-color: #FFC200;
background-image: url(assets/img/banner.png);
background-position: center; /* Centraliza a imagem */
background-size: cover; /* Garante que a imagem cubra todo o container */
height: 100vh;
margin: 0;
padding: 0 20px; /* Adiciona um pequeno espaçamento nas laterais */
}

.banner h1,
.banner p,
.banner button {
margin: 0; /* Remove margens indesejadas */
}

/* Media Query para telas menores (celulares) */
@media (max-width: 576px) {
.banner {
background-image: url(assets/img/banner-mobile.png); /* Imagem para mobile */
background-position: center; /* Centraliza a imagem */
background-size: cover; /* Garante que a imagem cubra toda a tela */
justify-content: center; /* Centraliza o conteúdo no mobile */
text-align: center; /* Centraliza o texto e botões no mobile */
}

.banner h1 {
font-size: 2em; /* Ajustando o tamanho da fonte no mobile */
}

.banner p {
font-size: 1.5em; /* Ajustando o tamanho da fonte do parágrafo */
}

.banner button {
font-size: 1.2em; /* Ajustando o tamanho do botão */
}
}

/* Alinhar o conteúdo à esquerda para telas grandes */
@media (min-width: 992px) {
.banner {
justify-content: flex-start; /* Alinha à esquerda em telas grandes */
padding: 0 5vw; /* Adiciona espaçamento nas laterais em telas grandes */
}

.banner h1 {
font-size: 3em; /* Aumenta o tamanho da fonte em telas grandes */
}

.banner p {
font-size: 2em; /* Aumenta o tamanho da fonte do parágrafo em telas grandes */
}

.banner button {
font-size: 1.5em; /* Aumenta o tamanho do botão em telas grandes */
}
}

.btn-rede{
background-color: #ffC200;
color: #ffffff;
}

/* fim do banner */
.secao{
height: auto;
padding-top: 100px;
padding-bottom: 100px;
}

.secao h3{
font-weight: 700;
}

.secao li{
font-size: 1.8em;
}

.divisao{
height: 480px;
background-image: url(assets/img/banner-divisao.png);
display: flex;
justify-content: center;
align-items: center;
color: #ffffff;
font-weight: 800;
font-size: 3em;
text-align: center;
}

.divisao2{
height: 480px;
background-image: url(assets/img/faq.png);
display: flex;
justify-content: center;
align-items: center;
color: #ffffff;
font-weight: 800;
font-size: 3em;
text-align: center;
}

/* card */
.card{
border-radius: 25px;
border: 1px solid #FFC200;
text-align: center;
display: flex;
align-items: center;
padding: 10px;
margin-top: 50px;
}

.card p{
text-align: justify;
}

.card-title{
color: #ffC200;
}

.card-text{
color: #000;
text-align: left;
}

.card img{
height: auto;
width: 50%;
}

/* fim do card */

/* Estilo para o botão Back to Top */
#backToTop {
position: fixed;
bottom: 20px;
right: 20px;
background-color: #424242;
color: white;
border: none;
padding: 10px 15px;
font-size: 20px;
display: none;
cursor: pointer;
transition: opacity 0.3s ease;
}

/* Animação de deslizamento */
#backToTop.show {
opacity: 1;
}

/* Estilização do player de vídeo */

.video-container {
  position: relative;
  width: 81%;
  height: 600px; /* Maior altura para tornar os vídeos mais verticais */
  background-color: black; /* Fundo visível */
  overflow: hidden;
  border-radius: 0px;
 
}

.video-container video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%; /* O vídeo ocupará toda a largura do contêiner */
  height: 100%; /* O vídeo ocupará toda a altura do contêiner */
  object-fit: cover; /* Garante que o vídeo cubra completamente a área */
}

/* Responsividade - Ajuste da altura e largura para telas menores */
@media (max-width: 768px) {
  .video-container {
    height: 400px; /* Ajuste de altura para telas menores */
  }
}


/* Controles personalizados abaixo do vídeo */
.custom-controls {
position: absolute;
bottom: 0;
left: 0;
right: 0;
background-color: rgba(0, 0, 0, 0.5); /* Fundo escuro transparente */
padding: 10px;
display: flex;
justify-content: space-between;
align-items: center;
border-radius: 0 0 0 0;
}


.form-range {
width: 50%; /* Ajuste o tamanho da barra de progresso */
}


.accordion-button {
background-color: #ffC200; /* Cor de fundo do botão */
color: #fff; /* Cor do texto */
font-size: 20px;
font-weight: 600;

}

.accordion-button:not(.collapsed) {
background-color: #ffc200; /* Cor de fundo do botão quando expandido */
color: #fff; /* Cor do texto quando expandido */
}

.accordion-body {
background-color: #f9f9f9; /* Cor de fundo do conteúdo */
color: #333; /* Cor do texto */

}

/* Estilo do título da seção */
.accordion-header {
background-color: #fff; /* Cor do fundo do cabeçalho */
}

/* Personalização das bordas */
.accordion-item {
border: 1px solid #ddd;
border-radius: 0px;
margin-bottom: 10px;

}

/* Ajuste das colunas */
.accordion-column {
padding: 0 10px;
}

.modalidades {
display: flex;
justify-content: center;
align-items: center;
background-image: url(assets/img/bg-modalidade.png);
background-position: center; /* Centraliza a imagem */
background-size: cover; /* Garante que a imagem cubra todo o container */
height: 500px;
margin: 0;
}

/* Garantir que as imagens dentro das colunas sejam responsivas */
.modalidades img {
width: 100%; /* Garante que a imagem ocupe toda a largura disponível */
height: auto; /* Mantém a proporção da imagem */
}


.divisao3{
background-image: url(assets/img/bg-modalidade2.png);
background-position: center; /* Centraliza a imagem */
background-size: cover; /* Garante que a imagem cubra todo o container */
height: 365px;
margin: 0;

}

 
/* =========================================================
   LOGOTIPOS
   ========================================================= */

#grupos .logo-grupo {

    width: 100%;
    display: block;

    transition:
        transform 0.3s ease,
        opacity 0.3s ease;

}


#grupos .logo-grupo:hover {

    transform: scale(1.05);
    opacity: 0.85;
    cursor: pointer;

}


/* =========================================================
   ÁREA DO CARROSSEL
   ========================================================= */

#grupos .carousel-wrapper {

    position: relative;

}


#grupos .carousel-infinito {

    position: relative;
    width: 100%;

}


#grupos .carousel-viewport {

    width: 100%;
    overflow: hidden;

}


#grupos .carousel-track {

    display: flex;
    width: 100%;

    transition:
        transform 0.6s ease;

}


/* =========================================================
   CADA GRUPO
   ========================================================= */

#grupos .grupo-slide {

    flex: 0 0 33.333333%;
    width: 33.333333%;

    padding-left: 12px;
    padding-right: 12px;

    box-sizing: border-box;

}


#grupos .grupo-slide a {

    display: block;

}


/* =========================================================
   SETAS DO CARROSSEL
   ========================================================= */

#grupos #photoCarousel2 .carousel-control-prev,
#grupos #photoCarousel2 .carousel-control-next {

    position: absolute;

    width: 50px;
    height: 50px;

    top: 50%;
    bottom: auto;

    transform: translateY(-50%);

    background-color: #FFC200;

    border-radius: 0;

    opacity: 1;

    border: none;

    transition:
        background-color 0.3s ease,
        transform 0.3s ease;

}


/* =========================================================
   SETA ESQUERDA
   ========================================================= */

#grupos #photoCarousel2 .carousel-control-prev {

    left: -70px;

}


/* =========================================================
   SETA DIREITA
   ========================================================= */

#grupos #photoCarousel2 .carousel-control-next {

    right: -70px;

}


/* =========================================================
   ÍCONES DAS SETAS
   ========================================================= */

#grupos #photoCarousel2 .carousel-control-prev-icon,
#grupos #photoCarousel2 .carousel-control-next-icon {

    width: 22px;
    height: 22px;

    filter: brightness(0);

}


/* =========================================================
   HOVER DAS SETAS
   ========================================================= */

#grupos #photoCarousel2 .carousel-control-prev:hover,
#grupos #photoCarousel2 .carousel-control-next:hover {

    background-color: #000;

    transform:
        translateY(-50%)
        scale(1.08);

}


/* =========================================================
   SETA AMARELA NO HOVER
   ========================================================= */

#grupos #photoCarousel2 .carousel-control-prev:hover
.carousel-control-prev-icon,

#grupos #photoCarousel2 .carousel-control-next:hover
.carousel-control-next-icon {

    filter:
        brightness(0)
        saturate(100%)
        invert(77%)
        sepia(98%)
        saturate(1000%)
        hue-rotate(5deg)
        brightness(104%)
        contrast(103%);

}


/* =========================================================
   TABLET
   ========================================================= */

@media (max-width: 768px) {

    #grupos .grupo-slide {

        flex: 0 0 50%;
        width: 50%;

        padding-left: 8px;
        padding-right: 8px;

    }


    #grupos #photoCarousel2 .carousel-control-prev,
    #grupos #photoCarousel2 .carousel-control-next {

        width: 40px;
        height: 40px;

    }


    #grupos #photoCarousel2 .carousel-control-prev {

        left: 5px;

    }


    #grupos #photoCarousel2 .carousel-control-next {

        right: 5px;

    }


    #grupos #photoCarousel2 .carousel-control-prev-icon,
    #grupos #photoCarousel2 .carousel-control-next-icon {

        width: 18px;
        height: 18px;

    }

}


/* =========================================================
   CELULAR
   ========================================================= */

@media (max-width: 576px) {

    #grupos .grupo-slide {

        flex: 0 0 100%;
        width: 100%;

        padding-left: 5px;
        padding-right: 5px;

    }


    #grupos #photoCarousel2 .carousel-control-prev,
    #grupos #photoCarousel2 .carousel-control-next {

        width: 36px;
        height: 36px;

    }


    #grupos #photoCarousel2 .carousel-control-prev {

        left: 2px;

    }


    #grupos #photoCarousel2 .carousel-control-next {

        right: 2px;

    }


    #grupos #photoCarousel2 .carousel-control-prev-icon,
    #grupos #photoCarousel2 .carousel-control-next-icon {

        width: 16px;
        height: 16px;

    }

}


    </style>


      </head>
      <body>

      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg">
      <div class="container-fluid">
      <a class="navbar-brand" href="#"><img src="assets/img/logo-login.svg" class="img-fluid"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
      <li class="nav-item">
      <a class="nav-link" href="#arede">A REDE</a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="#beneficios">BENEFÍCIOS</a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="#metodologia">METODOLOGIA</a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="#planos">PLANOS</a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="https://wa.me/5516994159884?text=Ol%C3%A1%2C%20gostaria%20de%20participar%20da%20Rede%20de%20Neg%C3%B3cios%20ACIF!" target="_blank">CONTATO</a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="#faq">FAQ</a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="login_membro.php">MEMBROS</a>
      </li>
      <li class="nav-item">
      <a class="nav-link" href="login.php">ADMIN</a>
      </li>
      </ul>
      </div>
      </div>
      </nav>
      <!-- FIM Navbar -->

      <!-- Banner -->
      <div class="container-fluid banner">
      <div class="row">
      <div class="col-12 col-md-6"> <!-- Coluna ocupa metade da tela em telas médias e grandes -->
      <h1>Transforme Seu Negócio com a Rede de Negócios ACIF</h1>
      <p style="font-size: 2em; color: #000; font-weight: 700; margin-bottom: 20px;">Conecte-se, e Cresça!</p>
      <a href="#planos"><button class="btn btn-rede">PARTICIPE AGORA</button></a>
      </div>
      </div>
      </div>
      <!-- Fim banner -->

      

      <!-- Seção 1 -->
      <div class="container-fluid secao" id="arede">
      <div class="container">
      <div class="row text-center">
      <h2 class="mt-5 mb-5" style="font-weight: 800;">O que é a Rede de Negócios ACIF?</h2>
      </div>
      <div class="row mt-5">
      <div class="col-sm-6" style="display: flex; justify-content: center; align-items: center; text-align: justify; color: #000; font-size: 20px; flex-direction: column;">
      <p>A Rede de Negócios ACIF é um programa de networking estratégico voltado para empresas de diferentes segmentos. Por meio de uma metodologia exclusiva, o programa oferece um ambiente colaborativo onde os participantes podem desenvolver parcerias comerciais, trocar experiências e impulsionar resultados reais.</p>
      <div class="d-flex justify-content-center gap-3 mb-5 flex-wrap">
    <a href="#funciona">
        <button class="btn btn-rede">COMO FUNCIONA</button>
    </a>

    <a href="#grupos">
        <button class="btn btn-rede">QUEM FAZ PARTE</button>
    </a>
</div>
</div>
      <div class="col-sm-6" style="display: flex; justify-content: center; align-items: center; text-align: justify; color: #000;">
      <img src="assets/img/engrenagem.png" class="img-fluid">
      </div>
      </div>
      </div>
      </div>
      <!-- FIM Seção 1 -->


<!-- SEÇÃO 6 Grupos da Rede de Negócios -->

<div class="container-fluid mt-5 mb-5" id="grupos">

    <div class="container">

        <!-- =====================================================
             TÍTULO E CHAMADA
             ===================================================== -->

        <div class="row text-center mt-5 mb-5">

            <div class="col-12">

                <h2 style="font-weight: 800;">
                    Conheça quem faz parte dessa rede.
                </h2>

                <p class="mt-3" style="font-size: 20px; color: #000;">
                    Clique no logotipo de cada grupo e descubra as empresas que participam da Rede de Negócios ACIF.
                </p>

            </div>

        </div>


        <!-- =====================================================
             CARROSSEL
             ===================================================== -->



<div class="row">

    <div class="col-12 carousel-wrapper">

        <div id="photoCarousel2" class="carousel-infinito">

            <!-- =================================================
                 ÁREA VISÍVEL
                 ================================================= -->

            <div class="carousel-viewport">

                <div class="carousel-track">

                    <!-- GRUPO INSIGHT -->
                    <div class="grupo-slide">

                        <a
                            href="https://www.acifranca.com.br/rede/grupo-insight.html"
                            title="Conheça as empresas do Grupo Insight">

                            <img
                                src="assets/img/insight.png"
                                class="logo-grupo"
                                alt="Grupo Insight">

                        </a>

                    </div>


                    <!-- GRUPO CONECTA -->
                    <div class="grupo-slide">

                        <a
                            href="https://www.acifranca.com.br/rede/grupo-conecta.html"
                            title="Conheça as empresas do Grupo Conecta">

                            <img
                                src="assets/img/conecta.png"
                                class="logo-grupo"
                                alt="Grupo Conecta">

                        </a>

                    </div>


                    <!-- GRUPO PROSPERA -->
                    <div class="grupo-slide">

                        <a
                            href="https://www.acifranca.com.br/rede/grupo-prospera.html"
                            title="Conheça as empresas do Grupo Prospera">

                            <img
                                src="assets/img/prospera.png"
                                class="logo-grupo"
                                alt="Grupo Prospera">

                        </a>

                    </div>


                    <!-- GRUPO NEXUS -->
                    <div class="grupo-slide">

                        <a
                            href="https://www.acifranca.com.br/rede/grupo-nexus.html"
                            title="Conheça as empresas do Grupo Nexus">

                            <img
                                src="assets/img/nexus.png"
                                class="logo-grupo"
                                alt="Grupo Nexus">

                        </a>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 BOTÃO ANTERIOR
                 ================================================= -->

            <button
                class="carousel-control-prev"
                type="button"
                id="grupoPrev">

                <span
                    class="carousel-control-prev-icon"
                    aria-hidden="true">
                </span>

                <span class="visually-hidden">
                    Anterior
                </span>

            </button>


            <!-- =================================================
                 BOTÃO PRÓXIMO
                 ================================================= -->

            <button
                class="carousel-control-next"
                type="button"
                id="grupoNext">

                <span
                    class="carousel-control-next-icon"
                    aria-hidden="true">
                </span>

                <span class="visually-hidden">
                    Próximo
                </span>

            </button>

        </div>

    </div>

</div>




        <!-- =====================================================
             LINHA INFERIOR DA SEÇÃO 6
             ===================================================== -->

        <div
            class="row mt-5 mb-5"
            style="border-bottom: 4px solid #FFC200;">
        </div>

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const carousel = document.getElementById("photoCarousel2");

    const track = carousel.querySelector(".carousel-track");

    const nextButton = document.getElementById("grupoNext");

    const prevButton = document.getElementById("grupoPrev");


    let currentIndex = 0;

    let itemsPerView = 3;

    let itemWidth = 0;

    let autoPlay;


    /* =====================================================
       CALCULA QUANTOS ITENS APARECEM
       ===================================================== */

    function calcularItensVisiveis() {

        if (window.innerWidth <= 576) {

            itemsPerView = 1;

        } else if (window.innerWidth <= 768) {

            itemsPerView = 2;

        } else {

            itemsPerView = 3;

        }

    }


    /* =====================================================
       ATUALIZA TAMANHO DOS ITENS
       ===================================================== */

    function atualizarDimensoes() {

        calcularItensVisiveis();

        const item = track.querySelector(".grupo-slide");

        if (!item) {
            return;
        }

        itemWidth = item.offsetWidth;

    }


    /* =====================================================
       MOVIMENTA O CARROSSEL
       ===================================================== */

    function moverCarrossel() {

        track.style.transform =
            `translateX(-${currentIndex * itemWidth}px)`;

    }


    /* =====================================================
       PRÓXIMO
       ===================================================== */

    function proximo() {

        currentIndex++;

        /*
         * Quando chega ao Nexus, volta para o Insight.
         */

        if (currentIndex >= 4) {

            currentIndex = 0;

            track.style.transition = "none";

            moverCarrossel();

            /*
             * Força o navegador a aplicar a posição
             * antes de reativar a animação.
             */

            track.offsetHeight;

            track.style.transition =
                "transform 0.6s ease";

        } else {

            moverCarrossel();

        }

    }


    /* =====================================================
       ANTERIOR
       ===================================================== */

    function anterior() {

        currentIndex--;

        /*
         * Se estiver no primeiro grupo,
         * vai para o último.
         */

        if (currentIndex < 0) {

            currentIndex = 3;

            track.style.transition = "none";

            moverCarrossel();

            track.offsetHeight;

            track.style.transition =
                "transform 0.6s ease";

        } else {

            moverCarrossel();

        }

    }


    /* =====================================================
       BOTÕES
       ===================================================== */

    nextButton.addEventListener("click", function () {

        proximo();

        reiniciarAutoPlay();

    });


    prevButton.addEventListener("click", function () {

        anterior();

        reiniciarAutoPlay();

    });


    /* =====================================================
       AUTO PLAY
       ===================================================== */

    function iniciarAutoPlay() {

        autoPlay = setInterval(function () {

            proximo();

        }, 3000);

    }


    function reiniciarAutoPlay() {

        clearInterval(autoPlay);

        iniciarAutoPlay();

    }


    /* =====================================================
       REDIMENSIONAMENTO
       ===================================================== */

    window.addEventListener("resize", function () {

        atualizarDimensoes();

        track.style.transition = "none";

        moverCarrossel();

        track.offsetHeight;

        track.style.transition =
            "transform 0.6s ease";

    });


    /* =====================================================
       INICIALIZAÇÃO
       ===================================================== */

    atualizarDimensoes();

    moverCarrossel();

    iniciarAutoPlay();

});

</script>

<!-- =========================================================
     FIM DA SEÇÃO 6
     ========================================================= -->





      <!-- banner divisão -->
      <div class="container-fluid divisao">
      <div class="container">
      <div class="row" id="funciona" style="height: 25px;"></div>
      <div class="row" style="border-left: solid #FFC200 25px;">
      <h2>Networking que gera negócios e resultados concretos para sua empresa!</h2>
      </div>
      </div>
      </div>
      <!-- banner divisão -->

      <!-- Seção 2 -->
      <div class="container-fluid secao" style="height: 80%;">
      <div class="container">
      <div class="row text-center">
      <h2 class="mt-3 mb-3" style="font-weight: 800;">Como Funciona?</h2>
      </div>

      <div class="row mt-3 mb-3">
      <div class="col-sm-6" style="display: flex; justify-content: center; align-items: center; text-align: justify; color: #000;">
      <img src="assets/img/30-empresas.png" class="img-fluid" style=" width: 70%; height: auto;">
      </div>

      <div class="col-sm-6 mt-3 mb-3" style="display: flex; justify-content: center; align-items: center; text-align: justify; color: #000; font-size: 20px; padding-top: 30px;">
      <p>A Rede de Negócios Acif é composta por grupos de até 30 empresas, sendo que cada uma pertence a um segmento distinto, com exclusividade para cada segmento dentro do grupo.
      Dentro de cada grupo, as empresas podem movimentar negócios entre si, estabelecendo parcerias e ampliando suas oportunidades. O foco está em proporcionar um ambiente de confiança mútua e estratégias alinhadas com os objetivos de crescimento de cada empresa.</p>
      </div>
      </div>
      </div>
      </div>

      <div class="container mb-5">
      <div class="row text-center">
      <h2 class="mt-3 mb-5" style="font-weight: 800;">Dinâmica das Reuniões</h2>
    </div>

       <!-- ACORDEON -->

        <div class="row">
        <!-- Coluna 1 -->
        <div class="col-sm-4 accordion-column">
        <div class="accordion" id="accordionOne">
        <!-- Coffee Break -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
        1 - Coffee Break
        </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionOne">
        <div class="accordion-body">
        Todas as reuniões começam com um momento de interação e networking.
        </div>
        </div>
        </div>

        <!-- Apresentação Empresa -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        2 - Apresentação Empresa
        </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionOne">
        <div class="accordion-body">
        Oportunidade para apresentar sua empresa em 10 minutos.
        </div>
        </div>
        </div>

        <!-- Mini Palestra -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        3 - Mini Palestra
        </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionOne">
        <div class="accordion-body">
        Oportunidade para apresentar conhecimento (mini palestra de 15 minutos)
        </div>
        </div>
        </div>

        <!-- Pitch -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingFour">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
        4 - Pitch
        </button>
        </h2>
        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionOne">
        <div class="accordion-body">
        Momento de um minuto em todas as reuniões.
        </div>
        </div>
        </div>

        <!-- Pitch Invertido -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingFive">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
        5 - Pitch Invertido
        </button>
        </h2>
        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionOne">
        <div class="accordion-body">
        Apresentação de outra empresa (sorteio) 1x por mês.
        </div>
        </div>
        </div>
        </div>
        </div>

        <!-- Coluna 2 -->
        <div class="col-sm-4 accordion-column">
        <div class="accordion" id="accordionTwo">
        <!-- Conexões Mensais -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingSix">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
        6 - Conexões Mensais
        </button>
        </h2>
        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionTwo">
        <div class="accordion-body">
        Visitas entre as empresas durante a semana.
        </div>
        </div>
        </div>

        <!-- Indicações Específicas -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingSeven">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
        7 - Indicações Específicas
        </button>
        </h2>
        <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#accordionTwo">
        <div class="accordion-body">
        Toda reunião os participantes tem o momento onde solicitam aos outros participantes contatos específicos que estejam precisando.
        </div>
        </div>
        </div>

        <!-- Negócios Fechados -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingEight">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
        8 - Negócios Fechados
        </button>
        </h2>
        <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#accordionTwo">
        <div class="accordion-body">
        Toda reunião os participantes tem o momento onde falam sobre os negócios que realizaram com outros participantes e das indicações que receberam dos participantes.
        </div>
        </div>
        </div>

        <!-- Frequência nas Reuniões -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingNine">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
        9 - Frequência nas Reuniões
        </button>
        </h2>
        <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#accordionTwo">
        <div class="accordion-body">
        Após três faltas injustificadas, o participante perderá a exclusividade no grupo e a participação no projeto, sem reembolso dos valores investidos.
        </div>
        </div>
        </div>

        <!-- Identidade do Grupo -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingTen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
        10 - Identidade do Grupo
        </button>
        </h2>
        <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#accordionTwo">
        <div class="accordion-body">
        Nome e logo do grupo definidos em conjunto, com apoio da ACIF.
        </div>
        </div>
        </div>
        </div>
        </div>

        <!-- Coluna 3 -->
        <div class="col-sm-4 accordion-column">
        <div class="accordion" id="accordionThree">
        <!-- Informações -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingEleven">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
        11 - Informações
        </button>
        </h2>
        <div id="collapseEleven" class="accordion-collapse collapse" aria-labelledby="headingEleven" data-bs-parent="#accordionThree">
        <div class="accordion-body">
        Alimentação de dados em sistema da Rede (SITE).
        </div>
        </div>
        </div>

        <!-- Continuidade no Projeto -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingTwelve">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwelve" aria-expanded="false" aria-controls="collapseTwelve">
        12 - Continuidade no Projeto
        </button>
        </h2>
        <div id="collapseTwelve" class="accordion-collapse collapse" aria-labelledby="headingTwelve" data-bs-parent="#accordionThree">
        <div class="accordion-body">
        Participantes ativos têm prioridade na continuidade do projeto.
        </div>
        </div>
        </div>

        <!-- Reuniões Externas -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingThirteen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThirteen" aria-expanded="false" aria-controls="collapseThirteen">
        13 - Reuniões Externas
        </button>
        </h2>
        <div id="collapseThirteen" class="accordion-collapse collapse" aria-labelledby="headingThirteen" data-bs-parent="#accordionThree">
        <div class="accordion-body">
        Realização de encontros fora do local habitual.
        </div>
        </div>
        </div>

        <!-- Mensuração de Resultados -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingFourteen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourteen" aria-expanded="false" aria-controls="collapseFourteen">
        14 - Mensuração de Resultados
        </button>
        </h2>
        <div id="collapseFourteen" class="accordion-collapse collapse" aria-labelledby="headingFourteen" data-bs-parent="#accordionThree">
        <div class="accordion-body">
        Acompanhar e avaliar os resultados alcançados.
        </div>
        </div>
        </div>

        <!-- Confidencialidade -->
        <div class="accordion-item">
        <h2 class="accordion-header" id="headingFifteen">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFifteen" aria-expanded="false" aria-controls="collapseFifteen">
        15 - Confidencialidade
        </button>
        </h2>
        <div id="collapseFifteen" class="accordion-collapse collapse" aria-labelledby="headingFifteen" data-bs-parent="#accordionThree">
        <div class="accordion-body">
        Informações compartilhadas sobre as empresas nas reuniões são confidenciais do grupo.
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        <!-- fim acordeon -->





      </div>
      <!-- FIM Seção 2 -->

      <!-- Seção 3 -->
      <div class="container-fluid secao" style="background-color: #FFC200;" id="metodologia">
      <div class="container">
      <div class="row text-center">
      <h2 class="mt-3 mt-3" style="font-weight: 800;">Metodologia Exclusiva para Resultados de Sucesso</h2>
      </div>
      </div>
      </div>

<div class="container mt-5 mb-5">
<div class="row">
<h4 style="font-weight: 600; text-align: justify;">A metodologia da Rede de Negócios é um conjunto de estratégias e práticas utilizadas para
criar e manter redes eficazes de contatos profissionais. Essas redes são fundamentais para
expandir oportunidades de negócios, trocar conhecimentos, buscar parcerias e
colaborações, e até mesmo para o desenvolvimento pessoal e profissional.
</h4>

<h3 class="mt-5 mb-5" style="text-align: center; font-weight: 800;">Aqui estão algumas etapas da Metodologia da Rede de Negócios:</h3>

<h4 class="mt-3" style="border-left: 15px solid #ffC200; margin: 15px;">Definição de Objetivos:</h4>
<p>Determine claramente o que você deseja alcançar com sua rede de contatos. Isso
pode incluir encontrar novos clientes, buscar oportunidades de colaboração, obter mentoria, etc.</p>

<h4 class="mt-3" style="border-left: 15px solid #ffC200; margin: 15px;">Identificação de Contatos Potenciais:</h4>
<p>Identifique pessoas ou organizações que possam contribuir para seus objetivos.</p>

<h4 class="mt-3" style="border-left: 15px solid #ffC200; margin: 15px;">Construção da Rede:</h4>
<p>Comece a se conectar com essas pessoas por meio das reuniões de networking,
mídia social, conexão, etc. Esteja preparado para compartilhar suas próprias habilidades, conhecimentos e
recursos para criar relacionamentos genuínos.</p>

<h4 class="mt-3" style="border-left: 15px solid #ffC200; margin: 15px;">Manutenção dos Relacionamentos:</h4>
<p>Mantenha contato regular com sua rede, seja por meio de
atualizações por e-mail, encontros presenciais, participação em eventos do setor ou interações nas redes
sociais. Demonstre interesse genuíno pelo sucesso e bem-estar dos seus contatos.</p>

<h4 class="mt-3" style="border-left: 15px solid #ffC200; margin: 15px;">Reciprocidade:</h4>
<p>Esteja disposto a oferecer ajuda e suporte aos seus contatos quando necessário. A
reciprocidade é fundamental para o sucesso de uma rede de negócios.</p>

<h4 class="mt-3" style="border-left: 15px solid #ffC200; margin: 15px;">Avaliação e Adaptação:</h4>
<p>Regularmente avalie a eficácia da sua rede em relação aos seus objetivos. Se
necessário, faça ajustes na sua estratégia de networking para melhor atender às suas necessidades.</p>

<h4 class="mt-3 mb-3" style="font-weight: 600; text-align: center;">Lembrando que uma rede de negócios eficaz não se trata apenas de acumular
  contatos, mas sim de cultivar relacionamentos genuínos baseados na
  confiança e na reciprocidade.</h4>

</div>
</div>



        <!-- modalidades -->
        <div class="container-fluid modalidades">
        <div class="container">
        <div class="row text-center">
        <div class="col-sm-6 mt-3">
        <img src="assets/img/4etapas.png" class="img-fluid">
        </div>
        <div class="col-sm-6 mt-3">
        <img src="assets/img/foguete.png" class="img-fluid">
        </div>
        </div>
        </div>
        </div>

        <div class="container">
        <div class="row mt-5 ">
        <div class="col-sm-3" style="display: flex; justify-content: top; align-items: center; flex-direction: column; text-align: center; padding: 15px;">
        <img src="assets/img/01.png">
        <h3 style="font-weight: 800; padding-bottom: 10px; padding-top: 10px;">Horário de Início</h3>
        <p>As reuniões têm início às 07h30. Este é um momento crucial para garantir que todos os membros estejam presentes e prontos para participar desde o coffe, que é um momento destinado ao Networking.</p>
        </div>

        <div class="col-sm-3" style="display: flex; justify-content: top; align-items: center; flex-direction: column; text-align: center; padding: 15px;">
        <img src="assets/img/02.png">
        <h3 style="font-weight: 800; padding-bottom: 10px; padding-top: 10px;">Momento PIT</h3>
        <p>O Momento PIT é essencial para apresentar sua empresa, serviços e produtos de forma concisa e impactante. Planeje sua mensagem para durar um minuto, destacando os diferenciais, benefícios e solicitar uma indicação especifica.</p>
        </div>

        <div class="col-sm-3" style="display: flex; justify-content: top; align-items: center; flex-direction: column; text-align: center; padding: 15px;">
        <img src="assets/img/03.png">
        <h3 style="font-weight: 800; padding-bottom: 10px; padding-top: 10px;">Apresentações</h3>
        <p>Na apresentação de 10 minutos, escolha um tema que domine para compartilhar conhecimentos relevantes, evitando autopromoção e estimulando discussões proveitosas entre os membros.</p>
        </div>

        <div class="col-sm-3" style="display: flex; justify-content: top; align-items: center; flex-direction: column; text-align: center; padding: 15px;">
        <img src="assets/img/04.png">
        <h3 style="font-weight: 800; padding-bottom: 10px; padding-top: 10px;">Conexões</h3>
        <p>Conexões semanais entre empresas são cruciais para fortalecer relacionamentos, gerar confiança e facilitar indicações mútuas, promovendo colaboração eficaz e compromisso mútuo para
        resultados duradouros.</p>
        </div>
        </div>
        </div>

        <div class="container-fluid divisao3"></div>
        <!-- Fim modalidades -->





      <!-- FIM Seção 3 -->

        <!-- Seção 4-->
        <div class="container-fluid secao" id="beneficios">
        <div class="container text-center">
        <h2 class="mt-3 mt-5" style="font-weight: 800;">Benefícios para Sua Empresa</h2><br><br>
        <p>Ao fazer parte da Rede de Negócios ACIF, sua empresa terá acesso a uma série de benefícios, como:</p>
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
        <div class="card h-100">
        <img src="assets/img/icone01.png" class="img-fluid" alt="...">
        <div class="card-body">
        <h3 class="card-title">Acesso Exclusivo</h3>
        <p class="card-text">Networking com empresas de diferentes segmentos, expandindo as possibilidades de negócios.</p>
        </div>

        </div>
        </div>
        <div class="col">
        <div class="card h-100">
        <img src="assets/img/icone02.png" class="img-fluid" alt="...">
        <div class="card-body">
        <h3 class="card-title">Aumento de Visibilidade</h3>
        <p class="card-text">Estabeleça novas parcerias e consiga mais negócios com empresas de outros segmentos.</p>
        </div>

        </div>
        </div>
        <div class="col">
        <div class="card h-100">
        <img src="assets/img/icone03.png" class="img-fluid" alt="...">
        <div class="card-body">
        <h3 class="card-title">Ampliar a rede de contato</h3>
        <p class="card-text">Amplie sua rede de contatos estabelecendo conexões estratégicas que geram novas oportunidades de negócios e impulsionam o crescimento da sua empresa.</p>
        </div>

        </div>
        </div>
        </div>
        </div>
        </div>
        <!-- Fim Seção 4-->


        <!-- DIVISÃO 2-->
        <div class="container-fluid" style="height: 10vh; background-color: #ebebeb;">          
        </div>
        <!-- FIM DIVISÃO -->


<!-- VIDEOS DEPOIMENTO -->

<div class="container-fluid mt-5 mb-5">
  <div class="container">
    <div class="row text-center mb-5">
      <h2 style="font-weight: 800;">Histórias de Sucesso</h2>
    </div>
    <div class="row d-flex justify-content-center">
      <div class="col-sm-12 col-md-4 mb-4">
        <div class="video-container">
          <video class="videoPlayer" poster="assets/video/depoimento1.png">
            <source src="assets/video/depoimento1.mp4" type="video/mp4">
            Seu navegador não suporta a tag de vídeo.
          </video>
          <div class="custom-controls">
            <button class="btn btn-light btn-sm playPauseBtn"><i class="bi bi-play-fill"></i></button>
            <input type="range" class="form-range progressBar" min="0" max="100" step="1" value="0">
            <button class="btn btn-light btn-sm muteBtn"><i class="bi bi-volume-up-fill"></i></button>
            <button class="btn btn-light btn-sm fullscreenBtn"><i class="bi bi-fullscreen"></i></button>
          </div>
        </div>
      </div>

      <div class="col-sm-12 col-md-4 mb-4">
        <div class="video-container">
          <video class="videoPlayer" poster="assets/video/depoimento2.png">
            <source src="assets/video/depoimento2.mp4" type="video/mp4">
            Seu navegador não suporta a tag de vídeo.
          </video>
          <div class="custom-controls">
            <button class="btn btn-light btn-sm playPauseBtn"><i class="bi bi-play-fill"></i></button>
            <input type="range" class="form-range progressBar" min="0" max="100" step="1" value="0">
            <button class="btn btn-light btn-sm muteBtn"><i class="bi bi-volume-up-fill"></i></button>
            <button class="btn btn-light btn-sm fullscreenBtn"><i class="bi bi-fullscreen"></i></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Fim videos -->



    <!-- =========================================================
     SEÇÃO 5
     Empresas que crescem juntas!
     ========================================================= -->

<div class="container-fluid mb-5">

    <div class="container">

        <div class="row text-center mt-3 mb-5">
            <div class="col-12">
                <h2 style="font-weight: 800;">
                    Empresas que crescem juntas!
                </h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12">

                <!-- Carrossel de Empresas -->
                <div id="photoCarousel"
                     class="carousel slide"
                     data-bs-ride="carousel"
                     data-bs-interval="3000">

                    <?php
                    $pasta = "assets/fotos/";
                    $imagens = glob(
                        $pasta . "*.{jpg,png,jpeg,gif}",
                        GLOB_BRACE
                    );

                    $totalImagens = count($imagens);
                    $imagensPorSlide = 3;

                    $totalSlides = ceil(
                        $totalImagens / $imagensPorSlide
                    );
                    ?>

                    <!-- Indicadores -->
                    <?php if ($totalSlides > 1): ?>

                        <div class="carousel-indicators">

                            <?php for ($i = 0; $i < $totalSlides; $i++): ?>

                                <button
                                    type="button"
                                    data-bs-target="#photoCarousel"
                                    data-bs-slide-to="<?= $i ?>"
                                    class="<?= $i === 0 ? 'active' : '' ?>"
                                    <?= $i === 0 ? 'aria-current="true"' : '' ?>
                                    aria-label="Slide <?= $i + 1 ?>">
                                </button>

                            <?php endfor; ?>

                        </div>

                    <?php endif; ?>


                    <!-- Slides -->
                    <div class="carousel-inner">

                        <?php for ($i = 0; $i < $totalSlides; $i++): ?>

                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">

                                <div class="row">

                                    <?php
                                    for (
                                        $j = 0;
                                        $j < $imagensPorSlide;
                                        $j++
                                    ):

                                        $index =
                                            ($i * $imagensPorSlide) + $j;

                                        if ($index < $totalImagens):
                                    ?>

                                        <div class="col-4">

                                            <img
                                                src="<?= htmlspecialchars($imagens[$index]) ?>"
                                                class="d-block w-100"
                                                alt="Empresa <?= $index + 1 ?>"
                                            >

                                        </div>

                                    <?php
                                        endif;
                                    endfor;
                                    ?>

                                </div>

                            </div>

                        <?php endfor; ?>

                    </div>


                    <!-- Controles -->
                    <?php if ($totalSlides > 1): ?>

                        <button
                            class="carousel-control-prev"
                            type="button"
                            data-bs-target="#photoCarousel"
                            data-bs-slide="prev">

                            <span
                                class="carousel-control-prev-icon"
                                aria-hidden="true">
                            </span>

                            <span class="visually-hidden">
                                Anterior
                            </span>

                        </button>


                        <button
                            class="carousel-control-next"
                            type="button"
                            data-bs-target="#photoCarousel"
                            data-bs-slide="next">

                            <span
                                class="carousel-control-next-icon"
                                aria-hidden="true">
                            </span>

                            <span class="visually-hidden">
                                Próximo
                            </span>

                        </button>

                    <?php endif; ?>

                </div>
                <!-- Fim Carrossel de Empresas -->

            </div>
        </div>


        <!-- Linha inferior da Seção 5 -->
        <div
            class="row mt-5 mb-5"
            style="border-bottom: 4px solid #FFC200;">
        </div>

    </div>

</div>

<!-- =========================================================
     FIM DA SEÇÃO 5
     ========================================================= -->




      <!-- Seção 6 -->
      <div class="container-fluid" style="background-color: #FFC200; color: #ffffff; height: 400px; display: flex; justify-content: center; align-items: center;">
      <div class="container text-center">
      <div class="row" id="planos" style="height: 25px;"></div>
      <h2 style="font-weight: 800;">Aproveite as vantagens de fazer parte da
      nossa rede e impulsione o crescimento
      do seu negócio.</h2>
      </div>
      </div>
      <!-- Fim Seção 6-->

      <!-- Seção 7 -->

<div class="container-fluid secao py-5" style="background-color:#f8f8f8;">
  <div class="container text-center">

    <img src="assets/img/vantagens.png" class="img-fluid mb-4">

    <div class="row text-center mt-5 mb-3">
      <h3>
        Planos acessíveis para diferentes necessidades de negócios.
        Conecte-se, aprenda e cresça com a ACIF!
      </h3>
    </div>

    <!-- 🔶 BLOCO MANTIDO -->
    <div class="row text-center mt-5 mb-5" style="background-color: #FFC200; padding-top: 20px; padding-bottom: 20px; width: 100%;">
      <h2 style="color: #ffffff; font-weight: 800;">VALORES EXCLUSIVOS PARA ASSOCIADOS</h2>
    </div>

    <!-- CARDS -->
    <div class="row justify-content-center text-center">

      <!-- Com Podcast - MEI -->
      <div class="col-md-3 mb-4">
        <div class="card border-0 shadow h-100 d-flex justify-content-center">
          <div class="card-header text-white text-center mt-4" style="background-color:#FFC200;">
            <h5 class="mb-0">Com Podcast</h5>
          </div>
          <div class="card-body d-flex flex-column justify-content-center align-items-center">
            <h4 class="font-weight-bold">MEI</h4>
            <h2 style="color:#FFC200; font-weight:800;">R$ 1.170,00</h2>
            <p style="font-size: 16px; margin-top: 30px;">* Os valores serão proporcionais ao período de entrada.</p>   

          </div>
        </div>
      </div>

      <!-- Com Podcast - ME -->
      <div class="col-md-3 mb-4">
        <div class="card border-0 shadow h-100 d-flex justify-content-center">
          <div class="card-header text-white text-center mt-4" style="background-color:#FFC200;">
            <h5 class="mb-0">Com Podcast</h5>
          </div>
          <div class="card-body d-flex flex-column justify-content-center align-items-center">
            <h4 class="font-weight-bold">ME</h4>
            <h2 style="color:#FFC200; font-weight:800;">R$ 1.630,00</h2>
            <p style="font-size: 16px; margin-top: 30px;">* Os valores serão proporcionais ao período de entrada.</p> 
          </div>
        </div>
      </div>

      <!-- Sem Podcast - MEI -->
      <div class="col-md-3 mb-4">
        <div class="card border-0 shadow h-100 d-flex justify-content-center">
          <div class="card-header bg-dark text-white text-center mt-4">
            <h5 class="mb-0">Sem Podcast</h5>
          </div>
          <div class="card-body d-flex flex-column justify-content-center align-items-center">
            <h4 class="font-weight-bold">MEI</h4>
            <h2 style="font-weight:800;">R$ 920,00</h2>
           <p style="font-size: 16px; margin-top: 30px;">* Os valores serão proporcionais ao período de entrada.</p> 
          </div>
        </div>
      </div>

      <!-- Sem Podcast - ME -->
      <div class="col-md-3 mb-4">
        <div class="card border-0 shadow h-100 d-flex justify-content-center">
          <div class="card-header bg-dark text-white text-center mt-4">
            <h5 class="mb-0">Sem Podcast</h5>
          </div>
          <div class="card-body d-flex flex-column justify-content-center align-items-center">
            <h4 class="font-weight-bold">ME</h4>
            <h2 style="font-weight:800;">R$ 1.380,00</h2>
           <p style="font-size: 16px; margin-top: 30px;">* Os valores serão proporcionais ao período de entrada.</p> 
          </div>
        </div>
      </div>

    </div>

    <!-- CTA FINAL -->
    <div class="row text-center mt-5">
      <h2 style="font-weight: 800;">Participe Agora</h2>
    </div>
    <div class="row text-center mt-3">
      <a href="https://wa.me/5516994159884?text=Olá, gostaria de participar da Rede de Negócios ACIF!" target="_blank">
        <button class="btn btn-lg text-white" style="background-color:#FFC200;">
          ENTRAR NA REDE
        </button>
      </a>
    </div>

  </div>
</div>

<!-- Fim Seção -->


<!-- Seção 7

      <div class="container-fluid secao">
      <div class="container" style="display:flex; justify-content: center; align-items: center; flex-direction: column;">
      <div class="text-center">
      <img src="assets/img/vantagens.png" class="img-fluid">
      </div>
      <div class="row text-center mt-5 mb-3">
      <h3>Planos acessíveis para diferentes necessidades de negócios.
      Conecte-se, aprenda e cresça com a ACIF!</h3>
      </div>

      <div class="row text-center mt-5 mb-5" style="background-color: #FFC200; padding-top: 20px; padding-bottom: 20px; width: 100%;">
      <h2 style="color: #ffffff; font-weight: 800;">VALORES EXCLUSIVOS PARA ASSOCIADOS</h2>
      </div>

      <div class="row mb-3" style=" width: 100%; display: flex; justify-content: center; align-items: center;">
      <div class="row" style="border-left: #cacaca solid 8px; margin: 10px; display: flex; justify-content: center; align-items: center; height: 60px;"><h3>Com Podcast</h3></div>
      <div class="col-4" style="background-color: #ebebeb; margin: 10px; display: flex; justify-content: center; align-items: center; height: 80px;"><h2>MEI</h2></div>
      <div class="col-6" style="background-color: #ebebeb; margin: 10px; display: flex; justify-content: center; align-items: center; height: 80px;"><h2><strong>R$1170,00</strong></h2></div>
      </div>
      <div class="row mb-3" style=" width: 100%; display: flex; justify-content: center; align-items: center;">
      <div class="col-4" style="background-color: #ebebeb; margin: 10px; display: flex; justify-content: center; align-items: center; height: 80px;"><h2>ME</h2></div>
      <div class="col-6" style="background-color: #ebebeb; margin: 10px; display: flex; justify-content: center; align-items: center; height: 80px;"><h2><strong>R$1630,00</strong></h2></div>
      </div>

      <div class="row mb-3" style=" width: 100%; display: flex; justify-content: center; align-items: center;">
      <div class="row" style="border-left: #cacaca solid 8px; margin: 10px; display: flex; justify-content: center; align-items: center; height: 60px;"><h3>Sem Podcast</h3></div>
      <div class="col-4" style="background-color: #ebebeb; margin: 10px; display: flex; justify-content: center; align-items: center; height: 80px;"><h2>MEI</h2></div>
      <div class="col-6" style="background-color: #ebebeb; margin: 10px; display: flex; justify-content: center; align-items: center; height: 80px;"><h2><strong>R$920,00</strong></h2></div>
      </div>
      <div class="row mb-3" style=" width: 100%; display: flex; justify-content: center; align-items: center;">
      <div class="col-4" style="background-color: #ebebeb; margin: 10px; display: flex; justify-content: center; align-items: center; height: 80px;"><h2>ME</h2></div>
      <div class="col-6" style="background-color: #ebebeb; margin: 10px; display: flex; justify-content: center; align-items: center; height: 80px;"><h2><strong>R$1380,00</strong></h2></div>
      </div>

      <div class="row text-center mt-5 mb-5">
      <h2 style="font-weight: 800;">"Participe Agora"</h2>
      </div>
      <div class="row text-center mt-3 mb-5">
      <a href="https://wa.me/5516994159884?text=Ol%C3%A1%2C%20gostaria%20de%20participar%20da%20Rede%20de%20Neg%C3%B3cios%20ACIF!" target="_blank"><button class="btn btn-rede">ENTRAR NA REDE</button></a>
      </div>

      
      </div>
      </div>
      Fim Seção -->

      <!-- Seção 8 -->
      <div class="container-fluid divisao2" id="faq">
      <div class="container">
      <div class="row">
      <h2 style="font-weight: 800;">Dúvidas Frequentes</h2>
      </div>
      </div>
      </div>

      <div class="container-fluid">
      <div class="container">
      <div class="row text-center mt-5 mb-5">
      <p style="font-size: 25px;">Aqui, você encontra respostas para as perguntas mais comuns sobre o programa.</p>
      </div>

      <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
      <div class="titulo" style="background-color: #ffC200; color: #ffffff; display: flex; justify-content: center; align-items: center; padding: 30px;" ><h5>Quem pode participar da Rede de Negócios ACIF?</h5></div>
      <div class="" style="display: flex; justify-content: center; align-items: center; padding: 30px; text-align: justify;"><p>Empresas de todos os portes e segmentos podem fazer parte, desde que seja associados da Acif.</p></div>
      </div>

      <div class="col">
      <div class="titulo" style="background-color: #ffC200; color: #ffffff; display: flex; justify-content: center; align-items: center; padding: 40px;" ><h5>Qual a duração do programa?</h5></div>
      <div class="" style="display: flex; justify-content: center; align-items: center; padding: 30px; text-align: justify;"><p>O programa tem duração de 12 meses, com possibilidade de renovação.</p></div>
      </div>

      <div class="col">
      <div class="titulo" style="background-color: #ffC200; color: #ffffff; display: flex; justify-content: center; align-items: center; padding: 40px;" ><h5>Como posso fazer parte?</h5></div>
      <div class="" style="display: flex; justify-content: center; align-items: center; padding: 30px; text-align: justify;"><p>Basta se inscrever clicando no botão abaixo e verificar a disponibilidade de segmento.</p></div>
      </div>
      </div>

      <div class="row text-center">
        <h3 style="font-weight: 700;">Sua empresa pode ir mais longe — e você não precisa crescer sozinho!</h3>
        <p>Entre para a Rede de Negócios ACIF, conecte-se com empresários, gere oportunidades e transforme networking em negócios.</p>
     </div>

      <div class="row text-center mt-5 mb-2">
      <h2 style="font-weight: 800;">"Faça parte e comece a crescer em rede!"</h2>
      </div>
      <div class="row text-center mb-5">
      <a href="https://wa.me/5516994159884?text=Ol%C3%A1%2C%20gostaria%20de%20participar%20da%20Rede%20de%20Neg%C3%B3cios%20ACIF!" target="_blank"><button class="btn btn-rede" style="width: 50%; height: 120px; font-weight: 800; font-size: 25px;">PARTICIPE AGORA</button></a>
      </div>
      </div>
      </div>
      <!-- FIm Seção 8-->



      <!--rodape-->
      <div class="container-fluid" style="background-color: #000; height: 80vh;">
      <div class="container">
      <div class="row">
      <div class="col" style="padding-top: 10%; flex-direction: column;"><img src="assets/img/logo-rodape.png" class="img-fluid" style="width: 70%;"></div>
      <div class="col"style="padding-top: 5%; color:#ffffff;">
      <h3 style="font-weight: 600;">Menu</h3>
      <a class="nav-link2" href="#arede">A REDE</a><br>
      <a class="nav-link2" href="#beneficios">BENEFÍCIOS</a><br>
      <a class="nav-link2" href="#metodologia">METODOLOGIA</a><br>
      <a class="nav-link2" href="#planos">PLANOS</a><br>
      <a class="nav-link2" href="#">CONTATO</a><br>
      <a class="nav-link2" href="#faq">FAQ</a><br>
      <a class="nav-link2" href="#">LOGIN</a><br>   
      <a class="nav-link2" href="login.php">ADMIN</a><br>
      </div>
      <div class="col"style="padding-top: 5%; color:#ffffff;">
      <h3 style="font-weight: 600;">Localização</h3>
      <p>R. Monsenhor Rosa, 1940 - Centro<br>
      Franca - SP - CEP 14400-670</p>
      <p><strong>Atendimento:</strong></p>
      <p>Seg. a Sex. das 8h às 18h</p>
      <p><strong>Dúvidas, Reclamações e Sugestões</strong></p>
      <p><strong>Entre em contato conosco:</strong></p>
      <p>(16) 3711-1700 - (16) 9 9973 0195</p>
      <p>CNPJ: 47985577/0001-63</p>
      </div>
      </div>
      <div class="row" style="border-bottom: 2px solid #ffC200; margin-top: 50px;"></div>
      <div class="row text-center" style="color: #ffffff; margin-top: 30px;"><p>Todos os direitos resevado ACIF - Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" style="color:#ffC200; text-decoration: none; ">AGÊNCIA ACIF</a></p>
      </div>
      <!-- Fim rodape-->

      <!-- Botão Back to Top -->
      <button id="backToTop">
      ↑
      </button>

      <!-- Scripts -->
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Coloque o jQuery aqui, antes do seu script JS -->

      <script>
  // Exibir o botão quando rolar a página
  $(window).scroll(function() {
    if ($(this).scrollTop() > 100) {
      $('#backToTop').fadeIn().addClass('show');
    } else {
      $('#backToTop').fadeOut().removeClass('show');
    }
  });

  // Voltar para o topo ao clicar no botão
  $('#backToTop').click(function() {
    $('html, body').animate({ scrollTop: 0 }, 600); // Desliza para o topo
  });
</script>

<script>
 // Seleciona todos os vídeos e seus controles
const videos = document.querySelectorAll('.videoPlayer');
const playPauseBtns = document.querySelectorAll('.playPauseBtn');
const progressBars = document.querySelectorAll('.progressBar');
const muteBtns = document.querySelectorAll('.muteBtn');
const fullscreenBtns = document.querySelectorAll('.fullscreenBtn');

// Adiciona eventos a cada botão de play/pause, progressBar, mute e fullscreen
videos.forEach((video, index) => {
    const playPauseBtn = playPauseBtns[index];
    const progressBar = progressBars[index];
    const muteBtn = muteBtns[index];
    const fullscreenBtn = fullscreenBtns[index];

    // Play/Pause
    playPauseBtn.addEventListener('click', () => {
        if (video.paused) {
            video.play();
            playPauseBtn.innerHTML = '<i class="bi bi-pause-fill"></i>';
        } else {
            video.pause();
            playPauseBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
        }
    });

    // Atualiza a progressBar conforme o vídeo avança
    video.addEventListener('timeupdate', () => {
        const progress = (video.currentTime / video.duration) * 100;
        progressBar.value = progress;
    });

    // Controla a progressão do vídeo via a progressBar
    progressBar.addEventListener('input', () => {
        const time = (progressBar.value / 100) * video.duration;
        video.currentTime = time;
    });

    // Mudo a funcionalidade de mudo
    muteBtn.addEventListener('click', () => {
        video.muted = !video.muted;
        muteBtn.innerHTML = video.muted ? '<i class="bi bi-volume-mute-fill"></i>' : '<i class="bi bi-volume-up-fill"></i>';
    });

    // Tela cheia
    fullscreenBtn.addEventListener('click', () => {
        if (video.requestFullscreen) {
            video.requestFullscreen();
        } else if (video.mozRequestFullScreen) {
            video.mozRequestFullScreen();
        } else if (video.webkitRequestFullscreen) {
            video.webkitRequestFullscreen();
        } else if (video.msRequestFullscreen) {
            video.msRequestFullscreen();
        }
    });
});

</script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>