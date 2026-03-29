<?php

if (isset($result) && $result instanceof mysqli_result) {
    mysqli_free_result($result);
}

if (isset($conn) && $conn instanceof mysqli) {
    mysqli_close($conn);
}

?>
