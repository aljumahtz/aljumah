<?php
session_start();

if (isset($_GET['step'])) {
    $_SESSION['deployment_step'] = (int)$_GET['step'];
}

echo 'OK';
?>
