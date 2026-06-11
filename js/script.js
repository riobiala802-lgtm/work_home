
const passwordInput = document.getElementById('password');
const strengthText = document.getElementById('password-strength');

passwordInput.addEventListener('input', () => {
    const value = passwordInput.value;
    let strength = '';

    if(value.length < 6){
        strength = 'Weak';
        strengthText.className = 'weak';
    } else if (value.match(/[A-Za-z]/) && value.match(/[0-9]/) && value.length >= 6 && value.length < 10){
        strength = 'Medium';
        strengthText.className = 'medium';
    } else if (value.match(/[A-Z]/) && value.match(/[a-z]/) && value.match(/[0-9]/) && value.match(/[\W_]/) && value.length >= 10){
        strength = 'Strong';
        strengthText.className = 'strong';
    } else {
        strength = 'Medium';
        strengthText.className = 'medium';
    }

    strengthText.textContent = strength;
});

document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("signupForm");
    const fullName = form.querySelector("input[name='full_name']");
    const email = form.querySelector("input[name='email']");
    const password = form.querySelector("input[name='password']");
    const confirmPassword = form.querySelector("input[name='confirm_password']");

    form.addEventListener("submit", function(e){
        let valid = true;

        // Clear previous error styles
        document.querySelectorAll(".input-invalid").forEach(el => el.classList.remove("input-invalid"));
        document.querySelectorAll(".invalid-feedback").forEach(el => el.remove());

        if(fullName.value.trim() === ""){
            showError(fullName, "Full Name is required");
            valid = false;
        }

        if(email.value.trim() === ""){
            showError(email, "Email is required");
            valid = false;
        } else if(!validateEmail(email.value.trim())){
            showError(email, "Invalid Email format");
            valid = false;
        }

        if(password.value.trim() === ""){
            showError(password, "Password is required");
            valid = false;
        }

        if(confirmPassword.value.trim() === ""){
            showError(confirmPassword, "Confirm your password");
            valid = false;
        } else if(confirmPassword.value !== password.value){
            showError(confirmPassword, "Passwords do not match");
            valid = false;
        }

        if(!valid){
            e.preventDefault(); // stop submission if invalid
        }
    });

    function showError(input, message){
        input.classList.add("input-invalid");
        const error = document.createElement("div");
        error.className = "invalid-feedback";
        error.innerText = message;
        input.parentNode.appendChild(error);
    }

    function validateEmail(email){
        const re = /\S+@\S+\.\S+/;
        return re.test(email);
    }
});

document.getElementById("loginForm").addEventListener("submit", function(e){
    e.preventDefault(); // prevent normal form submit

    const formData = new FormData(this);

    fetch("login_process.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === "error"){
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: data.message,
                confirmButtonColor: '#1e3c72'
            });
        } else if(data.status === "success"){
            Swal.fire({
                icon: 'success',
                title: 'Welcome!',
                text: data.message,
                confirmButtonColor: '#1e3c72'
            }).then(() => {
                window.location.href = "dashboard.php";
            });
        }
    })
    .catch(err => console.error(err));
});