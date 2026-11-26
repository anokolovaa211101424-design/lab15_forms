<?php

require_once __DIR__ . '/../src/functions.php';

csrf_check();

$data = [
    'name' => trim($_POST['name'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'message' => trim($_POST['message'] ?? '')
];

$errors = validate_submission($data);

if (!empty($errors)) {

    foreach ($errors as $error) {
        set_flash('error', $error);
    }

    header('Location: index.php');
    exit;
}

create_submission($data);

set_flash(
    'success',
    'Повідомлення успішно додано.'
);

header('Location: index.php');
exit;