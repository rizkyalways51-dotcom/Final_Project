<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function cek_admin() {
    if (empty($_SESSION['admin'])) {
        header('Location: login.php');
        exit;
    }
}
