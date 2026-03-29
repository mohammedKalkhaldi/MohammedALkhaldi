<?php

$sql = ' SELECT * from users ORDER BY RAND() limit 1  ';
$result =  mysqli_query($conn, $sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>