<?php
$serverName = "localhost"; 
$connectionInfo = array(
    "Database" => "JiwSpanDB",
    "UID" => "sa",
    "PWD" => "123456",
    "Driver" => "ODBC Driver 18 for SQL Server",
    "TrustServerCertificate" => true,
    "CharacterSet" => "UTF-8"
);

$conn = sqlsrv_connect($serverName, $connectionInfo);

if(!$conn) {
    die(print_r(sqlsrv_errors(), true));
}
?>