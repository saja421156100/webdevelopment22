<?php 
include "connectionDB.php";

$id= $_GET['id'];
$sql="SELECT * FROM news where newsID='$id'";
$result= ($connection->query($sql));
$row = $result->fetch_assoc();
if (isset($_POST['submit'])){
    $newsTitle=$_POST['newsTitle'];
    $newsDetails=$_POST['newsDetails'];
    $image_name = $_FILES['image']['name']; 
    $tmp_name = $_FILES['image']['tmp_name']; 
    $folder = "images/" . $image_name; move_uploaded_file($tmp_name, $folder);
    $update_sql="UPDATE news SET newsTitle='$newsTitle',newsDetails='$newsDetails',image='$folder' WHERE newsID='$id'";
    if ($connection->query($update_sql)==true){
        header("location:viewNews.php");
    }else{
        echo "error";
    }
}
?>
<!doctype html>
<html>
    <head>
        <title>AEdit News</title>
    </head>
    <body>
        <h2>Edit News</h2>

        <form action="" method="POST" enctype="multipart/form-data">
            <label>News Title</label>
            <input type="text" name="newsTitle" value="<?php echo $row['newsTitle']; ?>">
            </br></br>
            <label>News Details</label>
            <textarea name="newsDetails"><?php echo $row['newsDetails']; ?></textarea>
            </br></br>
            <label>News Image</label>
            <input type="file" name="image"> 
            <br><br>
            <button type="submit" name="submit">Save News</button>             
        </form>
        </br>

    </body>
</html>