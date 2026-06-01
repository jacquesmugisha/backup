<?php
$host="localhost";
$user="root";
$pass="";
$db="Motion_db";
$conn=mysqli_connect($host,$user,$pass,$db);
if($conn){
    echo"connection successfull";
}
else{
    echo "connection failed";
}
$data=json_decode(file_get_contents("php://input"),true);
if($data){
    $distance=$data["moisture"];
    $insert=mysqli_query($conn,"insert into moisture(moisture_level) values('$distance')");
if($insert){
    echo "data inserted succefull";
}
else{
    echo"failed to fetch data";
}
    }
    else{
        echo"no data recieved from esp32";
    }
?>
