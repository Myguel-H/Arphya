<!--
id: tls
titulo: TLS
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 14:30 -03
pre_requisitos: [https]
proximos: [ssh]
tags: [tls, criptografia, https, handshake]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TLS</title>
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
            <li><a href="#secao6">Como o TLS funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 14:30 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">TLS</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                TLS (Transport Layer Security) criptografa, protege a integridade e autentica a conexão entre dois pontos. É a camada que o HTTPS usa sobre o HTTP; o handshake negocia versão, cifras e chaves, e o servidor apresenta um certificado verificável (RESCORLA, 2018). TLS não torna o conteúdo confiável por si só; ele protege o canal.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender HTTPS, como HTTP sobre TLS, na <a href="https.php">página de HTTPS</a>. A página de TLS entra em mais detalhes na negociação e nos certificados.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>O que o handshake faz e por que ele negocia várias coisas.</li>
                <li>Como o certificado e a autoridade certificadora entram na verificação.</li>
                <li>O que confidencialidade, integridade e autenticação significam em TLS.</li>
                <li>Por que TLS não garante que o site é confiável.</li>
            </ul>

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                O TLS é um protocolo de segurança em camada: ele cria um canal entre dois pontos e protege o tráfego que passa por ele com confidencialidade, integridade e autenticação. O handshake negocia versão, conjuntos de cifras e chaves; o servidor apresenta um certificado que liga seu nome a uma chave pública. Depois disso, os dados da aplicação vão cifrados e autenticados. O HTTPS é um uso comum do TLS sobre o HTTP, mas o TLS também pode proteger outros protocolos.
            </p>
            <p>
                O TLS nasce do SSL (Secure Sockets Layer), desenvolvido pela Netscape no meio dos anos 1990 para proteger transações na web. O SSL 1.0, de 1994, nunca foi publicado por falhas de projeto; o SSL 2.0, em fevereiro de 1995, já aparecia com problemas, e o SSL 3.0, de 1996, foi uma reformulação ampla, escrita por Paul Kocher com Phil Karlton e Alan Freier. A Netscape tinha o protocolo como propriedade própria, o que dificultava a interoperação entre fornecedores. No fim de 1996, o trabalho foi entregue ao IETF, que criou um grupo de trabalho para padronizar a solução.
            </p>
            <p>
                O TLS 1.0 foi publicado no RFC 2246, em janeiro de 1999, por Christopher Allen e Tim Dierks. O novo nome havia uma razão política e técnica: a tecnologia passaria a ser um padrão da IETF, não um protocolo de uma empresa, e as diferenças em relação ao SSL 3.0 eram grandes o suficiente para impedir a interoperabilidade direta. O TLS 1.2 veio no RFC 5246, em 2008, e o TLS 1.3 no RFC 8446, em agosto de 2018, assinado por Eric Rescorla; a versão 1.3 encurtou o handshake, removeu conjuntos fracos e cifrou a maior parte das mensagens de negociação.
            </p>
            <p>
                A Figura 1 resume esses marcos. Ela mostra a passagem do SSL ao TLS e as versões que fixaram a evolução, sem entrar em cada detalhe de cada especificação.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/tls-historia.svg"
                    alt="Linha do tempo do TLS com os marcos de 1994, 1995, 1996, 1999 e 2018">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo do TLS, de 1994 a 2018.
                </p>
            </div>

            <h3 id="secao6">Como o TLS funciona passo a passo</h3>

            <p>
                O handshake é a negociação inicial antes do tráfego de aplicação. A Figura 2 mostra o caminho das mensagens: o cliente e o servidor combinam versão e cifras, o servidor apresenta o certificado, os lados derivam chaves e só então começam a trocar dados cifrados.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/https-handshake.png"
                    alt="Handshake do TLS antes do tráfego HTTP">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 2 — O handshake combina versão, cifras e certificado; o application data vai depois, dentro do canal cifrado.
                </p>
            </div>

            <h3>Negociação e certificado</h3>
            <p>
                O cliente envia um Client Hello com versões, cifras e parâmetros; o servidor responde com a escolha, seu certificado e mensagens de autenticação. O cliente verifica a corrente do certificado até uma autoridade confiável, o nome, as validades e o uso permitido. Depois, os lados derivam chaves secas usando troca de chaves; o TLS 1.3 costuma fazer o handshake em uma viagem (1-RTT) e cifra a maior parte das mensagens de handshake.
            </p>

            <h3>Dados cifrados</h3>
            <p>
                Depois do handshake, os dados da aplicação vão cifrados e autenticados. A confidencialidade impede leitura; a integridade detecta alteração; a autenticação identifica o servidor (e, quando configurado, o cliente). O TLS 1.3 usa conjuntos modernos e oferece sigilo direto, de modo que uma chave de sessão comprometida não abre sessões antigas bem capturadas.
            </p>

            <h3>Versões e limites</h3>
            <p>
                Versões antigas devem ser desativadas; o TLS 1.3 é o mais moderno em muitos cenários. O TLS protege o trânsito, não o servidor depois de receber os dados, não garante a verdade do conteúdo e não impede ataques na aplicação. Um site HTTPS pode ser enganoso; o cadeado indica canal cifrado e domínio correspondente ao certificado.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei <code>curl -vI https://example.com</code> neste ambiente (curl 7.88.1, OpenSSL 3.0.22). A saída abaixo é real, com as partes relevantes:
            </p>
            <pre><code>* SSL connection using TLSv1.3 / TLS_AES_256_GCM_SHA384
* subject: CN=example.com
* issuer: C=US; O=SSL Corporation; CN=Cloudflare TLS Issuing ECC CA 3
* SSL certificate verify ok.
&lt; HTTP/2 200
&lt; content-type: text/html; charset=utf-8
&lt; server: cloudflare
&lt; alt-svc: h3=":443"; ma=86400</code></pre>
            <p>
                A linha mostra a versão do TLS e a cifra usada; o subject é o domínio, o issuer é a autoridade e o <code>verify ok</code> indica validação da corrente. O <code>HTTP/2 200</code> é a resposta HTTP dentro do canal TLS.
            </p>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
            <p>
                <strong>TLS 1.3:</strong> o RFC 8446 definiu a versão moderna, removendo conjuntos fracos, encurtando o handshake e cifrando a maior parte das mensagens. A troca de chaves com Diffie-Hellman oferece sigilo direto. O TLS 1.2 ainda aparece em servidores antigos.
            </p>
            <p>
                <strong>Certificados:</strong> o formato comum é X.509, com domínio (SAN), chave pública, emissor e validade. O cliente monta a corrente até uma raiz confiável e verifica assinaturas. Revogação usa CRL/OCSP, com limites de latência e disponibilidade.
            </p>
            <p>
                <strong>Cifras:</strong> dados usam cifras simétricas (AES-GCM ou ChaCha20-Poly1305) e a troca de chaves estabelece a chave simétrica; a autenticidade vem de integridade/autenticação. Conjuntos antigos devem ser evitados.
            </p>
            <p>
                <strong>HSTS e mixed content:</strong> HSTS pede ao navegador usar HTTPS por um período; listas de pré-carregamento estendem isso. Mixed content é conteúdo HTTP em página HTTPS; navegadores podem bloquear ou promover, mas o ideal é servir tudo por HTTPS.
            </p>

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <ul>
                <li><strong>TLS e SSL:</strong> o SSL é o predecessor e o SSL 3.0 é a base do TLS; o TLS 1.0 não é interoperável com o SSL 3.0. O SSL foi descontinuado por vulnerabilidades e pelo abandono do nome, e o TLS é o padrão atual.</li>
                <li><strong>TLS e HTTPS:</strong> o HTTPS é o HTTP rodando sobre uma conexão TLS; o TLS é genérico e pode proteger outros protocolos. O HTTPS inclui também as regras do HTTP, como métodos e códigos de status.</li>
                <li><strong>TLS e SSH:</strong> o SSH é um protocolo completo de acesso remoto e transferência, com transporte, autenticação e canais; o TLS é uma camada de segurança usada por outros protocolos. Ambos usam criptografia, mas resolvem problemas diferentes.</li>
                <li><strong>TLS e IPsec:</strong> o IPsec protege pacotes IP na camada de rede e pode abranger todo o tráfego; o TLS protege dados de aplicação em uma sessão por cima do transporte. O IPsec é mais próximo de uma rede privada virtual; o TLS é comum em conexões de aplicação.</li>
            </ul>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>Transport Layer Security (TLS)</em>. Gratuito, em inglês, sem cadastro. Explica confidencialidade, integridade, autenticação e handshake.</li>
                <li>Cloudflare Learning. <em>What is TLS?</em>. Gratuito, em inglês, sem cadastro. Explica cifra, certificado e HTTPS.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                <strong>Vídeo:</strong> <em>TLS Handshake Explained</em> — Computerphile, inglês. <a href="https://www.youtube.com/watch?v=86cQJ0MMses" target="_blank" rel="noopener">https://www.youtube.com/watch?v=86cQJ0MMses</a>
            </p>
            <p>
                <strong>Documentos oficiais:</strong> RFC 8446, <em>The Transport Layer Security (TLS) Protocol Version 1.3</em> (RFC Editor); RFC 5246, <em>The Transport Layer Security (TLS) Protocol Version 1.2</em> (RFC Editor).
            </p>

            <h3 id="secao12">Em diferentes plataformas</h3>
            <ul>
                <li><strong>Linux:</strong> <code>openssl s_client -connect example.com:443 -servername example.com</code> foi verificado neste ambiente e mostrou TLS 1.3, a cifra <code>TLS_AES_256_GCM_SHA384</code> e <code>Verify return code: 0 (ok)</code>.</li>
                <li><strong>macOS:</strong> o <code>openssl</code> do sistema oferece o mesmo teste de handshake e certificado.</li>
                <li><strong>Windows:</strong> <code>curl -vI https://example.com</code> mostra a versão do TLS e a validação do certificado; o curl está disponível no Windows moderno.</li>
            </ul>

            <h3 id="secao13">Glossário</h3>
            <ul>
                <li><strong>TLS:</strong> protocolo que criptografa e autentica uma conexão.</li>
                <li><strong>Handshake:</strong> negociação inicial de versão, cifras e chaves.</li>
                <li><strong>Certificado:</strong> assinatura que liga domínio a chave pública.</li>
                <li><strong>Autoridade certificadora:</strong> entidade que emite certificados em uma hierarquia de confiança.</li>
                <li><strong>Sigilo direto:</strong> propriedade de que uma chave de sessão não revela sessões antigas.</li>
                <li><strong>Mixed content:</strong> conteúdo HTTP carregado por página HTTPS.</li>
            </ul>

            <h3 id="secao14">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> SSH, para entender acesso remoto seguro.</li>
            </ul>

            <h3 id="secao15">Referências</h3>
            <ul>
                <li>RESCORLA, E. (ed.). <strong>The Transport Layer Security (TLS) Protocol Version 1.3</strong>. RFC 8446, Internet Engineering Task Force, agosto de 2018. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc8446.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc8446.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>FIELDING, R.; NOTTINGHAM, M.; RESCHKE, J. (eds.). <strong>HTTP Semantics</strong>. RFC 9110, Internet Engineering Task Force, junho de 2022. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc9110.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc9110.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>ALLEN, C.; DIERKS, T. <strong>The TLS Protocol Version 1.0</strong>. RFC 2246, Internet Engineering Task Force, janeiro de 1999. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc2246.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc2246.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>FREIER, A.; KARLTON, P.; KOCHER, P. <strong>The Secure Sockets Layer (SSL) Protocol Version 3.0</strong>. RFC 6101, Internet Engineering Task Force, agosto de 2011 (documento histórico). Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc6101.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc6101.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 14:30 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
