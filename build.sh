#!/bin/bash
set -e
S=/home/claude/staged

commit_step () {
  local ver="$1"
  local date="$2"
  local msg="$3"
  find . -mindepth 1 -maxdepth 1 ! -name '.git' ! -name 'build.sh' -exec rm -rf {} +
  cp -r "$S/$ver"/* .
  git add -A
  GIT_AUTHOR_DATE="$date" GIT_COMMITTER_DATE="$date" git commit -q -m "$msg"
  echo "Commit: $msg ($date)"
}

commit_step v1 "2025-03-10T10:00:00" "Estrutura inicial: index.html estatico e CSS base"
commit_step v2 "2025-03-24T10:00:00" "Converte para PHP: telas de login e cadastro, imagens dos veiculos"
commit_step v3 "2025-04-05T10:00:00" "Adiciona config.php (conexao com o banco), tela inicial do usuario, logout e schema SQL inicial"
commit_step v4 "2025-04-12T10:00:00" "Ajustes na tela de login e no index.php"
commit_step v5 "2025-04-26T10:00:00" "Adiciona telas administrativas estaticas (clientes, veiculos, locacoes, locadora)"
commit_step v6 "2025-05-10T10:00:00" "Implementa CRUD completo do administrador (create, read, update, delete)"
commit_step v9 "2025-06-14T10:00:00" "Adiciona area do cliente (aluguel de veiculos, minhas locacoes, sobre) e corrige o schema do banco para o modelo final"
commit_step v10 "2025-06-28T10:00:00" "Versao final (oficial): ajustes de CSS e telas, schema SQL definitivo com dados de exemplo"
