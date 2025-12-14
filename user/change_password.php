<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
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
        div{
        	padding: 20px;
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
            background-color: red;
            border-radius: 2px;
            color: black;
            padding: 7px 0px;
            transition: all 1s linear;
            text-transform: capitalize;
        }
        input[type='submit']:hover{
            background: ghostwhite;
        }
        h1{
        	text-align: center;
        	background-color: darkgray;
        	padding: 10px;
        }
	</style>
</head>
<body>
	<h1>Change Password</h1>
	<form>
        <div>
            <label for="current_password">Current Password</label>
            <input type="password" name="current_password" id="current_password">
        </div>

        <div>
            <label for="new_password">New Password</label>
            <input type="password" name="new_password" id="new_password">
        </div>
        <div>
            <label for="con_password">Confirm Password</label>
            <input type="password" name="con_password" id="con_password">
        </div>
        <div>
            <input type="submit" name="submit" value="Change Paasword">
        </div>


    </form>
</body>
</html>