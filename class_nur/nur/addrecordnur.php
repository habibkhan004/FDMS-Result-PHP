<?php
    require_once("config.php");

    $name=$_POST["name"];
    $father=$_POST["father"];
    $class=$_POST["class"];
    $roll=$_POST["roll"];
    $english=$_POST["english"];
    $urdu=$_POST["urdu"];
    $maths=$_POST["maths"];
    $naz=$_POST["naz"];
    $read=$_POST["read"];
    $total=$_POST["total"];
    $pos=$_POST["pos"];
    $obtain=$english+$urdu+$maths+$naz+$read;
    $per= ($obtain/$total* 100.00);

    $query = "INSERT INTO `nur`(`name`, `father_name`, `class`, `roll_no`, `english`, `urdu`, `maths`, `nazira`, `reading`, `total_marks`, `obtain_marks`, `percentage`, `position`) VALUES ('$name','$father','$class','$roll','$english','$urdu','$maths','$naz','$read','$total','$obtain','$per','$pos')";
        $execQuery = mysqli_query($db, $query) or die(mysqli_error($db));

        echo '<script type="text/JavaScript">  
        document.write("<h3>Result added successfully</h3>"); 
        </script>';
    
?>