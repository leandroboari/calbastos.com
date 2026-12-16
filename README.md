# calbastos.com

Landing page da **CalBastos Calcário** (Empresa Tocantinense de Mineração Ltda., Taguatinga - TO), em PHP: apresentação da empresa, do calcário agrícola e do processo, com formulário de contato que envia e-mail via SMTP, protegido por Google reCAPTCHA.

## Estrutura

```
.
├── index.php          # Página única (seções: empresa, calcario, processo, contato)
├── contact.php        # Endpoint POST do formulário de contato (retorna JSON)
├── config.example.inc.php  # Modelo de configuração (versionado)
├── config.inc.php     # Configurações e credenciais — NÃO versionado
├── composer.json      # Dependências PHP (PHPMailer)
├── composer.lock
├── assets/
│   ├── css/style.css  # Cores e tipografia do manual (Cal Sans + Inter)
│   ├── js/main.js     # Menu mobile, animações e envio do formulário
│   └── img/           # Logos, símbolo, favicon, curvas de nível e fotos otimizadas
├── inc/               # Fragmentos SVG do mapa logístico (malha IBGE)
├── brand/             # Arquivos originais da marca (manual, folder, fotos) — NÃO versionado nem enviado no deploy
├── tools/             # Scripts que geram os assets (ver tools/README.md) — NÃO enviado no deploy
└── vendor/            # Gerado pelo Composer — NÃO versionado
```

A identidade visual segue o `brand/CalBastos - Manual de Identidade Visual.pdf`: paleta (Verde Bastos `#003732`, Verde Lavoura `#38B736`, Cinza Rocha `#7E7E7E`, Cinza Calcário `#B3B1AC`, Branco Cal `#F8F8F6`), Cal Sans nos títulos, Inter nos textos e o grafismo de curvas de nível.

## Requisitos

- PHP 7.4+ (testado com PHP 8.3)
- [Composer](https://getcomposer.org/)
- Uma conta SMTP para envio dos e-mails
- Chaves do Google reCAPTCHA (site key e secret key)

## Instalação

1. Instale as dependências:

   ```bash
   composer install
   ```

2. Crie o `config.inc.php` a partir do modelo e preencha as credenciais (reCAPTCHA, SMTP) e os dados de contato:

   ```bash
   cp config.example.inc.php config.inc.php
   ```

   O `config.inc.php` está no `.gitignore` porque contém credenciais; o `config.example.inc.php` é versionado e lista todas as constantes usadas pelo site.

3. Rode localmente:

   ```bash
   php -S localhost:8000
   ```

   e acesse <http://localhost:8000>.

## Formulário de contato

O formulário em `index.php` envia um `POST` para `contact.php` com `name`, `phone`, `message` e `g-recaptcha-response`. O endpoint:

1. valida os campos (nome, telefone com DDD e mensagem);
2. confere o token do reCAPTCHA com a API do Google (só quando `CAPTCHA_SECRET_KEY` está preenchida);
3. envia um e-mail HTML para `MAIL_FROM` usando PHPMailer via SMTP (STARTTLS);
4. responde em JSON: `{"success": "..."}` ou `{"errors": [{"input": "...", "message": "..."}]}`.

## Deploy

O deploy é feito por SSH com o script `deploy.sh`, que usa `rsync`.

1. Configure o acesso ao servidor (uma vez):

   ```bash
   cp .deploy.env.example .deploy.env
   ```

   Preencha `DEPLOY_HOST`, `DEPLOY_PATH`, `DEPLOY_PORT` e `REMOTE_COMPOSER` (`yes` se o servidor tem Composer; `no` para enviar o `vendor/` local). O `.deploy.env` não é versionado.

2. Crie o `config.inc.php` no servidor (uma vez), a partir do `config.example.inc.php`, com as credenciais de produção. O script nunca envia nem apaga esse arquivo.

3. Faça o deploy:

   ```bash
   ./deploy.sh --dry-run   # simula e mostra o que seria enviado
   ./deploy.sh             # envia de fato
   ```

O script envia a árvore de trabalho atual (avisa se houver alterações não commitadas), remove do servidor arquivos que não existem mais localmente e, se `REMOTE_COMPOSER=yes`, roda `composer install --no-dev` no servidor. Não são enviados: `.git/`, `brand/`, `tools/`, `.deploy.env`, `config.inc.php`, `deploy.sh` e `README.md`.

> Recomenda-se usar autenticação por chave SSH (`ssh-copy-id usuario@servidor`) para não digitar a senha a cada deploy.
