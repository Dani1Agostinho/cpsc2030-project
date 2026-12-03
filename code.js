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
  // HOME CAROUSELS (smooth slide)
  setupCarousel("week-track", "week-prev", "week-next")
  setupCarousel("new-track", "new-prev", "new-next")
  setupCarousel("popular-track", "previos-prev", "previos-next")
})

function showError(input, errorEl) {
  errorEl.style.display = "block"
  input.classList.add("error-border")
}

function clearError(input, errorEl) {
  errorEl.style.display = "none"
  input.classList.remove("error-border")
}

function activeInputBG(event) {
  event.target.classList.toggle("active-input", event.type === "focus")
}

function setupCarousel(trackId, prevId, nextId) {
  const track = document.getElementById(trackId)
  const prev = document.getElementById(prevId)
  const next = document.getElementById(nextId)
  if (!track || !prev || !next) return

  let isMoving = false

  function getStepWidth() {
    const firstSlide = track.firstElementChild
    if (!firstSlide) return 0
    return firstSlide.getBoundingClientRect().width + 16
  }

  // Next button: slide left smoothly, then move first item to the end
  next.addEventListener("click", function () {
    if (isMoving) return
    isMoving = true
    const step = getStepWidth()

    track.style.transition = "transform 0.35s ease"
    track.style.transform = `translateX(-${step}px)`

    track.addEventListener("transitionend", function handler() {
      track.removeEventListener("transitionend", handler)
      track.style.transition = "none"
      track.appendChild(track.firstElementChild)
      track.style.transform = "translateX(0px)"
      isMoving = false
    })
  })
  // Prev button: move last item to front off-screen, then slide right smoothly
  prev.addEventListener("click", function () {
    if (isMoving) return
    isMoving = true
    const step = getStepWidth()

    track.style.transition = "none"
    track.prepend(track.lastElementChild)
    track.style.transform = `translateX(-${step}px)`

    // Force browser to apply the starting position before animating back to 0
    void track.offsetWidth

    track.style.transition = "transform 0.35s ease"
    track.style.transform = "translateX(0px)"

    track.addEventListener("transitionend", function handler() {
      track.removeEventListener("transitionend", handler)
      isMoving = false
    })
  })
}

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

