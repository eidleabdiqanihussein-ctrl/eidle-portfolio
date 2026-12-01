<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
function respond(int $status, bool $success, string $message): never {
 http_response_code($status); echo json_encode(['success'=>$success,'message'=>$message]); exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(405,false,'Method not allowed.');
if (!empty($_POST['website'] ?? '')) respond(200,true,'Thank you.');
$name=trim((string)($_POST['name']??'')); $email=trim((string)($_POST['email']??''));
$subject=trim((string)($_POST['subject']??'')); $message=trim((string)($_POST['message']??''));
if(mb_strlen($name)<2||mb_strlen($name)>80||!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($subject)<2||mb_strlen($subject)>120||mb_strlen($message)<10||mb_strlen($message)>3000) respond(422,false,'Please check your name, email, subject and message.');
$recipient=getenv('PORTFOLIO_CONTACT_EMAIL') ?: '';
if(!$recipient) respond(503,false,'The contact form is not configured on this server yet. Please email eidleabdiqanihuusein@gmail.com directly.');
$from=getenv('PORTFOLIO_FROM_EMAIL') ?: $recipient;
$safeSubject='Portfolio enquiry: '.str_replace(["\r","\n"],' ',$subject);
$body="Name: {$name}\nEmail: {$email}\nSubject: {$subject}\n\nMessage:\n{$message}\n";
$headers="From: ".str_replace(["\r","\n"],' ',$from)."\r\nReply-To: ".str_replace(["\r","\n"],' ',$email)."\r\nContent-Type: text/plain; charset=UTF-8";
if(!mail($recipient,$safeSubject,$body,$headers)) respond(500,false,'The server could not send your message. Please email directly instead.');
respond(200,true,'Thanks — your message has been sent.');
?>