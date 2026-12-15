// Shared website hit counter from PHP + MySQL
async function loadHitCounter() {
    const hitCountEl = document.getElementById("hitCount");
    if (!hitCountEl) return;

    try {
        const res = await fetch("api/stats.php");
        const data = await res.json();
        if (data.ok && typeof data.hits === "number") {
            hitCountEl.textContent = data.hits;
        }
    } catch (err) {
        console.error("Could not load hit counter:", err);
    }
}

// Pre-select destination when clicking "Book Now" on a card
function selectDestination(value) {
    const selectEl = document.getElementById("bookingDestination");
    if (selectEl) {
        selectEl.value = value;
    }
}

// Booking submission to PHP + MySQL
async function bookTrip(event) {
    event.preventDefault();
    const statusEl = document.getElementById("bookingStatus");
    const formData = new FormData(event.target);

    try {
        const res = await fetch("api/bookings.php", {
            method: "POST",
            body: formData
        });
        const data = await res.json();

        if (statusEl) {
            statusEl.style.color = data.ok ? "green" : "crimson";
            statusEl.textContent = data.message;
        } else {
            alert(data.message);
        }

        if (data.ok) {
            event.target.reset();
        }
    } catch (err) {
        const msg = "Could not save booking. Make sure your PHP server and MySQL database are running.";
        if (statusEl) {
            statusEl.style.color = "crimson";
            statusEl.textContent = msg;
        } else {
            alert(msg);
        }
    }
}

// Auth
async function checkAuthStatus() {
    try {
        const res = await fetch("api/auth.php?action=status");
        const data = await res.json();
        updateAuthUI(data.loggedIn, data.email);
    } catch (err) {
        console.error("Could not verify session:", err);
    }
}

function updateAuthUI(loggedIn, email) {
    const authForm = document.getElementById("authForm");
    const loggedInBox = document.getElementById("loggedInBox");
    const navAuthLink = document.getElementById("navAuthLink");
    const authTitle = document.getElementById("authTitle");
    const welcomeText = document.getElementById("welcomeText");
    const authAction = document.getElementById("authAction");

    if (!authForm || !loggedInBox || !navAuthLink || !authTitle) return;

    if (loggedIn && email) {
        authForm.style.display = "none";
        loggedInBox.style.display = "block";
        if (welcomeText) {
            welcomeText.textContent = `Logged in as ${email} ✈️`;
        }
        navAuthLink.textContent = `👤 ${email}`;
        authTitle.textContent = "Traveler Account";
    } else {
        authForm.style.display = "block";
        loggedInBox.style.display = "none";
        navAuthLink.textContent = "Login / Sign Up";
        authTitle.textContent =
            authAction && authAction.value === "register"
                ? "Create Traveler Account"
                : "Traveler Login";
    }
}

function toggleAuth(event) {
    event.preventDefault();
    const actionInput = document.getElementById("authAction");
    const authTitle = document.getElementById("authTitle");
    const submitBtn = document.getElementById("authSubmitBtn");
    const toggleLink = document.getElementById("toggleAuthMode");
    const statusEl = document.getElementById("authStatus");

    if (!actionInput) return;

    const isLogin = actionInput.value === "login";
    actionInput.value = isLogin ? "register" : "login";

    if (authTitle) {
        authTitle.textContent = isLogin ? "Create Traveler Account" : "Traveler Login";
    }
    if (submitBtn) {
        submitBtn.textContent = isLogin ? "Sign Up" : "Login";
    }
    if (toggleLink) {
        toggleLink.textContent = isLogin
            ? "Already have an account? Login"
            : "Don't have an account? Sign up";
    }
    if (statusEl) {
        statusEl.textContent = "";
    }
}

async function handleAuth(event) {
    event.preventDefault();
    const statusEl = document.getElementById("authStatus");
    const formData = new FormData(event.target);

    try {
        const res = await fetch("api/auth.php", { method: "POST", body: formData });
        const data = await res.json();

        if (statusEl) {
            statusEl.style.color = data.ok ? "green" : "crimson";
            statusEl.textContent = data.message;
        }

        if (data.ok) {
            event.target.reset();
            updateAuthUI(true, data.email);
        }
    } catch (err) {
        if (statusEl) {
            statusEl.style.color = "crimson";
            statusEl.textContent = "Server error. Make sure PHP and MySQL are running.";
        }
    }
}

async function logoutUser() {
    const formData = new FormData();
    formData.append("action", "logout");

    try {
        await fetch("api/auth.php", { method: "POST", body: formData });
    } catch (err) {
        console.error("Logout failed:", err);
    }

    updateAuthUI(false, null);
}

loadHitCounter();
checkAuthStatus();