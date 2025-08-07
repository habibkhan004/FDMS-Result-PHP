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
    $dict=$_POST["dict"];
    $read=$_POST["read"];
    $dict=$_POST["dict"]
    $total=$_POST["total"];
    $pos=$_POST["pos"];
    $obtain=$english+$urdu+$maths+$naz+$dict+$read;
    $per= ($obtain/$total* 100);

    $query = "INSERT INTO `prep` (`name`, `father_name`, `class`, `roll_no`, `english`, `urdu`, `maths`, `nazira`, `english_reading`, `urdu_reading`, `total_marks`, `obtain_marks`, `percentage`, `position`) VALUES ('$name','$father','$class','$roll','$english','$urdu','$maths','$naz','$dict','$read','$total','$obtain','$per','$pos')";
    
    
        $execQuery = mysqli_query($db, $query) or die(mysqli_error($db));

        echo '<script type="text/JavaScript">  
        document.write("<h3>Result added successfully</h3>"); 
        </script>';
    
?>