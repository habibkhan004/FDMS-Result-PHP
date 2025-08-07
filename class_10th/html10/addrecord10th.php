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
    $physics=$_POST["physics"];
    $chemistry=$_POST["chemistry"];
    $bio=$_POST["bio"];
    $mq=$_POST["mq"];
    $total=$_POST["total"];
    $pos=$_POST["pos"];
    $obtain=$english+$urdu+$islamiat+$maths+$physics+$chemistry+$bio+$ps+$mq;
    $per= ($obtain/$total* 100.00);

    $query = "INSERT INTO `10th` (`name`, `father_name`, `class`, `roll_no`, `english`, `urdu`,`islamiat`,`ps`, `maths`,`physics`,`chemistry`, `bio`, `mq`,`total_marks`, `obtain_marks`, `percentage`, `position`) VALUES ('$name','$father','$class','$roll','$english','$urdu','$islamiat','$ps','$maths','$physics','$chemistry','$bio','$mq','$total','$obtain','$per','$pos')";
    
    
    if(mysqli_query($db, $query))
    {
        echo "<h1>Record added successfully</h1>";
    } 
    else{
        echo "record already present for roll no ".$roll;
    }
       
       
    
?>