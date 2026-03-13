<?php
$servername="localhost";
$username="root";
$password="";
$dbname="myserver";
$conn=new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    die("connection failed:".$conn->connect_error);
}
else{
    echo"connected successfully!";
}

// $sql=" CREATE TABLE ISHIKA22(ROLL_NO INT PRIMARY KEY, Iname VARCHAR(20), ADRESS VARCHAR(20))";
// //execution
// mysqli_query($conn, $sql);

// if($conn->query($sql)===TRUE){
// echo"table created successfully";
// }else{
//     echo"error creating table!";
// }
// $sql=" INSERT INTO ISHIKA22(ROLL_NO,Iname,ADRESS) VALUES(106,'ISHIKA','PANIPAT')";

// if($conn->query($sql)===TRUE){
// echo"Data inserted successfully";
// }else{
//     echo"error inserting data!";
// }

$sql=" INSERT INTO ISHIKA22(ROLL_NO,Iname,ADRESS) VALUES(109,'MANSI','DELHI')";

if($conn->query($sql)===TRUE){
echo"Data inserted successfully";
}else{
    echo"error inserting data!";
}
$conn->error;
$conn->close();
?>