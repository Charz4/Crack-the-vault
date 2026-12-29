<?php
$host="localhost";
$port="5432";
$dbname="ctv";   //short for crack the vault..name it as u wish
$user="postgres";
$passwd="123";  //write the password that u use in your postgres


try{
    $unganisha= new PDO("pgsql:host=$host;dbname=$dbname;port=$port; ", $user, $passwd);
    
}catch(PDOException $e){
    echo" connection failed:".$e->getMessage();
}

?>
