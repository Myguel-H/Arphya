<!--
id: ip
titulo: IP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 12:45 -03
pre_requisitos: []
proximos: [tcp, udp]
tags: [ip, ipv4, ipv6, rede]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IP</title>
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
            <li><a href="#secao6">Como o IP funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 12:45 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">IP</h1>

        <p style="font-size:1.15rem; line-height:1.7; color:#374151; margin:0 0 28px;">
            IP é o protocolo da camada de internet que dá endereço aos dispositivos e ajuda a rotear pacotes até o destino. Ele entrega com melhor esforço: não garante entrega, ordem ou ausência de duplicatas.
        </p>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                IP funciona na camada de internet e divide o trabalho em endereçamento e roteamento. Um pacote IP tem um endereço de origem e um de destino; roteadores usam tabela de rotas para decidir para onde enviar o próximo salto (POSTEL, 1981; DEERING; HINDEN, 2017). IPv4 usa endereços de 32 bits e IPv6 de 128 bits. O protocolo não faz conexão prévia e não controla confiabilidade; isso é de camadas de transporte ou aplicação.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Nenhum pré-requisito é obrigatório. Uma noção de rede e de pacote ajuda; a seção "O que é, de onde veio e por que" abre o assunto.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>O que um endereço IP identifica e o que ele não identifica.</li>
                <li>Como uma máscara ou prefixo separa rede e host.</li>
                <li>Por que roteadores fazem escolhas salto a salto.</li>
                <li>A diferença entre melhor esforço e entrega confiável.</li>
            </ul>

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                <strong>O que é:</strong> IP é o protocolo da camada de internet que atribui endereços aos dispositivos e decide como um pacote vai para o próximo salto até o destino. Ele não garante entrega, ordem nem ausência de duplicatas; quem faz isso normalmente é um protocolo de transporte ou de aplicação que use o IP.
            </p>
            <p>
                <strong>De onde veio e por que:</strong> o IP nasce com a pesquisa em redes de pacotes dos anos 1970. Vint Cerf e Bob Kahn descreveram, em 1974, um conjunto de protocolos para interligar redes diferentes; a versão IPv4 foi formalizada na RFC 791, em 1981, sob a coordenação da padronização na Internet Engineering Task Force (IETF). A necessidade era dar a cada host um endereço global e deixar os roteadores escolherem o próximo salto, sem que cada roteador precisasse conhecer o caminho completo. Com o crescimento de computadores e dispositivos, o espaço de 32 bits ficou insuficiente; o IPv6, com 128 bits, foi especificado a partir de 1995 (RFC 1883), atualizado em 1998 (RFC 2460) e consolidado em 2017 (RFC 8200). A alocação dos últimos grandes blocos de IPv4 pela IANA, em 2011, deixou claro que o esgotamento era real e não apenas projetado.
            </p>
            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/ip-timeline.png"
                    alt="Linha do tempo do IP, de 1974 a 2017, com a origem do protocolo e as especificações IPv4 e IPv6">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo do IP: de 1974, com a proposta de Cerf e Kahn, ao IPv6 na RFC 8200, de 2017.
                </p>
            </div>
            <p>
                A Figura 1 reúne as marcos da linha do tempo: o projeto de 1974, a formalização do IPv4 em 1981, o surgimento do IPv6 no meio dos anos 1990 e a especificação atual em 2017. As datas se referem às publicações das especificações, não ao instante em que cada tecnologia passou a ser usada em massa.
            </p>

            <h3 id="secao6">Como o IP funciona passo a passo</h3>

            <h3>Um pacote, não uma conversa</h3>
            <p>
                IP move unidades discretas chamadas pacotes. Cada pacote carrega um cabeçalho e uma carga útil. O cabeçalho traz endereços, informações de controle e o tipo do que vai na carga útil. Não há uma sessão aberta antes: cada pacote pode seguir um caminho diferente, e o destino remonta o conteúdo na ordem certa, se houver um protocolo de cima fazendo isso.
            </p>

            <h3>Endereços IPv4 e IPv6</h3>
            <p>
                IPv4 usa 32 bits, escrito em quatro partes decimais, como 192.0.2.10. IPv6 usa 128 bits, escrito em grupos hexadecimais, como 2001:db8::1. O maior número de endereços IPv4 é limitado; IPv6 amplia muito esse espaço. Endereços podem ser públicos, que aparecem na internet, ou privados, usados em redes locais; traduções como NAT permitem que vários dispositivos compartilhem um endereço público.
            </p>

            <h3>Rede e host: máscara e prefixo</h3>
            <p>
                Um endereço sozinho não mostra qual parte identifica a rede e qual identifica a máquina. A máscara ou o prefixo define essa divisão. Em 192.0.2.10/24, os 24 primeiros bits identificam a rede 192.0.2.0/24 e os 8 bits restantes identificam o host dentro dela. O endereço de broadcast da rede é 192.0.2.255; os endereços utilizáveis para hosts ficam entre 192.0.2.1 e 192.0.2.254, contando com as reservas de rede e broadcast.
            </p>

            <h3>Roteamento e TTL</h3>
            <p>
                Cada roteador olha o endereço de destino e sua tabela de rotas para escolher o próximo salto. O campo TTL (time to live) começa com um valor e é decrementado em cada salto; quando chega a zero, o pacote é descartado, evitando loops. Se o pacote for grande demais para um enlace, pode haver fragmentação; no IPv6, a fragmentação por roteadores é evitada, e a origem tende a ajustar o tamanho.
            </p>

            <h3>IPv6 em linhas gerais</h3>
            <p>
                IPv6 tem endereços maiores, um cabeçalho mais simples na visão geral e recursos de autenticação/integridade ligados ao IPsec, embora o IPsec não seja obrigatório em todos os usos. A maior parte da internet transita por IPv4 hoje, com IPv6 crescendo; a transição envolve dual stack, tunelamento e tradução, cada uma com custos e limites.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei uma sessão com o módulo <code>ipaddress</code> do Python (3.11.2) usando endereços de documentação. A saída abaixo é real:
            </p>
            <pre><code>&gt;&gt;&gt; import ipaddress
&gt;&gt;&gt; iface = ipaddress.ip_interface("192.0.2.10/24")
&gt;&gt;&gt; print(iface.network)
192.0.2.0/24
&gt;&gt;&gt; print(iface.network.broadcast_address)
192.0.2.255
&gt;&gt;&gt; print(iface.network.num_addresses)
256
&gt;&gt;&gt; ipv6 = ipaddress.ip_interface("2001:db8::1/64")
&gt;&gt;&gt; print(ipv6.network)
2001:db8::/64</code></pre>
            <p>
                O resultado mostra a rede 192.0.2.0/24, o broadcast .255 e 256 endereços no prefixo, incluindo os de rede e broadcast. No IPv6, o /64 deixa 64 bits para a parte de host, o que é comum em redes locais.
            </p>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
            <details>
                <summary>Cabeçalho IPv4, CIDR, IPv6 e NAT</summary>
                <p>
                    <strong>IPv4:</strong> o cabeçalho tem versão, comprimento do cabeçalho, serviço DSCP, comprimento total, identificação, flags e offset de fragmentação, TTL, protocolo, checksum do cabeçalho, endereços de origem e destino, e opções. O checksum verifica o cabeçalho, não a carga útil. Fragmentação ocorre quando um pacote excede o MTU do enlace.
                </p>
                <p>
                    <strong>CIDR:</strong> o prefixo indica quantos bits são de rede. /24 em IPv4 corresponde a máscara 255.255.255.0; /0 é a internet inteira, e /32 é um único endereço. O número de endereços é 2^(32-prefixo); alguns são reservados para rede e broadcast, dependendo do contexto.
                </p>
                <p>
                    <strong>IPv6:</strong> endereços de 128 bits, prefixo normalmente /64 em redes locais, cabeçalho fixo mais simples e extensões em cabeçalhos separados. A fragmentação por roteadores não é usada; a origem gerencia o tamanho. Endereços link-local, globalmente únicos e de teste são definidos em registros de endereços especiais.
                </p>
                <p>
                    <strong>NAT e roteamento:</strong> NAT traduz endereços/portas entre redes privadas e públicas, o que pode quebrar alguns protocolos que embutem endereços. Roteamento usa prefixes e métricas; roteadores internos usam protocolos de roteamento, enquanto o gateway padrão aponta para o primeiro salto para fora da rede local.
                </p>
            </details>

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <ul>
                <li><strong>IPv4 e IPv6:</strong> o IPv4 usa 32 bits e o IPv6, 128 bits. O IPv6 tem cabeçalho mais simples, não fragmenta por roteadores e permite configuração automática; a convergência depende de dual stack, tunelamento ou tradução.</li>
                <li><strong>IP e ICMP:</strong> o ICMP é outro protocolo da camada de internet, usado para erros e diagnóstico (por exemplo, ping e traceroute). Ele não transporta a carga útil de uma aplicação; o IP continua encaminhando os pacotes.</li>
                <li><strong>IP e tunelamento:</strong> um túnel encapsula um pacote IP dentro de outro, comum em VPNs. O protocolo interno continua sendo IP; o que muda é o caminho e o cabeçalho externo.</li>
                <li><strong>IP e NAT:</strong> NAT não é um protocolo de roteamento; ele traduz endereços e portas entre redes privadas e públicas. Pode ajudar com a escassez de endereços, mas não substitui o roteamento nem elimina a necessidade de endereçamento.</li>
            </ul>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>Cloudflare Learning. <em>What is an IP address?</em>. Gratuito, em inglês, sem cadastro. Explica endereços, IPv4/IPv6 e o papel do IP.</li>
                <li>IANA. <em>IPv6 Special-Purpose Address Registry</em>. Gratuito, em inglês, sem cadastro. Referência oficial para espaços de endereços IPv6.</li>
            </ul>
            <p>
                <strong>Em diferentes plataformas.</strong> No Linux, <code>ip -brief addr</code> lista interfaces e endereços. No macOS, <code>ifconfig</code> mostra as interfaces e os endereços locais; no Windows, <code>ipconfig</code> e <code>Get-NetIPAddress</code> servem para o mesmo objetivo (VERIFICAR na sua versão do sistema).
            </p>

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                Vídeo: <strong>IP Addresses and the Internet</strong>, com <strong>Richard Mortier</strong> no canal <strong>Computerphile</strong>, em inglês (13 min 32 s, publicado em 24/07/2013). Disponível em: <a href="https://www.youtube.com/watch?v=L6bDA5FK6gs" target="_blank" rel="noopener">https://www.youtube.com/watch?v=L6bDA5FK6gs</a>.
            </p>
            <p>
                Documentos oficiais: <strong>RFC 791 — Internet Protocol</strong> (setembro de 1981), em <a href="https://www.rfc-editor.org/rfc/rfc791.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc791.html</a>; e <strong>RFC 8200 — Internet Protocol, Version 6 (IPv6) Specification</strong> (julho de 2017), em <a href="https://www.rfc-editor.org/rfc/rfc8200.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc8200.html</a>.
            </p>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao12">Glossário</h3>
            <ul>
                <li><strong>IP:</strong> protocolo de endereçamento e roteamento na camada de internet.</li>
                <li><strong>Pacote:</strong> unidade de dados carregada pelo IP, com cabeçalho e carga útil.</li>
                <li><strong>IPv4/IPv6:</strong> versões do IP com endereços de 32 e 128 bits.</li>
                <li><strong>Prefixo/máscara:</strong> divisão entre bits de rede e bits de host.</li>
                <li><strong>Roteador:</strong> dispositivo que encaminha pacotes entre redes.</li>
                <li><strong>TTL:</strong> limite de saltos que evita loops.</li>
                <li><strong>NAT:</strong> tradução de endereços/portas entre redes.</li>
            </ul>

            <h3 id="secao13">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> TCP, para entender entrega confiável e ordenada.</li>
                <li><em>Em breve:</em> UDP, para entender envio rápido sem garantia.</li>
            </ul>

            <h3 id="secao14">Referências</h3>
            <ul>
                <li>POSTEL, J. <strong>Internet Protocol</strong>. RFC 791, Internet Engineering Task Force, setembro de 1981. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc791.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc791.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>DEERING, R.; HINDEN, R. (eds.). <strong>Internet Protocol, Version 6 (IPv6) Specification</strong>. RFC 8200, Internet Engineering Task Force, julho de 2017. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc8200.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc8200.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>FULLER, V.; LI, T. <strong>Classless Inter-domain Routing (CIDR)</strong>. RFC 4632, Internet Engineering Task Force, julho de 2006. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc4632.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc4632.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 12:45 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div></body>

</html>
