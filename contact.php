<?php
/*
 * Automara - simple AJAX mail handler
 * Change the address below to the email that should receive form messages.
 */
$to = "hello@yourdomain.com";

header("Content-Type: application/json");

function respond($success, $message) {
    echo json_encode(array("success" => $success, "message" => $message));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Invalid request.");
}

$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, "Please enter a valid email address.");
}

// Spam trap: real visitors never fill the hidden "website" field
if (!empty($_POST["website"])) {
    respond(true, "Thank you! Your message has been sent.");
}

// Line breaks are removed so nobody can inject extra mail headers
$formName = isset($_POST["form_name"]) ? str_replace(array("\r", "\n"), "", strip_tags($_POST["form_name"])) : "Website form";
$body = "New submission from: " . $formName . "\n\n";
foreach ($_POST as $key => $value) {
    if ($key === "form_name" || $key === "website") {
        continue;
    }
    // Checkbox groups (name="goals[]") arrive as arrays
    if (is_array($value)) {
        $value = implode(", ", $value);
    }
    $body .= ucfirst(str_replace("_", " ", strip_tags($key))) . ": " . strip_tags(trim($value)) . "\n";
}

$headers = "From: " . $to . "\r\nReply-To: " . $email . "\r\n";

if (mail($to, "Automara: " . $formName, $body, $headers)) {
    respond(true, "Thank you! Your message has been sent.");
}

respond(false, "Sorry, something went wrong. Please try again later.");
