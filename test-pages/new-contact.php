<h1>New Contact</h1>

<div class="card">

    <div id="form-message" aria-live="polite"></div>

    <form class="ajax-form"
      action="/info2180-project2/test-pages/process-contact.php"
      method="POST">

        <div class="form-group">
            <label for="firstname">First Name</label>
            <input type="text" id="firstname"
                   name="firstname" required>
        </div>

        <div class="form-group">
            <label for="lastname">Last Name</label>
            <input type="text" id="lastname"
                   name="lastname" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email"
                   name="email" required>
        </div>

        <button type="submit">Save Contact</button>

    </form>

</div>