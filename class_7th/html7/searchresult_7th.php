<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4th Result</title>

    <style>
    
    body{
       width:100%;
       display:flex;
       justify-content: center;
       align-items:center;
       flex-direction:column;
       
       
    }

    .main{
        width:400px;
        height:70rem;
        text-align:center;
    }

   .fdms{
    display:flex;
    margin-top:10px;

   }
    
    h3{
        margin-top:15px;
    }
    .table1{
        width:75%;
        border-collapse:collapse;
        margin-top:10px;
        font-size:12px;
        font-weight:bold;
            
    }
    .table1 td,.table th{
        padding:4px 6px;
        border:1px solid #ddd;
        text-align:center;

    }
    .table1 th{
        background-color:darkblue;
        color:#ffffff;
    }
    .table2 td,.table th{
        /* padding:8px 10px; */
        border:1px solid #ddd;
        text-align:center;

    }
    .table2 th{
        background-color:darkblue;
        color:#ffffff;
        padding:10px;
    }
    .table3 td,.table th{
        padding:4px 6px;
        border:1px solid #ddd;
        text-align:left;

    }
    .table3 th{
        background-color:darkblue;
        color:#ffffff;
    }
    .table2{
        width:100%;

        margin-top:30px;
        font-size:12px;
        font-weight:bold;
        justify-content:center;
        align-items:center;
        /* height:50px; */
    }
    .table2 th{
        height:40px;
        font-size:15px;
    }
    .table2 td{
        height:30px;
        font-size:14px;
        justify-content:center;
        align-items:center;
        margin:auto;
    }
    .table1 th{
        height:40px;
        font-size:15px;
    }
    .table1 td{
        justify-content:center;
        align-items:center;
        margin:auto;
        height:30px;
        font-size:16px;
    }
    .img{
        width:70px;
        height:70px;
        margin-top:10px;
    }
    
        

    .table3{
        
       width:100%;
        /* margin-top:30px; */
        font-size:15px;
        font-weight:bolder;
        /* display:flex; */
        /* justify-content:flex-end; */
        /* align-items:center; */
        /* height:50px; */
        text-decoration:underline;


    }
    .table3 th{
        height:40px;
        font-size:15px;
    }
    .table3 td{
        height:30px;
        font-size:16px;
        justify-content:center;
        align-items:center;
        /* margin:auto; */
    }
    .table1 tbody tr:nth-child(even){
        background-color:#f5f5f5;

    }
    .table2 tbody tr:nth-child(even){
        background-color:#f5f5f5;

    }
    .table3 tbody tr:nth-child(even){
        background-color:#f5f5f5;

    }

    @media(max-width:450px){
      .table thead{
        display:none;
        width:100%;

      }
      .table tr{
        margin-bottom:15px;

      }
      .table td{
        text-align:center;
        padding:30px;
        position:relative;
      }


    }
    </style>
    </style>
</head>
<body>
    <?php 
    require_once('config.php');

    $search=$_POST["number"];

    $sql = "SELECT * FROM `7th` where roll_no = '$search' " ;
    $result = $db->query($sql);

    if($result->num_rows>0)
    {
        $row = $result->fetch_assoc();
        echo "<div align='center' class='main'>";
        echo "<div class='fdms'>";
        echo "<img align='center' class='img' src='FB_IMG_1701694581059.png'>";
        echo "<h3 align='center'> "."Falah Darain Model School Sheikhan Peshawar"."</h3>";
        echo "</div>";
        echo "<h3 align='center'>"."Annual Examination Result ".date("Y")."</h3>";
        echo "<div class='image'>";
        echo "</div>";
        echo "<table class='table1'  border='1px' align='center'  cellpadding='4' cellspacing='0'>";

        echo "<tr><td>"."Roll No"."</td><td>".$row["roll_no"]."</td></tr>";
        echo "<tr><td>"."Name"."</td><td>".$row["name"]."</td></tr>";
        echo "<tr><td>"."Father Name"."</td><td>".$row["father_name"]."</td></tr>";
        echo "<tr><td>"."Obtained Marks"."</td><td>".$row["obtain_marks"]."</td></tr>";
        echo "<tr><td>"."Class"."</td><td>"."7th"."</td></tr>";
        echo "</table>";

        echo "<table class='table2' border='1px' align='center'  cellpadding='4' cellspacing='0'>";
         
        echo "<th>"."Serial No"."</th>";
         echo "<th>"."Subjects/Papers"."</th>";
        echo "<th>"."Total Marks"."</th>";
        echo "<th>"."Obtained Marks"."</th>";
        echo "<tr><td>"."1"."</td><td>"."English"."</td><td>"."75"."</td><td>".$row["english"]."</td></tr>";
        echo "<tr><td>"."2"."</td><td>"."English Grammer"."</td><td>"."75"."</td><td>".$row["grammer"]."</td></tr>";
        echo "<tr><td>"."3"."</td><td>"."Urdu"."</td><td>"."75"."</td><td>".$row["urdu"]."</td></tr>";
        echo "<tr><td>"."4"."</td><td>"."Islamiat"."</td><td>"."75"."</td><td>".$row["islamiat"]."</td></tr>";
        echo "<tr><td>"."5"."</td><td>"."Social Study"."</td><td>"."75"."</td><td>".$row["ps"]."</td></tr>";
        echo "<tr><td>"."6"."</td><td>"."Science"."</td><td>"."75"."</td><td>".$row["science"]."</td></tr>";
        echo "<tr><td>"."7"."</td><td>"."Maths"."</td><td>"."75"."</td><td>".$row["maths"]."</td></tr>";
        echo "<tr><td>"."8"."</td><td>"."Nazira"."</td><td>"."25"."</td><td>".$row["nazira"]."</td></tr>";
        echo "<tr><td>"."9"."</td><td>"."Dictation"."</td><td>"."25"."</td><td>".$row["dictation"]."</td></tr>";
        echo "<tr><td>"."10"."</td><td>"."Reading"."</td><td>"."25"."</td><td>".$row["reading"]."</td></tr>";
         echo "</table>";

        echo "<table class='table3  align='center'  cellpadding='4' cellspacing='0'>";
        echo "<tr><td>"."Total Marks"."</td><td>".$row["total_marks"]."</td></tr>";
        echo "<tr><td>"."Obtained Marks"."</td><td>".$row["obtain_marks"]."</td></tr>";
        echo "<tr><td>"."Percentage"."</td><td>".$row["percentage"]."</td></tr>";
        echo "<tr><td>"."Position"."</td><td>".$row["position"]."</td></tr>";
       
       
        echo "</table>";
        echo "</div>";
    }
    else{
        echo "<H1>No Record Found";
    }
    ?>
  

</body>
</html>
