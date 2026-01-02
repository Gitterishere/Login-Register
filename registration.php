<?php
session_start();
if(isset($_SESSION['user'])){
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <form action="registration.php" method="post">
            <?php
            if(isset($_POST["submit"])){
                $fullName = $_POST['fullname'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $repeatPassword = $_POST['repeat_password'];

                $passwordHash = password_hash($password, PASSWORD_BCRYPT);

                $errors = [];
                if(empty($fullName) || empty($email) || empty($password) || empty($repeatPassword)){
                    array_push($errors,"All Fields Are Required");
                }
                if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
                    array_push($errors,"Enter Valid Email");
                }
                if($password !== $repeatPassword ){
                    array_push($errors,"Password does not match");
                }
                if(strlen($password)<8){
                    array_push($errors,"Password must be atleast 8 caharacters long");
                }
                require_once "db.php";
                $sql = "SELECT * FROM users WHERE email = '$email'";
                $result = mysqli_query($conn,$sql);
                $rowCount = mysqli_num_rows($result);
                if($rowCount>0){
                    array_push($errors,"Email Already Exists.");
                }
                if(count($errors)>0){
                    foreach($errors as $error){
                        echo "<div class='alert alert-danger'>$error</div>";
                    }
                }else{
                    
                    $sql = "INSERT INTO users (full_name,email,password) VALUES (?,?,?)";
                    $stmt = mysqli_stmt_init($conn);
                    $preparedStmt = mysqli_stmt_prepare($stmt,$sql);
                    if($preparedStmt){
                      mysqli_stmt_bind_param($stmt,"sss",$fullName,$email,$passwordHash);
                      mysqli_stmt_execute($stmt);
                      echo "<div class= 'alert alert-success'>User Registered Successfully</div>";  
                    }
                    else{
                        die("Something Went Wrong.");
                    }
                }
            }
            ?>
            <div class="form-group">
                <input type="text" class="form-control" name="fullname" id="" placeholder="Full Name">
            </div>
            <div class="form-group">
                <input type="email" class="form-control" name="email" id="" placeholder="Enter Email">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" id="" placeholder="Enter Password">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="repeat_password" id="" placeholder="Repeat Password">
            </div>
            <div class="form-btn btn">
                <input type="submit" class="btn btn-primary" value="Register" name="submit">
            </div>
        </form>
        <div>
            <div><p>Already Registered <a href="login.php">Login Here</a></p></div>
        </div>
    </div>
</body>
</html>