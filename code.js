<<<<<<< HEAD
//LOGIN////////////////////////////////////////////////////////////

document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("loginform");
=======
// LOGIN
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("loginform") || document.getElementById("signupform");
  // only run this on pages that actually have the login form
  if (form) {
    form.addEventListener("submit", validateForm);
>>>>>>> ebfd1eec587010b4cb6243763b1c83c2176cbc9d

    const modeInput = document.getElementById("form-mode");
    const buttons = form.querySelectorAll('button[type="submit"][name="mode"]');

    // track whether the user clicked "login" or "signup"
    for (let btn of buttons) {
      btn.addEventListener("click", function () {
        if (modeInput) {
          modeInput.value = btn.value;
        }
      })
    }
    const inputElements = form.querySelectorAll("input")
    for (let i of inputElements) {
      i.addEventListener("focus", activeInputBG);
      i.addEventListener("blur", activeInputBG);
    }
  }

  // carousel code goes here later
})

function validateForm(event) {
  const form = event.target;
  const isSignup = form.id === "signupform";

  const fullname = document.getElementById("fullname");
  const email = document.getElementById("email");
  const password = document.getElementById("password");
  const username = document.getElementById("username");
  const modeInput = document.getElementById("form-mode");

  const fullnameError = document.getElementById("fullnameError");
  const emailError = document.getElementById("emailError");
  const passwordError = document.getElementById("passwordError");
  const usernameError = document.getElementById("usernameError");

  const mode = modeInput ? modeInput.value : "login";
  
  if (!isSignup && mode === "signout") {
    if (email && emailError) clearError(email, emailError);
    if (password && passwordError) clearError(password, passwordError);
    if (username && usernameError) clearError(username, usernameError);
    return;
  }

  let isValid = true;

  if (isSignup && fullname && fullnameError) {
    if (fullname.value.trim().length < 3) {
      showError(fullname, fullnameError);
      isValid = false;
    } else {
      clearError(fullname, fullnameError);
    }
  }

  // Full Name Validation (Must not be blank, min 3 chars)
  //trim removes whitespace characters from the beginning and end
  if (mode === "signup") {
    if (fullname.value.trim().length < 3) {
      showError(fullname, fullnameError);
      isValid = false;
    } else {
      clearError(fullname, fullnameError);
    }
  } else {
    clearError(fullname, fullnameError);
  }

  // Email Validation (Regex pattern match)
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const emailVal = email.value.trim();
  if (mode === "signup" || emailVal !== "") {
    if (!emailPattern.test(emailVal)) {
        showError(email, emailError);
        isValid = false;
    } else {
        clearError(email, emailError);
    }
    } else {
        clearError(email, emailError);
  }
    

  // Password Validation (Min 8 characters)
  if (password.value.length < 8) {
    showError(password, passwordError);
    isValid = false;
  } else {
    clearError(password, passwordError);
  }

  // Username validation (required for signup; optional if logging in with email)
    const usernameVal = username.value.trim();
    if (mode === "signup" || emailVal === "") {
        if (usernameVal.length < 3) {
            showError(username, usernameError);
            isValid = false;
        } else {
            clearError(username, usernameError);
        }
    } else {
        clearError(username, usernameError);
    }

  // Final check
  if (!isValid) {
    event.preventDefault();
  }
}

function showError(inputElement, errorElement) {
  inputElement.classList.add("error-border");
  errorElement.style.display = "block";
}

function clearError(inputElement, errorElement) {
  inputElement.classList.remove("error-border");
  errorElement.style.display = "none";
}

function activeInputBG(e) {
  if (!e.target) {
    return;
  }
  if (e.type == "focus") {
    e.target.classList.add("active-input");
  } else {
    e.target.classList.remove("active-input");
  }
}
<<<<<<< HEAD


//Home////////////////////////////////////////////////////////



document.getElementById("week-prev").addEventListener("click", function () {
    let track = document.getElementById("week-track");
    track.appendChild(track.firstElementChild);
});

document.getElementById("week-next").addEventListener("click", function () {
    let track = document.getElementById("week-track");
    track.prepend(track.lastElementChild);
 });
 document.getElementById("new-prev").addEventListener("click", function () {
    let track = document.getElementById("new-track");
    track.appendChild(track.firstElementChild);
});

document.getElementById("new-next").addEventListener("click", function () {
    let track = document.getElementById("new-track");
    track.prepend(track.lastElementChild);
});


document.getElementById("previos-prev").addEventListener("click", function () {
    let track = document.getElementById("popular-track");
    track.appendChild(track.firstElementChild);
});

document.getElementById("previos-next").addEventListener("click", function () {
    let track = document.getElementById("popular-track");
    track.prepend(track.lastElementChild);
});

=======
>>>>>>> ebfd1eec587010b4cb6243763b1c83c2176cbc9d
