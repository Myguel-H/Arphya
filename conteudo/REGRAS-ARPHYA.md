# Regras e contexto do projeto Arphya

Este arquivo é a fonte de verdade para agentes que trabalham no projeto Arphya. Ele resume as regras combinadas pelo dono, o padrão das páginas, o fluxo de git/deploy e o estado atual. Se houver conflito entre este arquivo e uma mensagem mais recente do dono, a mensagem mais recente vale. Em caso de dúvida sobre um fato ou decisão não combinada, perguntar antes de escrever.

## 1. O que é o Arphya

Arphya é um site técnico gratuito, sem anúncios, voltado a pessoas que estão aprendendo redes, protocolos e desenvolvimento. O tom é didático, mas sem dumbing down: o texto pode ser técnico, com explicações para iniciantes e detalhes para leitores intermediários. O conteúdo é escrito em português do Brasil, tratando o leitor como “você”.

O site não tem autores declarados nas páginas. Cada página tem data/hora de publicação, nível, tempo de leitura e o status “PENDENTE DE REVISÃO”. A aprovação e a publicação são do dono; o agente nunca marca uma página como publicada ou revisada.

## 2. Escopo e limites

- Criar e editar apenas arquivos dentro de `conteudo/`, salvo quando o dono pede explicitamente um arquivo raiz, como `estrutura.php`.
- Não mexer em banco de dados, Docker, servidor, chaves SSH, `config.php`, rotas, CSS global, `.htaccess` ou qualquer arquivo fora do escopo permitido.
- Não criar pastas novas. Se um assunto não couber em `conteudo/redes/` ou `conteudo/protocolos/`, propor no relatório e esperar.
- Antes de editar um arquivo que já existe, fazer uma cópia com sufixo `.bak` na mesma pasta. Em edições repetidas, atualizar o `.bak` para a versão imediatamente anterior.
- Não apagar nada sem listar os caminhos exatos e receber confirmação.
- Não inventar fatos, autores, datas, números, links ou referências. Se algo não for verificado, escrever `VERIFICAR` e relatar.
- Não colocar senhas, tokens, chaves ou credenciais em arquivos, commits, logs ou respostas. Credenciais fornecidas pelo dono para um push específico podem ser usadas em um helper temporário fora do repositório, nunca ecoadas, e o helper deve ser apagado após o uso.
- Não executar passos de ataque. Exemplos devem ser benignos, locais e com documentação/example.com/example.org quando forem de rede.

## 3. Padrão editorial e visual

- Manter o padrão visual e estrutural do Arphya: cabeçalho com logo, menu e busca; `<nav class="sumary">`; `<h2>` do título e `<h3>` das seções; rodapé de três colunas; `/style.css`; mesmas fontes e componentes.
- Não criar um novo modelo de artigo. Melhorar conteúdo textual e complementar imagens estáticas.
- Página em estilo de blog: data/hora com fuso, nível, tempo de leitura, status de revisão. Sem autor.
- Usar frases curtas, um conceito por seção, definir termos técnicos na primeira menção.
- Evitar “fácil”, “simples”, “óbvios”, “basta” e tom demasiado promocional.
- Não criar seção “Analogia para iniciantes”. Se uma analogia ajudar, incorporá-la ao texto de forma curta e sempre indicar onde ela falha. O dono pediu para remover essa seção.
- Não criar seção “Erros comuns”. Em vez disso, usar comparação com protocolos relacionados, detalhes técnicos e exemplos para evitar confusões.
- Antes de qualquer “Como X funciona passo a passo”, incluir “O que é, de onde veio e por que”: definição, história/origem (criadores, RFC/ano, problema que motivou) e por que o protocolo/tecnologia existe. Uma imagem de linha do tempo ajuda, com legenda e menção no texto.
- Depois de “Detalhes técnicos”, incluir “Comparação com protocolos relacionados”, comparando com protocolos/tecnologias semelhantes e necessárias.
- Depois de “Onde aprender e praticar”, incluir “Conteúdo complementar”: um vídeo verificado (título, canal, idioma, link direto) e 1–2 links oficiais/RFC. Verificar se o vídeo existe e corresponde ao assunto; não inventar.
- Incluir “Em diferentes plataformas” quando útil: comandos Linux executados; macOS/Windows marcados `VERIFICAR` quando não puder ser testado.
- Não incluir quizzes, barra de progresso, blog, índice automático ou links para páginas inexistentes. “Em breve” só em próximos passos.
- Marcar o final com `Revisado em: PENDENTE DE REVISÃO` e manter os marcadores futuros:
  - `<!-- [FUTURO: pratica] -->`
  - `<!-- [FUTURO: quiz] -->`
  - `<!-- [FUTURO: progresso] -->`
  Não escrever conteúdo dentro deles.

## 4. Estrutura recomendada de uma página

1. Resumo rápido.
2. Antes de começar (pré-requisitos reais ou “nenhum”).
3. Ao terminar, você vai entender.
4. O que é, de onde veio e por que.
5. Como X funciona passo a passo.
6. Exemplo real (com saída executada, versão e sistema).
7. Detalhes técnicos.
8. Comparação com protocolos relacionados.
9. Onde aprender e praticar.
10. Conteúdo complementar.
11. Em diferentes plataformas (quando fizer sentido).
12. Glossário.
13. Próximos passos.
14. Referências (ABNT, com RFC/editor/ano e link).
15. `Revisado em: PENDENTE DE REVISÃO`.

O sumário deve refletir exatamente os `<h3>` e os âncoras. Não deixar IDs duplicados. Numerar figuras de forma sequencial e mencionar cada imagem no texto. Cada imagem precisa de `alt` descritivo, legenda “Figura N — ...” e estar próxima da explicação.

## 5. Conteúdo técnico e fontes

- Uma página por protocolo/tema; ser específico e não genérico.
- Explicar o funcionamento interno, a relação com outras camadas/protocolos e as diferenças que confundem.
- Usar fontes primárias: RFCs, documentação oficial, especificações e publicações reconhecidas. Para RFCs, verificar autores/editores, mês/ano no RFC Editor ou DataTracker.
- Citar no corpo como (SOBRENOME, ano) e completar em Referências. Não inventar listas de autores.
- Executar exemplos e mostrar a saída real, com versão e sistema. Não colar saída de comando que foi cortado por SIGTERM/timeout sem transcrição limpa.
- Para exemplos de rede, usar IPs/domínios de documentação (`192.0.2.0/24`, `2001:db8::/32`, `example.com`).
- Imagens: diagramas originais, não decorativos. Preferir gerar com script reproduzível; colocar em `conteudo/<categoria>/img/` com nome lowercase/hífen. Não usar imagem de terceiros sem licença clara e crédito. Apagar geradores/temporários após usar.
- Vídeos: apenas se existirem e corresponderem ao conteúdo. Informar título, canal, idioma e link direto. Verificar antes de publicar.
- Não prometer recursos que ainda não existem. Páginas em construção usam “Em breve” apenas onde fizer sentido.

## 6. Git e sincronização

Remotes usados:

- `origin`: `https://github.com/Myguel-H/Arphya.git`
- `gitea`: `http://gitea.arphya.com.br/Myguel/Arphya.git` (usuário `Myguel`; senha fornecida pelo dono apenas para push, nunca gravada aqui)

Fluxo:

1. Editar/verificar uma página (ou conjunto pequeno) em `/home/nygts/doc/arphya-conteudo`, branch `conteudo/inicio`.
2. Fazer `php -l`, iniciar `php -S 127.0.0.1:8081 -t /home/nygts/doc/arphya-conteudo` se necessário, testar 200 sem warnings, checar imagens/links/âncoras.
3. Commitar por arquivo/conjunto relacionado com mensagem simples, direta e em português, sem acentos, seguindo o padrão: `refactor: pagina de X com historia e comparacao`, `feat: cria pagina de X no estilo do tcp`, `docs: atualiza estrutura com X`.
4. Push para `conteudo/inicio` no GitHub e no Gitea. Depois de verificar, fazer um segundo push (pode ser “up-to-date”) e confirmar.
5. Atualizar `estrutura.php` após cada página nova/concluída, com link real; não deixar página concluída em “Em breve”.
6. Só então começar o próximo arquivo. Não empilhar páginas unrelated em um commit.
7. Ao final, garantir que branch e `main` estejam sincronizados nos dois remotes. Se `main` estiver atrasado e o dono lê `main`, fazer `git push <remote> conteudo/inicio:main`; no Gitea, force apenas com aprovação explícita.
8. Deploy: copiar `conteudo/protocolos/*.php`, `conteudo/protocolos/img/*` e `estrutura.php` para `/home/uarphya/doc/arphya/`, depois testar as URLs de produção com `?v=2` ou cache-busting. Confirmar 200, sem warnings, imagens 200 e estrutura com os links.
9. Não empurrar para o servidor como se fosse remoto git: o servidor não é um remote do repositório local. O deploy é cópia de arquivos; a sincronização do git do servidor é separada.

Credenciais: nunca incluir senha/token em arquivo, commit ou log. Se o Gitea pedir autenticação, usar helper temporário com as credenciais fornecidas pelo dono, apagar depois. Se falhar, parar e pedir token/SSH key; não tentar adivinhar.

## 7. Servidor e sincronização do git

- Servidor: `uarphya@100.86.76.19`; código em `/home/uarphya/doc/arphya`.
- O site público é servido na porta 80/443 (Apache/Cloudflare). Portas 2002/8081 podem ser testes/outros serviços; não assumir que são o site.
- O repositório git do servidor pode ser um clone antigo. Ele pode mostrar `?? conteudo/`, `?? estrutura.php`, `?? link.php`, `?? sla/` e um HEAD antigo. Isso não significa que o site está quebrado: os arquivos podem estar copiados e servidos, mas não commitados naquele repositório.
- Para sincronizar com segurança:
  1. Fazer backup do repositório (`git bundle` ou cópia) e dos arquivos não rastreados antes de alterar.
  2. Comparar o conteúdo atual com `origin/main`; se os arquivos já forem idênticos, commitar apenas o que deve entrar no histórico (`conteudo/` e `estrutura.php`, por exemplo) e evitar commitar lixo/legacy (`sla/`, `link.php`) sem confirmação.
  3. Fazer `git fetch origin`, conferir `merge-base`/`--is-ancestor`, e usar `merge --ff-only` quando possível. Se houver arquivos não rastreados que conflitem, movê-los para backup temporário, sincronizar e devolver/comparar.
  4. Evitar `reset --hard`/`clean` sem backup e confirmação. Evitar force push sem autorização explícita.
  5. Fazer push para `origin`/Gitea quando houver credencial; se pedir senha e não houver forma segura, parar e relatar.
  6. Conferir `git ls-remote` nos dois remotes e `git status` no servidor; reportar branch, commit e arquivos não rastreados.

## 8. Estado atual de referência (11/12/2026)

Páginas revisadas em `conteudo/protocolos/`: `http.php`, `https.php`, `ip.php`, `tcp.php`, `udp.php`, `dns.php`, `dhcp.php`, `tls.php`, `ssh.php`, `sftp.php`, `smtp.php`, `imap.php`, `pop3.php`, `websockets.php`, `ntp.php`.

Imagens de linha do tempo: `http-timeline.png`, `https-timeline.png`, `ip-timeline.png`, `tcp-timeline.png`, `udp-timeline.png`, `smtp-timeline.png`, `imap-timeline.png`, `pop3-timeline.png`, `ws-timeline.png`, `ntp-timeline.png`, além de `dns-historia.svg`, `dhcp-historia.svg`, `tls-historia.svg`, `ssh-historia.svg` e `sftp-historia.svg`. Há também as imagens antigas de HTTP/HTTPS/UDP.

O `estrutura.php` lista os 15 protocolos. O último commit conhecido antes deste arquivo foi `4819a4f` (branch `conteudo/inicio` e `main` no GitHub/Gitea). As páginas foram deployadas no servidor e respondem 200. O repositório git do servidor pode estar atrasado/não rastrear `conteudo/` e `estrutura.php`; verificar antes de mexer.

Os arquivos `.bak` ficam localmente como backup e não são commitados/deployados. A cópia antiga `conteudo/protocolos/estrutura.php` pode existir no servidor; a página usada é a raiz `estrutura.php`.

## 9. Como usar este arquivo

- Passar este arquivo ao agente como contexto inicial, junto com a mensagem mais recente do dono.
- Não exigir que o agente reinvente regras a cada tarefa.
- Ao terminar, atualizar este arquivo se uma regra mudar; manter o histórico de decisões no relatório, não em código.
- Sempre respeitar a prioridade: mensagem mais recente do dono > este arquivo > padrão antigo.
