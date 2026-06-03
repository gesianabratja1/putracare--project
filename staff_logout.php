<?php

declare(strict_types=1);

session_start();
unset($_SESSION['staff_user']);
header('Location: staff_login.php');
exit;

