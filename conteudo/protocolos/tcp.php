<!--
id: tcp
titulo: TCP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 13:10 -03
pre_requisitos: [ip]
proximos: [udp]
tags: [tcp, transporte, confiabilidade, portas]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TCP</title>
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
            <li><a href="#secao6">Como o TCP funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 13:10 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">TCP</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                TCP é um protocolo de transporte orientado a conexão. Ele estabelece uma conexão antes de enviar dados, numera os segmentos, espera confirmações e retransmite o que não for confirmado, mantendo a ordem dos dados (EDDY; MANKIN, 2022). É usado por HTTP/HTTPS, SSH, SMTP e outras aplicações que precisam de entrega confiável. TCP não entende o conteúdo da aplicação; ele garante transporte, não significado.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Você deve ter uma noção de IP e de pacotes, como na <a href="ip.php">página de IP</a>. Se ainda não viu, vale ler primeiro; o TCP trabalha por cima do IP.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>O que é a conexão, o handshake e por que ele existe.</li>
                <li>Como segmentos, números de sequência e ACKs produzem entrega confiável.</li>
                <li>O que controle de fluxo e controle de congestionamento fazem.</li>
                <li>Quando TCP é uma boa escolha e quando não é.</li>
            </ul>

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                <strong>O que é:</strong> TCP é um protocolo de transporte orientado a conexão. Ele estabelece uma conexão antes de enviar dados, numera os segmentos, pede confirmações e retransmite o que não for confirmado, mantendo a ordem dos dados. É usado por HTTP/HTTPS, SSH, SMTP e outras aplicações que precisam de entrega confiável.
            </p>
            <p>
                <strong>De onde veio e por que:</strong> o TCP foi criado para resolver um problema prático: levar dados de um programa a outro por uma rede que perde, corrompe e reordena pacotes. Vint Cerf e Bob Kahn descreveram o conjunto de protocolos em 1974; a RFC 793, de 1981, formaliza o TCP com o handshake, os números de sequência e as confirmações. A conexão antes dos dados existe para que os dois lados combinem estado antes de trocar conteúdo, e as confirmações existem porque o IP não garante entrega. Com a internet crescendo, o problema passou a ser o tráfego demais: em 1988, Van Jacobson propôs controle de congestionamento baseado em perdas; a RFC 5681, de 2009, formaliza essas ideias; e a RFC 9293, de 2022, reescreve a especificação atual do TCP.
            </p>
            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/tcp-timeline.png"
                    alt="Linha do tempo do TCP, de 1974 a 2022, com a origem do protocolo, o controle de congestionamento e a RFC 9293">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo do TCP: de 1974, com o trabalho de Cerf e Kahn, à especificação atual na RFC 9293, de 2022.
                </p>
            </div>
            <p>
                A Figura 1 mostra as etapas que moldaram o TCP: a proposta de 1974, a formalização em 1981, a chegada do controle de congestionamento no fim dos anos 1980, a formalização dessa política em 2009 e a especificação atual em 2022. Ela não mostra o dia a dia da conexão; ela mostra por que o protocolo tem as ferramentas que ele tem.
            </p>

            <h3 id="secao6">Como o TCP funciona passo a passo</h3>

            <h3>Conexão antes dos dados</h3>
            <p>
                O TCP começa com um handshake de três vias: o cliente envia <code>SYN</code>, o servidor responde <code>SYN-ACK</code> e o cliente confirma com <code>ACK</code>. Isso permite que os dois lados combinem números de sequência iniciais e estado da conexão. Sem essa negociação, não haveria uma sessão confiável compartilhada.
            </p>

            <h3>Segmentos, ACKs e retransmissão</h3>
            <p>
                Os dados são divididos em segmentos. Cada segmento carrega um número de sequência; o receptor responde com ACKs indicando o que recebeu. Se um segmento se perder, o emissor espera um tempo e retransmite; ACKs duplicados podem indicar perda. O receptor pode reordenar ou acumular dados até a sequência ficar completa, e a aplicação recebe uma stream ordenada.
            </p>

            <h3>Controle de fluxo e congestionamento</h3>
            <p>
                O controle de fluxo evita que o emissor sobrecarregue o receptor, usando uma janela de recepção. O controle de congestionamento tenta não derrubar a rede, ajustando a taxa de envio com base em sinalizações como ACKs duplicados, perdas e temporizadores. Mecanismos como início lento, evitação de congestionamento e recuperação rápida fazem parte desse ajuste (FLOYD; KÖPF; GIDDINGS; RAMAKRISHNAN; MAHDAVI, 2009). A rede pode mudar; o TCP se adapta, mas não elimina a incerteza.
            </p>

            <h3>Fechamento e TIME_WAIT</h3>
            <p>
                O encerramento usa <code>FIN</code> e <code>ACK</code>, com estados próprios do lado de cada parceiro. O estado <code>TIME_WAIT</code> dura um tempo após o fechamento para ajudar a garantir que o último ACK chegue e a antiga conexão não seja confundida com uma nova. Ele não é um erro; é parte do ciclo de vida.
            </p>

            <h3>Portas e usos</h3>
            <p>
                A porta identifica o serviço dentro do host. Portas conhecidas, como 80 para HTTP e 443 para HTTPS, são convenções; o TCP conecta host e porta. TCP é comum em aplicações que precisam de ordem e integridade, como páginas web, shell remoto e e-mail. Cada conexão é identificada por pares de endereço e porta.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei um servidor TCP de eco e um cliente no mesmo computador (Python 3.11.2). A saída abaixo é real:
            </p>
            <pre><code>Servidor ouvindo em 127.0.0.1:5050
Cliente enviou: Arphya
Conexao de 127.0.0.1:60164
Servidor recebeu: Arphya
Cliente recebeu eco: Arphya</code></pre>
            <p>
                O servidor aceitou a conexão, leu os bytes e devolveu o mesmo conteúdo. O cliente recebeu a resposta. O exemplo mostra a ideia de conexão e troca de dados; na prática, o TCP cuida da entrega confiável por baixo.
            </p>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
            <p>
                <strong>Cabeçalho:</strong> ports de origem e destino, número de sequência, número de confirmação, offset do dado, flags (SYN, ACK, FIN, RST, PSH, URG), janela, checksum, ponteiro urgente e opções. O tamanho mínimo é 20 bytes, podendo crescer com opções.
            </p>
            <p>
                <strong>Estados:</strong> LISTEN, SYN_SENT, SYN_RECV, ESTABLISHED, FIN_WAIT, TIME_WAIT e outros. A máquina de estados descreve a vida da conexão; o handshake e o teardown mudam de estado.
            </p>
            <p>
                <strong>Controle:</strong> a janela de recepção limita o envio; o controle de congestionamento começa com um limite conservador e aumenta ou reduz conforme sinalizações. Perdas podem ser tratadas por temporizador ou ACKs duplicados. O detalhe exato depende da implementação.
            </p>
            <p>
                <strong>Relação com outras camadas:</strong> HTTP/2 e HTTP/3 usam transporte diferente; HTTP/2 usa TCP, enquanto HTTP/3 usa QUIC sobre UDP. Isso mostra que "web" não significa necessariamente TCP.
            </p>

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <ul>
                <li><strong>TCP e UDP:</strong> o TCP é orientado a conexão e confiável, com controle de fluxo e de congestionamento; o UDP é sem conexão e sem garantias. A escolha depende do requisito de ordem, integridade e latência.</li>
                <li><strong>TCP e QUIC:</strong> o QUIC roda sobre UDP e traz própria confiabilidade, criptografia e multiplexação de fluxos. Ele evita a limitação do head-of-line do TCP e combina handshake e criptografia em uma etapa mais curta.</li>
                <li><strong>TCP e SCTP:</strong> o SCTP é orientado a mensagens, com múltiplos fluxos e múltiplos endereços por associação; foi pensado para telemática e telefonia. O TCP trabalha com um fluxo de bytes único por conexão.</li>
                <li><strong>TCP e HTTP/3:</strong> o HTTP/3 não usa TCP; ele usa QUIC. O HTTP/2 usa TCP. A camada de aplicação permanece a mesma, mas o transporte muda as garantias e o comportamento sob perda.</li>
            </ul>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>TCP</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral do protocolo.</li>
                <li>Cloudflare Learning. <em>What is TCP?</em>. Gratuito, em inglês, sem cadastro. Explica conexão, confiabilidade e uso.</li>
            </ul>
            <p>
                <strong>Em diferentes plataformas.</strong> No Linux, <code>ss -tn</code> lista conexões TCP com estado e portas. No macOS, <code>lsof -iTCP</code> mostra os sockets abertos; no Windows, <code>Get-NetTCPConnection</code> faz a mesma consulta em PowerShell (VERIFICAR na sua versão do sistema).
            </p>

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                Vídeo: <strong>TCP a : Ensuring Your Data Gets There & in the Right Order!</strong>, do canal <strong>Computerphile</strong>, em inglês. Disponível em: <a href="https://www.youtube.com/watch?v=IADOV8UZO34" target="_blank" rel="noopener">https://www.youtube.com/watch?v=IADOV8UZO34</a>.
            </p>
            <p>
                Documentos oficiais: <strong>RFC 9293 — Transmission Control Protocol (TCP)</strong> (setembro de 2022), em <a href="https://www.rfc-editor.org/rfc/rfc9293.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc9293.html</a>; e <strong>RFC 5681 — TCP Congestion Control</strong> (agosto de 2009), em <a href="https://www.rfc-editor.org/rfc/rfc5681.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5681.html</a>.
            </p>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao12">Glossário</h3>
            <ul>
                <li><strong>TCP:</strong> protocolo de transporte orientado a conexão e confiável.</li>
                <li><strong>Segmento:</strong> unidade de dados do TCP.</li>
                <li><strong>Handshake:</strong> negociação inicial de conexão.</li>
                <li><strong>ACK:</strong> confirmação de recebimento.</li>
                <li><strong>Sequência:</strong> número que ajuda a manter a ordem.</li>
                <li><strong>Janela:</strong> quantidade de dados que pode ser enviada/solicitada.</li>
                <li><strong>Porta:</strong> identificador de serviço/processo dentro do host.</li>
            </ul>

            <h3 id="secao13">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> UDP, para entender o transporte sem garantia.</li>
            </ul>

            <h3 id="secao14">Referências</h3>
            <ul>
                <li>EDDY, W.; MANKIN, A. (eds.). <strong>Transmission Control Protocol (TCP)</strong>. RFC 9293, Internet Engineering Task Force, setembro de 2022. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc9293.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc9293.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>FLOYD, S.; KÖPF, J.; GIDDINGS, J.; RAMAKRISHNAN, K.; MAHDAVI, R. <strong>TCP Congestion Control</strong>. RFC 5681, Internet Engineering Task Force, agosto de 2009. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc5681.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5681.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 13:10 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
