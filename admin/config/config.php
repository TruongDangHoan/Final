<?php
// Database configuration constants
define('HOST', 'localhost');
define('USERNAME', 'root');
define('PASSWORD', '');
define('DATABASE', 'shop_quanao');

// Database connections
$mysqli = new mysqli(HOST, USERNAME, PASSWORD, DATABASE);
$conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
mysqli_set_charset($conn, 'UTF8');

// Check connection
if ($mysqli->connect_errno) {
  echo "Không kết nối được MYSQLi" . $mysqli->connect_error;
  exit();
}
