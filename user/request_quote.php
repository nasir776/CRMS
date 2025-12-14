<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Quote</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 60%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .btn-clear {
            background: #ccc;
        }
        .btn-submit {
            background: #009688;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">Request a Quote</div>
        <p>Please click below mention services of your interest to receive quotation for the same:</p>
        <form method="post">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required value="<?php echo $fetch['username']; ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?php echo $fetch['email']; ?>">
            </div>
            <div class="form-group">
                <label>Contact No</label>
                <input type="text" name="contact" required value="<?php echo $fetch['contact']; ?>">
            </div>
            <div class="form-group">
                <label>Company</label>
                <input type="text" name="company">
            </div>
            <div class="form-group">
                <label>Service Required</label>
                <textarea name="service" required></textarea>
            </div>
            <div class="form-group">
                <label>Query</label>
                <textarea name="query" required></textarea>
            </div>
            <div class="form-actions">
                <button type="reset" class="btn btn-clear">Clear Form</button>
                <button type="submit" class="btn btn-submit">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>
