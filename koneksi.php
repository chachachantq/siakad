<?php

$host = "localhost";
$username = "root";
$password = "";
$db_link = "smk";

$db_link = mysqli_connect($host, $username, $password, $db_link);

if(!$db_link){
    die("Koneksi gagal : " . mysqli_connect_error());
}

?>