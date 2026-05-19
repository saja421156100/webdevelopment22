<?php
session_start();
include "connectionDB.php";
$ctg_sql = "SELECT * FROM categories";
$ctg_result = $connection->query($ctg_sql);
$latter = ""; 
if(isset($_POST['submit'])){
    extract($_POST);
    $newsTitle = $_POST['NewsTitle'];
    $newsDetails = $_POST['newsDetails'];
    $categoryID = $_POST['categoryID'];
    $userID = $_SESSION["authUser"]["Id"];
    $image_name=$_FILES['image']['name'];
    $tmp_name=$_FILES['image']['tmp_name'];
    $folder="images/". $image_name;

    // رفع الملف والتحقق منه
    if (move_uploaded_file($tmp_name,$folder)) {    
        $sql = "INSERT INTO news (newsTitle	,newsDetails,categoryID	,userID	,isDetailed,image) 
            VALUES ('$newsTitle', '$newsDetails','$categoryID', '$userID',0,'$folder')";
        $result= $connection->query($sql);
        $latter="the news added successfuly";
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
        <title>Add new news</title>
    </head>
    <body>
        <h2>Add new news</h2>
        <p> <?php echo $latter; ?> </p>            
        <form action="" method="POST" enctype="multipart/form-data">
            <label>News Title</label>
            <input type="text" name="NewsTitle" required>
            </br></br>
                
            <label>Category</label>
            <select name="categoryID" required>
                <option value="">Choose suitable category</option>
                <?php 
                if ($ctg_result->num_rows > 0) {
                    while($ctg_row = $ctg_result->fetch_assoc()) {
                        echo "<option value='" . $ctg_row['categoryID'] . "'>" . $ctg_row['categoryName'] . "</option>";
                    }
                }
                ?>
                
            </select>
                
            </br></br>
                
            <label>News Details</label>
            <textarea name="newsDetails" placeholder="write details here" required></textarea>
            </br></br>
                
            <label>News Image</label>
            <input type="file" name="image" accept="image/*" required>
            </br></br>            
            <button type="submit" name="submit">Save News</button>             
        </form>
        </br>
        <a href="Dashboard.php">Return to the control panel</a>
    </body>
</html>

