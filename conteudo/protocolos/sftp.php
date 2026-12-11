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
            <li><a href="#secao5">O que é, de onde veio e por que</a></li>
            <li><a href="#secao6">Como o SFTP funciona passo a passo</a></li>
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

            <h3 id="secao5">O que é, de onde veio e por que</h3>
            <p>
                O SFTP é um protocolo de acesso e gestão de arquivos que roda dentro de uma conexão SSH. O cliente autentica no servidor, abre um canal e inicia o subprotocolo SFTP; as mensagens são pedidos e respostas para listar, abrir, ler, escrever, fechar, renomear e remover, com atributos e códigos de status. A cifra, a integridade e a autenticação são responsabilidades do SSH; o SFTP organiza as operações de arquivo. Por isso não existe uma porta separada do SFTP: ele usa a porta 22 do SSH, quando a configuração padrão é mantida.
            </p>
            <p>
                As versões 0 a 2 do SFTP foram um protocolo proprietário da SSH Communications Security, criado por Tatu Ylönen com assistência de Sami Lehtinen em 1997. O grupo de trabalho secsh da IETF passou a desenvolver a especificação, e os rascunhos 00, 01 e 02, publicados em janeiro, março e outubro de 2001, definiram a versão 3, a mais usada. O rascunho 05, de janeiro de 2004, definiu a versão 5. Não houve conclusão de um RFC para a versão 3: os rascunhos expiraram, e versões mais novas existiram em outros rascunhos. A versão 3 continuou sendo a mais implementada, inclusive no OpenSSH.
            </p>
            <p>
                O objetivo era oferecer acesso e gestão de arquivos seguros sobre um fluxo de dados confiável, reutilizando a segurança do SSH e substituindo o FTP, que transmitia credenciais e conteúdo em claro e usava canais separados de controle e dados. A padronização trouxe divergências de escopo: alguns participantes viam o SFTP como transferência de arquivos, outros como um sistema de arquivos remoto, e isso atrasou a conclusão. A versão 3, porém, já tinha implementações amplas e virou a prática comum.
            </p>
            <p>
                A Figura 1 mostra esses marcos. Ela concentra a origem proprietária, a entrada no IETF e a definição das versões 3 e 5.
            </p>

            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/sftp-historia.svg"
                    alt="Linha do tempo do SFTP com os marcos de 1997, 2001 e 2004">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — Linha do tempo do SFTP, de 1997 a 2004.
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
                O SCP é outro método de cópia sobre SSH, mais direto em algumas situações; o SFTP oferece um conjunto maior de operações e interação. Ambos usam SSH, mas não são a mesma coisa. O FTPS é FTP com TLS, também diferente: usa FTP e TLS, não o subprotocolo SFTP.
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

            <!-- [FUTURO: pratica] -->

            <h3 id="secao8">Detalhes técnicos</h3>
            <p>
                <strong>Protocolo:</strong> o SFTP define mensagens de pedido/resposta, atributos de arquivo, códigos de status e versões. A versão 3 é comum; versões mais novas adicionam recursos. A especificação da versão 3 está no rascunho IETF draft-ietf-secsh-filexfer-02, e não há um RFC que fixe essa versão.
            </p>
            <p>
                <strong>SSH:</strong> o SFTP roda em um canal de uma conexão SSH; a cifra, a integridade e a autenticação são do SSH. O servidor precisa ter o subprotocolo SFTP disponível.
            </p>
            <p>
                <strong>SCP:</strong> cópia direta sobre SSH, com semântica mais limitada; o SFTP permite listar, navegar e operar arquivos de forma mais rica. Ambos não são o mesmo que FTPS.
            </p>
            <p>
                <strong>Cuidados:</strong> caminhos absolutos/relativos, symlinks, permissões, reserva de espaço e confirmação de exclusão. Em scripts, use modo batch e verificação de retorno.
            </p>

            <h3 id="secao9">Comparação com protocolos relacionados</h3>
            <ul>
                <li><strong>SFTP e SCP:</strong> ambos usam SSH. O SCP é focado em cópia e, no OpenSSH 9.0 e seguintes, o comando <code>scp</code> já usa SFTP por padrão; o protocolo SCP/RCP antigo ainda existe com <code>scp -O</code>. O SFTP permite interação, listagem, renomeação, permissões e retomada, o que o torna mais versátil para gerenciamento de arquivos.</li>
                <li><strong>SFTP e FTPS:</strong> o FTPS é FTP com TLS, usa os canais de controle e dados do FTP e certificados X.509, enquanto o SFTP roda sobre a porta 22 do SSH e usa a autenticação do SSH. São protocolos diferentes, com modelos de autenticação e de firewall distintos.</li>
                <li><strong>SFTP e FTP:</strong> o FTP transmite credenciais e dados em texto e separa canal de controle de canal de dados; o SFTP cifra tudo dentro da sessão SSH e usa um único canal. O FTP pode ser útil em redes internas com outras proteções, mas não é a escolha para tráfego sensível.</li>
                <li><strong>SFTP e SSH:</strong> o SFTP é um subprotocolo/subsistema dentro do SSH; o SSH é a sessão que oferece transporte, autenticação e canais. Sem SSH, o SFTP não tem sua camada de segurança; com SSH, ele adiciona operações de arquivo.</li>
            </ul>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>OpenSSH. <em>sftp</em>. Manual do OpenSSH, The OpenBSD Project, 2026. Disponível em: <a href="https://man.openbsd.org/sftp" target="_blank" rel="noopener">https://man.openbsd.org/sftp</a>. Acesso em: 11 dez. 2026.</li>
                <li>Cloudflare Learning. <em>What is SFTP?</em>. Gratuito, em inglês, sem cadastro. Explica transferência segura e diferenças.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Conteúdo complementar</h3>
            <p>
                <strong>Vídeo:</strong> <em>How SFTP Works</em> — FileZilla Pro, inglês. <a href="https://www.youtube.com/watch?v=GQuj0fpRUY0" target="_blank" rel="noopener">https://www.youtube.com/watch?v=GQuj0fpRUY0</a>
            </p>
            <p>
                <strong>Documentos oficiais:</strong> rascunho IETF draft-ietf-secsh-filexfer-02, <em>SSH File Transfer Protocol</em> (versão 3); página de especificações do OpenSSH.
            </p>

            <h3 id="secao12">Em diferentes plataformas</h3>
            <ul>
                <li><strong>Linux:</strong> <code>sftp usuario@servidor</code> abre a sessão; dentro dela, <code>ls</code>, <code>get arquivo</code>, <code>put arquivo</code> e <code>bye</code> fazem as operações comuns. O cliente <code>sftp</code> foi verificado neste ambiente.</li>
                <li><strong>macOS:</strong> o OpenSSH já vem instalado, com <code>sftp</code> e os mesmos comandos interativos.</li>
                <li><strong>Windows:</strong> o cliente OpenSSH inclui <code>sftp</code>; interfaces gráficas como WinSCP e FileZilla são clientes de terceiros.</li>
            </ul>

            <h3 id="secao13">Glossário</h3>
            <ul>
                <li><strong>SFTP:</strong> transferência de arquivos sobre SSH.</li>
                <li><strong>SSH:</strong> protocolo de sessão segura usada pelo SFTP.</li>
                <li><strong>SCP:</strong> cópia de arquivos sobre SSH.</li>
                <li><strong>FTPS:</strong> FTP com TLS.</li>
                <li><strong>Canal SSH:</strong> caminho dentro de uma sessão SSH.</li>
                <li><strong>Caminho remoto:</strong> endereço de arquivo no servidor.</li>
            </ul>

            <h3 id="secao14">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> SMTP, para envio de e-mail.</li>
            </ul>

            <h3 id="secao15">Referências</h3>
            <ul>
                <li>OPENSSH. <strong>sftp</strong>. Manual do OpenSSH, The OpenBSD Project, 2026. Disponível em: <a href="https://man.openbsd.org/sftp" target="_blank" rel="noopener">https://man.openbsd.org/sftp</a>. Acesso em: 11 dez. 2026.</li>
                <li>IETF SECSH. <strong>SSH File Transfer Protocol</strong> (versão 3). Rascunho IETF draft-ietf-secsh-filexfer-02, outubro de 2001. Disponível em: <a href="https://datatracker.ietf.org/doc/html/draft-ietf-secsh-filexfer-02" target="_blank" rel="noopener">https://datatracker.ietf.org/doc/html/draft-ietf-secsh-filexfer-02</a>. Acesso em: 11 dez. 2026.</li>
                <li>YLOEN, T.; et al. <strong>The Secure Shell (SSH) Protocol Architecture</strong>. RFC 4251, Internet Engineering Task Force, janeiro de 2006. Disponível em: <a href="https://www.rfc-editor.org/rfc/rfc4251.html" target="_blank" rel="noopener">https://www.rfc-editor.org/rfc/rfc4251.html</a>. Acesso em: 11 dez. 2026.</li>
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
