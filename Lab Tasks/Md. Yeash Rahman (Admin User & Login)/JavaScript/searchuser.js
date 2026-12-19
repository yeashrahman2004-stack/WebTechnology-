function loaddata()
{
    var xttp = new XMLHttpRequest();

    let searchdata = document.getElementById("searchkey").value.trim();
    let message = document.getElementById("searchMessage");
    let table = document.getElementById("searchResult");

    table.innerHTML = "";

    if (searchdata == "")
    {
        message.textContent = "Enter a name to search.";
        return;
    }

    message.textContent = "Searching...";

    xttp.onreadystatechange = function()
    {
        if (this.readyState == 4)
        {
            if (document.getElementById("searchkey").value.trim() != searchdata)
            {
                return;
            }

            if (this.status == 200)
            {
                let jsonobj;

                try
                {
                    jsonobj = JSON.parse(this.responseText);
                }
                catch (error)
                {
                    message.textContent = "Search failed. Please check your login session.";
                    return;
                }

                if (!Array.isArray(jsonobj))
                {
                    message.textContent = "Invalid search response.";
                    return;
                }

                table.innerHTML = "";

                if (jsonobj.length == 0)
                {
                    message.textContent = "No users found.";
                }
                else
                {
                    message.textContent = jsonobj.length + " user(s) found.";

                    for (let i = 0; i < jsonobj.length; i++)
                    {
                        let row = table.insertRow();

                        row.insertCell().textContent = jsonobj[i].id;
                        row.insertCell().textContent = jsonobj[i].name;
                        row.insertCell().textContent = jsonobj[i].email;
                        row.insertCell().textContent = jsonobj[i].userCategory;
                        row.insertCell().textContent = jsonobj[i].status;
                    }
                }
            }
            else
            {
                message.textContent = "Search request failed.";
            }
        }
    };

    xttp.open("GET", "../control/searchuser_control.php?searchkey=" +
              encodeURIComponent(searchdata), true);

    xttp.send();
}
