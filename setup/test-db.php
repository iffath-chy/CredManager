<?php
require __DIR__ . '/../includes/bootstrap.php';
echo 'Connected. Tables found: ' . count(Database::get()->query('SHOW TABLES')->fetchAll());