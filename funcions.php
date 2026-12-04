<?php
require_once 'base.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function mandar($path)
{
    header('Location: ' . $path);
    exit;
}

function usuario()
{
    return $_SESSION['user'] ?? null;
}

function metodraro()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function horaserror($hours)
{
    return number_format((float)$hours, 2) . ' h';
}
?>
