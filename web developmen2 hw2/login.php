<?php
session_start();
include "connectionDB.php";

?>
<!doctype html>
<html>
    <head>
        <title>Login Page</title>
    </head>
    <body>
        <h2>Login in your account</h2>
        <?php
        if(isset($_GET["statusCode"])){
            if($_GET["statusCode"]=="201"){
                echo "<b> Account created </b></br>";
            }
        }
        
        ?>
        <form action="" method="POST">
            <label>Email</label>
            <input type="email" name="Email" required>
            </br></br>
            <label>Password</label>
            <input type="password" name="Password" required>  
            </br></br>  
            <button type="submit" name="submit">login</button>            
        </form>
        </br></br>
        <p>Are you dont have an account?<a href="registration.php">Creat new account here</a></p>
    </body>
</html>
<?php if (isset($_POST['submit'])) {
    $latter="";
    $email=$_POST["Email"];
    $password=$_POST["Password"];

        $sql=("SELECT * FROM users WHERE Email='$email'");
        $result= $connection->query($sql);
        if ($result->num_rows>0){
            $data=$result-> fetch_assoc();
            if(password_verify($password,$data['Password'])){
                header("location:Dashboard.php");
                $_SESSION["authUser"]=$data;
                
            } else {
                echo "Password uncorrect";
            }
        }



    }
?>