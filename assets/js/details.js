// Contact Details & Notes behaviour (event delegation, because the page is
// injected into #main-content via AJAX and inline scripts would not run).
document.addEventListener("DOMContentLoaded", function () {

    function showMessage(text, ok) {
        const box = document.getElementById("details-message");
        if (!box) return;
        box.className = ok ? "success" : "error";
        box.textContent = text;
    }

    async function post(url, formData) {
        const response = await fetch(url, { method: "POST", body: formData });
        let result;
        try {
            result = await response.json();
        } catch (e) {
            result = { success: false, message: "Unexpected server response." };
        }
        return result;
    }

    function setType(type, otherType) {
        const badge = document.getElementById("detail-type");
        const switchBtn = document.getElementById("switch-btn");
        badge.textContent = type.toUpperCase();
        badge.classList.toggle("sales-lead", type === "Sales Lead");
        badge.classList.toggle("support", type === "Support");
        switchBtn.dataset.type = otherType;
        switchBtn.textContent = "Switch to " + otherType;
    }

    // Assign to me / Switch type
    document.addEventListener("click", async function (event) {
        const button = event.target.closest("#contact-details [data-action]");
        if (!button) return;

        const wrapper = document.getElementById("contact-details");
        const data = new FormData();
        data.append("contact_id", wrapper.dataset.contactId);

        const action = button.dataset.action;
        const url = action === "assign"
            ? "details/assign-to-me.php"
            : "details/switch-type.php";

        button.disabled = true;

        try {
            const result = await post(url, data);
            showMessage(result.message, result.success);

            if (result.success) {
                document.getElementById("detail-updated").textContent = result.updated_at;

                if (action === "assign") {
                    document.getElementById("detail-assigned").textContent = result.assigned_name;
                    return; // button stays disabled: already assigned to me
                }
                setType(result.type, result.other_type);
            }
            if (action === "switch" || !result.success) {
                button.disabled = false;
            }
        } catch (error) {
            console.error(error);
            showMessage("Unable to complete the request.", false);
            button.disabled = false;
        }
    });

    // Add note
    document.addEventListener("submit", async function (event) {
        const form = event.target;
        if (!form.matches("#note-form")) return;
        event.preventDefault();

        const submit = form.querySelector('[type="submit"]');
        submit.disabled = true;

        try {
            const result = await post(form.getAttribute("action"), new FormData(form));
            showMessage(result.message, result.success);

            if (result.success) {
                const list = document.getElementById("notes-list");
                const empty = document.getElementById("no-notes");
                if (empty) empty.remove();

                const note = document.createElement("div");
                note.className = "note";
                [["note-author", result.note.author],
                 ["note-comment", result.note.comment],
                 ["note-date", result.note.date]].forEach(function (pair) {
                    const p = document.createElement("p");
                    p.className = pair[0];
                    p.textContent = pair[1]; // textContent => no HTML injection
                    note.appendChild(p);
                });
                list.prepend(note);

                document.getElementById("detail-updated").textContent = result.contact_updated_at;
                form.querySelector("textarea").value = "";
            }
        } catch (error) {
            console.error(error);
            showMessage("Unable to save the note.", false);
        } finally {
            submit.disabled = false;
        }
    });
});

async function loadContactDetails(contactId) {

    const container = document.getElementById("main-content");

    container.innerHTML = "<p>Loading contact details...</p>";

    try {

        const response = await fetch(
            "details/contact-details.php?id=" +
            encodeURIComponent(contactId)
        );

        if (response.status === 401) {
            window.location.href = "login.php";
            return;
        }

        if (!response.ok) {
            throw new Error("Unable to load contact details.");
        }

        container.innerHTML = await response.text();

    } catch (error) {

        container.innerHTML =
            '<div class="error">Unable to load contact details.</div>';

        console.error(error);
    }
}