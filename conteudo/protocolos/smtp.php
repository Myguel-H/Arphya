<!--
id: smtp
titulo: SMTP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 15:30 -03
pre_requisitos: [dns]
proximos: [imap]
tags: [smtp, email, servidores, enviar]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMTP</title>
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
            <li><a href="#secao6">Como o SMTP funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 15:30 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">SMTP</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                SMTP (Simple Mail Transfer Protocol) envia mensagens de e-mail entre clientes/servidores e entre servidores de e-mail. Ele usa comandos como <code>EHLO</code>, <code>MAIL FROM</code>, <code>RCPT TO</code> e <code>DATA</code>, e entrega a mensagem em formato de texto/MIME. A entrega final usa o registro MX do DNS; a leitura na caixa de entrada é feita por IMAP ou POP3, não pelo SMTP (RFC 5321; RFC 5322).
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender DNS e o registro MX, como na <a href="dns.php">página de DNS</a>. O SMTP usa esse registro para encontrar o servidor de destino.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>Como uma mensagem é enviada de cliente a servidor e entre servidores.</li>
                <li>Para que servem EHLO, MAIL FROM, RCPT TO e DATA.</li>
                <li>A diferença entre enviar (SMTP) e ler (IMAP/POP3).</li>
                <li>O que TLS, autenticação e SPF/DKIM/DMARC mudam.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine um sistema de correio: você entrega uma carta no balcão, o operador anota remetente e destinatário, e a carta segue para o centro de distribuição até a casa do destinatário. O SMTP faz a parte do envio e da roteirização da mensagem; a caixa de entrada é onde a pessoa depois procura o correio.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o correio pode entregar mas não garante que a pessoa leia; o SMTP também entrega ao servidor, não à caixa de entrada do usuário. Além disso, spam e autenticação são problemas reais: apenas entregar não significa que a mensagem deve ser aceita ou exibida.
                </p>
            </div>

            <h3 id="secao6">Como o SMTP funciona passo a passo</h3>

            <h3>Envio do cliente</h3>
            <p>
                O cliente SMTP conecta no servidor de saída (submission), costuma se autenticar e usa <code>EHLO</code> para dizer o próprio nome e recursos. Então informa o remetente com <code>MAIL FROM</code>, os destinatários com <code>RCPT TO</code> e envia o conteúdo com <code>DATA</code>. O servidor responde com códigos de status; no fim, <code>QUIT</code> encerra.
            </p>

            <h3>Servidor para servidor</h3>
            <p>
                Entre servidores, o SMTP consulta o DNS para o registro MX do domínio do destinatário e conecta no servidor de entrada. O ciclo é parecido: conversa, remetente, destinatários e conteúdo. O servidor pode aceitar, rejeitar, arquivar ou devolver mensagem, dependendo de regras e autenticação.
            </p>

            <h3>Conteúdo, MIME e TLS</h3>
            <p>
                O corpo pode ser texto simples ou MIME, com anexos e alternativas de formato. SMTP original é texto; TLS pode cifrar a conexão em submissão ou entre servidores, quando suportado/habilitado. Autenticação e espinha dorsal de confiança para spam incluem SPF, DKIM e DMARC, que verificam domínio/assinatura, não substituem TLS nem garantem entrega na caixa de entrada.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei uma conversa SMTP local com <code>smtplib</code> e um servidor de depuração. A saída abaixo é real (resumida):
            </p>
            <pre><code>EHLO debian.nygts.com.br
250-debian.nygts.com.br
250-8BITMIME
250 HELP
MAIL FROM:&lt;remetente@example.com&gt;
250 OK
RCPT TO:&lt;destinatario@example.com&gt;
250 OK
DATA
354 End data with &lt;CR&gt;&lt;LF&gt;.&lt;CR&gt;&lt;LF&gt;
Assunto: Teste Arphya

Corpo da mensagem.
.
250 OK
QUIT
221 Bye</code></pre>
            <p>
                O cliente anunciou sua identidade, informou remetente e destinatário, iniciou o conteúdo com <code>DATA</code>, terminou com um ponto sozinho e recebeu 250 OK. O <code>QUIT</code> encerrou com 221 Bye. Esses códigos indicam o resultado de cada etapa.
            </p>

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que SMTP coloca o e-mail na caixa de entrada.</strong> SMTP entrega ao servidor de entrada; IMAP/POP3 servem para ler/sincronizar.</li>
                <li><strong>Confundir SMTP com IMAP/POP3.</strong> SMTP envia; IMAP sincroniza/leve no servidor; POP3 baixa para o dispositivo.</li>
                <li><strong>Achar que SMTP já é cifrado.</strong> A cifra depende da porta/TLS habilitada; portas de submissão são comuns para envio autenticado.</li>
                <li><strong>Ignorar autenticação/domínio.</strong> SPF/DKIM/DMARC ajudam a reduzir spam/falsificação, mas não são encryption nem garantia de entrega.</li>
                <li><strong>Esperar entrega imediata.</strong> Fila, bloqueios e problemas do destino podem atrasar ou rejeitar.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <p>
                <strong>Comandos e códigos:</strong> EHLO/HELO, AUTH, MAIL FROM, RCPT TO, DATA, RSET, NOOP, QUIT. Códigos 2xx são positivos, 4xx temporários e 5xx permanentes, conforme a situação.
            </p>
            <p>
                <strong>Portas:</strong> 25 é comum entre servidores; 587 é submissão com autenticação/TLS; 465 é SMTPS (TLS implícito), conforme suporte. A escolha depende da organização e do provedor.
            </p>
            <p>
                <strong>MIME:</strong> codificação de texto/anexos, tipos de conteúdo e múltiplas partes. O cabeçalho <code>Content-Type</code> e <code>Content-Transfer-Encoding</code> ajudam a interpretar a mensagem.
            </p>
            <p>
                <strong>Autenticação:</strong> SPF diz quais servidores podem enviar pelo domínio; DKIM assina mensagens; DMARC combina SPF/DKIM com política de remoção/exibição. São mecanismos de confiança de domínio, não criptografia ponta a ponta da caixa de entrada.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>SMTP</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is SMTP?</em>. Gratuito, em inglês, sem cadastro. Explica envio e portas.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>SMTP:</strong> protocolo de envio de e-mail.</li>
                <li><strong>MX:</strong> registro DNS que indica o servidor de e-mail do domínio.</li>
                <li><strong>MIME:</strong> formato para conteúdo e anexos.</li>
                <li><strong>SPF/DKIM/DMARC:</strong> mecanismos de autenticação de domínio.</li>
                <li><strong>Submission:</strong> envio autenticado por um cliente.</li>
                <li><strong>IMAP/POP3:</strong> protocolos de leitura/download de e-mail.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> IMAP, para leitura e sincronização.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>KLENSIN, J. <strong>Simple Mail Transfer Protocol</strong>. RFC 5321, Internet Engineering Task Force, outubro de 2008. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc5321.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5321.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>RESNICK, P. (ed.). <strong>Internet Message Format</strong>. RFC 5322, Internet Engineering Task Force, outubro de 2008. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc5322.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5322.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 15:30 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
