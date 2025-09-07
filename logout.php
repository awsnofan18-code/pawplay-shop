<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$_SESSION = [];


session_destroy();


session_regenerate_id(true);


header("Location: index.php?logout=success");
exit;
?>
