<?php
session_start();
if(!isset($_SESSION['name'])){
    include_once("header.php");
}
else{
    include_once("headerAdmin.php");
}
?>
    
</body>
</html>