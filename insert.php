<?php
include"db.php";
?>
<h2>INSERT DATA IN TABLE</h2>
<form method="POST">
    ROLLNO:<input type="text" name="roll"><br><br>
    NAME:<input type="text" name="name"><br><br>
    MARKS:<input type="text" name="marks"><br><br>
    CITY:<input type="text" name="city"><br><br>
    <button name="insert">INSERT</button>
    </form>
    <?php
    if(isset($_POST['insert'])){
    mysqli_query($conn,"INSERT INTO students VALUES(($_POST[$roll]),'($_POST[$name])',($_POST[$marks]),'($_POST$city])')");
    echo"DATA INSERTED";
    }
    ?>