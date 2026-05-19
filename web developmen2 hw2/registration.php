<?php
include "connectionDB.php";
function validateData($data){
    $data=trim($data);
    $data=htmlspecialchars($data);
    return $data;
}
if (!isset($_POST['submit'])){
    ?>
    <!doctype html>
    <html>
        <head>
            <title>Registration Page</title>
        </head>
        <body>
            <h2>Hello on login page</h2>
            <form action="" method="POST">
                <label>Name</label>
                <input type="text" name="Name" required>
                </br></br>
                <label>Email</label>
                <input type="email" name="Email" required>
                </br></br>
                <label>Password</label>
                <input type="password" name="Password" required>   
                </br></br> 
                <button type="submit" name="submit">register</button>            
            </form>
            </br></br>
            <p>Are you have an account?<a href="login.php">Login here</a></p>
        </body>
    </html>
<?php } else {
    $latter="";
    if ($_SERVER["REQUEST_METHOD"]=="POST"){
        $name=validateData($_POST["Name"]);
        $email=validateData($_POST["Email"]);
        $password=password_hash(validateData($_POST["Password"]),PASSWORD_BCRYPT);

        $sql="INSERT INTO users(Name,Email,Password)
            VALUES('$name','$email','$password')";

        $result= $connection->query($sql);

        if ($result==true){
            header("location:login.php?statusCode=201");
        }else{
            echo "faile";
        }           
    }

}

?>