

function validateFormBook(event) {
    event.preventDefault();
    let form = document.forms['form'];

    let name = document.getElementById("name").value;
    let date = document.getElementById("date").value;
    let tel = document.getElementById("tel").value;
    let email = document.getElementById("email").value;
    

    if (name=="" || date ==""|| tel ==""|| email ==""  ){
		alert("form must be filled out");
        return false;
	}
    
    form.submit();
}

function validateFormCont(event) {
    event.preventDefault();
    let form = document.forms['form'];

    let name = document.getElementById("name").value;
    let tel = document.getElementById("tel").value;
    let email = document.getElementById("email").value;
    let message = document.getElementById("message").value;
    

    if (name=="" || message ==""|| tel ==""|| email ==""  ){
		alert("form must be filled out");
        return false;
	}
    
    form.submit();
}

