<?php

include 'classes.php';

$config = new Configuration("mysql", "employees", "root", "root");

try
{
 $oConnection = new PDO("mysql:host=$config->host;dbname=$config->dbname", $config->username, $config->password);
 //echo "Connected to $config->dbname at $config->host successfully.";
}
catch (PDOException $pe)
{
 die("Could not connect to the database $config->dbname :" . $pe->getMessage());
}

?>