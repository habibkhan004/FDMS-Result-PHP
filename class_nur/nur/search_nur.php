<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FDMS</title>
    <link rel="shortcut icon" href="FB_IMG_1701694581059.jpg" type="image/x-icon">
    <link rel="stylesheet" href="stylesheets/search.css">
</head>
<body>
        <div class="container">

                <nav class="navbar">
                    <h2>FDMS</h2>
                   
        
        
                </nav>
            </div>
        
            <div class="text">
                <h3>Your Admin Dashboard</h3>
                <p>You Can Search a Class Nurserry Record here </p>
            </div>
            <div class="box">
                    <form action="searchresult_nur.php" method="POST">
            <div class="main">
                
                <p>Search a Record</p>
                <hr>
                <hr>
                <img class="img" src="FB_IMG_1701694581059.jpg" alt="">
                <label for="name">Search Roll No</label>
                <input type="search" name="number" id="num" placeholder="Search a Roll No " required>
                <input class="btn" id="bt" type="submit" value="Search Record" >
                <input class="btn" type="button" value="Back To Home" onclick="window.location.href= 'admin_nur.php'">
            </form>
                </div>
</body>
</html>