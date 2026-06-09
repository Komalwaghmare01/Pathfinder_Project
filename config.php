<?php

// ======================================
// DATABASE CONFIGURATION
// ======================================

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'careercounseling');


// ======================================
// CREATE DATABASE CONNECTION
// ======================================

$con = mysqli_connect(
    DB_SERVER,
    DB_USERNAME,
    DB_PASSWORD,
    DB_NAME
);


// ======================================
// CHECK DATABASE CONNECTION
// ======================================

if (!$con) {

    die(
        "Database Connection Failed : "
        . mysqli_connect_error()
    );

}

?>