<?php
include"db.php";
?>
<h2>FIND DATA IN TABLE</h2>
<form method="POST">
    ROLLNO:<input type="text" name="roll"><br><br>
    <button name="find">FIND</button>
    </form>
    <?php
    if(isset($_POST['find'])){
        $result=mysqli_query($conn, "SELECT * FROM students WHERE ROLLNO=$_POST[$roll]");
        if($result->num_rows>0){
        while($row=$result->fetch_assoc()){
        echo "Roll No :".$row['ROLLNO'].", Name :".$row['NAME'].",Marks :".$row['MARKS']."City :".$row['CITY']."<br>";
        }
        }
    }
    ?>