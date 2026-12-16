<?php
include __DIR__."/config.inc.php";
include __DIR__."/vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header("Content-Type: application/json; charset=utf-8");

function respond($data) {
	die(json_encode($data, JSON_UNESCAPED_UNICODE));
}

if($_SERVER["REQUEST_METHOD"] !== "POST") {
	http_response_code(405);
	respond(["errors" => [["input" => "other", "message" => "Método não permitido."]]]);
}

$errors = [];

$name = trim($_POST["name"] ?? "");
if(mb_strlen($name) < 3)
	$errors[] = ["input" => "name", "message" => "Informe seu nome."];

$phone = trim($_POST["phone"] ?? "");
if(strlen(preg_replace("/\D/", "", $phone)) < 10)
	$errors[] = ["input" => "phone", "message" => "Informe um telefone com DDD."];

$location = trim($_POST["location"] ?? "");
if(mb_strlen($location) < 3)
	$errors[] = ["input" => "location", "message" => "Informe o município e a UF da propriedade."];

$volume = trim($_POST["volume"] ?? "");
if($volume === "")
	$errors[] = ["input" => "volume", "message" => "Informe a demanda (toneladas ou hectares)."];

$message = trim($_POST["message"] ?? ""); // opcional

// reCAPTCHA (só é exigido quando as chaves estão configuradas)
if(CAPTCHA_SECRET_KEY) {
	$captcha = $_POST["g-recaptcha-response"] ?? "";
	$context = stream_context_create(["http" => [
		"method" => "POST",
		"header" => "Content-Type: application/x-www-form-urlencoded",
		"content" => http_build_query([
			"secret" => CAPTCHA_SECRET_KEY,
			"response" => $captcha,
			"remoteip" => $_SERVER["REMOTE_ADDR"] ?? "",
		]),
		"timeout" => 10,
	]]);
	$captchaResponse = @file_get_contents("https://www.google.com/recaptcha/api/siteverify", false, $context);
	$captchaResult = $captchaResponse ? json_decode($captchaResponse, true) : null;
	if(empty($captchaResult["success"]))
		$errors[] = ["input" => "other", "message" => "Não foi possível validar o envio. Recarregue a página e tente novamente."];
}

if($errors)
	respond(["errors" => $errors]);

$h = fn($value) => nl2br(htmlspecialchars($value, ENT_QUOTES, "UTF-8"));
$date = date("d/m/Y H:i:s");

$mail = new PHPMailer(true);
try {
	$mail->isSMTP();
	$mail->Host = SMTP_HOST;
	$mail->SMTPAuth = true;
	$mail->Username = SMTP_USER;
	$mail->Password = SMTP_PASS;
	$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
	$mail->Port = SMTP_PORT;
	$mail->CharSet = "UTF-8";
	$mail->setFrom(MAIL_FROM, MAIL_NAME);
	$mail->addAddress(MAIL_FROM);
	$mail->isHTML(true);
	$mail->Subject = MAIL_SUBJECT;
	$mail->Body = "<html><body>"
		."Pedido de laudo e cotação enviado pelo site:<br><br>"
		."<b>Nome:</b> ".$h($name)."<br>"
		."<b>Telefone:</b> ".$h($phone)."<br>"
		."<b>Localização da propriedade:</b> ".$h($location)."<br>"
		."<b>Demanda de volume:</b> ".$h($volume)."<br>"
		."<b>Mensagem:</b><br>".($message !== "" ? $h($message) : "<i>(sem mensagem)</i>")."<br><br>"
		."Data e horário: $date"
		."</body></html>";
	$mail->AltBody = "Nome: $name\nTelefone: $phone\nLocalização: $location\nDemanda: $volume\nMensagem:\n$message\n\nData e horário: $date";
	$mail->send();
	respond(["success" => "Pedido enviado! Em breve retornamos com o laudo e a cotação."]);
} catch (Exception $e) {
	respond(["errors" => [["input" => "other", "message" => "Não foi possível enviar agora. Tente novamente ou fale conosco pelo telefone."]]]);
}
