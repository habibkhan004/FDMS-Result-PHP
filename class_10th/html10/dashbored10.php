<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FDMS</title>
    <link rel="shortcut icon" href="FB_IMG_1701694581059.jpg" type="image/x-icon">

    <link rel="stylesheet" href="stylesheets/dashboared.css">
</head>

<body>

    <div class="container">

        <nav class="navbar">
            <h2>FDMS</h2>
           


        </nav>
    </div>

    <div class="text">
        <h3>Your Admin Dashboard</h3>
        <p>You Can Add  Class 10th Record here </p>
    </div>
    <div class="box">
        
            <form action="addrecord10th.php" method="POST">
    <div class="main">
           
        <p>Add Record</p>
        <hr>
        <hr>
        <img class="img" src="FB_IMG_1701694581059.jpg" alt="">
        <label for="name">Student Name</label>
        <input type="text" name="name" id="  name" placeholder="" required>
        <label for="name"> Father Name</label>
        <input type="text" name="father" id="  fname" placeholder="" required>
        <label for="name">Class</label>
        <input type="text" name="class" id="class" placeholder="">
        <label for="name">Roll No</label>
        <input type="text" name="roll" id="  roll No" placeholder="" required>
        <label for="name">English</label>
        <input type="number" name="english" id="eng" placeholder="" required>
        <label for="name">Urdu</label>
        <input type="number" name="urdu" id=" urdu" placeholder="" required>
        <label for="name">Islamiat</label>
        <input type="number" name="islamiat" id="islamiat" placeholder="" required>
        <label for="name">PS</label>
        <input type="number" name="ps" id="ps" placeholder="" required>
        <label for="name">maths</label>
        <input type="number" name="maths" id="ps" placeholder="" required>
        <label for="name">Physics</label>
        <input type="number" name="physics" id="physics" placeholder="" required>
        <label for="name">Chemistry</label>
        <input type="number" name="chemistry" id="chemistry" placeholder="" required>
        <label for="name">Biology</label>
        <input type="number" name="bio" id="bio" placeholder="" required>
        <label for="name">M.Q</label>
        <input type="number" name="mq" id="mq" placeholder="" required>
        <label for="name">Position</label>
        <input type="text" name="pos" id="pos" placeholder="" required>
        <label for="name">Total Marks</label>
        <input type="number" name="total" id="total" placeholder="" required>

        <input class="btn" id="bt" type="submit" value="Update Record" onsubmit="record()">
        <input class="btn" type="button" value="Back To Home" onclick="window.location.href= 'admin10.php'">
    </div>
</form>
</div>

<script >
    function record() {
     document.write("<h3 align=center>Record added successfully</h3>");
    }

</script>
</body>

</html>