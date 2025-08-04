$(".pswd-show").click(function() {
    var passwordField = $(this).siblings("input");
    if (passwordField.attr("type") === "password") {
        passwordField.attr("type", "text");
        $(this).text("visibility_off"); // Update icon
    } else {
        passwordField.attr("type", "password");
        $(this).text("visibility"); // Update icon
    }
});

document.getElementById("submitbtn").addEventListner('click', function(event) {
   var password = document.getElementById('password').value;
    var reppassword = document.getElementById('reppassword').value;

    document.getElementById('password-error').textContent = '';
    document.getElementById('reppassword-error').textContent = '';

    if (password !== reppassword) {
       
        event.preventDefault();
    
        document.getElementById('reppassword-error').textContent = 'Passwords do not match.';
    } else {
        document.getElementById('password-error').textContent = '';
    }
});