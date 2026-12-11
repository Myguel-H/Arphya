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
            <li><a href="#secao5">Analogia para iniciantes</a></li>
            <li><a href="#secao6">Como o DHCP funciona passo a passo</a></li>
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

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine um hotel com recepção. Você chega, a recepção verifica se há um quarto disponível, reserva um para você e entrega as chaves. O quarto tem prazo de permanência; quando o tempo acaba, você negocia renovação ou sai. O DHCP faz algo parecido com endereços e configuração de rede.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o hotel tem uma porta fisicamente protegida e um hóspede que conhece; o DHCP não garante que a rede é segura nem que o cliente é confiável. Também não existe um "check-in" criptografado por padrão; a autenticação e a proteção dependem de outros mecanismos. E nem todo dispositivo precisa de quarto compartilhado: alguns usam endereço fixo.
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

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que DHCP é seguro por padrão.</strong> Ele não criptografa nem autentica o cliente por si só; proteções como DHCP snooping e controle de acesso são outras camadas.</li>
                <li><strong>Confundir DHCP com IP.</strong> DHCP distribui endereços e opções; o IP é o protocolo de endereçamento/roteamento.</li>
                <li><strong>Esperar endereço fixo.</strong> Uma locação pode expirar; dispositivos críticos muitas vezes usam reserva ou IP fixo.</li>
                <li><strong>Confundir DHCPv4 com DHCPv6.</strong> São versões diferentes, com mensagens e portas próprias; DHCPv6 não é apenas "DHCP para IPv6" em todos os detalhes.</li>
                <li><strong>Ignorar escopo/relay.</strong> Sem escopo ou relay adequado, o cliente pode não receber oferta, mesmo com servidor configurado.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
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

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>DHCP</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is DHCP?</em>. Gratuito, em inglês, sem cadastro. Explica locação e DORA.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>DHCP:</strong> protocolo de configuração automática de rede.</li>
                <li><strong>DORA:</strong> Discover, Offer, Request, Acknowledge.</li>
                <li><strong>Locação (lease):</strong> prazo de uso do endereço/parâmetros.</li>
                <li><strong>Escopo:</strong> faixa e opções de uma rede/segmento.</li>
                <li><strong>Relay:</strong> agente que encaminha DHCP entre sub-redes.</li>
                <li><strong>DHCPv6:</strong> versão do DHCP para IPv6.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> TLS, para entender criptografia em detalhe.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>DROMS, R. <strong>Dynamic Host Configuration Protocol</strong>. RFC 2131, Internet Engineering Task Force, março de 1997. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc2131.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc2131.html</a>. Acesso em: 11 dez. 2026.</li>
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
