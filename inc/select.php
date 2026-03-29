<?php

$users = [];
$sql = 'SELECT firstName, lastName FROM users ORDER BY RAND() LIMIT 1';
$result = mysqli_query($conn, $sql);

if ($result instanceof mysqli_result) {
    $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

?>
