<?php
session_start();
session_destroy();
header("Location: ../html/dashboard.php");
exit();
?>
