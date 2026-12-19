document.addEventListener("DOMContentLoaded", function () {

    const mainContent = document.getElementById("main-content");

    // Function to load pages using AJAX
    async function loadPage(url) {

        if (url === "test-pages/dashboard.php" && typeof loadDashboard === "function") {
            loadDashboard("#main-content");
            return;
        }

        if (url === "test-pages/new-contact.php" && typeof loadNewContactForm === "function") {
            loadNewContactForm("#main-content");
            return;
        }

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

    // Handle AJAX form submissions
document.addEventListener("submit", async function (event) {

    const form = event.target;

    if (!form.matches(".ajax-form")) {
        return;
    }

    event.preventDefault();

    const formData = new FormData(form);
    const messageBox = document.getElementById("form-message");
    const submitButton = form.querySelector('[type="submit"]');

    if (!messageBox) {
        console.error("Form message container is missing.");
        return;
    }

    if (submitButton) {
        submitButton.disabled = true;
    }

    messageBox.className = "";
    messageBox.textContent = "Processing...";

    try {

        const response = await fetch(form.action, {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (response.ok && result.success) {

            messageBox.className = "success";
            messageBox.textContent = result.message;

            form.reset();

        } else {

            messageBox.className = "error";
            messageBox.textContent =
                result.message || "Submission failed.";

        }

    } catch (error) {

        messageBox.className = "error";
        messageBox.textContent = "Unable to submit the form.";

        console.error(error);

    } finally {

        if (submitButton) {
            submitButton.disabled = false;
        }

    }

});
    loadPage("test-pages/dashboard.php");

});