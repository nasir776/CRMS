<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit a Ticket</title>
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
        .form-group input, .form-group textarea, .form-group select {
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
        <div class="header">Submit a Ticket</div>
        <form method="post">
            <div class="form-group">
                <label>Detail Subject</label>
                <input type="text" name="subject" required>
            </div>
            <div class="form-group">
                <label>Task Type</label>
                <select name="task_type" required>
                    <option value="Task 1">Task 1</option>
                    <option value="Task 2">Task 2</option>
                    <option value="Task 3">Task 3</option>
                </select>
            </div>
            <div class="form-group">
                <label>Priority</label>
                <select name="priority" required>
                    <option value="Important">Important</option>
                    <option value="Urgent">Urgent</option>
                    <option value="Non-Urgent">Non-Urgent</option>
                    <option value="Question">Question</option>
                </select>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required></textarea>
            </div>
            <div class="form-actions">
                <button type="reset" class="btn btn-clear">Clear Form</button>
                <button type="submit" class="btn btn-submit">Send</button>
            </div>
        </form>
    </div>
</body>
</html>
