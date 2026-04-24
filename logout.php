<?php
session_start();
session_unset();
session_destroy();

// Redirect back to index.php (Home) after logout
header("Location: ../index.php");
exit();
?>