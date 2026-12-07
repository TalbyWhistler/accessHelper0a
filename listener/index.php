<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listener Front</title>
</head>
<body>
    <h2>Listener test zone</h2>
    <input id="requestIn"/><button onclick="handleSubmit()">submit</button>
    <p id="outputArea0"></p>
   

    <script>
        function handleSubmit()
        {
            let value=document.getElementById("requestIn").value;
            let link0=`<a href="https://oyster-app-i86ol.ondigitalocean.app/listener/listen.php?requestId=${value}&response=approve">Approve</a>`;
            let link1=`<a href="https://oyster-app-i86ol.ondigitalocean.app/listener/listen.php?requestId=${value}&response=reject">Reject</a>`;
            let link2=`<a href="https://oyster-app-i86ol.ondigitalocean.app/listener/listen.php?requestId=${value}&response=needinfo">Need More Information</a>`;
            let output=link0+link1+link2;
            document.getElementById("outputArea0").innerHTML=output;
            /*
             <a href="http://localhost/accessHelper2a/listener/listen.php?requestId=79&response=approve">Approve</a>
    <a href="http://localhost/accessHelper2a/listener/listen.php?requestId=79&response=reject">Reject</a>
    <a href="http://localhost/accessHelper2a/listener/listen.php?requestId=79&response=needinfo">Need More Information</a>
    */
        }
    </script>
    
	
</body>
</html>