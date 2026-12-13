// Website hit counter
let hits = localStorage.getItem("wanderNestHits");

if (hits) {
    hits = parseInt(hits) + 1;
} else {
    hits = 1;
}

localStorage.setItem("wanderNestHits", hits);
document.getElementById("hitCount").textContent = hits;

// Demo booking message
function bookTrip(event) {
    event.preventDefault();
    alert("Your trip request has been submitted! 🌍");
}

// Demo login message
function loginUser(event) {
    event.preventDefault();
    alert("Demo login successful! Welcome back, traveler ✈️");
}