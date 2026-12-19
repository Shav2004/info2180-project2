function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g,'&quot;')
        .replace(/'/g, '&#039;');

}

function loadDashboard(containerSelector = '#main-content'){
    const container = document.querySelector(containerSelector);
    if(!container)return;

    container.innerHTML =  `
    
<div class = "page-header">
      <h1> DASHBOARD</h1>
      <button id = "btn-add-contact" class = "btn-primary">+ Add Contact </button>
</div>
    
<div class = "card">
      <div class = "filter-bar">
          <span class = "filter-label">Filter By:</span>
          <button class = "filter-btn active" data-filter = "all">All</button>
          <button class = "filter-btn" data-filter = "sales">Sales Lead</button>
          <button class = "filter-btn" data-filter = "support">Support</button>
          <button class = "filter-btn" data-filter = "assigned">Assigned To Me</button> 
      </div>
      
      <table class = "contacts-table">
         <thead>
           <tr>
             <th>Name</th>
             <th>Email</th>
             <th>Company</th>
             <th>Type</th>
             <th></th>       
           </tr>
         </thead>
         <tbody id = "contacts-tbody">
           <tr><td colspan="5">Contact Loading...</td> </tr> 
         </tbody>  
      </table>   
</div>
`;
    container.querySelector("#btn-add-contact").addEventListener("click", ()=>{
        loadNewContactForm(containerSelector);

    });

    container.querySelectorAll(".filter-btn").forEach(btn=>{
        btn.addEventListener("click", ()=>{
            container.querySelectorAll(".filter-btn").forEach(b=>b.classList.remove("active"));
            btn.classList.add("active");
            fetchContacts(btn.dataset.filter);
        });
    });

    fetchContacts("all");

}

async function fetchContacts(filter = 'all') {
    const tbody = document.getElementById('contacts-tbody');
    if (!tbody) return;

    try {
        const res = await fetch(`api/get_contacts.php?filter=${encodeURIComponent(filter)}`);
        const data = await res.json();

        if (!res.ok || !data.success) {
            tbody.innerHTML = `<tr><td colspan="5" class="error-text">${escapeHtml(data.error || 'Error loading contacts.')}</td></tr>`;
            return;
        }

        if (data.contacts.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5">No contacts found.</td></tr>`;
            return;
        }

        tbody.innerHTML = data.contacts.map(c => {
            const fullName = `${c.title}. ${c.firstname} ${c.lastname}`;
            const badgeClass = c.type === 'Sales Lead' ? 'badge-sales' : 'badge-support';
            const badgeLabel = c.type.toUpperCase();

            return `
                <tr>
                    <td>
                        <a href="#" class="view-contact-link contact-name-link" data-id="${c.id}">
                            <strong>${escapeHtml(fullName)}</strong>
                        </a>
                    </td>
                    <td>${escapeHtml(c.email)}</td>
                    <td>${escapeHtml(c.company)}</td>
                    <td><span class="badge ${badgeClass}">${escapeHtml(badgeLabel)}</span></td>
                    <td><a href="#" class="view-contact-link" data-id="${c.id}">View</a></td>
                </tr>
            `;
        }).join('');

        tbody.querySelectorAll('.view-contact-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const contactId = link.dataset.id;
                if (typeof loadContactDetails === 'function') {
                    loadContactDetails(contactId);
                } else {
                    console.log('View contact ID:', contactId);
                }
            });
        });
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="5" class="error-text">Network error while loading contacts.</td></tr>`;
    }
}

async function loadNewContactForm(containerSelector = '#main-content') {
    const container = document.querySelector(containerSelector);
    if (!container) return;

    container.innerHTML = `
        <div class="page-header">
            <h1>New Contact</h1>
        </div>

        <div class="card">
            <div id="contact-feedback"></div>
            <form id="new-contact-form" class="form-grid" novalidate>
                <div class="form-group full-width">
                    <label for="title">Title</label>
                    <select id="title" name="title" required>
                        <option value="Mr">Mr</option>
                        <option value="Mrs">Mrs</option>
                        <option value="Ms">Ms</option>
                        <option value="Dr">Dr</option>
                        <option value="Prof">Prof</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" id="firstname" name="firstname" placeholder="Jane" required>
                </div>

                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" id="lastname" name="lastname" placeholder="Doe" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="something@example.com" required>
                </div>

                <div class="form-group">
                    <label for="telephone">Telephone</label>
                    <input type="tel" id="telephone" name="telephone" placeholder="876-555-1234" required>
                </div>

                <div class="form-group">
                    <label for="company">Company</label>
                    <input type="text" id="company" name="company" required>
                </div>

                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type" required>
                        <option value="Sales Lead">Sales Lead</option>
                        <option value="Support">Support</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="assigned_to">Assigned To</label>
                    <select id="assigned_to" name="assigned_to" required>
                        <option value="">Loading users...</option>
                    </select>
                </div>

                <div class="form-actions full-width">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    `;

    await populateUsersDropdown();

    const form = container.querySelector('#new-contact-form');
    form.addEventListener('submit', handleCreateContact);
}
async function populateUsersDropdown() {
    const select = document.getElementById('assigned_to');
    if (!select) return;

    try {
        const res = await fetch('api/get_assignable_users.php');
        const data = await res.json();

        if (!res.ok || !data.success) {
            select.innerHTML = `<option value="">Failed to load users</option>`;
            return;
        }

        select.innerHTML = data.users.map(u =>
            `<option value="${u.id}">${escapeHtml(u.firstname)} ${escapeHtml(u.lastname)}</option>`
        ).join('');
    } catch (err) {
        select.innerHTML = `<option value="">Error loading users</option>`;
    }
}

async function handleCreateContact(e) {
    e.preventDefault();
    const form = e.target;
    const feedback = document.getElementById('contact-feedback');
    feedback.innerHTML = '';

    try {
        const res = await fetch('api/create_contact.php', {
            method: 'POST',
            body: new FormData(form)
        });
        const data = await res.json();

        if (!res.ok || !data.success) {
            const list = (data.errors || ['Could not save contact.'])
                .map(err => `<li>${escapeHtml(err)}</li>`).join('');
            feedback.innerHTML = `<div class="alert alert-error"><ul>${list}</ul></div>`;
            return;
        }

        feedback.innerHTML = `<div class="alert alert-success">${escapeHtml(data.message)}</div>`;
        form.reset();
    } catch (err) {
        feedback.innerHTML = `<div class="alert alert-error">Network error. Please try again.</div>`;
    }


}