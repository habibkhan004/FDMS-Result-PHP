<?php
    require_once("config.php");

    $name=$_POST["name"];
    $father=$_POST["father"];
    $class=$_POST["class"];
    $roll=$_POST["roll"];
    $english=$_POST["english"];
    $urdu=$_POST["urdu"];
    $islamiat=$_POST["islamiat"];
    $maths=$_POST["maths"];
    $gk=$_POST["gk"];
    $naz=$_POST["naz"];
    $dict=$_POST["dict"];
    $read=$_POST["read"];
    $total=$_POST["total"];
    $pos=$_POST["pos"];
    $obtain=$english+$urdu+$islamiat+$maths+$gk+$naz+$dict+$read;
    $per= ($obtain/$total* 100.00);

    $query = "INSERT INTO `2nd` (`name`, `father_name`, `class`, `roll_no`, `english`, `urdu`,`islamiat`, `maths`,`gen_know`, `nazira`, `english_reading`, `urdu_reading`, `total_marks`, `obtain_marks`, `percentage`, `position`) VALUES ('$name','$father','$class','$roll','$english','$urdu','$islamiat','$maths','$gk','$naz','$dict','$read','$total','$obtain','$per','$pos')";
    
    
        $execQuery = mysqli_query($db, $query) or die(mysqli_error($db));

        echo '<script type="text/JavaScript">  
        document.write("<h3>Result added successfully</h3>"); 
        </script>';
    
?>