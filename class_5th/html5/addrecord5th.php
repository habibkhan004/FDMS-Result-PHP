<?php
    require_once("config.php");

    $name=$_POST["name"];
    $father=$_POST["father"];
    $class=$_POST["class"];
    $roll=$_POST["roll"];
    $english=$_POST["english"];
    $urdu=$_POST["urdu"];
    $islamiat=$_POST["islamiat"];
    $ps=$_POST["ps"];
    $maths=$_POST["maths"];
    $sci=$_POST["sci"];
    $gra=$_POST["gra"];
    $naz=$_POST["naz"];
    $dict=$_POST["dict"];
    $read=$_POST["read"];
    $total=$_POST["total"];
    $pos=$_POST["pos"];
    $obtain=$english+$urdu+$islamiat+$maths+$sci+$naz+$dict+$read+$ps+$gra;
    $per= ($obtain/$total* 100.00);

    $query = "INSERT INTO `5th` (`name`, `father_name`, `class`, `roll_no`, `english`, `urdu`,`islamiat`,`ps`, `science`,`maths`,`grammer`, `nazira`, `dictation`, `reading`, `total_marks`, `obtain_marks`, `percentage`, `position`) VALUES ('$name','$father','$class','$roll','$english','$urdu','$islamiat','$ps','$sci','$maths','$gra','$naz','$dict','$read','$total','$obtain','$per','$pos')";
    
    
    if(mysqli_query($db, $query))
    {
        echo "<h3>Record added successfully</h3>";
    } 
    else{
        echo "record already present for roll no ".$roll;
    }
       
        // echo '<script type="text/JavaScript">  
        // document.write("<h3>Result added successfully</h3>"); 
        // </script>';
    
?>