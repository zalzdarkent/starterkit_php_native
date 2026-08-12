<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "starter_kit_db";

$koneksi = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi) {
    // Database connection failed or database not yet initialized
    $koneksi_error = mysqli_connect_error();
}
?>