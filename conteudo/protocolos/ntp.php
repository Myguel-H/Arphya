<!--
id: ntp
titulo: NTP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 16:50 -03
pre_requisitos: [ip]
proximos: []
tags: [ntp, tempo, sincronizacao]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NTP</title>
    <link class="logo-title" rel="icon" href="/static/logohosthome.webp" type="img-icon">
    <link rel="stylesheet" href="/style.css">
</head>

<body>

    <header>
        <div class="logo-name">
            <a href="/">
                <img src="/static/arphya_logo.png" alt="Arphya">
            </a>
        </div>
        <div class="header-actions">
            <nav>
                <ul class="menu">
                    <li><a href="/">Início</a></li>
                    <li><a href="/pages/publications.php">Publicações</a></li>
                    <li><a href="#">Tags</a></li>
                    <li><a href="/pages/timeline.php">Timeline</a></li>
                </ul>
            </nav>
            <div class="search-container">
                <form method="GET" action="/search.php">
                    <input type="text" name="search" placeholder="O que você quer saber?" class="search-input">
                    <label for="search" class="search-icon" title="Pesquisar">
                        <button class="search-icon" type="submit"><img src="/static/search-icon.webp" alt="Search Icon"></button>
                    </label>
                </form>
            </div>
        </div>
    </header>

    <nav class="sumary">
        <h3>Sumário</h3>
        <ul>
            <li><a href="#secao2">Resumo rápido</a></li>
            <li><a href="#secao3">Antes de começar</a></li>
            <li><a href="#secao4">Ao terminar, você vai entender</a></li>
            <li><a href="#secao5">Analogia para iniciantes</a></li>
            <li><a href="#secao6">Como o NTP funciona passo a passo</a></li>
            <li><a href="#secao7">Exemplo real</a></li>
            <li><a href="#secao8">Erros comuns</a></li>
            <li><a href="#secao9">Detalhes técnicos</a></li>
            <li><a href="#secao10">Onde aprender e praticar</a></li>
            <li><a href="#secao11">Glossário</a></li>
            <li><a href="#secao12">Próximos passos</a></li>
            <li><a href="#secao13">Referências</a></li>
        </ul>
    </nav>

    <main class="publi-content">
        <p style="font-size:0.9rem; color:#6b7280; margin:0 0 18px;">
            Publicado em 11/12/2026 às 16:50 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">NTP</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                NTP (Network Time Protocol) sincroniza relógios de computadores usando uma hierarquia de servidores e cálculos de atraso/offset. Ele busca aproximar o relógio local do tempo UTC, com tolerância e ajustes graduais ou degraus, dependendo da diferença. Usa UDP na porta 123; versões modernas podem usar criptografia/autenticação (NTS) para reduzir riscos (RFC 5905; RFC 8915).
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender IP e rede, como na <a href="ip.php">página de IP</a>. O NTP troca mensagens pela rede; a entrega é do IP/UDP.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>Como o NTP estima atraso e offset entre relógios.</li>
                <li>O que significam stratum, dispersão e sincronização.</li>
                <li>Por que "sincronizado" não significa exatidão perfeita.</li>
                <li>O que NTS/autenticação mudam e por que UDP 123 é sensível.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine um relógio que se ajusta com um sinal de um relógio de referência. Você compara a hora recebida com a sua, calcula o desvio e ajusta pouco a pouco, ou dá um passo corrigido quando a diferença é grande. O NTP faz algo parecido com relógios de computadores.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o sinal pode atrasar, interferir ou vir de uma fonte não confiável; o NTP estima atrasos e escolhe servidores, mas não cria precisão mágica. Também não garante que a fonte seja autêntica sem mecanismos de segurança, e o ajuste pode ser perceptível em aplicações sensíveis.
                </p>
            </div>

            <h3 id="secao6">Como o NTP funciona passo a passo</h3>

            <h3>Pedido e resposta</h3>
            <p>
                O cliente envia um pacote com um horário de origem; o servidor responde com horários de recebimento e transmissão. Com esses timestamps, o cliente calcula atraso (round-trip) e offset (diferença de hora). Várias consultas e filtros ajudam a reduzir ruído e escolher a melhor estimativa.
            </p>

            <h3>Estrutura e ajuste</h3>
            <p>
                Servidores têm stratum, que indica a distância hierárquica da fonte de referência; o stratum 1 é mais próximo do referenciais, e os clientes sobem a hierarquia. O NTP seleciona servidores, calcula dispersão/desvio e aplica ajustes: pequenos desvios são corrigidos gradualmente (slew), diferenças grandes podem exigir passo (step). A política depende da implementação.
            </p>

            <h3>Segurança e limites</h3>
            <p>
                NTP clássico via UDP não autentica por padrão; isso pode permitir manipulação/amplificação em mal usos. NTS (Network Time Security) adiciona autenticação/criptografia para trocas com servidores compatíveis. Mesmo sincronizado, o relógio tem erro residual; a exatidão depende da rede, dos servidores e da configuração.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Consultei o estado do relógio deste ambiente com <code>timedatectl</code>. A saída abaixo é real:
            </p>
            <pre><code>Local time: sex 2026-12-11 13:15:23 -03
Universal time: sex 2026-12-11 16:15:23 UTC
RTC time: sex 2026-12-11 13:15:25
Time zone: America/Sao_Paulo (-03, -0300)
System clock synchronized: yes
NTP service: active</code></pre>
            <p>
                O sistema mostra que o relógio está sincronizado e o serviço de NTP está ativo. Isso indica que há uma fonte de tempo sendo usada e ajustes acontecendo; não significa que o relógio esteja exato ao microsegundo.
            </p>

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que NTP faz o relógio perfeito.</strong> Ele reduz o erro; há resíduo dependendo de rede/servidores.</li>
                <li><strong>Confundir NTP com fuso horário.</strong> NTP sincroniza o instante; o fuso é uma apresentação local (UTC e offsets).</li>
                <li><strong>Ignorar segurança.</strong> NTP sem autenticação pode ser manipulado/amplificado; NTS/ausência de servidores confiáveis importam.</li>
                <li><strong>Esperar sincronização instantânea.</strong> A configuração pode demorar, e ajustes podem ser gradual.</li>
                <li><strong>Ignorar firewall/porta.</strong> UDP 123 precisa ser liberado conforme a política; sem isso, não há sync.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <p>
                <strong>Pacote:</strong> NTP usa um pacote binário com timestamps de origem, recebimento e transmissão, além de campos de stratum, lag e dispersão. O cálculo combina atraso e deslocamento.
            </p>
            <p>
                <strong>Seleção:</strong> o cliente escolhe servidores por qualidade/estrato, filtra anomalias e estima o tempo. A implementação pode usar algoritmos de filtragem/clock selection.
            </p>
            <p>
                <strong>Ajuste:</strong> slew ajusta a velocidade do relógio; step corrige de uma vez. O limite e a política variam; aplicações sensíveis podem preferir ajustes gradual.
            </p>
            <p>
                <strong>Segurança:</strong> NTS/autenticação ajuda a garantir que a resposta veio do servidor esperado; sem isso, a confiança depende da rede e da configuração. Amplificação UDP é um risco conhecido em mal usos.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>NTP. <strong>ntp.org</strong>. Site oficial do projeto, gratuito, sem cadastro. Documentação e recursos.</li>
                <li>Cloudflare Learning. <em>What is NTP?</em>. Gratuito, em inglês, sem cadastro. Explica sincronização e servidores.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>NTP:</strong> protocolo de sincronização de tempo.</li>
                <li><strong>UTC:</strong> tempo coordenado universal, base de referência.</li>
                <li><strong>Stratum:</strong> nível hierárquico em relação à fonte de referência.</li>
                <li><strong>Offset:</strong> diferença de hora entre relógios.</li>
                <li><strong>Delay:</strong> atraso de ida e volta.</li>
                <li><strong>NTS:</strong> segurança de tempo para NTP.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <p>
                Este era o último item da lista inicial de protocolos. Seguem temas de fundamentos, web, banco de dados e ferramentas, conforme o plano.
            </p>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>MILLS, D. L. <strong>Network Time Protocol Version 4: Protocol and Algorithms Specification</strong>. RFC 5905, Internet Engineering Task Force, março de 2010. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc5905.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5905.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>FRANKE, D.; TEICHEL, K.; DANSARIE, M.; SUNDBLAD, R. <strong>Network Time Security for the Network Time Protocol</strong>. RFC 8915, Internet Engineering Task Force, setembro de 2020. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc8915.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc8915.html</a>. Acesso em: 11 dez. 2026.</li>
            </ul>

            <p>Revisado em: PENDENTE DE REVISÃO</p>

            <!-- [FUTURO: progresso] -->

        </div>
    </main>

    <div class="footer-container">
        <div class="container-about">
            <h3>Arphya</h3>
            <p>Conteúdo técnico gratuito e sem anúncios.</p>
        </div>
        <div class="container-about">
            <h3>Mapa do Site</h3>
            <a href="/">Home</a>
            <a href="/pages/publications.php">Publicações</a>
            <a href="/pages/timeline.php">Timeline</a>
        </div>
        <div>
            <p>Publicado em 11/12/2026 às 16:50 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
