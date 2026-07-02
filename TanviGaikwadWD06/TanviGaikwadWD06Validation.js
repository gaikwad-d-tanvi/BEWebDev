document.getElementById("myForm").addEventListener("submit", function(event) {

event.preventDefault();

let name = document.getElementById("name").value.trim();
let email = document.getElementById("email").value.trim();
let password = document.getElementById("password").value.trim();
let error = document.getElementById("error");

error.textContent = "";

if(name === "" || email === "" || password === "")
{
error.textContent = "All fields are required.";
return;
}

let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

if(!email.match(emailPattern))
{
error.textContent = "Enter valid email address.";
return;
}

if(password.length < 6)
{
error.textContent = "Password must be at least 6 characters.";
return;
}

alert("Form submitted successfully!");

});
