<?php
// Contact form processor
// Zpracování kontaktního formuláře

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Validace a sanitizace vstupních dat
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Array pro chyby
$errors = [];

// Validace jména
if (empty($name)) {
    $errors[] = 'Jméno je povinné.';
} elseif (strlen($name) < 2 || strlen($name) > 100) {
    $errors[] = 'Jméno musí mít 2-100 znaků.';
}

// Validace emailu
if (empty($email)) {
    $errors[] = 'Email je povinný.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email není platný.';
}

// Validace předmětu
if (empty($subject)) {
    $errors[] = 'Předmět je povinný.';
} elseif (strlen($subject) < 3 || strlen($subject) > 200) {
    $errors[] = 'Předmět musí mít 3-200 znaků.';
}

// Validace zprávy
if (empty($message)) {
    $errors[] = 'Zpráva je povinná.';
} elseif (strlen($message) < 10 || strlen($message) > 5000) {
    $errors[] = 'Zpráva musí mít 10-5000 znaků.';
}

// Pokud jsou chyby, vrať se na stránku s chybami
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $_POST;
    header('Location: index.php#contact');
    exit;
}

// Sanitizace dat pro bezpečnost
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Zde by byla integrace s email serverem nebo databází
// Prozatím jen ukládáme potvrzení

$success_message = "Děkuji za tvou zprávu, $name! Ozveme se ti brzy na email $email.";

// Uložení potvrzení do session
session_start();
$_SESSION['success'] = $success_message;

// Přesměrování zpět na stránku
header('Location: index.php#contact');
exit;
?>
