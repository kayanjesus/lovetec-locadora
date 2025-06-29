# LOVETEC — Locadora de Veículos

Projeto acadêmico (ETEC, dupla), em PHP + MySQL. Sistema CRUD para gerenciar
locações de veículos leves.

## Sobre o projeto

A **LOVETEC** é uma locadora fictícia. O sistema tem dois perfis de acesso:

- **Administrador** (`nivel = 2`): gerencia locadora, clientes, veículos e locações
  (criar, ler, editar, excluir).
- **Cliente** (`nivel = 1`, padrão): consulta seus próprios dados e locações,
  aluga veículos.

### Requisitos funcionais

- **RF001** — Dados da locadora: código, nome, CNPJ, endereço e telefone(s).
- **RF002** — Dados do cliente: código, nome, data de nascimento, CNH, endereço(s) e telefone(s).
- **RF003** — Dados da locação: código, data inicial, data final, valor da diária e valor final.
- **RF004** — Dados do veículo: código, nome, placa, valor da diária, ano de fabricação, cor e modelo.

### Regras de negócio

- **RN001** — Administradores têm acesso completo; clientes só consultam suas próprias locações.
- **RN002** — A locadora tem um endereço e vários telefones. Cada locação tem um único veículo.
  Um cliente pode ter várias locações, vários endereços (um marcado como principal) e vários telefones.

Documentação completa e modelo lógico do banco em [`docs/`](docs/).

## Estrutura

```
Projeto-Locadora-KayanMarcus/
├── css/          # estilos por tela
├── img/          # imagens (carros, banners)
├── php/          # páginas PHP
│   ├── tela-adm/     # área do administrador (create/read/update/delete)
│   └── tela-cliente/ # área do cliente
└── sql/          # schema do banco (banco-usuarios.sql)
INSERT-VEICULOS.sql  # dados de exemplo (veículos)
```

## Como rodar

Requer um ambiente PHP + MySQL local (XAMPP, Laragon, WAMP etc.).

1. Suba o MySQL e crie o banco rodando `Projeto-Locadora-KayanMarcus/sql/banco-usuarios.sql`
   (e depois `INSERT-VEICULOS.sql`, se quiser popular com veículos de exemplo).
2. Confira as credenciais em `Projeto-Locadora-KayanMarcus/php/config.php`
   (por padrão: `root` sem senha, igual ao XAMPP/Laragon local).
3. Coloque a pasta `Projeto-Locadora-KayanMarcus/` na raiz do seu servidor
   (`htdocs` no XAMPP, `www` no Laragon) e acesse pelo navegador.
4. Crie pelo menos 2 cadastros pela tela de cadastro (nível 1 = usuário comum).
5. Para acessar as telas de administrador, rode:
   ```sql
   UPDATE usuario SET nivel = 2 WHERE cod_usuario = 1;
   ```

## Histórico do projeto

O histórico de commits reflete a evolução real do projeto ao longo do semestre.
**Duas versões intermediárias (v7 e v8) não entraram no histórico**: v7 não foi
encontrada entre os arquivos e v8 estava em `.rar`, formato que não foi possível
extrair neste momento. Se essas versões forem localizadas (ou reexportadas como
`.zip`), dá pra encaixá-las depois com `git rebase` ou como um commit adicional.
