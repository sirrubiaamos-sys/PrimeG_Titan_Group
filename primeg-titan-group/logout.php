<?php
require_once __DIR__ . '/assets/includes/auth.php';
bb_logout();
header('Location: login.php');
exit;

