<?php
session_start();
session_unset();
session_destroy();

header("Location: ../auth/form_login.php");
exit;
?>