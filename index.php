<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="shortcut icon" href="FB_IMG_1701694581059.jpg" type="image/x-icon">
    <link rel="stylesheet" href="stylesheets/style.css">
    <style>
        body{
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background-image: url(FB_IMG_1701694581059.jpg);
    backdrop-filter: blur(14px);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
}
    </style>
</head>
<body>
    <div class="login">

    
    <form action="admin.php">
            <h2>Login</h2>
            <img class="img" src="FB_IMG_1701694581059.jpg" alt="Logo">
        <label for="Name">Name</label>
        
        <input type="text" class="txt" name="Name" id="name" required><br>
        <label for="password">Password</label>
        
        <input type="password" class="txt" name="password" id="pass" required><br>
        <input type="submit" value="Login" class="btn" onclick="login()">
        
    </form>
    
</div>

<script src="index.js"></script>
</body>
</html>