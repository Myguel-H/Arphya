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
            <li><a href="#secao5">Analogia para iniciantes</a></li>
            <li><a href="#secao6">Como o IMAP funciona passo a passo</a></li>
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

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine uma caixa de correio compartilhada na nuvem. Você abre a caixa no celular, vê as mensagens, marca uma como lida e move outra para uma pasta; no computador, a mesma caixa reflete essas mudanças. O IMAP mantém a caixa no servidor e sincroniza os pontos de acesso.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> a caixa física é de uma pessoa; o servidor pode ser de um provedor e as regras de retenção/administrador importam. Também não garante que todos os dispositivos estejam online ou que a sincronização seja instantânea; e não substitui autenticação, criptografia em trânsito e boas práticas de conta.
                </p>
            </div>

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

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que IMAP baixa tudo para o dispositivo.</strong> O IMAP sincroniza com o servidor; cópias locais dependem do cliente/configuração.</li>
                <li><strong>Confundir IMAP com POP3.</strong> IMAP sincroniza/mantém no servidor; POP3 costuma baixar e pode remover do servidor.</li>
                <li><strong>Achar que IMAP já é cifrado.</strong> Use IMAPS/TLS (993) ou TLS na porta 143; a cifra não é automática em todas as configurações.</li>
                <li><strong>Ignorar exclusão/expunge.</strong> Marcar excluído e expurgar têm efeitos diferentes; confirme a política do servidor.</li>
                <li><strong>Esperar sincronização instantânea.</strong> Rede, cliente e servidor podem atrasar; IDLE/notificações ajudam, mas não são garantia absoluta.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <p>
                <strong>Protocolo:</strong> o IMAP define comandos/respostas com tags, pastas, UIDs, flags e cursos de busca. A versão 4rev1 é comum; a 4rev2 adiciona recursos. A especificação está em RFCs do IMAP.
            </p>
            <p>
                <strong>TLS e portas:</strong> IMAPS usa 993 com TLS implícito; a porta 143 pode usar STARTTLS. A cifra protege o trânsito; a autenticação continua sendo credencial/chave/token conforme o provedor.
            </p>
            <p>
                <strong>Sincronização:</strong> UIDs, flags, expunge e mudanças de pasta mantêm o estado. clientes podem fazer sync incremental ou buscar por intervalo; o comportamento varia.
            </p>
            <p>
                <strong>Segurança:</strong> IMAP não garante que o servidor/provedor é confiável; use contas com autenticação forte, revise apps/conectes e mantenha atualizações. TLS não protege dados em repouso no servidor.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>IMAP</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is IMAP?</em>. Gratuito, em inglês, sem cadastro. Explica sincronização e diferenças.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>IMAP:</strong> protocolo de acesso/sincronização de e-mail no servidor.</li>
                <li><strong>IMAPS:</strong> IMAP sobre TLS, porta 993.</li>
                <li><strong>UID:</strong> identificador estável de mensagem na caixa.</li>
                <li><strong>Flag:</strong> estado/marcador (lida, respondida, etc.).</li>
                <li><strong>Expunge:</strong> remoção permanente de mensagens marcadas.</li>
                <li><strong>POP3:</strong> protocolo alternativo de download.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> POP3, para download local.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>CRISPIN, M. <strong>Internet Message Access Protocol - IMAP4rev1</strong>. RFC 3501, Internet Engineering Task Force, março de 2003. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc3501.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc3501.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>MELNIKOV, A.; LEIBA, B. (eds.). <strong>Internet Message Access Protocol (IMAP) - Version 4rev2</strong>. RFC 9051, Internet Engineering Task Force, agosto de 2021. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc9051.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc9051.html</a>. Acesso em: 11 dez. 2026.</li>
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
