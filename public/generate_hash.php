<?php
$password = '111'; // ganti sesuai kebutuhan
$hashed = password_hash($password, PASSWORD_DEFAULT);
echo "Password: $password<br>";
echo "Hash: $hashed";
