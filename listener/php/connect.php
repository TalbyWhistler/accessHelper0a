<?php 
     
//unchartedwatersb = dos 
//unchartedwatersc = nes
//unchartedwatersd = gen
/*
$DBservername="localhost";
//$servername="%waters";
$DBusername = "webUser1";
$DBpassword = "watersWeb";
//$dbName = "unchartedWatersb";
$DBName = "accessHelper1a";
*/
//username = doadmin
//password = AVNS_WwsD_QdncGwpF8pHkut hide
//host = db-mysql-tor1-92147-do-user-47435575-0.j.db.ondigitalocean.com
//port = 25060
//database = defaultdb
//sslmode = REQUIRED


$DBusername='doadmin';
$DBpassword='AVNS_WwsD_QdncGwpF8pHkut';
//$DBName='defaultdb';
$DBName='accessHelper1a';
$DBservername='db-mysql-tor1-92147-do-user-47435575-0.j.db.ondigitalocean.com';
//$DBport='8080';
$DBport='25060';

//$conn = new mysqli($DBservername,$DBusername,$DBpassword,$DBName);
$conn = new mysqli($DBservername,$DBusername,$DBpassword,$DBName,$DBport);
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