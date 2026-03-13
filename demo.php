<?php
$servername="localhost";
$username="root";
$password="";
$dbname="mydata";

$conn=new mysqli($servername, $username, $password,$dbname);
if($conn->connect_error){
    die("connection failed:".$conn->connect_error);
}
else{
    echo"connected successfully!";
}

$sql=" INSERT INTO students(ROLLNO,NAME,MARKS,CITY) VALUES(104,'TAMANNA',92,'SAMALKHA')";

if($conn->query($sql)===TRUE){
echo"Data inserted successfully";
}else{
    echo"error inserting data!";
}
$conn->error;
$conn->close();
?>