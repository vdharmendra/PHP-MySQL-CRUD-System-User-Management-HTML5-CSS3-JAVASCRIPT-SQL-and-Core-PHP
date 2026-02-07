<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <!-- CSS LINK -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- MAIN AREA SECTION -->
    <div class="wrapper">
        <div class="form-wrapper">
            <h1>Add User</h1>
            <form action="action.php" method="POST">
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" id="email" placeholder="email" required>
                <input type="number" name="phone" id="phone" placeholder="phone" required>
                <textarea name="address" id="address" placeholder="Address" required></textarea>
                <div class="btn-box">
                    <button type="submit" class="btn" name="add">Submit</button>
                    <a href="index.php" class="btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
</body>
</html>