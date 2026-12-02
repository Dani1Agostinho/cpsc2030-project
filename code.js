// LOGIN
document.addEventListener("DOMContentLoaded", function () {
  const form =
    document.getElementById("loginform") ||
    document.getElementById("signupform")
  // only run this on pages that actually have the login form
  if (form) {
    form.addEventListener("submit", validateForm)

    const modeInput = document.getElementById("form-mode")
    const buttons = form.querySelectorAll('button[type="submit"][name="mode"]')

    // track whether the user clicked "login" or "signup"
    for (let btn of buttons) {
      btn.addEventListener("click", function () {
        if (modeInput) {
          modeInput.value = btn.value
        }
      })
    }
    const inputElements = form.querySelectorAll("input")
    for (let i of inputElements) {
      i.addEventListener("focus", activeInputBG)
      i.addEventListener("blur", activeInputBG)
    }
  }

  // carousel code goes here later
})

function validateForm(event) {
  const form = event.target
  const isSignup = form.id === "signupform"

  const fullname = document.getElementById("fullname")
  const email = document.getElementById("email")
  const password = document.getElementById("password")
  const username = document.getElementById("username")
  const modeInput = document.getElementById("form-mode")

  const fullnameError = document.getElementById("fullnameError")
  const emailError = document.getElementById("emailError")
  const passwordError = document.getElementById("passwordError")
  const usernameError = document.getElementById("usernameError")

  const mode = modeInput ? modeInput.value : "login"

  if (!isSignup && mode === "signout") {
    if (username && usernameError) clearError(username, usernameError)
    if (password && passwordError) clearError(password, passwordError)
    return
  }

  let isValid = true
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

  if (isSignup) {
    if (fullname && fullnameError) {
      if (fullname.value.trim().length < 3) {
        showError(fullname, fullnameError)
        isValid = false
      } else {
        clearError(fullname, fullnameError)
      }
    }

    if (username && usernameError) {
      if (username.value.trim().length < 3) {
        showError(username, usernameError)
        isValid = false
      } else {
        clearError(username, usernameError)
      }
    }

    if (email && emailError) {
      if (!emailPattern.test(email.value.trim())) {
        showError(email, emailError)
        isValid = false
      } else {
        clearError(email, emailError)
      }
    }
  } else {
    if (username && usernameError) {
      if (username.value.trim().length < 3) {
        showError(username, usernameError)
        isValid = false
      } else {
        clearError(username, usernameError)
      }
    }
  }

  if (password && passwordError) {
    if (password.value.length < 8) {
      showError(password, passwordError)
      isValid = false
    } else {
      clearError(password, passwordError)
    }
  }

  if (!isValid) {
    event.preventDefault()
  }
}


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

