<!--
id: ssh
titulo: SSH
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 14:50 -03
pre_requisitos: [ip]
proximos: [sftp]
tags: [ssh, acesso-remoto, criptografia, chaves]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSH</title>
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
            <li><a href="#secao6">Como o SSH funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 14:50 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">SSH</h2>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                SSH (Secure Shell) oferece acesso remoto e canais seguros sobre uma conexão criptografada. Ele negocia uma chave, autentica o cliente (ou o servidor, dependendo do uso) e encapsula comandos, arquivos ou outros protocolos. O SSH costuma usar a porta 22 e é base para sessões de terminal, SFTP, SCP e tunelamentos (RFC 4253; RFC 4252). SSH não é o mesmo que TLS: é um protocolo próprio para acesso remoto e transferência.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Vale entender IP e rotas, como na <a href="ip.php">página de IP</a>. O SSH conecta dois hosts; a entrega dos pacotes é do IP.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>Como o SSH negocia cifra e autentica as partes.</li>
                <li>Para que servem chaves públicas/privadas e o known_hosts.</li>
                <li>Como SFTP e SCP se encaixam no SSH.</li>
                <li>Por que chave é diferente de senha e como cuidar delas.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine uma linha telefônica privada e cifrada até um escritório remoto. Você confirma o número do destinatário, abre uma conversa exclusiva e usa essa linha para falar, enviar arquivos ou controlar equipamentos. O SSH faz algo parecido: estabelece um canal seguro e usa esse canal para várias atividades.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> a linha privada implica um operador que controla o canal; o SSH negocia criptografia e autenticação com os pontos finais, mas não garante que o servidor remoto seja confiável em tudo. Também não substitui boa gestão de chaves, atualizações e políticas de acesso.
                </p>
            </div>

            <h3 id="secao6">Como o SSH funciona passo a passo</h3>

            <h3>Negociação e autenticação</h3>
            <p>
                O cliente e o servidor combinam versão, algoritmos e chave de sessão; o servidor apresenta sua chave de host, que o cliente pode verificar em known_hosts. Depois, o cliente se autentica com senha, chave pública ou outro método. Na autenticação por chave, a chave privada fica no cliente e a pública no servidor; a assinatura prova posse da chave sem expor a privada.
            </p>

            <h3>Canal e subprotocolos</h3>
            <p>
                Depois da autenticação, o SSH abre canais para terminal, forward de portas ou transferência. O SFTP é um subprotocolo sobre esse canal; o SCP é outro método de cópia. O tunelamento encaminha tráfego de outro protocolo pela sessão SSH, podendo proteger serviços que não são cifrados nativamente.
            </p>

            <h3>Chaves e verificação</h3>
            <p>
                Chaves podem ser RSA, ECDSA ou Ed25519, conforme suporte e uso. A chave de host do servidor evita que um atacante interpose; a primeira conexão exige confirmação manual, e o known_hosts guarda o que foi aceito. Gerenciar chaves (geração, distribuição, revogação, rotação) é parte da segurança do SSH.
            </p>

            <h3 id="secao7">Exemplo real</h3>
            <p>
                Rodei <code>ssh -V</code> e gerei uma chave temporária para ver o fingerprint com <code>ssh-keygen -l</code>. A saída abaixo é real; a chave privada foi apagada depois:
            </p>
            <pre><code>$ ssh -V
OpenSSH_9.2p1 Debian-2+deb12u10, OpenSSL 3.0.22 25 Aug 2026

$ ssh-keygen -l -f /tmp/ssh_example_key.pub
256 SHA256:nGKppqn3c0vXSKVvVuc43kExoxmJrOcW2OfrV/mFsvI nygts@debian (ED25519)</code></pre>
            <p>
                A primeira linha mostra a versão do OpenSSH e da OpenSSL. A segunda mostra o fingerprint de uma chave Ed25519 de 256 bits; o fingerprint é uma forma resumida de identificar a chave pública. A chave privada não foi exibida.
            </p>

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Confundir SSH com TLS.</strong> SSH é um protocolo de acesso/transferência; TLS é uma camada de segurança usada por outros protocolos, como HTTPS.</li>
                <li><strong>Achar que SFTP é FTP sobre SSL.</strong> SFTP é um subprotocolo do SSH; FTPS é FTP com TLS. São coisas diferentes.</li>
                <li><strong>Ignorar a verificação da chave de host.</strong> Aceitar qualquer chave de host pode permitir ataque de intermediário; confira a identidade do servidor.</li>
                <li><strong>Usar senha quando chave é melhor.</strong> Chaves com passphrase e agente costumam ser mais seguras e convenientes, dependendo do uso.</li>
                <li><strong>Guardar chave privada solta.</strong> A privada deve ficar protegida; não compartilhar nem comitar em repositório.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <p>
                <strong>Camadas:</strong> o SSH tem transporte (negociação e cifra), autenticação e conexão (canais). Os algoritmos e mensagens são definidos em RFCs da família SSH; a implementação OpenSSH é a mais comum.
            </p>
            <p>
                <strong>Chaves:</strong> a chave de host identifica o servidor; a chave de usuário autentica o cliente. Ed25519 é uma opção moderna e compacta; RSA continua comum, com tamanhos adequados. A chave privada nunca sai do cliente salvo por decisão explícita e protegida.
            </p>
            <p>
                <strong>Canais e tunelamento:</strong> uma sessão SSH pode carregar vários canais; forward local/remoto e dinâmico encaminham portas. O SFTP usa um canal de subprotocolo para arquivos e metadados.
            </p>
            <p>
                <strong>known_hosts e agente:</strong> o known_hosts guarda chaves de host já aceitas; o agente de chaves mantém chaves protegidas por passphrase em memória, reduzindo a necessidade de digitar a senha da chave.
            </p>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>OpenSSH. <em>ssh</em> e <em>ssh-keygen</em>, man pages gratuitas, sem cadastro. Referência oficial de linha de comando.</li>
                <li>Cloudflare Learning. <em>What is SSH?</em>. Gratuito, em inglês, sem cadastro. Explica acesso remoto e chaves.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>SSH:</strong> protocolo de acesso remoto e canais seguros.</li>
                <li><strong>Chave de host:</strong> identifica o servidor SSH.</li>
                <li><strong>Chave de usuário:</strong> autentica o cliente.</li>
                <li><strong>known_hosts:</strong> arquivo com chaves de host aceitas.</li>
                <li><strong>SFTP:</strong> protocolo de arquivos sobre SSH.</li>
                <li><strong>Tunnel:</strong> encaminhamento de portas por uma sessão SSH.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> SFTP, para transferência de arquivos sobre SSH.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
                <li>OPENSSH. <strong>ssh</strong>. Manual do OpenSSH, The OpenBSD Project, 2026. Disponível em: <a href="https://man.openbsd.org/ssh" target="_blank" rel="noopener">https://man.openbsd.org/ssh</a>. Acesso em: 11 dez. 2026.</li>
                <li>OPENSSH. <strong>ssh-keygen</strong>. Manual do OpenSSH, The OpenBSD Project, 2026. Disponível em: <a href="https://man.openbsd.org/ssh-keygen" target="_blank" rel="noopener">https://man.openbsd.org/ssh-keygen</a>. Acesso em: 11 dez. 2026.</li>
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
            <p>Publicado em 11/12/2026 às 14:50 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div>

</body>

</html>
