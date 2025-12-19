<?php
session_start();

// Default page
$page = $_GET['page'];

// Redirect to login if user not logged in
if (!isset($_SESSION['logged_in']) && $page != 'login') {
    header("Location: index.php?page=login");
    exit;
}


include "inc/header.php";
include "inc/topbar.php";
include "inc/sidebar.php";

// Load the correct page using switch
switch ($page) {
    case "login":
        include "pages/login.php";
        break;
    case "logout":
        include "pages/logout.php";
        break;
    case "users":
        include "pages/users.php";
        break;
    case "settings":
        include "pages/settings.php";
        break;
    case "reports":
        include "pages/reports.php";
        break;
    //case "dashboard":
    default:
        include "pages/dashboard.php";
        break;
}

// Include footer
include "inc/footer.php";
