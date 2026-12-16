<?php
/*
 * Modelo de configuração.
 * Copie para config.inc.php e preencha os valores:
 *   cp config.example.inc.php config.inc.php
 * O config.inc.php não é versionado (contém credenciais).
 */

define("VERSION", "1.2"); // usado para cache-busting dos assets

// Google reCAPTCHA v2 invisível (https://www.google.com/recaptcha/admin)
define("CAPTCHA_SITE_KEY", "");
define("CAPTCHA_SECRET_KEY", "");

// E-mail / SMTP
define("MAIL_SUBJECT", "Pedido de laudo e cotação - site CalBastos");
define("MAIL_NAME", "CalBastos");
define("MAIL_FROM", "");   // remetente e também destinatário das mensagens
define("SMTP_HOST", "");
define("SMTP_USER", "");
define("SMTP_PASS", "");
define("SMTP_PORT", 587);  // STARTTLS

// Dados exibidos no site (campos vazios não aparecem na página)
define("NAME", "CalBastos");
define("TITLE", "CalBastos Calcário - Calcário dolomítico PRNT 110 em Taguatinga - TO");
define("DESCRIPTION", "Calcário dolomítico com garantia de PRNT 110, controle granulométrico e logística encurtada a partir de Taguatinga - TO. Menos toneladas por hectare, menos frete até a fazenda.");
define("LEGAL_NAME", "Empresa Tocantinense de Mineração Ltda.");
define("CNPJ", "58.361.028/0001-34");
define("CITY", "Taguatinga - TO");
define("PHONE", "");          // formatado, ex.: (63) 0000-0000
define("PHONE_FULL", "");     // só dígitos com DDI, usado em links tel:, ex.: 556300000000
define("WHATSAPP", "");       // formatado
define("WHATSAPP_FULL", "");  // só dígitos com DDI, ex.: 5563900000000
define("INSTAGRAM", "");      // usuário, sem @
define("EMAIL", "");
define("ADDRESS", "");        // endereço completo (abre no Google Maps)
