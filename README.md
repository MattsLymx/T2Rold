# T2TRABALHOROLD

## Sistema de Login com PHP e MySQL

Projeto de sistema de autenticação com formulário de login, validação em PHP e banco de dados MySQL.

## Estrutura do Projeto

```
T2TRABALHOROLD/
├── README.md
├── index.html        # Formulário de login
├── login.php         # Processamento do login
├── bem_vindo.php     # Tela após login bem-sucedido
├── erro_login.php    # Tela de erro de login
└── banco.sql         # Script do banco de dados
```

## Requisitos

- PHP 7.4+
- MySQL / MariaDB
- Servidor Apache (XAMPP, WAMP, Laragon etc.)

## Como Usar

1. Importe o arquivo `banco.sql` no seu MySQL
2. Ajuste as credenciais do banco em `login.php`
3. Coloque os arquivos na pasta do servidor (ex: `htdocs`)
4. Acesse `index.html` no navegador

## Commits

- **Commit 1:** README
- **Commit 2:** Formulário HTML de login
- **Commit 3:** PHP com a resposta do login/senha
- **Commit 4:** Tela de erro e banco de dados com login e senha
