<?php
include"db.php";
?>
<h2>SORT DATA IN TABLE</h2>
<form method="POST">
    ROLLNO:<input type="text" name="roll"><br><br>
    NAME:<input type="text" name="name"><br><br>
    MARKS:<input type="text" name="marks"><br><br>
    CITY:<input type="text" name="city"><br><br>
    <!-- <button name="sort">SORT</button> -->
    <input type="submit" name="sort" value="sort"><br>
    </form>
    <?php
    if(isset($_POST['sort'])){
        $result=mysqli_query($conn, "SELECT * from students ORDER BY NAME");
        if($result->num_rows>0){
        ?>
        <h4>SORTED RECORDS---></h4>
        <table border="1" cellpadding="10" bgcolor="beige">
        <tr><th>Roll no</th><th>Name</th><th>Marks</th><th>City</th></tr>
        <?php
        while($row=$result->fetch_assoc()){
        echo "<tr><td>".$row['ROLLNO']."</td><td>".$row['NAME']."</td><td>".$row['MARKS']."</td><td>".$row['CITY']."</td></tr>";
        }
        }
    }
        ?>
        