document.addEventListener("DOMContentLoaded", function () {

    const mainContent = document.getElementById("main-content");

    async function loadPage(url) {

        if (url === "dashboard" ||
            url === "test-pages/dashboard.php") {

            loadDashboard("#main-content");
            return;
        }

        if (url === "new-contact" ||
            url === "test-pages/new-contact.php") {

            loadNewContactForm("#main-content");
            return;
        }

        if (url === "test-pages/users.php") {
            url = "users.php";
        }

        mainContent.innerHTML = "<p>Loading...</p>";

        try {

            const response = await fetch(url);

            if (response.status === 401) {
                window.location.href = "login.php";
                return;
            }

            if (response.status === 403) {
                mainContent.innerHTML =
                    '<p class="error">Access denied.</p>';
                return;
            }

            if (!response.ok) {
                throw new Error("Unable to load page.");
            }

            mainContent.innerHTML = await response.text();

            if (url === "users.php") {
                await loadUsers();
            }

            if (url === "new_user.php") {
                initializeNewUserForm();
            }

        } catch (error) {

            mainContent.innerHTML =
                '<p class="error">Unable to load page.</p>';

            console.error(error);
        }
    }

    document.addEventListener("click", function (event) {

        const link = event.target.closest(".nav-link");

        if (!link) return;

        event.preventDefault();

        const url = link.getAttribute("href");

        const selectedPage =
            url === "new_user.php" ? "users.php" : url;

        document.querySelectorAll(".sidebar .nav-link")
            .forEach(item => {

                let href = item.getAttribute("href");

                if (href === "test-pages/users.php") {
                    href = "users.php";
                }

                item.classList.toggle(
                    "active",
                    href === selectedPage
                );

            });

        loadPage(url);

    });

    window.loadCRMPage = loadPage;

    loadPage("dashboard");

});