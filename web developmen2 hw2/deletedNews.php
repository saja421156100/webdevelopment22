<?php
include "connectionDB.php";
$id= $_GET['id'];
$sql= "UPDATE news set isDetailed= 1 where newsID='$id'";
if($connection->query($sql)== true){
    header("location: viewNews.php");
}else{
    echo "error";
}
?>