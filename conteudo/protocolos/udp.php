<!--
id: udp
titulo: UDP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 13:30 -03
pre_requisitos: [ip]
proximos: [dns]
tags: [udp, transporte, sem-conexao, datagramas]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UDP</title>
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
            <li><a href="#secao6">Como o UDP funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 13:30 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">UDP</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                UDP é um protocolo de transporte sem conexão. Ele envia datagramas com um cabeçalho mínimo, não estabelece sessão, não confirma entrega, não reenvia perdas e não garante ordem; a entrega depende do IP e das decisões da aplicação (POSTEL, 1980). É útil quando a velocidade e a simplicidade importam mais que a garantia, como em consultas DNS, DHCP, streaming, jogos e voz.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale ter uma noção de IP e de pacotes, como na <a href="ip.php">página de IP</a>. O UDP trabalha por cima do IP e compartilha o conceito de camada de transporte com o TCP.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>O que um datagrama é e por que o UDP não abre conexão.</li>
                <li>O que o cabeçalho de 8 bytes traz e o que ele não traz.</li>
                <li>Por que perdas, duplicatas e reordenação podem acontecer.</li>
                <li>Quando escolher UDP em vez de TCP.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine um postal em vez de uma carta registrada. Você envia a mensagem e segue em frente; não há confirmação de que ela chegou, nem garantia de que não se perdeu. Se for importante, você precisa de outro mecanismo para conferir ou repetir. O UDP é mais próximo do postal: rápido e simples, mas sem confirmação.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o postal pode ser devolvido ou rastreado em alguns sistemas, e o UDP pode ter checksum e portas; o protocolo não é "ignorância total". Além disso, a aplicação pode implementar suas próprias confirmações, como fazem alguns jogos e protocolos sobre UDP. A ausência de garantia é do UDP, não necessariamente da aplicação.
                </p>
            </div>

            <h3 id="secao6">Como o UDP funciona passo a passo</h3>

            <div class="publi-destaque">
                <img style="max-width: 900px;" src="/conteudo/protocolos/img/udp-flow.png"
                    alt="Fluxo de datagramas UDP">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — O cliente envia um datagrama e o servidor responde, sem uma negociação de conexão.
                </p>
            </div>

            <h3>Datagrama, não conexão</h3>
            <p>
                O UDP pega os dados da aplicação, adiciona o cabeçalho e entrega ao IP. Não há handshake, nem estado de conexão compartilhado. Cada datagrama é independente; o IP encaminha cada um, e eles podem seguir caminhos diferentes. O receptor desmultiplexa pela porta e entrega ao processo.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 900px;" src="/conteudo/protocolos/img/udp-header.png"
                    alt="Cabeçalho UDP">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 2 — O cabeçalho UDP tem 8 bytes: ports, comprimento e checksum.
                </p>
            </div>

            <h3>Cabeçalho de 8 bytes</h3>
            <p>
                O cabeçalho traz porta de origem, porta de destino, comprimento total do datagrama (cabeçalho + dados) e checksum. Não há número de sequência, ACK ou janela. O checksum cobre o cabeçalho, os dados e um pseudo-cabeçalho com endereços e informação do protocolo; no IPv4 ele pode ser omitido (zero), enquanto no IPv6 a verificação é obrigatória.
            </p>

            <h3>Entrega, perdas e aplicação</h3>
            <p>
                O UDP não retransmite, não reordena e não corrige duplicatas. Se um datagrama se perder, a aplicação pode não saber; se chegar fora de ordem, ela precisa tratar. Algumas aplicações implementam confirmações e retransmissões por cima do UDP, mas isso é da aplicação, não do protocolo. O DNS usa UDP para consultas pequenas e TCP quando a resposta é grande ou a consulta exige confiabilidade; o DHCP usa UDP para descobertas e respostas.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 900px;" src="/conteudo/protocolos/img/udp-layers.png"
                    alt="UDP na pilha de protocolos">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 3 — O UDP atua na camada de transporte, sobre o IP.
                </p>
            </div>

            <h3>Portas e usos</h3>
            <p>
                A porta identifica o serviço dentro do host. DNS costuma usar a porta 53, DHCP as portas 67/68 e NTP a 123; são convenções comuns. UDP é adequado quando a latência importa e a perda ocasional é tolerável, como em jogos, voz sobre IP e streaming em tempo real. Para transferências que precisam de tudo, TCP ou uma aplicação com confiabilidade por cima do UDP pode ser melhor.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei um servidor UDP de eco e um cliente no mesmo computador (Python 3.11.2). A saída abaixo é real:
            </p>
            <pre><code>Servidor ouvindo em 127.0.0.1:5051
Cliente enviou: Arphya
Servidor recebeu: Arphya de 127.0.0.1:43089
Cliente recebeu eco: Arphya</code></pre>
            <p>
                O cliente enviou um datagrama, o servidor recebeu e respondeu. Não houve handshake; a comunicação foi feita por datagramas. O exemplo é simples e local, mas mostra a troca sem conexão.
            </p>

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que UDP é sempre pior.</strong> Ele não oferece confiabilidade, mas pode ser mais adequado para latência e simplicidade; a aplicação pode adicionar o que precisa.</li>
                <li><strong>Confundir UDP com TCP.</strong> TCP é orientado a conexão e confiável; UDP é sem conexão e sem garantias.</li>
                <li><strong>Achar que o checksum sempre está ativo.</strong> No IPv4 ele pode ser zero (omitido); no IPv6 a verificação é obrigatória.</li>
                <li><strong>Confundir porta com IP.</strong> IP identifica o host; porta identifica o serviço/processo.</li>
                <li><strong>Esperar ordem garantida.</strong> O UDP não reordena nem corrige duplicatas; a aplicação precisa lidar com isso, se for relevante.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <p>
                <strong>Comparação com TCP:</strong> o UDP não faz handshake, não tem números de sequência/ACK, não controla fluxo nem congestionamento no protocolo. A escolha depende do requisito da aplicação.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 900px;" src="/conteudo/protocolos/img/udp-vs-tcp.png"
                    alt="Comparação entre UDP e TCP">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 4 — Comparação geral entre UDP e TCP.
                </p>
            </div>
            <p>
                <strong>Checksum e pseudo-cabeçalho:</strong> o checksum valida o datagrama com auxílio de endereços, comprimento e protocolo. A implementação e a obrigatoriedade variam entre IPv4 e IPv6; o detalhe depende da versão e do caso.
            </p>
            <p>
                <strong>MTU e fragmentação:</strong> o UDP não fragmenta por si; o IP pode fragmentar se o datagrama exceder o MTU do enlace, com os custos e limites usuais. Aplicações costumam respeitar um tamanho seguro para evitar fragmentação.
            </p>
            <p>
                <strong>QUIC:</strong> o QUIC usa UDP como transporte e adiciona própria confiabilidade, criptografia e multiplexação. Isso mostra que "UDP sem garantias" não significa que a aplicação não possa ter garantias; pode haver camadas acima.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>UDP</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral do protocolo.</li>
                <li>Cloudflare Learning. <em>What is UDP?</em>. Gratuito, em inglês, sem cadastro. Explica datagramas e uso.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>UDP:</strong> protocolo de transporte sem conexão e sem garantias.</li>
                <li><strong>Datagrama:</strong> unidade de dados do UDP.</li>
                <li><strong>Porta:</strong> identificador de serviço/processo dentro do host.</li>
                <li><strong>Checksum:</strong> valor para verificar a integridade do datagrama.</li>
                <li><strong>Sem conexão:</strong> ausência de negociação prévia de sessão.</li>
                <li><strong>QUIC:</strong> protocolo que usa UDP e adiciona recursos próprios.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> DNS, para entender nomes e consultas.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>POSTEL, J. <strong>User Datagram Protocol</strong>. RFC 768, Internet Engineering Task Force, agosto de 1980. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc768.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc768.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>BURNETT, E.; KUTZNER, M.; LUCAS, J. <strong>Usage of UDP for Internet Applications</strong>. RFC 8085, Internet Engineering Task Force, maio de 2017. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc8085.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc8085.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 13:30 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
