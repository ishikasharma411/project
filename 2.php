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
// $sql="CREATE DATABASE idb";
// if($conn->query($sql)===TRUE){
// echo"Database Created successfully";
// }else{
//     echo"Error Creating Database!";
// }
// $conn->error;

// $sql="CREATE TABLE ISHIKA22(ROLL_NO INT PRIMARY KEY,Iname VARCHAR(10),ADRESS VARCHAR(20))";
// mysqli_query($conn, $sql);
// if($conn->query($sql)===TRUE){
// echo"Table CREATED successfully";
// }else{
//     echo"Error creating TABLE!";
// }
// $sql=" INSERT INTO ISHIKA22(ROLL_NO,Iname,ADRESS) VALUES(103,'TAMANNA','SAMALKHA')";

// if($conn->query($sql)===TRUE){
// echo"Data inserted successfully";
// }else{
//     echo"error inserting data!";
// }
// $conn->error;

// $sql=" UPDATE ISHIKA22 SET ADRESS='chandigarh' WHERE ROLL_NO='102'";

// if($conn->query($sql)===TRUE){
// echo"Data inserted successfully";
// }else{
//     echo"error inserting data!";
// }
// $conn->error;

//SELECT QUERY:
$result=mysqli_query($conn,"SELECT * FROM students");
    while($row=$result->fetch_assoc()){
        echo "Roll No :".$row['ROLLNO'].", Name :".$row['NAME'].", 
        Marks :".$row['MARKS']."City :".$row['CITY']."<br>";
        }

    
$conn->close();
?>
