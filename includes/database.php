<?php

$host="localhost";
$dbname="greeting_cards";
$username="root";
$password="";

try{

$conn=new PDO("mysql:host=$host;dbname=$dbname",$username,$password);
$conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e){

echo "Database Error: ".$e->getMessage();

}