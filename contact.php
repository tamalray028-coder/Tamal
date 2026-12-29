<?php
// Change this to the email address where you want to receive enquiries.
$to = 'you@example.com';

function page($msg) {
  echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Tamal</title><body style="font:1.1rem system-ui;padding:3rem"><p>' . $msg . '</p><p><a href="index.html#contact">Back to the site</a></p>';
  exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($_POST['website'])) page('Nothing was sent.');
$name = trim(str_replace(["\r", "\n"], ' ', $_POST['name'] ?? ''));
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$message = trim($_POST['message'] ?? '');
if (!$name || !$email || !$message) page('Please fill in your name, a valid email and your message.');
if ($to === 'you@example.com') page('The contact form is not set up yet, so your message was not sent.');
$host = preg_replace('/^www\./', '', preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['SERVER_NAME']));
$headers = "From: no-reply@$host\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
$ok = mail($to, 'New enquiry from the Tamal website', "Name: $name\nEmail: $email\n\n$message", $headers);
page($ok ? 'Thank you. Your message was sent.' : 'Your message could not be sent. Please try again later.');
