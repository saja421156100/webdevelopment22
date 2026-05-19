<?php
include "connectionDB.php";
$sql="SELECT * FROM news where isDetailed= 1";
$result = $connection->query($sql);
 ?>
<!doctype html>
<html>
    <head>
        <title>Exactly Deleted News</title>
    </head>
    <body>
        <h2>Deleted News here</h2>
        <table border="1">
            <tr>
                <th>newsID</th>
                <th>newsTitle</th>
                <th>newsDetails</th>
                <th>Image</th>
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
                    </tr>
            <?php  }
            }else{
                echo "no deleted news";
            }
             ?>
        </table>
        </br>
        <a href="Dashboard.php">Return to the control panel</a>
    </body>
</html> 