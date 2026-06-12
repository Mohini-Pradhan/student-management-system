<?php
    $students=[
    ["id"=>1,"name"=>"Mohini","age"=>25,"marks"=>99],
    ["id"=>2,"name"=>"Rohan","age"=>30,"marks"=>80],
    ["id"=>3,"name"=>"Priya","age"=>26,"marks"=>89],
    ["id"=>4,"name"=>"Lyra","age"=>20,"marks"=>96],
    ["id"=>5,"name"=>"Atlas","age"=>25,"marks"=>77],
    ["id"=>6,"name"=>"Sky","age"=>25,"marks"=>90],
    ["id"=>7,"name"=>"Riddhi","age"=>28,"marks"=>83],
    ["id"=>8,"name"=>"Vihaan","age"=>27,"marks"=>98],
    ["id"=>9,"name"=>"Reyansh","age"=>25,"marks"=>87],
    ["id"=>10,"name"=>"Aryan","age"=>29,"marks"=>88],
    ];

    $action=$_GET["action"]?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
</head>
<body>
    <h1>Student Management System</h1>
    
    <a href="index.php?action=show">Show Students</a> |
    <a href="index.php?action=topper">Topper</a> |
    <a href="index.php?action=average">Average Marks</a>

    <hr>

<form method="get">
    <input type="hidden" name="action" value="search">
    <input type="text" name="name" placeholder="Enter Student Name">
    <button type="submit" value="Search"></button>
</form>
<hr>
<?php
    if($action == "show"){
        echo "<table border='1' cellpadding='10' align=center>";
        echo"<tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Marks</th>
             </tr>";

        foreach($students as $student){
            echo "<tr>";
            echo "<td>".$student["id"]."</td>";
            echo "<td>".$student["name"]."</td>";
            echo "<td>".$student["age"]."</td>";
            echo "<td>".$student["marks"]."</td>";
            echo "</tr>";
        }      

        echo "</table>";
    }

    elseif($action == "search"){
        $search =$_GET["name"]??"";
        $found = false;
         
        foreach($students as $student){
            if(strtolower($student["name"]) == strtolower($search)){
                echo "<h3> Student Found </h3>";

                echo "Id: ".$student["id"]."<br>";
                echo "Name: ".$student["name"]."<br>";
                echo "Age: ".$student["age"]."<br>";
                echo "Marks: ".$student["marks"]."<br>";

                $found = true;
            }
        }
        if(!$found){
            echo "Student Not Found";
        }
    }

    elseif($action == "topper"){
        $topper = $students[0];

        foreach($students as $student){

            if($student["marks"] > $topper["marks"]){
                $topper = $student;
            }
        }
        
        echo "<h3> Topper Student </h3>";
        echo "Name : ". $topper["name"]."<br>";
        echo "Marks : ".$topper["marks"];
    }
    elseif($action == "average"){
        $total = 0;

        foreach($students as $student){
            $total +=$student["marks"];
        }

        $average = $total / count($students);

        echo "<h3> Average Marks </h3>";
        echo $average;
    }

?>

</body>
</html>