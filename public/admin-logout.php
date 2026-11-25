<?php
require_once __DIR__ . '/../app/includes/functions.php';
unset($_SESSION['admin_id'],$_SESSION['admin_username']);
session_regenerate_id(true);
redirect('admin-login.php');
