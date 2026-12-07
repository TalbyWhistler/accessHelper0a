function attachStyleSheet()
{
    console.log("ATTACH style sheet");
    const styleSheetLocation='css/registerStyles.css';
    const styleLink=document.createElement('link');
    styleLink.rel='stylesheet';
    styleLink.type='text/css';
    styleLink.href=styleSheetLocation;
    document.head.appendChild(styleLink);
    
}



function registerInit()
{
    console.log("Register init?");
    attachStyleSheet();
}

function writeToStatus(message)
{
    document.getElementById("statusLabel").innerHTML=message;
}



function submitOrg()
{
    console.log("Submit org button");
    let emailIn=document.getElementById("emailInput").value;
    let passwordIn=document.getElementById("passwordInput").value;
    let orgIn=document.getElementById("orgNameInput").value;
    console.log("email",emailIn,"passwordIn",passwordIn,"orgIn",orgIn);
    let params={"email":emailIn,"password":passwordIn,"organization":orgIn};
    let inFunction="attemptRegister";
    writeToStatus("Submit org button");
    callBackend(inFunction,params,writeToStatus);
   // document.getElementById("registerPage").innerHTML="";
}


function testFunction()
{
    console.log("Test function");
    params={testParameter:5};
    callBackend("testFunction",params,console.log);
}

function callBackend(functionName,params,callback)
{
    let fetchTarget='php/registerBackend.php';
    let inputPackage={function:functionName,params:params};
    
    inputPackage=JSON.stringify(inputPackage);
    fetch(fetchTarget,
        {
            method:'POST',
            headers:{'Content-Type':'Application/json'},
            body:inputPackage
        }
    )
    .then(response=>response.json())
    .then(data=>callback(data));
}


registerInit();