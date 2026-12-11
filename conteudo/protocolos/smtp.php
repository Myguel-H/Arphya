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
            <li><a href="#secao5">O que é, de onde veio e por que</a></li>
            <li><a href="#secao6">Como o SMTP funciona passo a passo</a></li>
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

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                O SMTP é um protocolo de troca de mensagens entre computadores. Ele funciona por envio e armazenamento temporário (<em>store-and-forward</em>): o remetente entrega a mensagem a um servidor, que a guarda e a repassa ao próximo salto até o servidor de destino. O SMTP transporta o envelope (remetente e destinatários) e a mensagem (cabeçalhos e corpo). Ele não decide se a pessoa vai ler a mensagem.
            </p>
            <p>
                A origem está na ARPANET, a rede que antecedeu a Internet. Em 1971, Ray Tomlinson, da BBN, combinou um programa para enviar mensagens dentro de uma mesma máquina (SNDMSG) com um mecanismo para copiar arquivos entre máquinas (CPYNET). O resultado foi a primeira mensagem de e-mail entre dois computadores da rede. Tomlinson escolhi o <code>@</code> para separar usuário e máquina, para ler como "usuário na máquina". Antes disso, o e-mail existia dentro de um único sistema de computadores compartilhados, como o MAIL do MIT em 1965.
            </p>
            <p>
                Em 1981, Jon Postel publicou o RFC 788, uma primeira especificação do Simple Mail Transfer Protocol. Em agosto de 1982, o RFC 821 revisou e simplificou o protocolo, que se tornou o padrão de envio. O formato da mensagem foi descrito pelo RFC 822, de Dave Crocker, e o roteamento por domínio veio com o registro MX (RFC 974, 1986). A versão atual é o RFC 5321, de 2008, junto com o RFC 5322 para o formato da mensagem.
            </p>
            <p>
                O SMTP existiu porque a rede precisava mover mensagens entre máquinas que nem sempre estavam ligadas ao mesmo tempo. Uma conversa direta e síncrona não servia bem a esse cenário: o envio com armazenamento temporário permitia que o remetente entregasse a mensagem a um servidor e voltasse a trabalhar. A simplicidade de comandos e códigos de resposta ajudou a implantação em várias máquinas e redes.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 1100px;" src="/conteudo/protocolos/img/smtp-timeline.png"
                    alt="Linha do tempo do SMTP de 1971 a 2008, com Ray Tomlinson, o RFC 821, o registro MX e o RFC 5321">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo do SMTP: da primeira mensagem em rede (1971) à especificação atual (RFC 5321, 2008).
                </p>
            </div>

            <p>
                A Figura 1 reúne esses marcos. Ela mostra que o SMTP não nasceu pronto: a mensagem em rede (1971), a especificação do protocolo (RFC 821, 1982), o roteamento por MX (1986) e a versão atual (2008) são etapas diferentes, cada uma respondendo a um problema da época.
            </p>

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

            <h4>Em diferentes plataformas</h4>
            <p>
                O raciocínio é o mesmo em Linux, macOS e Windows. O Python 3 existe nas três plataformas e o módulo <code>smtplib</code> faz parte da biblioteca padrão; o caminho para o executável pode variar (por exemplo, <code>python3</code> ou <code>python</code>).
            </p>
            <ul>
                <li><strong>Linux:</strong> <code>openssl s_client -connect smtp.gmail.com:587 -starttls smtp</code> inspeciona a negociação STARTTLS sem autenticar.</li>
                <li><strong>macOS:</strong> o mesmo comando com o OpenSSL do sistema; o <code>python3</code> também está disponível no Terminal.</li>
                <li><strong>Windows:</strong> use o <code>openssl.exe</code>, se o OpenSSL estiver instalado, ou o script Python. O caminho do OpenSSL varia conforme a instalação (VERIFICAR no seu ambiente).</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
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

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <p>
                <strong>SMTP x IMAP e POP3.</strong> O SMTP envia e repassa mensagens; o IMAP acessa e sincroniza o que fica no servidor; o POP3 baixa mensagens para o dispositivo e pode removê-las. São papéis diferentes: um envia, os outros leem/extraem. Um mesmo usuário pode usar os três ao mesmo tempo.
            </p>
            <p>
                <strong>SMTP x JMAP.</strong> O JMAP (RFC 8620/8621) é uma alternativa moderna ao IMAP, com mensagens em JSON e consultas por HTTP. Ele também não envia e-mail: a envio fica com SMTP ou com um protocolo de submissão. Compare pelo acesso à caixa de entrada, não pelo transporte.
            </p>
            <p>
                <strong>SMTP x FTP de e-mail.</strong> Historicamente, algumas mensagens passaram por comandos de FTP. O SMTP separou o transporte de mensagem e se tornou mais simples e previsível; o FTP deixou de ser o caminho normal para e-mail.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>SMTP</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is SMTP?</em>. Gratuito, em inglês, sem cadastro. Explica envio e portas.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                Um vídeo que mostra o fluxo de envio do início ao fim:
            </p>
            <ul>
                <li>
                    <strong>SMTP Explained | How Email Works in Computer Networks | SMTP Tutorial for Beginners</strong> — canal <strong>TechTerms</strong>, em inglês, disponível em
                    <a href="https://www.youtube.com/watch?v=AcBhyCPJTEk" target="_blank" rel="noopener">https://www.youtube.com/watch?v=AcBhyCPJTEk</a> (visto em 11/12/2026).
                </li>
            </ul>
            <p>
                Especificações oficiais para leitura depois:
            </p>
            <ul>
                <li>RFC 5321 — <strong>Simple Mail Transfer Protocol</strong>: <a href="https://www.rfc-editor.org/rfc/rfc5321.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5321.html</a>.</li>
                <li>RFC 5322 — <strong>Internet Message Format</strong>: <a href="https://www.rfc-editor.org/rfc/rfc5322.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5322.html</a>.</li>
            </ul>

            <h3 id="secao12">Glossário</h3>
            <ul>
                <li><strong>SMTP:</strong> protocolo de envio de e-mail.</li>
                <li><strong>MX:</strong> registro DNS que indica o servidor de e-mail do domínio.</li>
                <li><strong>MIME:</strong> formato para conteúdo e anexos.</li>
                <li><strong>SPF/DKIM/DMARC:</strong> mecanismos de autenticação de domínio.</li>
                <li><strong>Submission:</strong> envio autenticado por um cliente.</li>
                <li><strong>IMAP/POP3:</strong> protocolos de leitura/download de e-mail.</li>
                <li><strong>Store-and-forward:</strong> envio com armazenamento temporário em servidores intermediários.</li>
            </ul>

            <h3 id="secao13">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> IMAP, para leitura e sincronização.</li>
            </ul>

            <h3 id="secao14">Referências</h3>
            <ul>
                <li>KLENSIN, J. <strong>Simple Mail Transfer Protocol</strong>. RFC 5321, Internet Engineering Task Force, outubro de 2008. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc5321.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5321.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>RESNICK, P. (ed.). <strong>Internet Message Format</strong>. RFC 5322, Internet Engineering Task Force, outubro de 2008. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc5322.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc5322.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>CROCKER, D. <strong>Standard for the Format of ARPA Internet Text Messages</strong>. RFC 822, Internet Engineering Task Force, agosto de 1982. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc822.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc822.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>POSTEL, J. <strong>Simple Mail Transfer Protocol</strong>. RFC 821, Internet Engineering Task Force, agosto de 1982. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc821.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc821.html</a>. Acesso em: 11 dez. 2026.</li>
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