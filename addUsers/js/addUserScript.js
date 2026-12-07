let orgNumber=0;

function addUserInit()
{
    console.log("Add users init");
     getOrgName();
     testBackend();
     fetchUserList();
     fetchOrgNumber();
     attachStyleSheet();

}

function attachStyleSheet()
{
    console.log("ATTACH style sheet");
    const styleSheetLocation='css/addStyles.css';
    const styleLink=document.createElement('link');
    styleLink.rel='stylesheet';
    styleLink.type='text/css';
    styleLink.href=styleSheetLocation;
    document.head.appendChild(styleLink);
    
}

function handleFetchOrgNumber(data)
{
    orgNumber=data;
    console.log("Handle fetch orgNumber " + orgNumber);
}

function attachStyleSheet()
{
    console.log("ATTACH style sheet");
    const styleSheetLocation='css/addStyles.css';
    const styleLink=document.createElement('link');
    styleLink.rel='stylesheet';
    styleLink.type='text/css';
    styleLink.href=styleSheetLocation;
    document.head.appendChild(styleLink);
}

function handleOrgSlot(data)
{
    document.getElementById("orgSlot").innerHTML=data;
}

function testBackend()
{
    callBackend('testFunction','',console.log);
}

function handleAddUserButton()
{
    console.log('Add user');
    let panelContents=
    `
        <h3>Add User</h3>
        <label for="addNameInput">Email:</label>
        <input id="addNameInput" name="addNameInput"></input>
        </br>
        <label for="teamInput">Team:</label>
        <input id="addTeamInput" name="addTeamInput"></input>
        </br>
        <label for="addPasswordInput">Password:</label>
        <input type="password" id="addPasswordInput" name="addPasswordInput"></input>
        </br>
        <button onclick="handleAddUserConfirm()">Submit</button></br>
        <button onclick="handleDeleteCancel()">Cancel</button>
    `;
    let panel=`<div class="panel" id="addUserPanel">${panelContents}</div>`;
    document.getElementById("popupArea2").innerHTML=panel;
}


function handleAddUserConfirm()
{
    let email=document.getElementById("addNameInput").value;
    let team=document.getElementById("addTeamInput").value;
    let password=document.getElementById("addPasswordInput").value;
    let org=orgNumber;
    let params={"email":email,"team":team,"password":password,"orgNumber":org};
    let functionName="addUser";
    callBackend(functionName,params,handlePostAddUserConfirm);
   // console.log("Add user confirm has fired with values "+email + " " + team + " " + password + " " + orgNumber);
}


function handlePostAddUserConfirm(data)
{
    document.getElementById("popupArea2").innerHTML=data;
    addUserInit();
}



function handleDeleteUserButton()
{
    console.log('Remove User');
}

function handleBackButton()
{
    window.location.href="../adminPage/";
}

function fetchUserList()
{
    console.log("Fetch user list");
    functionName='fetchUserList';
    callBackend('fetchUserList','',handleUserList);
}


function deleteConfirm(userName)
{
    console.log("delete confirm" + userName);
    let functionName='deleteUser';
    let params={'userEmail':userName};
    callBackend(functionName,params,handlePostDeleteConfirm);
    //document.getElementById("popupArea2").innerHTML='User deleted';
 //   fetchUserList();

  //  console.log('Delete confirm has fired with userName ' +userName);
}

function handlePostDeleteConfirm(data)
{
    document.getElementById("popupArea2").innerHTML=data;
    addUserInit();
}

function handleDeleteCancel()
{
    document.getElementById("popupArea2").innerHTML='';
}

function deleteUser(userName)
{
    console.log(userName);
    let panelContents=
    `
        <p>Are you sure you want to delete the user ${userName}?</p>
        <button onclick="handleDeleteCancel()">Cancel</button>
        <button onclick="deleteConfirm('${userName}')">Confirm</button>
      
    `;
    let output=`<div class="panel">${panelContents}</div>`;
    document.getElementById("popupArea2").innerHTML=output;
  //  let functionName='deleteUser';
 //   let params={'userEmail':userName};
  //  callBackend(functionName,params,console.log);
}

function handleUserList(data)
{
    console.log("handle user list");
    let outputStart=`
        <table>
    `;
    let outputMiddle = `<tr><th>User</th><th>Title</th><th>Team</th></tr>`;
    let outputEnd = '</table>';
    for(let i=0;i<data.length;i++)
    {
        outputMiddle=outputMiddle+'<tr>';
        outputMiddle=outputMiddle+`<td>${data[i]["email"]}</td>`;
        outputMiddle=outputMiddle+`<td>${data[i]["title"]}</td>`;
        outputMiddle=outputMiddle+`<td>${data[i]["team"]}</td>`;
        if(data[i]["title"]!="principleUser")
        {
            outputMiddle=outputMiddle+`<td><button onclick="deleteUser('${data[i]["email"]}')">Remove</button></td>`;
        }
         outputMiddle=outputMiddle+'</tr>';
    }
    let outputFull=outputStart+outputMiddle+outputEnd;
    document.getElementById("popupArea1").innerHTML=outputFull;
    //console.log(data);
}


function getOrgName()
{
    let functionName="getOrgName";
    callBackend(functionName,'',handleOrgSlot);
}


function fetchOrgNumber()
{
    let functionName="fetchOrgNumber";
    callBackend(functionName,'',handleFetchOrgNumber);
}


async function callBackend(functionName,params,callback)
{
    let fetchTarget=await ' php/addUsersBackend.php';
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




addUserInit();