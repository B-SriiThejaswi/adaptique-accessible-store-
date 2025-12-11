<?php
require_once 'config/db.php';
unset($_SESSION['user_id'], $_SESSION['user_name']);
header('Location: index.php');
exit;
