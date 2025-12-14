<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style type="text/css">
        *{
            padding: 0px;
            margin: 0px;
            box-sizing: border-box;
            background-color: whitesmoke;
            
        }
        form{
            position: absolute;
            top: 50%;
            left: 50%;
            background: FFF2F2;
            transform: translate(-50%, -50%);
            box-shadow: 0px 5px 15px rgba(0,0,0,1.0);
            padding: 50px 20px;
            border-top-right-radius: 10px;
            border-top-left-radius: 10px;
        }

         input{
            width: 100%;
            color: black;
            padding: 5px;
            border: 1px solid black;
         }

        label{
            color: black;
            text-transform: capitalize;
            
        }

        input[type='submit']{
            background-color: blue;
            border-radius: 2px;
            color: ghostwhite;
            padding: 7px 0px;
            transition: all 1s linear;
            text-transform: capitalize;
        }
        input[type='submit']:hover{
            background: ghostwhite;
        }
        p{
            margin-top: 4px;
            color: black;
        }
    </style>
</head>
<body>
    <form method="POST">
        <div>
            <label for="name">username</label>
            <input type="text" name="username" id="name">
        </div>

        <div>
            <label for="email">email</label>
            <input type="email" name="email" id="email">
        </div>
        <div>
            <label for="contact">Contact</label>
            <input type="text" name="contact" id="contact">
        </div>

        <div>
            <label for="password">password</label>
            <input type="password" name="password" id="password">
        </div>

        <div>
            <label for="cpassword">confirm password</label>
            <input type="password" name="cpassword" id="cpassword">
        </div>

        <div>
            <input type="submit" name="submit" value="register">
        </div>

        <div>
            <p>I have a already account ? <a href="login.php"> sign in </a></p>
        </div>
    </form>
</body>
</html>

<?php
include 'connection.php';

if(isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cpassword = mysqli_real_escape_string($conn, $_POST['cpassword']);

    // Check if email already exists
    $select = "SELECT * FROM register WHERE email='$email'";
    $query = mysqli_query($conn, $select);
    $rows = mysqli_num_rows($query);

    if($rows > 0) {
        echo "Email already registered. Please use a different email.";
    } else {
        if($password === $cpassword) {
            // Storing password in plain text (Not Secure)
            $insert = "INSERT INTO register (username, email, password) VALUES ('$username', '$email', '$password')";
            $query1 = mysqli_query($conn, $insert);

            if($query1) {
                echo "Registration Successful!";
            } else {
                echo "Database error: " . mysqli_error($conn);
            }
        } else {
            echo "Passwords do not match!";
        }
    }
}
?>


