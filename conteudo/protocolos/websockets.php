<!--
id: websockets
titulo: WebSockets
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 16:30 -03
pre_requisitos: [http]
proximos: [ntp]
tags: [websockets, tempo-real, comunicacao]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebSockets</title>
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
            <li><a href="#secao5">O que é, de onde veio e por que</a></li>
            <li><a href="#secao6">Como os WebSockets funcionam passo a passo</a></li>
            <li><a href="#secao7">Exemplo real</a></li>
            <li><a href="#secao8">Detalhes técnicos</a></li>
            <li><a href="#secao9">Comparação com protocolos relacionados</a></li>
            <li><a href="#secao10">Onde aprender e praticar</a></li>
            <li><a href="#secao11">Conteúdo complementar</a></li>
            <li><a href="#secao12">Glossário</a></li>
            <li><a href="#secao13">Próximos passos</a></li>
            <li><a href="#secao14">Referências</a></li>
        </ul>
    </nav>

    <main class="publi-content">
        <p style="font-size:0.9rem; color:#6b7280; margin:0 0 18px;">
            Publicado em 11/12/2026 às 16:30 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">WebSockets</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                WebSocket estabelece uma conexão persistente e bidirecional entre cliente e servidor, começando por um handshake HTTP e passando para frames de mensagens. Ele é útil para chats, notificações, jogos e dados em tempo real, onde esperar respostas pedida-resposta não é o mais adequado. A versão com TLS usa <code>wss://</code> e roda normalmente sobre 443 (RFC 6455).
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender HTTP e o handshake de conexão, como na <a href="http.php">página de HTTP</a>. O WebSocket começa como uma requisição HTTP e muda para um canal full-duplex.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>Como o handshake HTTP vira uma conexão WebSocket.</li>
                <li>O que são frames e por que o cliente mascara mensagens.</li>
                <li>Quando usar WebSocket e quando não.</li>
                <li>O que TLS/<code>wss</code> e escala mudam.</li>
            </ul>

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                O WebSocket é um protocolo de canais persistentes. Depois do handshake, a conexão deixa de ser requisição/resposta e passa a carregar frames em ambos os sentidos. A aplicação troca mensagens; o protocolo cuida da delimitação de mensagens, do controle de conexão e da segurança. Full-duplex significa que os dois lados podem enviar dados ao mesmo tempo, sem esperar a vez do outro.
            </p>
            <p>
                A ideia nasce em 2008, quando Michael Carter e Ian Hickson procuram uma forma de comunicação em tempo real na web. A interface inicial apareceu no rascunho do HTML5 (começando em janeiro daquele ano) sob o nome provisório <code>TCPConnection</code>; o nome "WebSocket" foi adotado ao longo de 2008. No fim de 2009, o Chrome 4 passou a oferecer suporte completo, o que mostrou viabilidade para aplicações do usuário. A especificação foi publicada como RFC 6455, em dezembro de 2011, editada por Ian Fette e Alex Melnikov.
            </p>
            <p>
                O WebSocket existiu porque o HTTP foi desenhado para documentos e pedidos/respostas. Para chat, jogos e preços em tempo real, os atalhos anteriores — polling, long polling e Comet — repetiam conexões ou mantivessem respostas abertas, com overhead e latência. Uma conexão persistente e full-duplex reduziu esse custo e permitiu que o servidor enviasse dados quando acontecesse, sem esperar um pedido do cliente.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 1100px;" src="/conteudo/protocolos/img/ws-timeline.png"
                    alt="Linha do tempo de WebSockets de 2008 a 2011, com o conceito de 2008, o Chrome 4 em 2009 e o RFC 6455 em 2011">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo de WebSockets: do conceito de 2008 ao RFC 6455 (2011).
                </p>
            </div>

            <p>
                A Figura 1 mostra três marcos: o conceito e o protótipo de 2008, o suporte no Chrome 4 no fim de 2009 e a padronização no RFC 6455 em 2011. A especificação definiu o handshake, os frames e o fechamento, dando estabilidade ao que antes era um rascunho.
            </p>

            <h3 id="secao6">Como os WebSockets funcionam passo a passo</h3>

            <h3>Handshake HTTP</h3>
            <p>
                O cliente envia uma requisição HTTP com <code>Upgrade: websocket</code>, <code>Connection: Upgrade</code>, <code>Sec-WebSocket-Key</code> e <code>Sec-WebSocket-Version: 13</code>. O servidor responde <code>101 Switching Protocols</code> e um <code>Sec-WebSocket-Accept</code> derivado da chave. A partir daí, a conexão deixa de ser HTTP e passa a carregar frames WebSocket.
            </p>

            <h3>Frames e mensagens</h3>
            <p>
                Mensagens são carregadas em frames com opcode (texto, binário, close, ping, pong), flag de fim, tamanho e dados. O cliente mascara os frames; o servidor normalmente não mascara. Ping/pong ajudam em manutenção/keepalive, e close encerra a conexão. A camada de mensagens pode reunir vários frames.
            </p>

            <h3>TLS e vida da conexão</h3>
            <p>
                <code>wss://</code> usa TLS sobre a conexão; o handshake pode ser HTTP/1.1 ou outro cenário conforme a implementação. A conexão pode ficar aberta por muito tempo, então são necessários heartbeat/timeouts, tratamento de reconexão e considerações de proxy/firewall. Escala exige compartilhar estado entre instâncias ou usar canal/publisher.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei um cliente e servidor WebSocket em localhost (Python). A saída abaixo é real:
            </p>
            <pre><code>HTTP/1.1 101 Switching Protocols
Upgrade: websocket
Connection: Upgrade
Sec-WebSocket-Accept: cEdiOh1wDPkKaEFWWyR9DPFngQo=
Servidor enviou: Arphya</code></pre>
            <p>
                O cliente fez o handshake HTTP, recebeu o <code>101</code> e o <code>Sec-WebSocket-Accept</code>, enviou uma mensagem e o servidor devolveu <code>Arphya</code>. O exemplo usa texto e uma conexão local; a ideia é o handshake e a troca de frames.
            </p>

            <h4>Em diferentes plataformas</h4>
            <p>
                No navegador, a DevTools (aba Network) mostra o handshake e a troca de frames. No terminal, clientes como <code>websocat</code> ajudam a testar, mas exigem instalação; o caminho e a disponibilidade variam (VERIFICAR no seu ambiente).
            </p>
            <ul>
                <li><strong>Linux/macOS:</strong> use um cliente WebSocket no Terminal (por exemplo, <code>websocat</code>, se estiver instalado) ou o navegador com a DevTools aberta.</li>
                <li><strong>Windows:</strong> o mesmo tipo de cliente ou o navegador; a instalação da ferramenta de terminal varia (VERIFICAR).</li>
                <li><strong>Python 3 (todas):</strong> a biblioteca <code>websockets</code> é de terceiros (instalação própria); o exemplo desta página usa uma implementação local para mostrar o 101 e a troca de mensagens.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
            <p>
                <strong>Handshake:</strong> a chave aleatória do cliente é respondida com um hash/Base64 no <code>Sec-WebSocket-Accept</code>; a versão 13 é a usada. O servidor precisa validar a requisição e o protocolo.
            </p>
            <p>
                <strong>Frames:</strong> cabeçalho com opcode, fin, rsv e mask, seguido de comprimento e dados. O masking do cliente evita que proxies/interceptores interpremem o payload; o servidor descobre o mask. Texto/binário e controles (ping/pong/close) têm opcodes.
            </p>
            <p>
                <strong>TLS:</strong> <code>wss</code> cifra a conexão; o handshake pode ocorrer sobre TLS. Proxies e balanceadores precisam permitir upgrade/manutenção da conexão.
            </p>
            <p>
                <strong>Escala:</strong> uma conexão por cliente/instância; mensagens para muitos clientes exigem canal/publisher ou estado compartilhado. Backpressure e limites evitam sobrecarga.
            </p>

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <p>
                <strong>WebSocket x HTTP com polling.</strong> O polling repete pedidos HTTP para perguntar se há novos dados; o WebSocket mantém uma conexão aberta e recebe dados quando o servidor tem mensagens. O polling é mais simples em alguns casos e funciona sobre infraestruturas HTTP tradicionais, mas gera mais requisições e atraso.
            </p>
            <p>
                <strong>WebSocket x Server-Sent Events (SSE).</strong> O SSE é um canal unidirecional do servidor para o cliente, sobre HTTP. O WebSocket é bidirecional. Se só o servidor precisa enviar eventos, o SSE pode ser suficiente; se o cliente também precisa enviar mensagens com frequência, o WebSocket costuma ser mais natural.
            </p>
            <p>
                <strong>WebSocket x TCP bruto.</strong> O TCP é um fluxo de bytes sem limite de mensagem nem handshake de aplicação. O WebSocket adiciona frames, opcodes, masking, ping/pong e um modelo de origem/segurança. Usar TCP bruto exige definir todo esse protocolo; o WebSocket já traz essa estrutura.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>WebSockets</em>. Gratuito, em inglês, sem cadastro. Guia de uso e API.</li>
                <li>RFC 6455. <strong>The WebSocket Protocol</strong>. Especificação do protocolo, gratuita.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                Um vídeo curto que explica o handshake e a troca de frames:
            </p>
            <ul>
                <li>
                    <strong>WebSockets Explained Under 10 Minutes (With Visuals)</strong> — canal <strong>JayPMedia</strong>, em inglês, disponível em
                    <a href="https://www.youtube.com/watch?v=dd8cCt9wMh8" target="_blank" rel="noopener">https://www.youtube.com/watch?v=dd8cCt9wMh8</a> (visto em 11/12/2026).
                </li>
            </ul>
            <p>
                Especificações oficiais para leitura depois:
            </p>
            <ul>
                <li>RFC 6455 — <strong>The WebSocket Protocol</strong>: <a href="https://www.rfc-editor.org/rfc/rfc6455.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc6455.html</a>.</li>
                <li>WHATWG — <strong>WebSockets Standard</strong> (API para aplicações web): <a href="https://websockets.spec.whatwg.org/" target="_blank" rel="noopener">https://websockets.spec.whatwg.org/</a>.</li>
            </ul>

            <h3 id="secao12">Glossário</h3>
            <ul>
                <li><strong>WebSocket:</strong> conexão persistente e bidirecional.</li>
                <li><strong>Handshake:</strong> troca HTTP que confere a conexão para WebSocket.</li>
                <li><strong>Frame:</strong> unidade de dados do protocolo WebSocket.</li>
                <li><strong>wss:</strong> WebSocket sobre TLS.</li>
                <li><strong>Ping/pong:</strong> mensagens de controle/keepalive.</li>
                <li><strong>Reconexão:</strong> reestabelecer a conexão após queda.</li>
                <li><strong>Full-duplex:</strong> os dois lados enviam dados ao mesmo tempo.</li>
                <li><strong>Masking:</strong> ofuscação dos frames enviados pelo cliente.</li>
            </ul>

            <h3 id="secao13">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> NTP, para sincronização de horário.</li>
            </ul>

            <h3 id="secao14">Referências</h3>
            <ul>
                <li>FETTE, D.; SPRINGER, M. <strong>The WebSocket Protocol</strong>. RFC 6455, Internet Engineering Task Force, dezembro de 2011. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc6455.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc6455.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 16:30 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>