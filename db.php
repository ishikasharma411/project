        <?php
        $conn=new mysqli("localhost","root","","mydata");
        if($conn->connect_error){
        die("connection failed:".$conn->connect_error);
     }
       else{
         echo"connected successfully!<br>";
        }
        ?>