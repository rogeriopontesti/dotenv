# Protegendo Arquivos .env no Nginx e Apache

Este projeto demonstra como proteger arquivos `.env` em ambientes utilizando **Nginx** e **Apache**, evitando a exposição de credenciais, senhas, tokens e informações sensíveis através da web.

Durante o projeto são apresentadas duas abordagens:

* Bloqueio do acesso ao arquivo `.env` utilizando configurações do servidor web.
* Isolamento físico do arquivo `.env` fora da pasta pública da aplicação.
* Utilização do `.gitignore` para evitar o envio acidental de credenciais para o GitHub.
* Exemplo prático de leitura segura das variáveis de ambiente em PHP.

## O que você vai aprender

* Como proteger arquivos `.env` no Apache utilizando `.htaccess`
* Como bloquear o acesso a arquivos ocultos no Nginx
* Como organizar credenciais de forma profissional
* Boas práticas de segurança para aplicações PHP
* Como evitar vazamento de informações sensíveis

## Estrutura do Projeto

```text
/
├── .env
├── .gitignore
├── public_html/
│   ├── index.php
│   └── ...
└── src/
```

## Vídeo Completo

🎥 Assista ao passo a passo completo:

https://youtu.be/2ao1sMcqdIk

## Repositório

Clone o projeto:

```bash
git clone https://github.com/rogeriopontesti/dotenv.git
```

## Canal Rogerio Pontes TI

Se você gosta de conteúdos sobre:

* PHP
* JavaScript
* Git e GitHub
* Linux
* Docker
* Infraestrutura
* Programação Web
* Projetos para Portfólio

Inscreva-se no canal:

https://www.youtube.com/@rogeriopontesti

## Licença

Este projeto foi criado para fins educacionais e pode ser utilizado livremente para estudos e aprendizado.

