// Small frontend interactions for SkyCast.

// Show a short loading message after the search form is submitted.
const searchForm = document.querySelector(".search-form");
const searchButton = searchForm ? searchForm.querySelector("button") : null;

if (searchForm && searchButton) {
    searchForm.addEventListener("submit", function () {
        const cityInput = searchForm.querySelector('input[name="city"]');

        if (cityInput && cityInput.value.trim() !== "") {
            searchButton.disabled = true;
            searchButton.innerHTML = "Searching...";
        }
    });
}

// Add a small pressed effect to forecast cards on touch devices.
const forecastCards = document.querySelectorAll(".forecast-card");

forecastCards.forEach(function (card) {
    card.addEventListener("touchstart", function () {
        card.classList.add("is-touched");
    }, { passive: true });

    card.addEventListener("touchend", function () {
        card.classList.remove("is-touched");
    });
});
