<?php
include"db.php";
?>
<h2>DELETE DATA IN TABLE</h2>
<form method="POST">
    ROLLNO:<input type="text" name="roll"><br><br>
    <button name="delete">DELETE</button>
    </form>
    <?php
    if(isset($_POST['delete'])){
       mysqli_query($conn,"DELETE FROM students WHERE ROLLNO=$_POST[$roll]");
                    echo"DATA DELETED"; 
    }
    ?>