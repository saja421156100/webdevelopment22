<?php
session_start();
include "connectionDB.php";
$sql="SELECT * FROM news where isDetailed=0";
$result = $connection->query($sql);
?>
<!doctype html>
<html>
    <head>
        <title>All news</title>
    </head>
    <body>
        <h2>View all News here</h2>
        <table border="1">
            <tr>
                <th>newsID</th>
                <th>newsTitle</th>
                <th>newsDetails</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
            <?php
            if ($result->num_rows>0){
                while($row=$result-> fetch_assoc()){
                    ?>
                    <tr>
                        <td><?php echo $row['newsID'] ?></td>
                        <td><?php echo $row['newsTitle'] ?></td>
                        <td><?php echo $row['newsDetails'] ?></td>
                        <td> <img src="<?php echo $row['image']; ?>" width="100"> </td>
                        <td><a href="deletedNews.php?id=<?php echo $row['newsID']; ?>"> Delete </a>
                            </br>
                            <a href="editNews.php?id=<?php echo $row['newsID']; ?>"> Edit </a>
                        </td>
                    </tr>
            <?php  }
            }
             ?>
        </table>
        </br>
        <a href="Dashboard.php">Return to the control panel</a>
    </body>
</html>