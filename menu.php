<?php
if(isset($_POST['choice'])){
    $choice=$_POST['choice'];
    switch($choice){
             case "insert":
            header("location:insert.php");
            exit;

            case "view":
            header("location:view.php");
            exit;

            case "update":
            header("location:update.php");
            exit;

            case "sort":
            header("location:sort.php");
            exit;

            case "delete":
            header("location:delete.php");
            exit;

            case "find":
            header("location:find.php");
            exit;

            default:
            echo"INVALID CHOICE! please choose a valid option:)";
            

    }
}
?>