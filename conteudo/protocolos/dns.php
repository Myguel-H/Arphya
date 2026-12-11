<!--
id: dns
titulo: DNS
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 13:50 -03
pre_requisitos: [ip]
proximos: [dhcp]
tags: [dns, nomes, resolucao, portas]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DNS</title>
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
            <li><a href="#secao6">Como o DNS funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 13:50 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">DNS</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                DNS é o sistema que traduz nomes legíveis em endereços e outros registros. Ele é uma base de dados distribuída e hierárquica, com resolução em cascata e cache; a consulta costuma usar a porta 53, em UDP para pedidos pequenos e em TCP quando a resposta é grande ou exige confiabilidade (RFC 1035; RFC 2181). DNS não é um único servidor nem uma prova de segurança por si só.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender IP e pacotes, como na <a href="ip.php">página de IP</a>. O DNS resolve nomes para endereços IP; a entrega do pacote é outra etapa.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>O que é um domínio, um rótulo e um registro.</li>
                <li>Como a resolução passa por servidores recursivos e autoritativos.</li>
                <li>Para que servem cache, TTL e os tipos de registro comuns.</li>
                <li>Quando UDP, TCP ou DoH/DoT são usados.</li>
            </ul>

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                O DNS é uma base de dados distribuída e hierárquica que associa nomes a registros, como endereços IP, servidores de e-mail e textos. Um nome é dividido em rótulos separados por pontos; a raiz está no topo, seguida pelos domínios de nível superior e pelos subdomínios. Cada zona é responsabilidade dos servidores autoritativos dela, e os resolvers buscam a resposta por referências.
            </p>
            <p>
                O DNS nasceu em 1983, quando Paul Mockapetris, no Information Sciences Institute (ISI) da University of Southern California, propôs o sistema depois de perceber os limites do HOSTS.TXT. Aquele arquivo era uma lista centralizada mantida no Network Information Center da SRI e distribuída para todos os hosts; ela crescia demais, ficava desatualizada com frequência e qualquer alteração passava pelo SRI durante o expediente. Jon Postel, seu supervisor no ISI, pediu a ele uma proposta de alternativa. A ideia era trocar o ponto único por uma estrutura hierárquica em que cada organização controla sua parte do nome.
            </p>
            <p>
                Nos meses seguintes, Mockapetris publicou os RFCs 882 e 883, em novembro de 1983, separando conceitos e implementação; escreveu também o primeiro servidor, chamado Jeeves. Em novembro de 1987, os RFCs 1034 e 1035 substituíram os dois primeiros e consolidaram o modelo que ainda é base do DNS. O sistema existia para escalar a resolução de nomes sem depender de uma tabela central, e desde então passou por extensões como DNSSEC e DoH, que acrescentam autenticação e proteção da consulta.
            </p>
            <p>
                A Figura 1 resume esses marcos. Ela não lista toda a história do DNS, apenas as publicações e as mudanças de estrutura que explicam por que o modelo atual funciona assim.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/dns-historia.svg"
                    alt="Linha do tempo do DNS com os marcos de 1983, 1987, 1999 e 2018">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo do DNS, de 1983 a 2018.
                </p>
            </div>

            <h3 id="secao6">Como o DNS funciona passo a passo</h3>

            <h3>Nome, rótulo e registro</h3>
            <p>
                Um nome de domínio é dividido em rótulos separados por pontos, como <code>exemplo.com</code>. A raiz está no topo, seguida pelos domínios de nível superior (<code>.com</code>) e pelos subdomínios. Cada nome pode ter registros: A para IPv4, AAAA para IPv6, CNAME para outro nome, MX para servidor de e-mail, TXT para texto e outros. O TTL indica por quanto tempo a resposta pode ser cacheado.
            </p>

            <h3>Quem responde</h3>
            <p>
                O aplicativo usa um resolvedor local (stub). Esse resolvedor, muitas vezes fornecido pela rede, consulta um resolvedor recursivo. Se não houver cache, o resolvedor recorre aos servidores root, aos servidores do domínio de nível superior e aos autoritativos do domínio, perguntando por caminhos até a resposta. O servidor autoritativo é a fonte do domínio; os outros ajudam a chegar até ele.
            </p>

            <h3>A consulta em cascata</h3>
            <p>
                A consulta pode ser recursiva do ponto de vista do cliente (o resolvedor busca por ele) e iterativa entre servidores (cada um responde com a melhor referência que tem). O resolvedor guarda a resposta pelo TTL e responde ao cliente. Se o nome não existir, pode haver resposta negativa com seu próprio TTL. O resultado é uma lista de registros, não necessariamente um único endereço.
            </p>

            <h3>UDP, TCP e segurança</h3>
            <p>
                Consultas pequenas costumam usar UDP na porta 53; respostas grandes ou pedidos que exigem confiabilidade podem usar TCP. A verificação de integridade/autenticidade dos dados é feita por DNSSEC, em camadas separadas; DoH e DoT tunelam a consulta sobre HTTPS/TLS para proteger a consulta no caminho, mas não substituem a validação de DNSSEC. O DNS é essencial, mas não é o mesmo que HTTPS.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei consultas com <code>dig</code> para <code>example.com</code>. A saída abaixo é real:
            </p>
            <pre><code>$ dig +short example.com
172.66.147.243
104.20.23.154

$ dig +short example.com NS
hera.ns.cloudflare.com.
elliott.ns.cloudflare.com.</code></pre>
            <p>
                A consulta retornou dois endereços IPv4 para o nome e dois servidores autoritativos de nome. A existência de mais de um endereço mostra que um nome pode apontar para vários destinos; a escolha depende do cliente e do protocolo.
            </p>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
            <p>
                <strong>Hierarquia:</strong> raiz, domínios de nível superior, domínios e subdomínios. Os servidores root respondem com referências; os autoritativos respondem com os registros do domínio. A distribuição permite escala e tolerância.
            </p>
            <p>
                <strong>Registros:</strong> A, AAAA, CNAME, MX, TXT, NS e outros. CNAME aponta para outro nome; não pode coexistir com alguns outros registros no mesmo nome, conforme as regras. O TTL afeta cache, não a existência do registro.
            </p>
            <p>
                <strong>Transporte e criptografia:</strong> UDP para consultas pequenas, TCP para respostas grandes/especiais. DoH/DoT usam HTTPS/TLS; DNSSEC adiciona autenticação/integridade de dados, com custos de chaves e validação.
            </p>
            <p>
                <strong>Fragmentação:</strong> respostas grandes podem exigir TCP ou divisão; o UDP pode fragmentar no IP, o que é costumado ser evitado. O detalhe depende do tamanho e da rede.
            </p>

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <ul>
                <li><strong>DNS e arquivo hosts:</strong> o arquivo hosts é uma tabela local e estática; o DNS é distribuído, hierárquico e atualizado por servidores. O hosts pode resolver um nome sem consultar servidores, mas não escala para a internet inteira.</li>
                <li><strong>DNS e DHCP:</strong> o DHCP distribui endereço IP e opções de rede, incluindo os servidores DNS; o DNS resolve nomes a partir desses servidores. Um não substitui o outro: o DHCP pode entregar a configuração, e o DNS transforma nomes em registros.</li>
                <li><strong>DNS e mDNS/LLMNR:</strong> o mDNS resolve nomes do tipo <code>.local</code> no link local sem servidor DNS, e o LLMNR faz algo parecido em redes Windows. São mecanismos locais; o DNS é o sistema global e hierárquico.</li>
            </ul>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>DNS</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is DNS?</em>. Gratuito, em inglês, sem cadastro. Explica resolução e registros.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                <strong>Vídeo:</strong> <em>What is DNS? (and how it makes the Internet work)</em> — NetworkChuck, inglês. <a href="https://www.youtube.com/watch?v=NiQTs9DbtW4" target="_blank" rel="noopener">https://www.youtube.com/watch?v=NiQTs9DbtW4</a>
            </p>
            <p>
                <strong>Documentos oficiais:</strong> RFC 1035, <em>Domain Names - Implementation and Specification</em> (RFC Editor); RFC 2181, <em>Clarifications to the DNS Specification</em> (RFC Editor).
            </p>

            <h3 id="secao12">Em diferentes plataformas</h3>
            <ul>
                <li><strong>Linux:</strong> <code>dig exemplo.com +short</code> e <code>nslookup exemplo.com</code> funcionam neste ambiente; para um servidor específico, use <code>dig @1.1.1.1 exemplo.com +short</code>.</li>
                <li><strong>macOS:</strong> <code>dig</code> é a ferramenta de consulta disponível no sistema; o <code>nslookup</code> também existe.</li>
                <li><strong>Windows:</strong> <code>nslookup exemplo.com</code> é o comando equivalente já disponível no sistema.</li>
            </ul>

            <h3 id="secao13">Glossário</h3>
            <ul>
                <li><strong>DNS:</strong> sistema de nomes que resolve nomes para registros.</li>
                <li><strong>Domínio:</strong> nome hierárquico na internet.</li>
                <li><strong>Resolvedor:</strong> servidor/cliente que faz a resolução.</li>
                <li><strong>Autoritativo:</strong> servidor que responde pela fonte do domínio.</li>
                <li><strong>TTL:</strong> tempo de cache de uma resposta.</li>
                <li><strong>DNSSEC:</strong> conjunto de recursos para autenticar dados DNS.</li>
            </ul>

            <h3 id="secao14">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> DHCP, para entender distribuição de configuração de rede.</li>
            </ul>

            <h3 id="secao15">Referências</h3>
            <ul>
                <li>MOCKAPETRIS, P. <strong>Domain Names - Implementation and Specification</strong>. RFC 1035, Internet Engineering Task Force, novembro de 1987. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc1035.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc1035.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>MOCKAPETRIS, P. <strong>Domain Names - Concepts and Facilities</strong>. RFC 882, Internet Engineering Task Force, novembro de 1983. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc882.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc882.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>MOCKAPETRIS, P. <strong>Domain Names - Concepts and Facilities</strong>. RFC 1034, Internet Engineering Task Force, novembro de 1987. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc1034.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc1034.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>EASTLAKE, D. <strong>Domain Name System Security Extensions</strong>. RFC 2535, Internet Engineering Task Force, março de 1999. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc2535.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc2535.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>MCMANUS, P. <strong>DNS Queries over HTTPS (DoH)</strong>. RFC 8484, Internet Engineering Task Force, outubro de 2018. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc8484.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc8484.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>ELZ, R.; BUSH, R. <strong>Clarifications to the DNS Specification</strong>. RFC 2181, Internet Engineering Task Force, julho de 1997. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc2181.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc2181.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 13:50 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
