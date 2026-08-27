# Como executar o projeto

Tem duas formas de rodar o projeto, a mais simples é usando Docker

## Opção 1 - Docker

### Requisito

* Docker Desktop instalado e aberto

### Iniciando o projeto

Abra o terminal na pasta do projeto e rode:

```bash
docker compose up --build -d
```

Na primeira vez pode demorar um pouco porque as imagens precisam ser baixadas e o banco vai ser criado

Depois que terminar acesse:

```text
Sistema: http://localhost:8080
Caixa de e-mails: http://localhost:8025
```

Para acessar o sistema:

```text
E-mail: jose@jminformatica.com
Senha: password
```

Para verificar se os containers estão rodando:

```bash
docker compose ps
```

Se precisar acompanhar os logs:

```bash
docker compose logs -f web db mailpit
```

### Encerrando

Para parar o projeto:

```bash
docker compose down
```

Os dados do MySQL continuam salvos e estarão disponíveis quando o projeto for iniciado novamente

Se quiser apagar o banco e começar novamente usando o `schema.sql`:

```bash
docker compose down -v
docker compose up --build -d
```

### E-mails

Quando um serviço for finalizado o e-mail enviado pela aplicação pode ser visto no Mailpit:

[http://localhost:8025](http://localhost:8025)

Os e-mails também ficam registrados no arquivo:

```text
storage/logs/mail.log
```

Para ver o conteúdo do arquivo dentro do container:

```bash
docker compose exec web sh -lc "cat storage/logs/mail.log"
```

## Opção 2 - XAMPP, WampServer ou instalação local

Também dá para rodar sem Docker

### Requisitos

* PHP 8.1 ou superior
* Extensões `pdo_mysql` e `mbstring` habilitadas
* MySQL 8+ ou MariaDB 10.4+

### Configurando o banco

1. Inicie o Apache e o MySQL
2. Abra o phpMyAdmin ou outro cliente MySQL
3. Importe o arquivo `database/schema.sql`

A configuração padrão do banco é:

```text
Servidor: 127.0.0.1
Porta: 3306
Banco: jm_informatica
Usuário: root
Senha: vazia
```

Caso seja necessário mudar esses dados é possível usar as variáveis:

```text
DB_HOST
DB_PORT
DB_DATABASE
DB_USERNAME
DB_PASSWORD
```

### Usando o servidor do próprio PHP

Na pasta raiz do projeto execute:

```bash
php -S localhost:8000 router.php
```

Depois abra:

[http://localhost:8000](http://localhost:8000)

### Usando XAMPP

Outra opção é colocar a pasta do projeto dentro do `htdocs`, importar o banco pelo phpMyAdmin e acessar pelo navegador

Por exemplo:

```text
http://localhost/projeto_avaliacao_php-main/
```

## Testes

Alguns testes podem ser executados diretamente pelo PHP:

```bash
php tests/CommissionCalculatorTest.php
php tests/PasswordSeedTest.php
```

## Problemas comuns

**Erro de conexão com o banco:**
Verifique se o MySQL está rodando e se as configurações de usuário e senha estão corretas

**Driver PDO não encontrado:**
Confira no `php.ini` se a extensão `pdo_mysql` está habilitada

**Erro com `mb_strlen`:**
Habilite a extensão `mbstring` no `php.ini`

**Porta já está sendo usada:**
Se a porta `8080` estiver ocupada pode alterar a porta no `compose.yaml`. No servidor PHP também pode escolher outra porta

**Alterei o SQL mas nada mudou:**
Quando está usando Docker o banco é criado apenas na primeira vez que o volume é criado. Para recriar o banco do zero use:

```bash
docker compose down -v
docker compose up --build -d
```
