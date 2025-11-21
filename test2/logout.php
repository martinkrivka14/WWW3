<?php
session_start();

unset($_SESSION['jmeno']);

session_destroy();

header("Location: /test2/", true, 303);
exit();

?>
