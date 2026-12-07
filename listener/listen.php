<?php 

    //echo 'The Listener';
    $requestId=$_GET["requestId"];
    $response=$_GET["response"];

    if(isset($requestId) && isset($response))
        {
            include 'php/connect.php';
            switch($response)
                {
                    case('approve'):
                        {
                            echo "This should approve $requestId";
                            echo "You can close this browser window now";
                            $inputStatus='approved';
                            $stmt=$conn->prepare("update request2 set requestStatus=? where requestId=?");
                            $stmt->bind_param("si",$inputStatus,$requestId);
                            $stmt->execute();

                            $stmt=$conn->prepare("delete from requests where requestId=?");
                            $stmt->bind_param("i",$requestId);
                            $stmt->execute();
                            break;
                        }
                    case('reject'):
                        {
                            echo "This should reject $requestId";
                            echo "You can close this browser window now";
                            $inputStatus='rejected';
                            $stmt=$conn->prepare("update request2 set requestStatus=? where requestId=?");
                            $stmt->bind_param("si",$inputStatus,$requestId);
                            $stmt->execute();

                             $stmt=$conn->prepare("delete from requests where requestId=?");
                            $stmt->bind_param("i",$requestId);
                            $stmt->execute();
                            break;
                        }
                    case('needinfo'):
                        {
                            echo "This should needinfo $requestId";
                            echo "You can close this browser window now";
                            $inputStatus='needinfo';
                            $stmt=$conn->prepare("update request2 set requestStatus=? where requestId=?");
                            $stmt->bind_param("si",$inputStatus,$requestId);
                            $stmt->execute();

                             $stmt=$conn->prepare("delete from requests where requestId=?");
                            $stmt->bind_param("i",$requestId);
                            $stmt->execute();
                            break;
                        }
                }

        }


    



?>