
<!--PHP Logout Logik-->

<?php

// Clear Session 

session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit();
