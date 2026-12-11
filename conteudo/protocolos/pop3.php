<!--
id: pop3
titulo: POP3
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 16:10 -03
pre_requisitos: [smtp]
proximos: [websockets]
tags: [pop3, email, download]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POP3</title>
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
            <li><a href="#secao6">Como o POP3 funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 16:10 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">POP3</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                POP3 (Post Office Protocol version 3) baixa mensagens de e-mail do servidor para o dispositivo cliente. Ele costuma baixar e, conforme a configuração, remover ou manter mensagens no servidor; não é feito para sincronizar vários dispositivos como o IMAP. Usa a porta 110 (POP3) ou 995 (POP3S, sobre TLS) e trabalha junto com o SMTP na envio (RFC 1939; RFC 2449).
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender SMTP e o fluxo de e-mail, como na <a href="smtp.php">página de SMTP</a>. O SMTP envia; o POP3 baixa.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>Como o POP3 lista, baixa e descarta mensagens.</li>
                <li>A diferença prática entre POP3 e IMAP.</li>
                <li>O que a configuração de manter/no servidor muda.</li>
                <li>O que TLS/995 adiciona e o que não resolve.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine pegar um pacote de uma caixa de correio e levar para casa. Depois de levar, a caixa pode ser esvaziada ou deixar o remanescente, dependendo da regra. O POP3 faz algo parecido: transfere mensagens para o dispositivo e pode remover do servidor. Em várias máquinas, isso pode significar cópias independentes, não uma caixa compartilhada.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o correio não sincroniza o que foi feito em outra caixa; o POP3 também não mantém o mesmo estado em vários dispositivos. Além disso, a decisão de apagar do servidor é configuração/cliente/servidor, e não uma garantia de backup local.
                </p>
            </div>

            <h3 id="secao6">Como o POP3 funciona passo a passo</h3>

            <h3>Conexão e autenticação</h3>
            <p>
                O cliente conecta no servidor POP3 (110 ou 995 com TLS) e autentica com usuário/senha ou outro mecanismo. Depois ele consulta a caixa, baixa mensagens e pode marcar para exclusão. A sessão termina com <code>QUIT</code>; a exclusão efetiva depende do momento e da configuração.
            </p>

            <h3>Listagem, download e exclusão</h3>
            <p>
                Comandos como <code>STAT</code>, <code>LIST</code> e <code>UIDL</code> informam/identificam mensagens; <code>RETR</code> baixa uma mensagem; <code>DELE</code> marca para exclusão; <code>QUIT</code> encerra. Se a exclusão for aplicada no encerramento, o servidor pode remover as mensagens marcadas. O comportamento de manter cópia no servidor é configurável.
            </p>

            <h3>POP3 e IMAP</h3>
            <p>
                O POP3 é mais simples e voltado a um dispositivo principal; o IMAP mantém o estado no servidor e sincroniza múltiplos dispositivos. Para celular e computador sempre em sincronia, o IMAP costuma ser mais adequado; o POP3 pode funcionar para download/arquivo local com regras próprias.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Fiz uma conexão TLS com <code>openssl s_client</code> para <code>pop.gmail.com:995</code>. A saída abaixo é real (resumida, sem o certificado completo):
            </p>
            <pre><code>CONNECTED(00000003)
---
Certificate chain
 0 s:CN = pop.gmail.com
   i:C = US, O = Google Trust Services, CN = WE2
 1 s:C = US, O = Google Trust Services, CN = WE2
   i:C = US, O = Google Trust Services LLC, CN = GTS Root R4
---</code></pre>
            <p>
                A conexão estabeleceu TLS e apresentou a corrente de certificado do servidor. Uma sessão POP3 ilustrativa usa comandos como <code>USER usuario</code>, <code>PASS senha</code>, <code>STAT</code>, <code>RETR 1</code>, <code>DELE 1</code> e <code>QUIT</code>; o exemplo do TLS é real, e a sessão POP3 é ilustrativa porque faltaram credenciais de uma conta.
            </p>

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que POP3 sincroniza todos os dispositivos.</strong> Ele foi projetado para download/extração; a sincronia multi-dispositivo é mais natural no IMAP.</li>
                <li><strong>Confundir POP3 com IMAP.</strong> POP3 baixa/extrai; IMAP mantém/sincroniza no servidor.</li>
                <li><strong>Achar que POP3 já é cifrado.</strong> Use POP3S/995 ou TLS; a cifra não é automática em todas as configurações.</li>
                <li><strong>Ignorar a regra de exclusão.</strong> Manter ou remover do servidor muda o que aparece em outros clientes; revise a configuração.</li>
                <li><strong>Esperar backup automático.</strong> Download local não é backup completo; mantenha cópias e cuidado com exclusão.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <p>
                <strong>Protocolo:</strong> o POP3 define comandos/respostas em texto, estados de sessão e codificação de mensagens. A versão 3 é a mais comum; extensões anunciam recursos como UIDL e autenticação.
            </p>
            <p>
                <strong>Portas e TLS:</strong> POP3 usa 110; POP3S/995 usa TLS implícito. A cifra protege o trânsito; autenticação e políticas do servidor continuam aplicáveis.
            </p>
            <p>
                <strong>Exclusão:</strong> <code>DELE</code> marca; a aplicação da exclusão depende do estado/<code>QUIT</code> e do servidor. A configuração do cliente pode escolher manter cópias no servidor.
            </p>
            <p>
                <strong>Limitações:</strong> menos recursos de pastas/busca/sincronização que IMAP; mais adequado a cenários de um dispositivo ou download controlado.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>POP3</em> (glossary). Gratuito, em inglês, sem cadastro. Visão geral.</li>
                <li>Cloudflare Learning. <em>What is POP3?</em>. Gratuito, em inglês, sem cadastro. Explica download e diferenças.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>POP3:</strong> protocolo de download de e-mail.</li>
                <li><strong>POP3S:</strong> POP3 sobre TLS, porta 995.</li>
                <li><strong>RETR:</strong> comando para baixar uma mensagem.</li>
                <li><strong>DELE:</strong> comando para marcar exclusão.</li>
                <li><strong>UIDL:</strong> identificador único de mensagem.</li>
                <li><strong>IMAP:</strong> protocolo de sincronização alternativo.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> WebSockets, para conexão em tempo real.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>MYERS, J.; ROSE, M. <strong>Post Office Protocol - Version 3</strong>. RFC 1939, Internet Engineering Task Force, maio de 1996. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc1939.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc1939.html</a>. Acesso em: 11 dez. 2026.</li>
                <li>GELLENS, R.; NEWMAN, C.; LUNDBLADE, L. <strong>POP3 Extension Mechanism</strong>. RFC 2449, Internet Engineering Task Force, novembro de 1998. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc2449.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc2449.html</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 16:10 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
