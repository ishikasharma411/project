<?php
include"db.php";
?>
<h2>UPDATE DATA IN TABLE</h2>
<form method="POST">
    ROLLNO:<input type="text" name="roll"><br><br>
    NAME:<input type="text" name="name"><br><br>
    MARKS:<input type="text" name="marks"><br><br>
    CITY:<input type="text" name="city"><br><br>
    <button name="update">UPDATE</button>
    </form>
    <?php
    if(isset($_POST['update'])){
        mysqli_query($conn,"UPDATE students SET ROLLNO=$_POST[$roll], NAME='$_POST[$name]', MARKS=$_POST[$marks],CITY='$_POST[$city]' WHERE ROLLNO=$_POST[$roll]");
        echo"DATA UPDATED";
    }
    ?>