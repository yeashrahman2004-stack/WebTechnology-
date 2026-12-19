function loaddata() {
  var xttp = new XMLHttpRequest();
  let searchdata = document.getElementById("searchkey").value;

  xttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      let jsonobj = JSON.parse(this.responseText);
      let output = "";

      if (jsonobj.length > 0) {
        for (let i = 0; i < jsonobj.length; i++) {
          output += `
        <div class="event-cards">
        <div class="event-info">
            <h3 id="searchTitle">${jsonobj[i].title}</h3>
            <p>${jsonobj[i].date}</p>
            <p>${jsonobj[i].description}</p>
            <p>Club: ${jsonobj[i].club}</p>
            <p>Status: ${jsonobj[i].status}</p>
        </div>
        <div class="event-actions">
            <a href="editEvents.php?title=${encodeURIComponent(jsonobj[i].title)}">
                <span class="edit">Edit</span>
            </a>

            <button class="delete" type="button"
                onclick="deleteEvent('${jsonobj[i].title}')">
                Delete
            </button>
        </div>
    </div>
`;
        }
      } else {
        output = "<p>No events found.</p>";
      }
      document.getElementById("eventresult").innerHTML = output;
    }
  };

  xttp.open(
    "GET",
    "../Control/searchEvent_control.php?searchkey=" +
      encodeURIComponent(searchdata),
    true,
  );

  xttp.send();
}

function deleteEvent(encodedTitle) {

    let title = decodeURIComponent(encodedTitle);

    if (confirm("Are you sure you want to delete this event?")) {

        var xttp = new XMLHttpRequest();

        xttp.onreadystatechange = function () {

            if (this.readyState == 4 && this.status == 200) {

                let response = JSON.parse(this.responseText);

                alert(response.message);

                if (response.status == "success") {
                    loaddata();
                }
            }
        };

        xttp.open("POST", "../Control/deleteEvent_control.php", true);

        xttp.setRequestHeader(
            "Content-Type",
            "application/x-www-form-urlencoded"
        );

        xttp.send("title=" + encodeURIComponent(title));
    }
}