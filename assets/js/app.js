document.addEventListener("DOMContentLoaded", function () {

    const mainContent = document.getElementById("main-content");

    // Function to load pages using AJAX
    async function loadPage(url) {

        mainContent.innerHTML = "<p>Loading...</p>";

        try {

            const response = await fetch(url);

            if (!response.ok) {
                throw new Error("Unable to load page.");
            }

            const data = await response.text();

            mainContent.innerHTML = data;

        } catch (error) {

            mainContent.innerHTML =
                '<div class="error">Unable to load the requested page.</div>';

            console.error(error);
        }
    }

    // Handle navigation links
    document.addEventListener("click", function (event) {

        const link = event.target.closest(".nav-link");

        if (!link) {
            return;
        }

        event.preventDefault();

        const url = link.getAttribute("href");

        // Remove active class from previous link
        document.querySelectorAll(".nav-link").forEach(function (item) {
            item.classList.remove("active");
        });

        // Highlight selected link
        link.classList.add("active");

        // Load selected page
        loadPage(url);
    });

    // Load dashboard when application starts
    loadPage("test-pages/dashboard.php");

});