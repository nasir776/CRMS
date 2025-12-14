<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #6e7dff, #1e3c72);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        form {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            padding: 30px;
            text-align: center;
        }

        form h3 {
            margin-bottom: 20px;
            color: #333;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        form h3 span {
            color: #ff4081;
            font-size: 32px;
        }

        .input-box {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-box-label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
            font-weight: 600;
        }

        .input-box input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .input-box input:focus {
            border-color: #6e7dff;
        }

        .input-box input[type="submit"] {
            background: #6e7dff;
            color: #fff;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            border: none;
            padding: 15px 25px;
            border-radius: 6px;
            font-size: 16px;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .input-box input[type="submit"]:hover {
            background-color: #ff4081;
            transform: scale(1.05);
        }

        .input-box input[type="submit"]:active {
            transform: scale(1);
        }

        .error-message {
            color: #ff4081;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: capitalize;
        }

        .input-box input[type="email"], .input-box input[type="password"] {
            background: #f9f9f9;
            border: 2px solid #ccc;
        }

        .input-box input[type="email"]:focus, .input-box input[type="password"]:focus {
            border-color: #6e7dff;
        }

    </style>
</head>
<body>
    <?php
    $checker="";
    if(isset($_POST['submit']))
    {
        $email=$_POST['email'];
        $password=$_POST['password'];

        if($email=="nasir@gmail.com" && $password=="12345" || $email=="risan@gmail.com" && $password=="12235" )
        {
            session_start();
            $_SESSION['email']=$_POST['email'];
           header("location:dashboard.php");
        }
        else{
            $checker="invalid email and password ";
        }
    }
    ?>
    <form method="post">
        <h3>ad<span style="color:red; font-size:28px;">m</span>in</h3>
        <div class="input-box">
            <label class="input-box-label">email</label>
            <input type="email" autocomplete name="email">
        </div>
        <div class="input-box">
            <label class="input-box-label">password</label>
            <input type="passwords" autocomplete name="password">
        </div>
        <div>
            <p style="color:red; text-transform:capitalize; font-size: 14px;"><?php echo $checker;?></p>
        </div><br>
        <div class="input-box">
            <input type="submit" name="submit" value="login">
        </div>
    </form>
    
</body>
</html>