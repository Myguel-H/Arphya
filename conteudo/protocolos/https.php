<!--
id: https
titulo: HTTPS
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 12:10 -03
pre_requisitos: [http]
proximos: [ip, tcp, udp]
tags: [https, tls, seguranca, web]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTTPS</title>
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
            <li><a href="#secao6">Como o HTTPS funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 12:10 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">HTTPS</h1>

        <p style="font-size:1.15rem; line-height:1.7; color:#374151; margin:0 0 28px;">
            HTTPS é o HTTP transmitido por uma conexão criptografada e verificada com TLS. Ele protege o conteúdo do pedido e da resposta durante o trajeto e ajuda a garantir que você está falando com o domínio correto.
        </p>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                HTTPS não é um protocolo totalmente separado do HTTP: é o HTTP sobre TLS. O TLS opera abaixo do HTTP e acima da camada de transporte, normalmente TCP, e oferece confidencialidade, integridade e autenticação do servidor (RESCORLA, 2018). O navegador usa a porta 443 por convenção, e o servidor apresenta um certificado que liga o domínio à sua chave pública. HTTPS não torna o conteúdo automaticamente confiável: ele protege o caminho, não as intenções do site.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Você deve ter uma noção de HTTP, como pedido e resposta e o que é um código de status. Se ainda não viu a <a href="http.php">página de HTTP</a>, vale ler primeiro; o HTTPS é a mesma conversa, dentro de um canal cifrado.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>O que o TLS protege e o que ele não protege.</li>
                <li>Como o certificado e a autoridade certificadora entram na verificação.</li>
                <li>O que acontece no handshake do TLS 1.3 antes do HTTP.</li>
                <li>Por que erro de certificado não deve ser ignorado e o que é mixed content.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine uma carta dentro de um envelope lacrado, com um carimbo de autenticidade. O envelope impede que quem no meio caminho leia o conteúdo; o carimbo ajuda a mostrar que a carta veio do domínio esperado e não foi trocada no caminho. O TLS faz a parte do envelope e da verificação; o certificado é a prova de que o servidor pertence àquele endereço.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o envelope protege o trajeto, mas não diz o que o remetente faz com as informações depois de abrir. Também não garante que o remetente é confiável ou que o conteúdo é correto. E a confiança no carimbo depende de quem emitiu a autenticação; no mundo digital, isso são as autoridades certificadoras e a corrente de certificados.
                </p>
            </div>

            <h3 id="secao6">Como o HTTPS funciona passo a passo</h3>

            <h3>HTTP por baixo do TLS</h3>
            <p>
                Do ponto de vista da aplicação, o navegador continua fazendo requisições e respostas HTTP. O TLS fica abaixo do HTTP e criptografa os bytes antes de enviá-los pela rede. O servidor decifra, entrega ao HTTP e o HTTP gera a resposta; a resposta é cifrada de volta antes de sair. O método, o caminho, os cabeçalhos e o corpo continuam sendo os do HTTP; o que muda é o transporte.
            </p>

            <h3>O certificado e a autoridade</h3>
            <p>
                Um certificado digital contém o nome do domínio e a chave pública do servidor, assinada por uma autoridade certificadora. O navegador tem uma raiz de confiança e verifica a corrente do certificado até essa raiz, além do nome, das datas de validade e do uso permitido. Se a verificação falha, o navegador avisa e bloqueia, por padrão, o conteúdo. A autoridade certificadora não "certifica que o site é bom"; ela atesta que aquele domínio está ligado a aquela chave/certificado, dentro do critério dela.
            </p>

            <h3>O handshake do TLS 1.3</h3>
            <p>
                O handshake é a negociação antes dos dados. O cliente envia um Client Hello com versões, cifras e parâmetros; o servidor responde com a escolha, seu certificado e mensagens de encerramento da etapa. O cliente verifica o certificado e ambos derivam uma chave secreta usando troca de chaves. No TLS 1.3, a maior parte do handshake vai cifrada e a negociação costuma ser feita em uma viagem (1-RTT); com retomada, é possível uma versão ainda mais rápida. Depois disso, o HTTP passa pelo canal cifrado.
            </p>
            <p>
                O TLS 1.3 usa funções de chave que oferecem sigilo direto (forward secrecy): uma chave de sessão comprometida não abre sessões antigas bem capturadas. Isso é uma propriedade da negociação moderna, não uma garantia genérica de todos os protocolos.
            </p>

            <h3>O que o TLS protege e o que não protege</h3>
            <p>
                O TLS protege os dados em trânsito contra leitura e alteração por um atacante no caminho e autentica o servidor ao cliente. Ele não protege o servidor depois de receber os dados, não garante que o conteúdo seja verdadeiro e não impede ataques no aplicativo. Um site HTTPS pode ser enganoso ou malicioso; o cadeado indica que a conexão está criptografada e que o domínio corresponde ao certificado, não que a conduta do site é confiável.
            </p>

            <h3>HTTPS na prática</h3>
            <p>
                HTTPS costuma usar a porta 443; HTTP usa 80. Servidores costumam redirecionar HTTP para HTTPS, mas esse primeiro pedido pode ser interceptado, por isso existem mecanismos como HSTS para pedir ao navegador que use HTTPS em visitas futuras. Também é importante que subrecursos — imagens, scripts, estilos — usem HTTPS; misturar HTTPS e HTTP é chamado de mixed content e pode ser bloqueado ou degradado pela navegador.
            </p>

            <h3 id="secao7">Exemplo real</h3>

            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/https-handshake.png"
                    alt="Handshake do TLS antes do tráfego HTTP">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — O handshake combina versão, cifras e certificado; o HTTP vai depois, dentro do canal cifrado.
                </p>
            </div>

            <p>
                Rodei <code>curl -vI https://example.com</code> e <code>curl -sI https://example.com</code> neste ambiente (curl 7.88.1, OpenSSL 3.0.22). A saída abaixo é real, com as partes relevantes:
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
                A linha <code>SSL connection using TLSv1.3 / TLS_AES_256_GCM_SHA384</code> mostra a versão do TLS e a cifra usada. O <code>subject</code> é o nome do domínio; o <code>issuer</code> é a autoridade que emitiu o certificado. O <code>verify ok</code> indica que o cliente validou a corrente. Já <code>HTTP/2 200</code> é a resposta HTTP: sucesso, em HTTP/2. Os cabeçalhos seguintes descrevem o conteúdo e o servidor.
            </p>

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que HTTPS significa site confiável.</strong> HTTPS protege o canal; o conteúdo pode ser falsificado ou malicioso.</li>
                <li><strong>Ignorar aviso de certificado.</strong> Certificado vencido, nome incompatível ou corrente inválida indica um problema de segurança; clicar em "continuar de qualquer forma" aumenta o risco.</li>
                <li><strong>Achar que TLS é o mesmo que SSH.</strong> TLS protege conexões da web; SSH é outro protocolo para acesso remoto e transferência segura.</li>
                <li><strong>Esquecer subrecursos.</strong> Uma página HTTPS com imagens ou scripts em HTTP tem mixed content e pode perder proteção parcialmente.</li>
                <li><strong>Pensar que o redirecionamento HTTP para HTTPS resolve tudo.</strong> O primeiro pedido pode ser interceptado; HSTS e listas de pré-carregamento ajudam, mas têm limites.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <details>
                <summary>TLS 1.3, certificados, cifras e HSTS</summary>
                <p>
                    <strong>TLS 1.3:</strong> definido no RFC 8446, removiu conjuntos de cifras fracos, tornou o handshake mais curto e cifrou a maior parte das mensagens de handshake. A troca de chaves usando Diffie-Hellman oferece sigilo direto. O TLS 1.2 ainda aparece em servidores antigos, mas versões muito antigas devem ser desativadas.
                </p>
                <p>
                    <strong>Certificados:</strong> o formato comum é X.509. Ele inclui o domínio (SAN), a chave pública, o emissor e validade. O navegador monta a corrente até uma raiz confiável e verifica a assinatura de cada certificado. Revogação é tratada por mecanismos como CRL e OCSP, com limites de latência e disponibilidade.
                </p>
                <p>
                    <strong>Cifras:</strong> o TLS usa cifras simétricas para os dados (por exemplo, AES-GCM ou ChaCha20-Poly1305) e troca de chaves para estabelecer a chave simétrica. A autenticidade dos dados vem de uma função de integridade/autenticação. A escolha de cifras é feita na negociação, e conjuntos antigos devem ser evitados.
                </p>
                <p>
                    <strong>HSTS e mixed content:</strong> HSTS é um cabeçalho que pede ao navegador usar HTTPS por um período; listas de pré-carregamento estendem isso para alguns domínios. Mixed content é conteúdo HTTP carregado por uma página HTTPS; navegadores podem bloquear ou promover, mas o ideal é servir tudo por HTTPS.
                </p>
                <p>
                    <strong>Portas e versões:</strong> HTTPS usa a porta 443 por convenção; HTTP, 80. HTTP/2 e HTTP/3 podem rodar sobre TLS; HTTP/3 usa QUIC, que já incorpora TLS 1.3. O HTTPS não é apenas "HTTP com um carimbo": é uma camada de transporte seguro sob o HTTP.
                </p>
            </details>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>Transport Layer Security (TLS)</em>. Gratuito, em inglês, sem cadastro. Explica confidencialidade, integridade, autenticação, handshake e mixed content.</li>
                <li>MDN Web Docs. <em>Overview of HTTP</em>. Gratuito, em inglês, sem cadastro. Útil para lembrar o modelo pedido-resposta que o HTTPS protege.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>TLS:</strong> protocolo que criptografa e autentica uma conexão entre dois pontos.</li>
                <li><strong>HTTPS:</strong> HTTP transmitido sobre TLS.</li>
                <li><strong>Certificado:</strong> assinatura digital que liga um domínio a uma chave pública.</li>
                <li><strong>Autoridade certificadora:</strong> entidade que emite e assina certificados dentro de uma hierarquia de confiança.</li>
                <li><strong>Handshake:</strong> negociação inicial para combinar versão, cifras e chaves.</li>
                <li><strong>Sigilo direto:</strong> propriedade de que uma chave de sessão comprometida não revela sessões antigas.</li>
                <li><strong>Mixed content:</strong> conteúdo HTTP carregado por uma página HTTPS.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> IP, para entender como o pacote chega ao destino.</li>
                <li><em>Em breve:</em> TCP, para entender a entrega confiável por baixo do TLS.</li>
                <li><em>Em breve:</em> UDP, para entender o transporte sem garantia.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>FIELDING, R.; NOTTINGHAM, M.; RESCHKE, J. (eds.). <strong>HTTP Semantics</strong>. RFC 9110, Internet Engineering Task Force, junho de 2022. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc9110.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc9110.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>RESCORLA, E. (ed.). <strong>The Transport Layer Security (TLS) Protocol Version 1.3</strong>. RFC 8446, Internet Engineering Task Force, agosto de 2018. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc8446.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc8446.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 12:10 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div></body>

</html>
