<!--
id: sftp
titulo: SFTP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 15:10 -03
pre_requisitos: [ssh]
proximos: [smtp]
tags: [sftp, ssh, arquivos, transferencia]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SFTP</title>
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
            <li><a href="#secao6">Como o SFTP funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 15:10 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">SFTP</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                SFTP (SSH File Transfer Protocol) transfere arquivos por uma sessão SSH. Ele não é FTP sobre SSL: é um subprotocolo que roda dentro do canal SSH, usando a autenticação e a cifra do SSH. O cliente abre uma conexão SSH, pede o subprotocolo SFTP e opera caminhos remotos, como listar, baixar, enviar e remover arquivos.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender SSH, como a sessão cifrada e as chaves, na <a href="ssh.php">página de SSH</a>. O SFTP aproveita essa sessão para arquivos.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>Por que SFTP não é FTP com SSL.</li>
                <li>Como a sessão SSH viabiliza as operações de arquivo.</li>
                <li>O que diferencia SFTP de SCP.</li>
                <li>Cuidados com caminhos, permissões e exclusão.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine um correio encadernado dentro de uma conversa privada e cifrada. Você fala com o atendente, pede para ver a pasta, pedir uma carta ou enviar uma nova; a conversa já é segura. O SFTP funciona assim: as operações de arquivo acontecem dentro de uma sessão SSH.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o atendente não é o dono do arquivo; permissões, dono e políticas do servidor continuam valendo. Também não garante que o servidor remoto seja confiável nem que o arquivo seja o que se espera. E não existe "cifra mágica" sobre dados que o servidor decide servir.
                </p>
            </div>

            <h3 id="secao6">Como o SFTP funciona passo a passo</h3>

            <h3>Conexão SSH e subprotocolo</h3>
            <p>
                O cliente SSH conecta no servidor, autentica e abre um canal. Nesse canal, ele inicia o subprotocolo SFTP. As mensagens do SFTP são pedidos e respostas (listar, abrir, ler, escrever, fechar, remover), com códigos de status e atributos. A cifra e a integridade são responsabilidades do SSH; o SFTP organiza as operações de arquivo.
            </p>

            <h3>Caminhos e operações</h3>
            <p>
                O SFTP trabalha com caminhos remotos e operações como <code>ls</code>, <code>get</code>, <code>put</code>, <code>mkdir</code>, <code>rmdir</code> e <code>rm</code>. O comportamento de renomear, permear e atributos depende da versão e do servidor. Um caminho remoto não é o mesmo que um caminho local; o cliente resolve o que enviar e o servidor resolve o que receber.
            </p>

            <h3>SCP e diferenças</h3>
            <p>
                O SCP é outro método de cópia sobre SSH, mais simples em algumas situações; o SFTP oferece um conjunto maior de operações e interação. Ambos usam SSH, mas não são a mesma coisa. O FTPS é FTP com TLS, também diferente: usa FTP e TLS, não o subprotocolo SFTP.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei <code>sftp -h</code> para ver a linha de uso do cliente. A saída abaixo é real:
            </p>
            <pre><code>$ sftp -h
usage: sftp [-46AaCfNpqrv] [-B buffer_size] [-b batchfile] [-c cipher]
          [-D sftp_server_command] [-F ssh_config] [-i identity_file]
          [-J destination] [-l limit] [-o ssh_option] [-P port]
          [-R num_requests] [-S program] [-s subsystem | sftp_server]
          [-X sftp_option] destination</code></pre>
            <p>
                Uma sessão interativa normal começa com <code>sftp usuario@servidor</code>; dentro dela, comandos como <code>ls</code>, <code>get arquivo</code>, <code>put arquivo</code> e <code>bye</code> permitem navegar e transferir. O exemplo acima mostra a utilização do cliente, não uma transferência real, porque faltou um servidor SSH de destino.
            </p>

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Achar que SFTP é FTP sobre SSL.</strong> SFTP é um subprotocolo do SSH; FTPS é FTP com TLS.</li>
                <li><strong>Confundir SFTP com SCP.</strong> Ambos usam SSH, mas oferecem recursos diferentes; SFTP é mais interativo e versátil.</li>
                <li><strong>Ignorar permissões e dono.</strong> A sessão SSH autentica o cliente, mas o servidor decide o que o usuário pode ler/escrever/apagar.</li>
                <li><strong>Usar caminhos errados.</strong> Caminho remoto e local são diferentes; um <code>get</code>/<code>put</code> pode falhar por caminho ou permissão.</li>
                <li><strong>Assumir que cifra resolve tudo.</strong> A segurança também depende de chaves, servidor, conta e políticas.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <p>
                <strong>Protocolo:</strong> o SFTP define mensagens de pedido/resposta, atributos de arquivo, códigos de status e versões. A versão 3 é comum; versões mais novas adicionam recursos. A especificação está em RFCs do SFTP.
            </p>
            <p>
                <strong>SSH:</strong> o SFTP roda em um canal de uma conexão SSH; a cifra, a integridade e a autenticação são do SSH. O servidor precisa ter o subprotocolo SFTP disponível.
            </p>
            <p>
                <strong>SCP:</strong> cópia simples sobre SSH, com semântica mais limitada; o SFTP permite listar, navegar e operar arquivos de forma mais rica. Ambos não são o mesmo que FTPS.
            </p>
            <p>
                <strong>Cuidados:</strong> caminhos absolutos/relativos, symlinks, permissões, reserva de espaço e confirmação de exclusão. Em scripts, use modo batch e verificação de retorno.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>OpenSSH. <em>sftp</em>. Manual do OpenSSH, The OpenBSD Project, 2026. Disponível em: <a href="https://man.openbsd.org/sftp" target="_blank" rel="noopener">https://man.openbsd.org/sftp</a>. Acesso em: 11 dez. 2026.</li>
                <li>Cloudflare Learning. <em>What is SFTP?</em>. Gratuito, em inglês, sem cadastro. Explica transferência segura e diferenças.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>SFTP:</strong> transferência de arquivos sobre SSH.</li>
                <li><strong>SSH:</strong> protocolo de sessão segura usada pelo SFTP.</li>
                <li><strong>SCP:</strong> cópia de arquivos sobre SSH.</li>
                <li><strong>FTPS:</strong> FTP com TLS.</li>
                <li><strong>Canal SSH:</strong> caminho dentro de uma sessão SSH.</li>
                <li><strong>Caminho remoto:</strong> endereço de arquivo no servidor.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> SMTP, para envio de e-mail.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>OPENSSH. <strong>sftp</strong>. Manual do OpenSSH, The OpenBSD Project, 2026. Disponível em: <a href="https://man.openbsd.org/sftp" target="_blank" rel="noopener">https://man.openbsd.org/sftp</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 15:10 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
