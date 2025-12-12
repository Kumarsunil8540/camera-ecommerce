<?php
$hostName="localhost";
$username="root";
$password=null;
$databaseName="wedding_management";

try{
    $conn= new PDO("mysql:host=$hostName;dbname=$databaseName",$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}
catch(PDOEXCEPTION $err){
    echo "connection fail";
}

?>
