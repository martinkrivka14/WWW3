<?php

session_start();

$file = fopen("ahoj.txt", "r");

$_SESSION["novyFile"] = $file;

$vypis = $_SESSION["novyFile"];

$content = fread($vypis, filesize("ahoj.txt"));

echo $content;
fclose( $file);
