<?php
require_once 'api_cotacoes.php';
$cotacoes = obterCotacoesFormatadas();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easylog Serviços e Logística LTDA</title>
    <link rel="icon" href="images/fav.png" type="image/png">
    <link rel="stylesheet" href="css/style.css">
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- CDN no <head> -->

    <!-- HTML -->

</head>

<body>
    <!-- Cabeçalho fixo -->
    <header class="header">
        <div class="container">
            <!-- Logo da empresa -->
            <div class="logo">
                <img src="images/logo.png" alt="Easylog Logo" class="logo-img">
            </div>
            <!-- Barra de cotações com taxa de 8% -->
            <div class="cotacoes-bar">
    <?php if (isset($cotacoes['status']) && $cotacoes['status'] === 'fechado'): ?>
        <div class="cotacao-aviso">
            <?= htmlspecialchars($cotacoes['mensagem']) ?>
        </div>
    <?php else: ?>
        <?php foreach ($cotacoes as $moeda => $dados): ?>
            <div class="cotacao-item">
                <span class="moeda"><?= $moeda ?>:</span>
                <span class="<?= $dados['disponivel'] ? 'valor' : 'cotacao-indisponivel' ?>">
                    <?php if ($dados['disponivel']): ?>
                        <?php
                        // Trunca em 2 casas decimais sem arredondar
                        $valorTruncado = floor($dados['valor_final'] * 100) / 100;
                        echo 'R$ ' . number_format($valorTruncado, 2, ',', '.');
                        ?>
                    <?php else: ?>
                        ---
                    <?php endif; ?>
                </span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
            <!-- Menu de navegação -->
            <nav class="nav">
                <ul class="nav-menu">
                    <li><a href="#home" data-translate="nav-home">HOME</a></li>
                    <li><a href="#empresa" data-translate="nav-empresa">EMPRESA</a></li>
                    <li><a href="#servicos" data-translate="nav-servicos">SERVIÇOS</a></li>
                    <li><a href="#ferramentas" data-translate="nav-ferramentas">FERRAMENTAS</a></li>
                    <li><a href="#equipe" data-translate="nav-equipe">EQUIPE</a></li>
                    <li><a href="#contato" data-translate="nav-contato">CONTATO</a></li>
                </ul>

                <!-- Seletor de idiomas -->
                <div class="custom-select">
                    <div class="selected">
                        <img src="images/BRA.png" alt="PT"> <span>PT</span>
                    </div>
                    <div class="options">
                        <div data-lang="pt-BR">
                            <img src="images/BRA.png" alt="PT"> <span>PT</span>
                        </div>
                        <div data-lang="en">
                            <img src="images/EUA.png" alt="EN"> <span>EN</span>
                        </div>
                        <div data-lang="es">
                            <img src="images/ESP.png" alt="ES"> <span>ES</span>
                        </div>
                        <div data-lang="cn">
                            <img src="images/CHI.png" alt="CN"> <span>CN</span>
                        </div>
                        <div data-lang="ru">
                            <img src="images/RUS.png" alt="CN"> <span>RU</span>
                        </div>
                    </div>
                </div>

                <!-- Menu mobile toggle -->
                <div class="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Conteúdo principal -->
    <main class="main-content">
        <!-- Seção HOME -->
        <section id="home" class="section home-section">
            <div class="container">
                <!-- Carrossel de serviços -->
                <div class="services-carousel">
    <div class="carousel-container">
        <div class="carousel-slide active">
            <div class="service-card">
                <div class="service-video">
                    <div class="video-container">
                        <div class="video-placeholder">
                            <video autoplay muted loop playsinline preload="metadata" class="w-full rounded-lg shadow-lg">
                    <source src="videos/despacho_aduaneiro.mp4" type="video/mp4">
                        </div>
                    </div>
                </div>
                <h3 data-translate="service-customs">DESEMBARAÇO ADUANEIRO</h3>
                <p data-translate="service-customss-desc">Contamos com equipes distintas para processos de Exportação e Importação, visando atendimento especializado para cada tipo de operação.</p>
            </div>
        </div>
        <div class="carousel-slide">
            <div class="service-card">
                <div class="service-video">
                    <div class="video-container">
                        <div class="video-placeholder">
                            <video autoplay muted loop playsinline preload="metadata" class="w-full rounded-lg shadow-lg">
                    <source src="videos/transporte_maritimo.mp4" type="video/mp4">
                        </div>
                    </div>
                </div>
                <h3 data-translate="service-tax">TRANSPORTE MARÍTIMO</h3>
                <p data-translate="service-maritime-desc">Principal atividade desenvolvida pela EASYLOG, o transporte marítimo apresenta uma ótima relação custo-benefício para as cargas de maior volume e/ou peso e que não demandam entrega imediata.</p>
            </div>
        </div>

        <div class="carousel-slide">
            <div class="service-card">
                <div class="service-video">
                    <div class="video-container">
                        <div class="video-placeholder">
                            <video autoplay muted loop playsinline preload="metadata" class="w-full rounded-lg shadow-lg">
                    <source src="videos/transporte_aereo.mp4" type="video/mp4">
                        </div>
                    </div>
                </div>
                <h3 data-translate="service-air">TRANSPORTE AÉREO</h3>
                <p data-translate="service-air-desc">Operando através de uma rede de parceiros cuidadosamente selecionados, contamos com uma estrutura dedicada ao atendimento no transporte aéreo em qualquer aeroporto do Brasil e do mundo.</p>
            </div>
        </div>
        <div class="carousel-slide">
            <div class="service-card">
                <div class="service-video">
                    <div class="video-container">
                        <div class="video-placeholder">
                            <video autoplay muted loop playsinline preload="metadata" class="w-full rounded-lg shadow-lg">
                    <source src="videos/transporte_rodoviario.mp4" type="video/mp4">
                        </div>
                    </div>
                </div>
                <h3 data-translate="service-logistics">TRANSPORTE RODOVIÁRIO</h3>
                <p data-translate="service-road-desc">Com mais de 25 anos de experiência no transporte de cargas containerizadas e devidamente registrado no RNTRC (Registro Nacional de Transportes Rodoviários de Cargas), operamos nos principais portos de Santa Catarina com frota própria e terceirizada.</p>
            </div>
        </div>
        <div class="carousel-slide">
            <div class="service-card">
                <div class="service-video">
                    <div class="video-container">
                        <div class="video-placeholder">
                            <video autoplay muted loop playsinline preload="metadata" class="w-full rounded-lg shadow-lg">
                    <source src="videos/seguro_internacional.mp4" type="video/mp4">
                        </div>
                    </div>
                </div>
                <h3 data-translate="service-insurance">SEGURO INTERNACIONAL</h3>
                <p data-translate="service-insurance-desc1">Oferecemos seguro internacional de cargas nos modais marítimo, aéreo, rodoviário. Visando agilidade no processo, operamos com contratação simplificada, bastando o cliente nos apresentar cópia da fatura comercial, packing list e conhecimento de embarque.</p>
            </div>
        </div>

        <div class="carousel-slide">
            <div class="service-card">
                <div class="service-video">
                    <div class="video-container">
                        <div class="video-placeholder">
                            <i class="fas fa-play"></i>
                            <span data-translate="video-placeholder">Vídeo em produção</span>
                        </div>
                    </div>
                </div>
                <h3 data-translate="service-maritime4">TESTE</h3>
                <p data-translate="service-maritime-desc4">Teste</p>
            </div>
        </div>
    </div>
</div>
                    </div>

                    <!-- Controles do carrossel -->
                    <div class="carousel-controls">
                        <button class="carousel-btn prev" onclick="previousSlide()">
                            <i class="fas fa-chevron-left"></i>
                        </button>

                        <span class="dot" onclick="goToSlide(1)"></span>
                        <span class="dot" onclick="goToSlide(2)"></span>
                        <span class="dot" onclick="goToSlide(3)"></span>
                        <span class="dot" onclick="goToSlide(4)"></span>
                        <span class="dot" onclick="goToSlide(5)"></span>
                        <span class="dot" onclick="goToSlide(6)"></span>

                        <button class="carousel-btn next" onclick="nextSlide()">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
        </section>

        <!-- Seção EMPRESA -->
        <section id="empresa" class="section empresa-section">
            <div class="container">
                <h2 class="section-title" data-translate="empresa-title">EMPRESA</h2>
                <h3 class="team-section-title" data-translate="empresa-who-title">QUEM SOMOS</h3>
                <div class="empresa-content">
                    <div class="tool-card">
                        <p data-translate="empresa-who-p1">
                            A Easylog Serviços e Logística Ltda iniciou suas atividades em fevereiro de 2000 em Itajaí,
                            SC – Brasil. Desde nossa concepção até os dias de hoje, contamos sempre com uma cadeia de
                            agenciamento distribuída por todo o globo, formada por parceiros altamente treinados nas
                            rotinas do comércio exterior, fato este que nos possibilita operar com qualidade e segurança
                            de e para qualquer porto ou aeroporto do mundo.
                        </p>
                        <br>
                        <p data-translate="empresa-who-p2">
                            Estas parcerias proporcionam aos nossos clientes exportadores e importadores uma opção
                            diferenciada, consequência da combinação entre a extensiva experiência dos profissionais da
                            EASYLOG e a vasta gama de serviços logísticos especializados que os nossos parceiros
                            oferecem por todo o globo.
                        </p>
                        <br>
                        <p data-translate="empresa-who-p3">
                            Estamos certos que poderemos ajudar a fortalecer o desempenho de sua empresa, alcançando
                            seus clientes de forma mais eficiente. Nós estamos comprometidos a alcançar este objetivo
                            sendo a fonte principal para sua logística de distribuição, transportes marítimos e aéreos,
                            fretes rodoviários, seguros internacionais de cargas, despachos aduaneiros, bem como,
                            projetos de gerenciamento de cadeia de produção.
                        </p>
                    </div>
                    <br><br>
                    <div class="empresa-block">
                        <h3 class="section-title" data-translate="empresa-mvv-title">MISSÃO, VISÃO E VALORES</h3>
                        <div class="mission-vision-values">
                            <div class="mission">
                                <h4 data-translate="empresa-mission-title">Nossa Missão</h4>
                                <p data-translate="empresa-mission-text">
                                    Nossa missão é sermos parte integrante da cadeia de suprimento desde a compra até a
                                    entrega do produto ao consumidor final, oferecer soluções logísticas competitivas e
                                    de alta qualidade, com prazos definidos, visando superar a satisfação dos nossos
                                    Clientes.
                                </p>
                            </div>
                            <div class="vision">
                                <h4 data-translate="empresa-vision-title">Nossa Visão</h4>
                                <p data-translate="empresa-vision-text">
                                    Nossa visão é sermos reconhecidos como um eficiente facilitador do comércio
                                    internacional, buscando o contínuo aperfeiçoamento dos processos, objetivando
                                    serviços de qualidade focado nas necessidades dos nossos Clientes.
                                </p>
                            </div>
                            <div class="values">
                                <h4 data-translate="empresa-values-title">Nossos Valores</h4>
                                <p data-translate="empresa-values-text">
                                    Comprometimento com a Excelência: Buscamos constantemente a qualidade em nossos
                                    serviços, aprimorando processos e inovando para entregar soluções logísticas que
                                    superem as expectativas dos nossos clientes.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seção SERVIÇOS -->
        <section id="servicos" class="section servicos-section">
            <div class="container">
                <h2 class="section-title" data-translate="servicos-title">SERVIÇOS</h2>

                <div class="services-list">
                    <!-- Serviço 1: Desembaraço Aduaneiro -->
                    <div class="service-item">
                        <div class="service-header" onclick="toggleService(1)">
                            <h3 data-translate="service-customs">DESEMBARAÇO ADUANEIRO</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div id="service-1" class="service-content">
                            <p data-translate="customs-intro">
                                Contamos com equipes distintas para processos de Exportação e Importação, visando
                                atendimento especializado para cada tipo de operação. Utilizamos os mais modernos
                                softwares de execução e monitoramento dos processos aduaneiros, garantindo follow-up em
                                tempo real aos nossos clientes e acuracidade das informações. Estamos localizados
                                estrategicamente a 1km de distância dos portos de Itajai e Navegantes, bem como,
                                dispomos de representação nos demais portos brasileiros. Através da nossa cadeia global
                                de agenciamento, podemos ofertar também serviços de despacho aduaneiro junto as
                                alfândegas de mais de 100 países.
                            </p>

                            <h4 data-translate="customs-services-title">Principais serviços ofertados:</h4>

                            <div class="service-subsection">
                                <h5 data-translate="customs-export-title">Despacho Aduaneiro – Exportação</h5>
                                <ul>
                                    <li data-translate="customs-export-1">Assessoria na exportação através da confecção
                                        das cambiais, tais como: fatura comercial, packing-list, borderôs bancários,
                                        certificados (Form "A", Fitossanitário, etc).</li>
                                    <li data-translate="customs-export-2">Processo de envio de amostras - via Declaração
                                        Simplificada de Exportação (DSE).</li>
                                    <li data-translate="customs-export-3">Levantamento das exigências do país de destino
                                        da exportação, em relação aos documentos, certificados e legislação aduaneira.
                                    </li>
                                    <li data-translate="customs-export-4">Disponibilidade de serviços de paletização e
                                        armazenagem</li>
                                    <li data-translate="customs-export-5">Apoio Operacional: Booking-Consulta/Liberação
                                        e Retirada de Vazio, Coordenação - Ova/Desova</li>
                                    <li data-translate="customs-export-6">Liberação com Ministério da Agricultura</li>
                                    <li data-translate="customs-export-7">Liberação com IBAMA</li>
                                    <li data-translate="customs-export-8">Liberação com ANVISA</li>
                                </ul>
                            </div>

                            <div class="service-subsection">
                                <h5 data-translate="customs-import-title">Despacho Aduaneiro – Importação</h5>
                                <ul>
                                    <li data-translate="customs-import-1">Confecção de planilha de custos –
                                        nacionalização</li>
                                    <li data-translate="customs-import-2">Confecção L.I. – D.I.</li>
                                    <li data-translate="customs-import-3">Drawback suspensão (Verde, Amarelo)</li>
                                    <li data-translate="customs-import-4">Conferência / Vistoria junto aos órgãos
                                        anuentes</li>
                                    <li data-translate="customs-import-5">Acompanhamento D.T.A. para porto seco e outros
                                        recintos alfandegados</li>
                                    <li data-translate="customs-import-6">Pagamento de tributos</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Serviço 2: Transporte Marítimo -->
                    <div class="service-item">
                        <div class="service-header" onclick="toggleService(2)">
                            <h3 data-translate="service-maritime">TRANSPORTE MARÍTIMO</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="service-content" id="service-2">
                            <p data-translate="maritime-p1">
                                Principal atividade desenvolvida pela EASYLOG, o transporte marítimo apresenta uma ótima
                                relação custo-benefício para as cargas de maior volume e/ou peso e que não demandam
                                entrega imediata. Possuímos contratos e acordos com todos os armadores que operam no
                                Brasil, garantindo assim aos nossos clientes a maior quantidade de escalas semanais do
                                mercado.
                            </p>
                            <p data-translate="maritime-p2">
                                Em virtude do volume de containers que movimentamos, nos configuramos em um dos maiores
                                NVOCC's do Brasil, fato este que nos confere ótimo poder de negociação junto aos
                                armadores, garantindo assim aos nossos clientes tarifas extremamente competitivas e
                                certeza de disponibilidade de espaço e containers em bases semanais.
                            </p>
                            <p data-translate="maritime-p3">
                                Profissionalismo, dedicação e confiabilidade são algumas das marcas registradas dos
                                nossos serviços, resultado de um seleto grupo de profissionais aliados a uma cadeia de
                                agenciamento exclusivo em todo o globo. Operamos com cargas FCL, LCL e cargas de projeto
                                em de qualquer porto no Brasil, tanto na EXPORTAÇÃO como IMPORTAÇÃO.
                            </p>
                        </div>
                    </div>

                    <!-- Serviço 3: Transporte Aéreo -->
                    <div class="service-item">
                        <div class="service-header" onclick="toggleService(3)">
                            <h3 data-translate="service-air">TRANSPORTE AÉREO</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="service-content" id="service-3">
                            <p data-translate="air-p1">
                                A EASYLOG oferece consistentemente serviços de alta qualidade também no modal aéreo,
                                através de uma rede de parceiros cuidadosamente selecionados, que garantem segurança e
                                abrangência na cadeia de serviços de transporte, visando um atendimento mais ágil e
                                especializado.
                            </p>
                            <p data-translate="air-p2">
                                Possuímos forte poder de compra junto às principais companhias aéreas, oferecendo aos
                                nossos clientes excelentes serviços em centenas de rotas, com flexibilidade e preços
                                competitivos.
                            </p>

                            <h4 data-translate="air-services-title">Principais serviços aéreos:</h4>
                            <ul>
                                <li data-translate="air-service-1">Serviço de Consolidadas</li>
                                <li data-translate="air-service-2">Hand Carry</li>
                                <li data-translate="air-service-3">Embarques IATA direto</li>
                                <li data-translate="air-service-4">Opções de entrega flexíveis</li>
                                <li data-translate="air-service-5">Airport to Airport, Door to Door</li>
                                <li data-translate="air-service-6">Cargas com dimensões especiais</li>
                                <li data-translate="air-service-7">Consolidação e Desconsolidação de cargas</li>
                                <li data-translate="air-service-8">Serviço Global de Charters</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Serviço 4: Transporte Rodoviário -->
                    <div class="service-item">
                        <div class="service-header" onclick="toggleService(4)">
                            <h3 data-translate="service-road">TRANSPORTE RODOVIÁRIO</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="service-content" id="service-4">
                            <p data-translate="road-p1">
                                Com mais de 25 anos de experiência no transporte de cargas containerizadas e devidamente
                                registrado no RNTRC (Registro Nacional de Transportes Rodoviários de Cargas), operamos
                                nos principais portos de Santa Catarina com frota própria e terceirizada. Operamos
                                também com cargas soltas em geral e possuímos parcerias com empresas especializadas em
                                transportes de cargas super-pesadas e super-dimensionadas, bem como, transporte em
                                regime de trânsito aduaneiro (D.T.A.). No Mercosul atendemos o transporte rodoviário
                                através de parceiros credenciados, nas condições de carga fracionada e carregamento
                                full, tanto na importação como exportação.
                            </p>
                        </div>
                    </div>

                    <!-- Serviço 5: Seguro Internacional -->
                    <div class="service-item">
                        <div class="service-header" onclick="toggleService(5)">
                            <h3 data-translate="service-insurance">SEGURO INTERNACIONAL DE CARGAS</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="service-content" id="service-5">
                            <p data-translate="insurance-p1">
                                Oferecemos seguro internacional de cargas nos modais marítimo, aéreo, rodoviário.
                                Visando agilidade no processo, operamos com contratação simplificada, bastando o cliente
                                nos apresentar cópia da fatura comercial, packing list e conhecimento de embarque. A
                                cobertura é automaticamente concedida no momento em que o embarque é aprovado pelo
                                cliente. Em caso de sinistro, efetuamos gerenciamento de documentos e completa
                                assistência.
                            </p>

                            <h4 data-translate="insurance-coverage-title">Coberturas indenizáveis:</h4>
                            <ul>
                                <li data-translate="insurance-coverage-1">FOB</li>
                                <li data-translate="insurance-coverage-2">FOB + FRETE</li>
                                <li data-translate="insurance-coverage-3">FOB + FRETE + SEGURO</li>
                                <li data-translate="insurance-coverage-4">FOB + FRETE + SEGURO + 10% DESPESAS DIVERSAS
                                </li>
                            </ul>

                            <p data-translate="insurance-import-note">
                                No seguro de carga importada também pode-se acrescentar as seguintes coberturas:
                            </p>
                            <ul>
                                <li data-translate="insurance-import-1">Lucros Esperados (mercadorias destinadas a
                                    comercialização ou industrialização)</li>
                                <li data-translate="insurance-import-2">Impostos: II (imposto de importação), IPI
                                    (imposto sobre produtos industrializados), ICMS, PIS e COFINS</li>
                            </ul>

                            <h4 data-translate="insurance-clauses-title">Cláusulas de Cobertura:</h4>
                            <ul>
                                <li data-translate="insurance-clause-1">AÉREO – All Risk – já incluída a cláusula
                                    especial de guerra e greve</li>
                                <li data-translate="insurance-clause-2">MARÍTMO – Ampla cláusula "A" já incluída a
                                    cláusula especial de guerra e greve</li>
                                <li data-translate="insurance-clause-3">TERRESTRE – All Risk – já incluída a cláusula
                                    especial de greve</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Serviço 6: A definir -->
                    <div class="service-item">
                        <div class="service-header" onclick="toggleService(6)">
                            <h3 data-translate="service-tbd">SERVIÇO A DEFINIR</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="service-content" id="service-6">
                            <p data-translate="service-tbd-text">Texto a definir.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seção FERRAMENTAS -->
        <section id="ferramentas" class="section ferramentas-section">
            <div class="container">
                <h2 class="section-title" data-translate="ferramentas-title">FERRAMENTAS</h2>

                <div class="tools-grid">
                    <div class="tool-card">
                        <div class="tool-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 data-translate="tool-deadline">Deadline Inquiry</h3>
                        <p data-translate="tool-deadline-desc">Consulte prazos e deadlines para suas operações.</p>
                        <a href="http://deadline.easylog.com.br/deadline.php" target="_blank" class="tool-btn">
                            <span data-translate="tool-access">Acessar</span>
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>

                    <div class="tool-card">
                        <div class="tool-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 data-translate="tool-webdraft">Web Draft</h3>
                        <p data-translate="tool-webdraft-desc">Acesse nossa ferramenta para documentos e rascunhos
                            online.</p>
                        <a href="http://draftweb.easylog.com.br:8080" target="_blank" class="tool-btn">
                            <span data-translate="tool-access">Acessar</span>
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seção EQUIPE -->
        <section id="equipe" class="section equipe-section">
            <div class="container">
                <h2 class="section-title" data-translate="equipe-title">EQUIPE</h2>

                <!-- Seção Direção -->
                <div class="team-section">
                    <h3 class="team-section-title" data-translate="team-direction">DIREÇÃO</h3>
                    <div class="team-grid coordinators">
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/anderson_ribeiro.jpg" alt="Foto do Diretor 1">
                            </div>
                            <h4 class="member-name">Anderson Ribeiro</h4>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/carlos_beling.jpg" alt="Foto do Diretor 2">
                            </div>
                            <h4 class="member-name">Carlos Beling</h4>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/cristina_rovere.jpg" alt="Foto do Diretor 3">
                            </div>
                            <h4 class="member-name">Cristina Rôvere</h4>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/jessica_ribeiro.jpg" alt="Foto do Diretor 4">
                            </div>
                            <h4 class="member-name">Jessica Ribeiro</h4>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/juliano_colares.jpg" alt="Foto do Diretor 5">
                            </div>
                            <h4 class="member-name">Juliano Colares</h4>
                        </div>
                    </div>
                </div>


                <!-- Seção Coordenação -->
                <div class="team-section">
                    <h3 class="team-section-title" data-translate="team-coordination">COORDENAÇÃO</h3>
                    <div class="team-grid coordinators">
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/alvaro_luiz.jpg" alt="Foto do Corrdenador 1">
                            </div>
                            <h4 class="member-name">Alvaro Luiz</h4>
                            <p class="member-role" data-translate="Legal and Human Resources">(Jurídico e Recursos Humanos)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/anderson_alexandre.jpg" alt="Foto do Corrdenador 2">
                            </div>
                            <h4 class="member-name">Anderson Alexandre</h4>
                            <p class="member-role" data-translate="Dispatch - Export">(Despacho - Exportação)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/andrey_schulz.jpg" alt="Foto do Corrdenador 3">
                            </div>
                            <h4 class="member-name">Andrey Schulz</h4>
                            <p class="member-role" data-translate="Commercial - ITJ">(Comercial - ITJ)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/bruna_breigil.jpg" alt="Foto do Corrdenador 4">
                            </div>
                            <h4 class="member-name">Bruna Brei-Gil</h4>
                            <p class="member-role"data-translate="Customer service">(Atendimento ao cliente)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/bruno_mello.jpg" alt="Foto do Corrdenador 4">
                            </div>
                            <h4 class="member-name">Bruno Mello</h4>
                            <p class="member-role" data-translate="Documentation">(Documentação)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/graziela_tabalipa.jpg" alt="Foto do Corrdenador 5">
                            </div>
                            <h4 class="member-name">Graziela Tabalipa</h4>
                            <p class="member-role"data-translate="Intercompany">(Intercompany)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/leonardo_dummer.jpg" alt="Foto do Corrdenador 6">
                            </div>
                            <h4 class="member-name">Leonardo Dummer</h4>
                            <p class="member-role" data-translate="Commercial - CWB">(Comercial - CWB)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/luan_soares.jpg" alt="Foto do Corrdenador 7">
                            </div>
                            <h4 class="member-name">Luan Soares</h4>
                            <p class="member-role" data-translate="Information Technology">(Tecnologia da Informação)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/renata_cabral.jpg" alt="Foto do Corrdenador 8">
                            </div>
                            <h4 class="member-name">Renata Cabral</h4>
                            <p class="member-role" data-translate="Financial">(Financeiro)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/rose_martins.jpg" alt="Foto do Corrdenador 9">
                            </div>
                            <h4 class="member-name">Rose Martins</h4>
                            <p class="member-role" data-translate="Dispatch - Import">(Depacho - Importação)</p>
                        </div>
                        <div class="team-member">
                            <div class="member-photo">
                                <img src="images/sibelle_machado.jpg" alt="Foto do Corrdenador 10">
                            </div>
                            <h4 class="member-name">Sibelle Machado</h4>
                            <p class="member-role" data-translate="Costing">(Custeio)</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seção CONTATO -->
<section id="contato" class="section contato-section">
    <div class="container">
        <h2 class="section-title" data-translate="contato-title">CONTATO</h2>

        <div class="contact-content">
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4 data-translate="contact-phone">Telefones</h4>
                        <a href="tel:+554733414800">(47) 3341-4800</a>
                        <p>Matriz - Itajaí, SC</p>
                        <br>
                        <a href="tel:+554132436800">(41) 3243-6800</a>
                        <p>Filial - Curitiba, PR</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4 data-translate="contact-email">E-mail</h4>
                        <a href="mailto:comercial@easylog.com.br">comercial@easylog.com.br</a>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4 data-translate="contact-address">Endereço</h4>
                        <p>Rua Herta Thieme, 103<br>
                            Barra do Rio, Itajaí, SC - Brasil<br>
                            CEP: 88305-645</p>
                        <a href="https://www.google.com/maps?ll=-26.89324,-48.673652&z=16&t=m&hl=pt-BR&gl=BR&mapclient=embed&cid=15522764624932125683"
                            target="_blank" class="gps-link">
                            <i class="fas fa-directions"></i>
                            <span data-translate="contact-gps">Ver no GPS</span>
                        </a>
                        <p>Rua Santa Catarina, 65, 901<br>
                            Água Verde, PR - Brasil<br>
                            CEP: 80620-100</p>
                        <a href="https://www.google.com/maps?ll=-25.460649,-49.28862&z=15&t=m&hl=pt-BR&gl=BR&mapclient=embed&cid=11186482208872197716"
                            target="_blank" class="gps-link">
                            <i class="fas fa-directions"></i>
                            <span data-translate="contact-gps">Ver no GPS</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="contact-actions-wrapper">
                <div class="contact-actions">
                    <a href="mailto:pricing@easylog.com.br" class="quote-btn">
                        <i class="fas fa-calculator"></i>
                        <span data-translate="contact-quote">Faça já sua cotação</span>
                    </a>

                    <a href="mailto:rh@easylog.com.br" class="quote-btn">
                        <i class="fa-solid fa-file"></i>
                        <span data-translate="contact-CV">Envie seu currículo</span>
                    </a>
                </div>
                
                <div class="social-separator"></div>
                <br><br><br><br><br><br><br><br>
                <div class="social-container">
                    <div class="social-links">
                        <a href="https://br.linkedin.com/company/easylog-servicos-e-logistica" target="_blank" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin"></i>
                        </a>
                        <a href="https://www.instagram.com/easylogservicoselogisticaltda/" target="_blank" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://share.google.com/UhKrl1oUk1mgVon3V" target="_blank" aria-label="Google">
                            <i class="fa-brands fa-google"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    </main>

    <!-- Rodapé -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <span class="footer-logo-text">Easylog Serviços e Logística LTDA ®</span>
                    <img src="images/fav.png" alt="Easylog Logo" class="footer-logo-img">
                    <span class="footer-logo-text">Todos os direitos reservados ©</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="js/translations.js"></script>
    <script src="js/main.js"></script>
</body>

</html>