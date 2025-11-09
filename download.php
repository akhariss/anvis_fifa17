<?php
// This file is used to handle download requests or redirect to the main dashboard
// with the download functionality

// If accessed directly, redirect to the main dashboard
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// You can add server-side processing here if needed
// For now, it redirects back to the dashboard with a message
header('Location: index.php?message=download_started');
exit();
?>