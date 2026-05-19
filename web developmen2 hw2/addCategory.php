<?php
include "connectionDB.php";
$latter="";
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $ctgName=$_POST["CategoryName"];
    $sql = "INSERT INTO categories(categoryName) VALUES ('$ctgName')";
    if ($connection->query($sql)==true){
        $latter="the categoryis added successfuly";
    }else{
        $latter="something error";
        }
        
}else{
    $latter= "please write category name";
    }
?>
<!doctype html>
<html>
    <head>
        <title>Add new category</title>
    </head>
    <body>
        <h2>Add new news category</h2>
        <p> <?php echo $latter; ?> </p>
        <form action="" method="POST">
            <label>Category Name</label>
            <input type="text" name="CategoryName" required>
            </br></br>
            <button type="submit" name="submit">Save category</button>            
        </form>
        </br></br>
        <a href="Dashboard.php">Return to the control panel</a>
    </body>
</html>