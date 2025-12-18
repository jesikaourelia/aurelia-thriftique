<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/admin_functions.php';

adminLogout();

header('Location: login.php');
exit;
?>
