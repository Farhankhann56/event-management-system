<?php
session_start();
session_unset();
session_destroy();
header('Location: /event-management-system/login.php');
exit;
?>
