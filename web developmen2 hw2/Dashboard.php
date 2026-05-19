<?php
session_start();
include "connectionDB.php";
if (!isset($_SESSION['authUser']['Id'])){
    header("location: login.php");
    exit();
}
?>
<!doctype html>
<html>
    <head>
        <title>Dashboard Page</title>
    </head>
    <body>
        <h2>Hello on Dashboard</h2>
        <a href="addCategory.php">add category</a>
        <a href="viewCategory.php">view category</a>
        <a href="addNews.php">add news</a>
        <a href="viewNews.php">view news</a>
        <a href="exactlydeletednews.php">deleated news</a>

        <h2>Home Page / Control Panel</h2>
        <a href="logout.php"> logout </a>

        <h3>Welcome to the main news system</h3>
        <p>Choose an option from the menu to start manegment of the system</p>
    </body>
</html>