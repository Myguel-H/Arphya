<!--
id: dhcp
titulo: DHCP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 14:10 -03
pre_requisitos: [ip]
proximos: [tls]
tags: [dhcp, rede, ipv4, leases]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHCP</title>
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
            <li><a href="#secao6">Como o DHCP funciona passo a passo</a></li>
            <li><a href="#secao7">Exemplo real</a></li>
            <li><a href="#secao8">Detalhes técnicos</a></li>
            <li><a href="#secao9">Comparação com protocolos relacionados</a></li>
            <li><a href="#secao10">Onde aprender e praticar</a></li>
            <li><a href="#secao11">Conteúdo complementar</a></li>
            <li><a href="#secao12">Em diferentes plataformas</a></li>
            <li><a href="#secao13">Glossário</a></li>
            <li><a href="#secao14">Próximos passos</a></li>
            <li><a href="#secao15">Referências</a></li>
        </ul>
    </nav>

    <main class="publi-content">
        <p style="font-size:0.9rem; color:#6b7280; margin:0 0 18px;">
            Publicado em 11/12/2026 às 14:10 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">DHCP</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                DHCP (Dynamic Host Configuration Protocol) distribui automaticamente endereço IP e outros parâmetros de rede, como máscara, gateway e servidores DNS, por um período de locação. O fluxo comum é DORA: Discover, Offer, Request e Acknowledge. Ele usa UDP e, no IPv4, portas 67 (servidor) e 68 (cliente) (RFC 2131). DHCP reduz a configuração manual, mas não substitui segurança, política ou endereços fixos quando eles são necessários.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender IP, sub-redes e rotas, como na <a href="ip.php">página de IP</a>. O DHCP distribui endereços; o IP roteia pacotes.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>O que é uma locação e por que ela expira.</li>
                <li>Como funciona o ciclo Discover, Offer, Request, Acknowledge.</li>
                <li>Que parâmetros o DHCP entrega além do endereço IP.</li>
                <li>Quando usar DHCP e quando um endereço fixo é melhor.</li>
            </ul>

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                O DHCP é um protocolo de configuração automática: um cliente pede ou recebe endereço IP e parâmetros como máscara, gateway e servidores DNS, e o servidor responde com uma locação por um tempo limitado. O nome é uma abreviação de Dynamic Host Configuration Protocol, e a letra D destaca a alocação dinâmica, que pode reutilizar endereços quando uma locação termina.
            </p>
            <p>
                O DHCP evoluiu do BOOTP (Bootstrap Protocol), definido no RFC 951 em setembro de 1985 por Bill Croft e John Gilmore. O BOOTP servia principalmente a máquinas sem sistema de arquivos, que precisavam descobrir seu próprio endereço, o de um servidor e o nome de um arquivo para iniciar. Ele usava mensagens bootstrap e, em redes maiores, agentes relay para atravessar sub-redes. O limite era a configuração em grande parte fixa: o BOOTP não tinha a noção de locação dinâmica e reciclagem de endereços que redes com muitos clientes precisavam.
            </p>
            <p>
                O DHCP aparece primeiro em outubro de 1993, nos RFCs 1531 e 1541, e passa a permitir alocação dinâmica de endereços de um pool, além de opções de configuração. O RFC 2131, de março de 1997, assinado por Ralph Droms, obsoleta o RFC 1541 e permanece o núcleo do DHCPv4. A mudança existia para automatizar a configuração de redes grandes, reduzir erros manuais e devolver endereços ao pool quando não eram usados. Para o IPv6, o RFC 3315, de julho de 2003, define o DHCPv6, com mensagens e estados próprios.
            </p>
            <p>
                A Figura 1 mostra esses marcos. Ela concentra a passagem do BOOTP ao DHCPv4 e a chegada do DHCPv6, sem detalhar todas as atualizações posteriores.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/dhcp-historia.svg"
                    alt="Linha do tempo do DHCP com os marcos de 1985, 1993, 1997 e 2003">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo do DHCP, de 1985 a 2003.
                </p>
            </div>

            <h3 id="secao6">Como o DHCP funciona passo a passo</h3>

            <h3>Descoberta</h3>
            <p>
                O cliente sem endereço envia um DHCPDISCOVER em broadcast, procurando um servidor DHCP. Se estiver em outra sub-rede, um agente de relay pode encaminhar a mensagem para o escopo adequado. O servidor responde com uma oferta de endereço e parâmetros, ou nega.
            </p>

            <h3>Oferta e solicitação</h3>
            <p>
                Se há mais de um servidor, o cliente escolhe uma oferta e envia um DHCPREQUEST para indicar sua escolha. Os outros servidores podem retirar as ofertas. O servidor confirma com DHCPACK, e o cliente configura a interface com o endereço, máscara, gateway e DNS informados. Um DHCPNAK pode indicar que a oferta não é válida.
            </p>

            <h3>Locação e renovação</h3>
            <p>
                A locação tem prazo. O cliente renova antes do término, conforme os tempos T1 e T2, ou pode liberar o endereço com DHCPRELEASE. Se a locação expira sem renovação, o cliente pode perder a configuração e precisar de outro processo. O lease é um contrato de uso, não uma propriedade permanente.
            </p>

            <h3>Parâmetros e escopos</h3>
            <p>
                Além do endereço, o DHCP pode entregar máscara, gateway, DNS, domínio, opções de NTP e outras. O escopo define uma faixa de endereços e as opções de um segmento/relay. Reservas podem associar um endereço a um identificador de cliente, combinando flexibilidade com previsibilidade.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Consultei a configuração de rede deste ambiente com <code>ip</code>. A saída abaixo é real:
            </p>
            <pre><code>$ ip -4 addr show enp4s0
2: enp4s0: &lt;BROADCAST,MULTICAST,UP,LOWER_UP&gt; mtu 1500 ...
    inet 192.168.17.27/20 brd 192.168.31.255 scope global dynamic noprefixroute enp4s0

$ ip route
default via 192.168.25.1 dev enp4s0 proto dhcp src 192.168.17.27 metric 100</code></pre>
            <p>
                O marcador <code>dynamic</code> indica que o endereço foi atribuído dinamicamente, e <code>proto dhcp</code> na rota mostra que a rota padrão veio por DHCP. O endereço 192.168.17.27 e a máscara /20 são a configuração entregue; o gateway 192.168.25.1 é o próximo salto para fora da rede local.
            </p>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
            <p>
                <strong>Mensagens:</strong> DHCPDISCOVER, DHCPOFFER, DHCPREQUEST, DHCPDECLINE, DHCPACK, DHCPNAK, DHCPRELEASE e DHCPINFORM. O cliente e o servidor usam UDP; no IPv4, as portas usuais são 67 e 68.
            </p>
            <p>
                <strong>Opções:</strong> máscara, router, DNS, domínio, lease time e outras. O relay pode inserir opções de roteamento e informar o sub-rede de origem. O detalhe das opções e códigos está na especificação.
            </p>
            <p>
                <strong>Tempos:</strong> T1 é o momento de renovação direta com o servidor; T2 é uma janela de renovação rebroadcasting para outros servidores. Depois disso, o cliente pode perder a locação. Os valores dependem da configuração do servidor.
            </p>
            <p>
                <strong>DHCPv6:</strong> há um protocolo paralelo para IPv6, com estados e mensagens próprios. Ele pode ser usado com/SLAAC e configuração manual, conforme a rede. O DHCPv4 descrito aqui não se aplica diretamente a IPv6.
            </p>

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <ul>
                <li><strong>DHCP e BOOTP:</strong> o BOOTP é o predecessor e servia para bootstrap de máquinas sem sistema de arquivos, com configuração mais fixa. O DHCP herda o formato e o relay, mas adiciona alocação dinâmica, locações e opções; os dois podem cooperar na mesma rede.</li>
                <li><strong>DHCP e DNS:</strong> o DHCP pode entregar a lista de servidores DNS, mas não resolve nomes. O DNS usa esses servidores para transformar nomes em registros. Configurar um sem o outro é possível, mas a experiência do usuário fica incompleta.</li>
                <li><strong>DHCP e configuração fixa:</strong> o endereço fixo evita dependência do servidor e é comum em servidores e equipamentos críticos; o DHCP escala melhor para muitos clientes e mudanças de rede. Reservas no DHCP tentam unir previsibilidade e gestão centralizada.</li>
                <li><strong>DHCP e RARP:</strong> o RARP operava na camada de enlace, com um servidor por link e apenas endereço IP. O DHCP inclui opções e funciona com relay, mas é mais complexo e depende de mensagens UDP.</li>
            </ul>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>DHCP</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is DHCP?</em>. Gratuito, em inglês, sem cadastro. Explica locação e DORA.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                <strong>Vídeo:</strong> <em>DHCP Explained - Dynamic Host Configuration Protocol | DHCP DORA process</em> — TechTerms, inglês. <a href="https://www.youtube.com/watch?v=4pkDL1pgCgQ" target="_blank" rel="noopener">https://www.youtube.com/watch?v=4pkDL1pgCgQ</a>
            </p>
            <p>
                <strong>Documentos oficiais:</strong> RFC 2131, <em>Dynamic Host Configuration Protocol</em> (RFC Editor); RFC 3315, <em>Dynamic Host Configuration Protocol for IPv6 (DHCPv6)</em> (RFC Editor).
            </p>

            <h3 id="secao12">Em diferentes plataformas</h3>
            <ul>
                <li><strong>Linux:</strong> <code>ip -4 addr show</code> e <code>ip route</code> mostram o endereço e a rota obtidos por DHCP; neste ambiente a saída inclui <code>dynamic</code> e <code>proto dhcp</code>.</li>
                <li><strong>macOS:</strong> <code>ipconfig getpacket en0</code> mostra o pacote DHCP recebido na interface padrão; o nome da interface pode variar.</li>
                <li><strong>Windows:</strong> <code>ipconfig /all</code> mostra o endereço, a máscara, o gateway e o servidor DNS obtidos por DHCP.</li>
            </ul>

            <h3 id="secao13">Glossário</h3>
            <ul>
                <li><strong>DHCP:</strong> protocolo de configuração automática de rede.</li>
                <li><strong>DORA:</strong> Discover, Offer, Request, Acknowledge.</li>
                <li><strong>Locação (lease):</strong> prazo de uso do endereço/parâmetros.</li>
                <li><strong>Escopo:</strong> faixa e opções de uma rede/segmento.</li>
                <li><strong>Relay:</strong> agente que encaminha DHCP entre sub-redes.</li>
                <li><strong>DHCPv6:</strong> versão do DHCP para IPv6.</li>
            </ul>

            <h3 id="secao14">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> TLS, para entender criptografia em detalhe.</li>
            </ul>

            <h3 id="secao15">Referências</h3>
            <ul>
                <li>DROMS, R. <strong>Dynamic Host Configuration Protocol</strong>. RFC 2131, Internet Engineering Task Force, março de 1997. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc2131.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc2131.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>CRFT, B.; GILMORE, J. <strong>Bootstrap Protocol (BOOTP)</strong>. RFC 951, Internet Engineering Task Force, setembro de 1985. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc951.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc951.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>DROMS, R., et al. <strong>Dynamic Host Configuration Protocol for IPv6 (DHCPv6)</strong>. RFC 3315, Internet Engineering Task Force, julho de 2003. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc3315.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc3315.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 14:10 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
