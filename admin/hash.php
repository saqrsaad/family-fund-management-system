<?php
$password_plain = '$2y$10$sTn699TRel0uaYFskAhmq.W3U0QvRYq5hNQ4Lu2NtLpa71qihO3YO';
$hash = password_hash($password_plain, PASSWORD_BCRYPT); // تولّد هاش bcrypt
echo $hash;
//$2y$10$SgGmFw1NtZ4mkpB7NIpVweq66lcWxK/PKM7LAS6ks2ObeK47fU.dO

var_dump($adminModel->findByUsername('saqrsaaad'));

?>
