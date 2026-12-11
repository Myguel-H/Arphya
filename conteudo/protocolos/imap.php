<!--
id: imap
titulo: IMAP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 15:50 -03
pre_requisitos: [smtp]
proximos: [pop3]
tags: [imap, email, leitura, servidor]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMAP</title>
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
            <li><a href="#secao6">Como o IMAP funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 15:50 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">IMAP</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                IMAP (Internet Message Access Protocol) acessa e sincroniza mensagens de e-mail que ficam no servidor. Diferente de baixar tudo para um dispositivo, o IMAP mantém o estado nas pastas/servidor e coordena várias dispositivos, com marcas de lida, movimentação entre pastas e busca. Costuma usar a porta 143 (IMAP) ou 993 (IMAPS, sobre TLS) e trabalha junto com o SMTP na envio (RFC 3501; RFC 9051).
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender SMTP e o fluxo de e-mail, como na <a href="smtp.php">página de SMTP</a>. O SMTP envia; o IMAP lê/sincroniza.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>Por que o IMAP mantém as mensagens no servidor.</li>
                <li>Como funcionam pastas, identificadores e marcas de leitura.</li>
                <li>A diferença entre IMAP e POP3 na prática.</li>
                <li>O que IMAPS/TLS adiciona e o que ele não resolve.</li>
            </ul>

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                O IMAP é um protocolo de acesso a mensagens que ficam em um servidor. O cliente lê, organiza e altera o estado da caixa sem necessariamente copiar tudo para o dispositivo. O servidor mantém a verdade principal da caixa; os clientes são visões e interfaces para ela. Marcas como "lida" e "respondida" são estado compartilhado, não uma cópia local isolada.
            </p>
            <p>
                O projeto começa em 1986, quando Mark Crispin, na Stanford, desenvolve um protocolo para acessar uma caixa que fica no servidor. A versão original, chamada Interim Mail Access Protocol, tinha um cliente em uma máquina Xerox Lisp e um servidor em TOPS-20; não há cópia dessa implementação original. A ideia era responder a uma limitação do POP: o POP baixava a mensagem e podia removê-la do servidor, o que não combinava com várias máquinas e pastas.
            </p>
            <p>
                A primeira especificação publicada foi o RFC 1064, em julho de 1988, para o Interactive Mail Access Protocol (IMAP2). O RFC 1176, em 1990, revisou essa versão. Em 1994, o RFC 1730 apresentou o IMAP4, com pastas e busca; em 1996, o RFC 2060 trouxe a versão 4rev1, e o RFC 3501, de março de 2003, a tornou a referência estável por mais de uma década. Em agosto de 2021, o RFC 9051 publicou o IMAP4rev2, com suporte a 64 bits, UTF-8 e recursos modernos, substituindo o RFC 3501.
            </p>
            <p>
                O IMAP existiu porque o acesso ao e-mail deixou de ser uma máquina por usuário. Com celular, computador e outros dispositivos, a mesma caixa precisava aparecer em todos eles, com o mesmo estado. Manter a mensagem no servidor também permite busca e organização no servidor, além de uma cópia de trabalho local que o cliente pode atualizar.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 1100px;" src="/conteudo/protocolos/img/imap-timeline.png"
                    alt="Linha do tempo do IMAP de 1986 a 2021, com o projeto de Crispin, o RFC 1064, o RFC 1730, o RFC 3501 e o RFC 9051">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo do IMAP: do projeto de 1986 ao IMAP4rev2 (RFC 9051, 2021).
                </p>
            </div>

            <p>
                A Figura 1 mostra a evolução das especificações. O projeto de 1986 deu origem ao IMAP2 (RFC 1064), depois ao IMAP4 (RFC 1730), à versão 4rev1 (RFC 3501) e finalmente ao 4rev2 (RFC 9051). Cada etapa adicionou recursos e corrigiu limitações, sem mudar a ideia central: a caixa fica no servidor e os clientes a acessam.
            </p>

            <h3 id="secao6">Como o IMAP funciona passo a passo</h3>

            <h3>Conexão e autenticação</h3>
            <p>
                O cliente conecta no servidor IMAP (143 ou 993 com TLS) e autentica. Depois seleciona uma caixa/pasta e pode buscar mensagens. O servidor mantém o estado da caixa; o cliente pede mensagens/metadados e aplica alterações (marcar lida, mover, excluir). A sincronização depende do protocolo e da implementação.
            </p>

            <h3>Identificadores e estados</h3>
            <p>
                Mensagens têm identificadores; o IMAP usa UIDs para estabilidade dentro da caixa e flags para estado (lida, respondida, excluída). A exclusão pode ser marcada e depois expurgada, conforme a configuração. Pastas e subscrições organizam o conteúdo. A busca pode ser feita no servidor ou pelo cliente, dependendo dos comandos.
            </p>

            <h3>IMAP e POP3</h3>
            <p>
                O IMAP é mais adequado a múltiplos dispositivos e a manter o conteúdo no servidor. O POP3 costuma baixar mensagens para o dispositivo local e, por padrão, pode removê-las do servidor; o comportamento varia. Para acompanhar celular e computador, o IMAP costuma ser mais natural.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Fiz uma conexão TLS com <code>openssl s_client</code> para <code>imap.gmail.com:993</code>. A saída abaixo é real (resumida, sem o certificado completo):
            </p>
            <pre><code>CONNECTED(00000003)
---
Certificate chain
 0 s:CN = imap.gmail.com
   i:C = US, O = Google Trust Services, CN = WE2
 1 s:C = US, O = Google Trust Services, CN = WE2
   i:C = US, O = Google Trust Services LLC, CN = GTS Root R4
---</code></pre>
            <p>
                A conexão estabeleceu TLS e apresentou a corrente de certificado do servidor. Uma sessão IMAP ilustrativa usa comandos como <code>a1 LOGIN usuario senha</code>, <code>a2 SELECT INBOX</code>, <code>a3 FETCH 1 (BODY.PEEK[])</code> e <code>a4 LOGOUT</code>; os prefixes são tags de pedido. O exemplo do TLS é real; a sessão IMAP é ilustrativa porque faltou credenciais de uma conta.
            </p>

            <h4>Em diferentes plataformas</h4>
            <p>
                A verificação da conexão TLS é a mesma em Linux e macOS: o <code>openssl</code> do sistema fala com a porta 993. No Windows, use o <code>openssl.exe</code>, se ele estiver instalado; o caminho e a disponibilidade variam (VERIFICAR no seu ambiente).
            </p>
            <ul>
                <li><strong>Linux/macOS:</strong> <code>openssl s_client -connect imap.gmail.com:993 -crlf</code> mostra o certificado e a negociação TLS.</li>
                <li><strong>Windows:</strong> <code>openssl.exe s_client -connect imap.gmail.com:993 -crlf</code>, com o OpenSSL no PATH; caso contrário, use um cliente de e-mail para testar a conta (VERIFICAR a instalação).</li>
                <li><strong>Python 3 (todas):</strong> o módulo <code>imaplib</code> da biblioteca padrão oferece <code>IMAP4_SSL</code>; o caminho do interpretador varia (<code>python3</code> ou <code>python</code>).</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
            <p>
                <strong>Protocolo:</strong> o IMAP define comandos/respostas com tags, pastas, UIDs, flags e cursos de busca. A versão 4rev1 é comum; a 4rev2 adiciona recursos. A especificação está em RFCs do IMAP.
            </p>
            <p>
                <strong>TLS e portas:</strong> IMAPS usa 993 com TLS implícito; a porta 143 pode usar STARTTLS. A cifra protege o trânsito; a autenticação continua sendo credencial/chave/token conforme o provedor.
            </p>
            <p>
                <strong>Sincronização:</strong> UIDs, flags, expunge e mudanças de pasta mantêm o estado. Os clientes podem fazer sync incremental ou buscar por intervalo; o comportamento varia.
            </p>
            <p>
                <strong>Segurança:</strong> IMAP não garante que o servidor/provedor é confiável; use contas com autenticação forte, revise apps/conectes e mantenha atualizações. TLS não protege dados em repouso no servidor.
            </p>

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <p>
                <strong>IMAP x POP3.</strong> O IMAP mantém a caixa no servidor e sincroniza estado entre dispositivos; o POP3 baixa mensagens e pode removê-las do servidor. O IMAP costuma usar mais banda e conexão mais constante; o POP3 pode ser mais leve em conexões instáveis, mas perde a sincronia multi-dispositivo.
            </p>
            <p>
                <strong>IMAP x JMAP.</strong> O JMAP (RFC 8620/8621) também mantém a caixa no servidor e usa JSON/HTTP, com consultas e mudanças em um modelo mais moderno. É concorrente ao IMAP no papel de acesso à caixa; a escolha depende do servidor, do cliente e dos recursos necessários.
            </p>
            <p>
                <strong>IMAP x webmail (HTTP).</strong> O webmail acessa a caixa por HTTP direto no provedor, geralmente com login na web. Não é o mesmo que IMAP: pode haver um serviço web próprio, com recursos e regras diferentes. IMAP é usado por clientes de desktop e celular que falam com o servidor de e-mail.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>IMAP</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is IMAP?</em>. Gratuito, em inglês, sem cadastro. Explica sincronização e diferenças.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                Um vídeo que explica a diferença prática entre IMAP e POP3:
            </p>
            <ul>
                <li>
                    <strong>What is IMAP and How Can It Help Me Manage My Email?</strong> — canal <strong>Ask Leo!</strong>, em inglês, disponível em
                    <a href="https://www.youtube.com/watch?v=d6eqF597u74" target="_blank" rel="noopener">https://www.youtube.com/watch?v=d6eqF597u74</a> (visto em 11/12/2026).
                </li>
            </ul>
            <p>
                Especificações oficiais para leitura depois:
            </p>
            <ul>
                <li>RFC 3501 — <strong>Internet Message Access Protocol - IMAP4rev1</strong>: <a href="https://www.rfc-editor.org/rfc/rfc3501.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc3501.html</a>.</li>
                <li>RFC 9051 — <strong>Internet Message Access Protocol (IMAP) - Version 4rev2</strong>: <a href="https://www.rfc-editor.org/rfc/rfc9051.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc9051.html</a>.</li>
            </ul>

            <h3 id="secao12">Glossário</h3>
            <ul>
                <li><strong>IMAP:</strong> protocolo de acesso/sincronização de e-mail no servidor.</li>
                <li><strong>IMAPS:</strong> IMAP sobre TLS, porta 993.</li>
                <li><strong>UID:</strong> identificador estável de mensagem na caixa.</li>
                <li><strong>Flag:</strong> estado/marcador (lida, respondida, etc.).</li>
                <li><strong>Expunge:</strong> remoção permanente de mensagens marcadas.</li>
                <li><strong>POP3:</strong> protocolo alternativo de download.</li>
                <li><strong>JMAP:</strong> alternativa moderna ao IMAP, com JSON/HTTP.</li>
            </ul>

            <h3 id="secao13">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> POP3, para download local.</li>
            </ul>

            <h3 id="secao14">Referências</h3>
            <ul>
                <li>CRISPIN, M. <strong>Internet Message Access Protocol - IMAP4rev1</strong>. RFC 3501, Internet Engineering Task Force, março de 2003. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc3501.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc3501.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>MELNIKOV, A.; LEIBA, B. (eds.). <strong>Internet Message Access Protocol (IMAP) - Version 4rev2</strong>. RFC 9051, Internet Engineering Task Force, agosto de 2021. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc9051.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc9051.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>CRISPIN, M. <strong>Interactive Mail Access Protocol: Version 2</strong>. RFC 1064, Internet Engineering Task Force, julho de 1988. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc1064.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc1064.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>CRISPIN, M. <strong>Internet Message Access Protocol - Version 4</strong>. RFC 1730, Internet Engineering Task Force, dezembro de 1994. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc1730.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc1730.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 15:50 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>