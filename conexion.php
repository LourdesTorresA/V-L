<?php
$conn = new mysqli("localhost", "root", "", "vel");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>