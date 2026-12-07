<?php 
     
//unchartedwatersb = dos 
//unchartedwatersc = nes
//unchartedwatersd = gen

$servername="localhost";
//$servername="%waters";
$username = "webUser1";
$password = "watersWeb";
//$dbName = "unchartedWatersb";
$dbName = "accessHelper1a";

$DBusername='doadmin';
$DBpassword='AVNS_WwsD_QdncGwpF8pHkut';
//$DBName='defaultdb';
$DBName='accessHelper1a';
$DBservername='db-mysql-tor1-92147-do-user-47435575-0.j.db.ondigitalocean.com';
//$DBport='8080';
$DBport='25060';

$conn = new mysqli($DBservername,$DBusername,$DBpassword,$DBName,$DBport);


//$conn = new mysqli($servername,$username,$password,$dbName);
$returnValue=false;
if ($conn->connect_error)
    {
       // echo "</br>connect false";
    }
    else 
        {
            //echo "</br>connect true";
           $returnValue=true;
        }

return $returnValue;

?>