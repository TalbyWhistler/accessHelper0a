function adminInit()
{
    console.log("Admin page init");
    checkIfLoggedIn();
    attachStyleSheet();
    checkIfLoggedInBoolean();
}

function attachStyleSheet()
{
    console.log("ATTACH style sheet");
    const styleSheetLocation='css/adminStyles.css';
    const styleLink=document.createElement('link');
    styleLink.rel='stylesheet';
    styleLink.type='text/css';
    styleLink.href=styleSheetLocation;
    document.head.appendChild(styleLink);
    
}

function checkIfLoggedIn()
{
    let functionName="checkIfLoggedIn";
    callAdminBackend(functionName,"",console.log);
}

function checkIfLoggedInBoolean()
{
    console.log("Check if logged in Boolean js has called");
    callAdminBackend("checkIfLoggedInBoolean","",handleLoggedInBoolean);
}

function handleLoggedInBoolean(result)
{
    console.log("Handle boolean has called with " + result);
    if(result=="false")
    {
         window.location.href = "../loginPage/";
    }
}

function processLoggedIn(data)
{
    console.log(data);
    if (data==" not logged in.")
    {
        console.log("Login says no");
    }
    else 
    {
        console.log("Login says yes");

    }
}


async function callAdminBackend(functionName,params,callback)
{
    let fetchTarget=await ' php/adminBackend.php';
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



adminInit();