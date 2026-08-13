<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

    <div class="wrapper">
        <div class="form-wrapper"></div>
            <h1>Add User</h1>
            <form methods="POST" action="action.php">
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="Phone" required>
                <textarea name"address" placeholder="Address" required></textarea>
                <div class="btn-box">
                    <button type"submit" class="btn" name="add">Submit</button>
                    <a href="index.php" class="btn">Cancel</a>
            </form> 
        </div>
    </div>
    
</body>
</html> 