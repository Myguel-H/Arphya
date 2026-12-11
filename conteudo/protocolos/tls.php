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
            <li><a href="#secao5">Analogia para iniciantes</a></li>
            <li><a href="#secao6">Como o TLS funciona passo a passo</a></li>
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

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine uma carta dentro de um envelope lacrado e lacrado com um carimbo de autenticidade. O envelope impede leitura no caminho; o carimbo ajuda a mostrar que a carta veio do domínio esperado. O TLS faz a parte do envelope e da verificação; o certificado é a prova de que o servidor pertence àquele endereço.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o envelope protege o trajeto, mas não o que o remetente faz com as informações depois de abrir. Também não garante que o conteúdo é verdadeiro ou que o site é legal. E a confiança no carimbo depende de quem emitiu a autenticação; no digital, isso são as autoridades certificadoras e a corrente de certificados.
                </p>
            </div>

            <h3 id="secao6">Como o TLS funciona passo a passo</h3>

            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/https-handshake.png"
                    alt="Handshake do TLS antes do tráfego HTTP">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — O handshake combina versão, cifras e certificado; o application data vai depois, dentro do canal cifrado.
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

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que HTTPS significa site confiável.</strong> TLS protege o canal; o conteúdo pode ser falsificado ou malicioso.</li>
                <li><strong>Ignorar aviso de certificado.</strong> Certificado vencido, nome incompatível ou corrente inválida indica problema; continuar aumenta o risco.</li>
                <li><strong>Confundir TLS com SSH.</strong> TLS protege conexões da web; SSH é outro protocolo para acesso remoto e transferência.</li>
                <li><strong>Esquecer subrecursos.</strong> Imagens/scripts em HTTP dentro de HTTPS causam mixed content e podem ser bloqueados.</li>
                <li><strong>Pensar que o redirecionamento resolve tudo.</strong> O primeiro pedido HTTP pode ser interceptado; HSTS e listas de pré-carregamento ajudam, com limites.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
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

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>Transport Layer Security (TLS)</em>. Gratuito, em inglês, sem cadastro. Explica confidencialidade, integridade, autenticação e handshake.</li>
                <li>Cloudflare Learning. <em>What is TLS?</em>. Gratuito, em inglês, sem cadastro. Explica cifra, certificado e HTTPS.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>TLS:</strong> protocolo que criptografa e autentica uma conexão.</li>
                <li><strong>Handshake:</strong> negociação inicial de versão, cifras e chaves.</li>
                <li><strong>Certificado:</strong> assinatura que liga domínio a chave pública.</li>
                <li><strong>Autoridade certificadora:</strong> entidade que emite certificados em uma hierarquia de confiança.</li>
                <li><strong>Sigilo direto:</strong> propriedade de que uma chave de sessão não revela sessões antigas.</li>
                <li><strong>Mixed content:</strong> conteúdo HTTP carregado por página HTTPS.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> SSH, para entender acesso remoto seguro.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>RESCORLA, E. (ed.). <strong>The Transport Layer Security (TLS) Protocol Version 1.3</strong>. RFC 8446, Internet Engineering Task Force, agosto de 2018. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc8446.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc8446.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>FIELDING, R.; NOTTINGHAM, M.; RESCHKE, J. (eds.). <strong>HTTP Semantics</strong>. RFC 9110, Internet Engineering Task Force, junho de 2022. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc9110.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc9110.html</a>. Acesso em: 11 dez. 2026.</li>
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
