<?php

$host = '';
$dbname = "";
$user = '';
$pass = '';

$db = new mysqli($host, $user, $pass, $dbname);

if ($db->connect_error) {

    die($db->connect_error);
    
}

$db->set_charset('utf8mb4');

