<!--
id: http
titulo: HTTP
categoria: protocolos
nivel: intermediario
tempo_min: 12
publicado_em: 2026-12-11 11:55 -03
pre_requisitos: []
proximos: [https, ip, tcp]
tags: [http, web, protocolos]
revisado_em: PENDENTE DE REVISAO
-->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTTP</title>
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
            <li><a href="#secao6">Como o HTTP funciona passo a passo</a></li>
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
            Publicado em 11/12/2026 às 11:55 (horário de Brasília) &middot; Nível: intermediário &middot; 12 min de leitura &middot; PENDENTE DE REVISÃO
        </p>

        <h2 id="secao1">HTTP</h1>

        <p style="font-size:1.15rem; line-height:1.7; color:#374151; margin:0 0 28px;">
            HTTP é o protocolo que faz o navegador pedir uma página e o servidor responder com o conteúdo. Ele está por trás de quase tudo que você abre no navegador, mesmo quando não percebe.
        </p>

        <div class="content">

            <h3 id="secao2">Resumo rápido</h3>
            <p>
                HTTP é um protocolo de aplicação em modelo pedido-resposta: o cliente envia uma requisição e o servidor responde com uma resposta (FIELDING; NOTTINGHAM; RESCHKE, 2022). As mensagens são textuais na maioria dos casos e descrevem o que é pedido, o que é resposta e quais metadados acompanham isso. HTTP é stateless: cada pedido é tratado como independente, e qualquer contexto precisa ser carregado explicitamente, por exemplo por cookies. Ele roda normalmente sobre TCP, e o HTTPS é HTTP sobre uma conexão criptografada com TLS.
            </p>

            <h3 id="secao3">Antes de começar</h3>
            <p>
                Nenhum pré-requisito é obrigatório. Se você já sabe o que é um site e como funciona um navegador, o conteúdo fica mais natural; se não sabe, a analogia abaixo abre o assunto.
            </p>

            <h3 id="secao4">Ao terminar, você vai entender</h3>
            <ul>
                <li>O que é uma requisição e uma resposta, e quais partes compõem cada uma.</li>
                <li>Por que HTTP é chamado de stateless e como cookies mudam isso na prática.</li>
                <li>O que significam os códigos de status e por que eles importam.</li>
                <li>Como distinguir HTTP de HTTPS e por que a diferença é segurança.</li>
            </ul>

            <h3 id="secao5">Analogia para iniciantes</h3>
            <div class="publi-destaque">
                <p>
                    Imagine um restaurante. Você olha o cardápio, faz um pedido e espera o prato ser trazido. O pedido é a requisição; o prato é a resposta. O garçom leva o pedido até a cozinha e traz o resultado de volta. Se você fizer outro pedido, é uma nova interação, a menos que algo carregue a informação da anterior.
                </p>
                <p>
                    <strong>Onde a analogia falha:</strong> o restaurante tem uma cozinha, um cardápio e uma operação por trás do atendimento; o HTTP não é a cozinha nem o aplicativo que decide o prato. O HTTP só organiza o pedido e a resposta em formato. Além disso, o restaurante pode reconhecer um cliente frequente; o HTTP, por si só, não identifica ninguém. Cookies e sessões são mecanismos que carregam contexto entre pedidos, mas não fazem do HTTP um protocolo com memória.
                </p>
            </div>

            <h3 id="secao6">Como o HTTP funciona passo a passo</h3>

            <h3>Uma conversa de texto</h3>
            <p>
                O cliente e o servidor trocam mensagens. O cliente abre com uma requisição; o servidor responde com uma resposta. Na maioria dos casos, a mensagem é texto legível, com linhas curtas e um bloco de dados no final, quando há conteúdo. O formato é o que permite que ferramentas diferentes entendam a mesma conversa.
            </p>

            <h3>A requisição</h3>
            <p>
                Uma requisição começa com uma linha de requisição: o método, o caminho e a versão do HTTP. Depois vêm os cabeçalhos, que são pares nome-valor com informações sobre o pedido e o cliente. Por último, pode haver um corpo, com dados como um formulário ou o conteúdo de um envio. Um exemplo é: <code>GET /pagina HTTP/1.1</code>, seguido de <code>Host: exemplo.com</code>.
            </p>
            <p>
                O método indica a intenção: ler, enviar, atualizar ou remover, por exemplo. O caminho indica o recurso desejado. Os cabeçalhos carregam contexto como o tipo de conteúdo aceito, o formato do corpo e o nome do host. O corpo é opcional e aparece principalmente em pedidos que enviam dados.
            </p>

            <h3>A resposta</h3>
            <p>
                A resposta começa com uma linha de status: versão do HTTP, código de status e uma frase explicativa. Depois vêm os cabeçalhos e, se houver, o corpo. O código diz como tratar o resultado: sucesso, redirecionamento, erro do cliente ou erro do servidor. Os cabeçalhos descrevem o conteúdo, o tipo, o comprimento e outras informações; o corpo é o conteúdo em si, como um HTML ou uma imagem.
            </p>
            <p>
                O exemplo do final desta página mostra uma resposta real. Repare que a linha de status vem primeiro, os cabeçalhos vêm depois e uma linha em branco separa os cabeçalhos do corpo.
            </p>

            <h3>Stateless e cookies</h3>
            <p>
                HTTP é stateless: cada pedido é tratado como independente. O servidor não guarda, no próprio protocolo, o que você pediu na requisição anterior. Na prática, aplicações guardam estado em sessões, bancos de dados ou cookies. Um cookie é um cabeçalho que o servidor define e o cliente reenvia em pedidos futuros ao mesmo domínio, permitindo carregar contexto. Isso não muda o fato de que o HTTP em si é stateless; muda o nível da aplicação que usa esse contexto.
            </p>

            <h3>Versões do HTTP</h3>
            <p>
                HTTP/1.0 e HTTP/1.1 trabalham com texto e conexões; HTTP/1.1 trouxe conexões persistentes e melhor uso da conexão. HTTP/2 trouxe um formato binário e multiplexação de vários pedidos sobre uma conexão. HTTP/3 usa QUIC, normalmente sobre UDP, para reduzir atrasos em certas situações. A ideia central é a mesma: pedido, resposta, cabeçalhos e corpo. A versão muda como os fatos são transportados e multiplexados, não a semântica do protocolo.
            </p>

            <h3 id="secao7">Exemplo real</h3>

            <div class="publi-destaque">
                <img style="max-width: 1000px;" src="/conteudo/protocolos/img/http-flow.png"
                    alt="Fluxo de uma requisição e uma resposta HTTP">
                <p style="font-style: italic; font-size: 10px;">
                    Figura 1 — O cliente envia uma requisição e o servidor responde com um código e conteúdo.
                </p>
            </div>

            <p>
                Rodei um servidor HTTP local com o Python e fiz um pedido com <code>curl</code>. A saída abaixo é real, do ambiente usado para escrever esta página (Python 3.11.2):
            </p>
            <pre><code>HTTP/1.0 200 OK
Server: SimpleHTTP/0.6 Python/3.11.2
Date: Fri, 11 Dec 2026 14:52:14 GMT
Content-type: text/html
Content-Length: 61
Last-Modified: Fri, 11 Dec 2026 14:52:13 GMT

&lt;!doctype html&gt;&lt;html&gt;&lt;body&gt;&lt;h1&gt;Ola, Arphya&lt;/h1&gt;&lt;/body&gt;&lt;/html&gt;</code></pre>
            <p>
                A primeira linha é a resposta: versão HTTP/1.0, código 200 (sucesso) e a frase OK. As linhas seguintes são cabeçalhos. A linha em branco separa os cabeçalhos do corpo, que é o HTML pedido. O <code>Content-Length</code> indica 61 bytes; o <code>Content-type</code> diz que o conteúdo é HTML. Note que este servidor local usou HTTP/1.0; muitos sites usam versões mais novas, mas a estrutura da mensagem se parece.
            </p>

            <h3 id="secao8">Erros comuns</h3>
            <ul>
                <li><strong>Confundir HTTP com HTTPS.</strong> HTTP é o protocolo do pedido e da resposta; HTTPS é HTTP rodando sobre TLS, com a conexão criptografada e autenticada por certificado. HTTP, sozinho, não criptografa o conteúdo.</li>
                <li><strong>Tratar 404 e 403 como a mesma coisa.</strong> 404 significa que o recurso não foi encontrado; 403 significa que o acesso é proibido, mesmo se o recurso existir.</li>
                <li><strong>Achar que cookie é um protocolo separado.</strong> Cookie é transportado em cabeçalhos; o mecanismo de sessão é da aplicação.</li>
                <li><strong>Achar que stateless significa que nada é lembrado.</strong> O protocolo não guarda estado entre pedidos, mas a aplicação pode guardar e carregar esse estado com cookies, tokens ou sessões.</li>
                <li><strong>Achar que a conexão fica sempre aberta.</strong> HTTP/1.1 pode manter conexão viva, mas há timeouts e comportamentos por versão/proxy; HTTP/2 e HTTP/3 mudam a forma de usar a conexão.</li>
            </ul>

            <!-- [FUTURO: pratica] -->

            <h3 id="secao9">Detalhes técnicos</h3>
            <details>
                <summary>Métodos, códigos de status e cabeçalhos</summary>
                <p>
                    <strong>Métodos comuns:</strong> GET (obter), HEAD (obter apenas cabeçalhos), POST (enviar dados/criar), PUT (substituir), PATCH (alterar parcialmente), DELETE (remover) e OPTIONS (consultar métodos permitidos). GET e HEAD são considerados seguros, pois não devem alterar estado; PUT e DELETE são idempotentes, no sentido de repetir a mesma operação tende ao mesmo resultado; POST não é necessariamente idempotente.
                </p>
                <p>
                    <strong>Códigos de status:</strong> 1xx é informativo; 2xx é sucesso; 3xx é redirecionamento; 4xx indica erro do cliente; 5xx indica erro do servidor. Exemplos: 200 OK, 201 Created, 204 No Content, 301 Moved Permanently, 302 Found, 304 Not Modified, 400 Bad Request, 401 Unauthorized, 403 Forbidden, 404 Not Found, 405 Method Not Allowed, 429 Too Many Requests, 500 Internal Server Error e 503 Service Unavailable.
                </p>
                <p>
                    <strong>Cabeçalhos comuns:</strong> <code>Host</code> (domínio de destino), <code>User-Agent</code> (cliente), <code>Accept</code> (formatos aceitos), <code>Content-Type</code> (tipo do corpo), <code>Content-Length</code> (comprimento do corpo), <code>Cache-Control</code> (política de cache), <code>Set-Cookie</code> (define cookie), <code>Location</code> (redirecionamento) e <code>Authorization</code> (credenciais). Nomes de cabeçalho não diferenciam maiúsculas de minúsculas.
                </p>
                <p>
                    <strong>Portas e versões:</strong> HTTP costuma usar a porta 80 e HTTPS, a 443, embora portas personalizadas sejam possíveis. HTTP/1.1 usa conexões persistentes; HTTP/2 multiplexa pedidos sobre uma conexão e usa formato binário; HTTP/3 usa QUIC, normalmente sobre UDP. A troca de versão não altera a intenção do pedido e da resposta.
                </p>
                <p>
                    <strong>Segurança:</strong> HTTP transmite o conteúdo em texto, então dados sensíveis podem ser lidos no caminho. HTTPS usa TLS para criptografar a comunicação e autenticar o servidor com certificado. Para login, dados pessoais ou qualquer informação privada, use HTTPS.
                </p>
            </details>

            <h3 id="secao10">Onde aprender e praticar</h3>
            <ul>
                <li>MDN Web Docs. <em>Overview of HTTP</em>. Gratuito, em inglês, sem cadastro. Boa página para entender o modelo cliente-servidor, mensagens e versões.</li>
                <li>MDN Web Docs. <em>HTTP response status codes</em>. Gratuito, em inglês, sem cadastro. Referência para códigos de status e o que significam.</li>
            </ul>

            <!-- [FUTURO: quiz] -->

            <h3 id="secao11">Glossário</h3>
            <ul>
                <li><strong>Requisição:</strong> mensagem enviada pelo cliente para o servidor, com método, caminho, cabeçalhos e, se houver, corpo.</li>
                <li><strong>Resposta:</strong> mensagem enviada pelo servidor, com código de status, cabeçalhos e, se houver, corpo.</li>
                <li><strong>Cabeçalho:</strong> par nome-valor que traz metadados sobre a mensagem ou o conteúdo.</li>
                <li><strong>Método:</strong> indicador da intenção do pedido, como GET, POST ou DELETE.</li>
                <li><strong>Código de status:</strong> número que resume o resultado da operação, organizado por faixas 1xx a 5xx.</li>
                <li><strong>Stateless:</strong> propriedade de o protocolo não guardar estado entre pedidos.</li>
                <li><strong>Cookie:</strong> pequeno dado definido pelo servidor e reenviado pelo cliente em pedidos futuros, usado para carregar contexto.</li>
            </ul>

            <h3 id="secao12">Próximos passos</h3>
            <ul>
                <li><em>Em breve:</em> HTTPS, para entender como o HTTP fica criptografado.</li>
                <li><em>Em breve:</em> IP, para entender como o pacote chega ao destino.</li>
                <li><em>Em breve:</em> TCP, para entender a entrega confiável por baixo do HTTP.</li>
            </ul>

            <h3 id="secao13">Referências</h3>
            <ul>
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
            <p>Publicado em 11/12/2026 às 11:55 (horário de Brasília).<br>PENDENTE DE REVISÃO</p>
        </div>
    </div></body>

</html>
