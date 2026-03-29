<?php

$firstName = $_POST['firstname'] ?? '';
$lastName = $_POST['lastname'] ?? '';
$email = $_POST['email'] ?? '';

$errors = [
    'firstNameError' => '',
    'lastNameError' => '',
    'emailError' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $firstName = trim($firstName);
    $lastName = trim($lastName);
    $email = trim($email);

    if (empty($firstName)) {
        $errors['firstNameError'] = 'يرجى ادخال الاسم الاول';
    }

    if (empty($lastName)) {
        $errors['lastNameError'] = 'يرجى ادخال الاسم الاخير';
    }

    if (empty($email)) {
        $errors['emailError'] = 'يرجى ادخال البريد';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['emailError'] = 'يرجى ادخال بريد صحيح';
    }

    if (!array_filter($errors)) {
        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO users (firstName, lastName, email) VALUES (?, ?, ?)'
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sss', $firstName, $lastName, $email);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit;
            }

            mysqli_stmt_close($stmt);
        }

        $errors['emailError'] = 'تعذر حفظ البيانات حاليًا، حاول مرة أخرى.';
    }
}

?>
