# Projeto teste php

Sistema de controle de serviços desenvolvido em PHP, MySQL, HTML, CSS e JavaScript.

## Rodando com Docker

A forma mais rápida de subir o projeto é usando Docker

### 1. Pré-requisitos

Tenha o Docker Desktop instalado e aberto

No Windows, verifique se o Docker está usando containers Linux

### 2. Preparar o projeto

Descompacte o ZIP em uma pasta de sua preferência.

Depois, abra o terminal nessa pasta. O arquivo `compose.yaml` deve estar no diretório atual.

### 3. Subir os containers

Execute:

```bash
docker compose up --build -d
```

Na primeira vez pode demorar um pouco, pois o Docker precisa baixar as imagens e preparar os serviços.

### 4. Verificar se está tudo rodando

```bash
docker compose ps
```

Os containers `web`, `db` e `mailpit` devem estar em execução.

O MySQL pode levar alguns segundos até terminar de inicializar.

### 5. Acessar o sistema

Sistema:

http://localhost:8080

Mailpit (e-mails enviados pela aplicação):

http://localhost:8025

### 6. Login

Para testar o sistema, utilize:

```text
E-mail: jose@jminformatica.com
Senha: password
```

## O que testar

* Login com dados corretos e incorretos
* Cadastro de usuário
* Cadastro e edição de serviços
* Filtros por período, descrição, status e usuário
* Finalização de serviços e cálculo da comissão
* Envio e recebimento de e-mails pelo Mailpit
* Exclusão de serviços
* Logout

## Parando o projeto

Para parar os containers:

```bash
docker compose down
```

Os dados do banco são mantidos.

Caso queira apagar os volumes e começar novamente com o banco limpo:

```bash
docker compose down -v
docker compose up --build -d
```

## Rodando sem Docker

É possível executar o projeto utilizando XAMPP, WampServer ou uma instalação local de PHP e MySQL

Nesse caso, importe o arquivo:

```text
database/schema.sql
```

Depois consulte o arquivo [COMO_EXECUTAR.md] la contém as configurações necessárias para executar o projeto localmente

## Problemas ao iniciar?

Veja os logs dos containers com:

```bash
docker compose logs web db mailpit
```

Se precisar de outras configurações ou encontrar algum problema na execução local, consulte o [COMO_EXECUTAR.md]