<!DOCTYPE html>
<html>
<head>
    <title>Submitted Info</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="output">
    <h2>Submitted Information</h2>

    <p><strong>Name:</strong> <?php echo $_POST['name']; ?></p>
    <p><strong>Email:</strong> <?php echo $_POST['email']; ?></p>
    <p><strong>Phone:</strong> <?php echo $_POST['phone']; ?></p>
    <p><strong>Gender:</strong> <?php echo $_POST['gender']; ?></p>
    <p><strong>Address:</strong> <?php echo nl2br($_POST['address']); ?></p>

    <h3 style="text-align:center; color:green;">✔ Submission Successful!</h3>
</div>
</body>
</html>