<?php
include "connectionDB.php";
$sql="SELECT * FROM categories";
$result= $connection->query($sql);
?>
    <!doctype html>
    <html>
        <head>
            <title>Display news catagories</title>
        </head>
        <body>
            <h2>News categories available on system</h2>
            <table border="1">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Category Name</th>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php 
                    if ($result-> num_rows>0){
                        while($row= $result->fetch_assoc()){ ?>
                            <tr><td><?php echo $row['categoryID']?></td>
                            <td><?php echo $row['categoryName']?></td></tr>
                    <?php }
                    }else{
                            echo "we cant find any category";
                    }?>
                    
                </tbody>
            </table>
            </br>
            <a href="Dashboard.php">Return to the control panel</a>
        </body>
    </html>
