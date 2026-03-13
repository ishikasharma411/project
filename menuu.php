<html>
    <head>
        <h1>MENU DRIVEN PROGRAM</h1>
    </head>
    <body>
        <table cellspacing="10" bgcolor="antiquewhite">
        <form method="POST">
           <tr><td>ROLLNO:</td><td><input type="text" name="roll"></td></tr>
            <tr><td>NAME:</td><td><input type="text" name="name"></td></tr>
            <tr><td>MARKS:</td><td><input type="text" name="marks"></td></tr>
            <tr><td>CITY:</td><td><input type="text" name="city"></td></tr>
            <tr>
            <td><button name="choice" value="1">INSERT</button>
            <button name="choice" value="2">VIEW</button>
            <button name="choice" value="3">UPDATE</button></td>
            <td>
            <button name="choice" value="4">SORT</button>
            <button name="choice" value="5">DELETE</button>
            <button name="choice" value="6">FIND</button></td>
            </tr>
        </form>
        </table>
        <?php

        $servername="localhost";
        $username="root";
        $password="";
        $dbname= "mydata";
        
        $conn=new mysqli($servername, $username, $password, $dbname);
        if($conn->connect_error){
        die("connection failed:".$conn->connect_error);
     }
       else{
         echo"connected successfully!<br>";
        }
        if(isset($_POST['choice'])){
            $choice=$_POST['choice'];
            $roll=$_POST['roll'];
            $name=$_POST['name'];
            $marks=$_POST['marks'];
            $city=$_POST['city'];

            switch($choice){
                case 1:
                    mysqli_query($conn,"INSERT INTO students(ROLLNO,NAME,MARKS,CITY)VALUES($roll,'$name',$marks,'$city')");
                    echo"DATA INSERTED";
                    break;

                    case 2:
                    $result=mysqli_query($conn,"SELECT * FROM students");
                    if($result->num_rows>0){
                        ?>

                        <table border="1" cellspacing="10" bgcolor="beige">
                            <tr><th>Roll no</th><th>Name</th><th>Marks</th><th>City</th></tr>
                        
                        
                        <?php
                    while($row=$result->fetch_assoc()){
                        echo "<tr><td>".$row['ROLLNO']."</td><td>".$row['NAME']."</td><td>".$row['MARKS']."</td><td>".$row['CITY']."</td></tr>";
                    }
                    ?>
                    </table>
                    <?php
                    }
                        break;

                        case 3:
                    mysqli_query($conn,"UPDATE students SET ROLLNO=$roll, NAME='$name', MARKS=$marks,CITY='$city' WHERE ROLLNO=$roll");
                    echo"DATA UPDATED";
                    break;
                    
                    case 4:
                        $result=mysqli_query($conn, "SELECT * from students ORDER BY NAME");
                        if($result->num_rows>0){
                            ?>
                            <table border="1" cellpadding="10" bgcolor="beige">
                                <tr><th>Roll no</th><th>Name</th><th>Marks</th><th>City</th></tr>
                            <?php
                    while($row=$result->fetch_assoc()){
                        echo "<tr><td>".$row['ROLLNO']."</td><td>".$row['NAME']."</td><td>".$row['MARKS']."</td><td>".$row['CITY']."</td></tr>";
                    }
                    ?>
                    </table>
                    <?php
                    }
                    
                        
                    break;
                         
                    case 5:
                    mysqli_query($conn,"DELETE FROM students WHERE ROLLNO=$roll");
                    echo"DATA DELETED";
                    break;

                    case 6:
                        $result=mysqli_query($conn, "SELECT * FROM students WHERE ROLLNO=$roll");
                        if($result->num_rows>0){
                    while($row=$result->fetch_assoc()){
                        echo "Roll No :".$row['ROLLNO'].", Name :".$row['NAME'].",Marks :".$row['MARKS']."City :".$row['CITY']."<br>";
                    }
                    }
                        break;
                    }
                    
            }
        ?>
        </body>
        </html>

