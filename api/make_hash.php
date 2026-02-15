<?php
// make_hash.php - temporary helper
$password = "Police@123";  // <- choose any password you want
echo password_hash($password, PASSWORD_DEFAULT);
