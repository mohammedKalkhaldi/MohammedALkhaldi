<?php


$firstName =    $_POST['firstname'];
$lastName =     $_POST['lastname'];
$email =        $_POST['email'];

$errors = [
'firstNameError' => '',
'lastNameError' => '',
'emailError' => '',
];


if (isset($_POST['submit'])){

$firstName =   mysqli_real_escape_string($conn, $_POST['firstname']);
$lastName =    mysqli_real_escape_string($conn, $_POST['lastname']); 
$email =       mysqli_real_escape_string($conn, $_POST['email']);

$sql = "INSERT INTO users(firstName , lastName ,email) 
VALUES ('$firstName' , '$lastName', '$email')";

if(empty($firstName)){
    $errors['firstNameError'] = 'يرجى ادخال الاسم الاول';
}
if(empty($lastName)){
    $errors['lastNameError'] = 'يرجى ادخال الاسم الاخير';
}
if(empty($email)){
    $errors['emailError'] = 'يرجى ادخال البريد';
}elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $errors['emailError'] = 'يرجى ادخال بريد صحيح';
}

if(!array_filter($errors)){

$firstName =   mysqli_real_escape_string($conn, $_POST['firstname']);
$lastName =    mysqli_real_escape_string($conn, $_POST['lastname']); 
$email =       mysqli_real_escape_string($conn, $_POST['email']);


$sql = "INSERT INTO users(firstName , lastName ,email) 
VALUES ('$firstName' , '$lastName', '$email')";

if(mysqli_query($conn,$sql)){
header('Location: ' . $_SERVER['PHP_SELF'] );
}else{
        echo'error' . mysqli_error($conn);
}
}

}








?>