<?php
// File: generate_password.php

// Password asli yang ingin kamu hash
$password_plain = "admin123"; // <-- ubah sesuai kebutuhan

// Generate hash
$hashed_password = password_hash($password_plain, PASSWORD_DEFAULT);

// Tampilkan hasil
echo "Password asli  : " . $password_plain . "<br>";
echo "Password hash  : " . $hashed_password . "<br>";
$2y$10$7V9X93m2WKKHIrw1SFL1V.VyW.Sg1LXKea041kQkDe0fAoXzUtQ5m
INSERT INTO admin (username, email, password)
VALUES ('admin', 'admin@gmail.com', '$2y$10$7V9X93m2WKKHIrw1SFL1V.VyW.Sg1LXKea041kQkDe0fAoXzUtQ5m');
