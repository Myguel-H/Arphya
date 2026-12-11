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
            <li><a href="#secao5">Analogia para iniciantes</a></li>
            <li><a href="#secao6">Como o DNS funciona passo a passo</a></li>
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
                <li>O que é um domínio, uma rótulo e um registro.</li>
                <li>Como a resolução passa por servidores recursivos e autoritativos.</li>
                <li>Para que servem cache, TTL e os tipos de registro comuns.</li>
                <li>Quando UDP, TCP ou DoH/DoT são usados.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine uma lista telefônica enorme e organizada por categorias. Você busca um nome, encontra o número e liga. A lista pode ter várias entradas para o mesmo nome, e uma cópia da página pode ficar um tempo atualizada. O DNS é parecido: nomes, registros e respostas cacheadas.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> a lista telefônica é geralmente centralizada e o número é único; o DNS é distribuído, hierárquico e pode devolver várias respostas ou uma resposta negativa. Também não existe um "guardião único" de toda a internet; há servidores root, de domínio e autoritativos, com cache em vários níveis.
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

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Confundir DNS com IP.</strong> DNS traduz nomes; IP endereça e roteia pacotes.</li>
                <li><strong>Achar que DNS é seguro por padrão.</strong> A confidencialidade/autenticação da consulta depende de DoH/DoT/TLS; a integridade dos dados depende de DNSSEC, quando usado.</li>
                <li><strong>Esperar sempre um endereço único.</strong> Um nome pode ter vários registros e respostas diferentes conforme o cliente/local.</li>
                <li><strong>Ignorar cache e TTL.</strong> A resposta pode vir de cache e não ser a mais recente.</li>
                <li><strong>Confundir DNS com DHCP.</strong> DHCP distribui configuração de rede; DNS resolve nomes.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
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

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>DNS</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is DNS?</em>. Gratuito, em inglês, sem cadastro. Explica resolução e registros.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>DNS:</strong> sistema de nomes que resolve nomes para registros.</li>
                <li><strong>Domínio:</strong> nome hierárquico na internet.</li>
                <li><strong>Resolvedor:</strong> servidor/cliente que faz a resolução.</li>
                <li><strong>Autoritativo:</strong> servidor que responde pela fonte do domínio.</li>
                <li><strong>TTL:</strong> tempo de cache de uma resposta.</li>
                <li><strong>DNSSEC:</strong> conjunto de recursos para autenticar dados DNS.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> DHCP, para entender distribuição de configuração de rede.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>MOCKAPETRIS, P. <strong>Domain Names - Implementation and Specification</strong>. RFC 1035, Internet Engineering Task Force, novembro de 1987. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc1035.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc1035.html</a>. Acesso em: 11 dez. 2026.</li>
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
