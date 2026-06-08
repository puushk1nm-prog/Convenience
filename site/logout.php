<?php
session_start();
session_destroy();
header('Location: Convenience.php');
exit();
?>