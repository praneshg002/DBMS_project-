<?php
include_once(__DIR__ . '/db.php');

if($conn){
    echo "Database Connected Successfully!";
}else{
    echo "Connection Failed!";
}
?>