<?php
session_start();
session_destroy();
echo "Survey session has been reset. You can now go back to survey1.php to start over.";
?>