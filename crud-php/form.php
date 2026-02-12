<div class="modal fade" id="usermodal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header bg-dark text-light">
        <h5 class="modal-title" id="modalTitle">Add User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- FORM -->
      <form id="addform" method="POST" enctype="multipart/form-data">
        <div class="modal-body">

          <!-- Name -->
          <div class="mb-3">
            <label class="form-label">Name</label>
            <div class="input-group">
              <span class="input-group-text bg-dark text-light">
                <i class="fa-solid fa-user"></i>
              </span>
              <input
                type="text"
                class="form-control"
                name="pname"
                id="pname"
                placeholder="Enter name"
                required>
            </div>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
              <span class="input-group-text bg-dark text-light">
                <i class="fa-solid fa-envelope"></i>
              </span>
              <input
                type="email"
                class="form-control"
                name="email"
                id="email"
                placeholder="Enter email"
                required>
            </div>
          </div>

          <!-- Mobile -->
          <div class="mb-3">
            <label class="form-label">Mobile</label>
            <div class="input-group">
              <span class="input-group-text bg-dark text-light">
                <i class="fa-solid fa-phone"></i>
              </span>
              <input
                type="text"
                class="form-control"
                name="phone"
                id="phone"
                placeholder="Enter mobile number"
                maxlength="10"
                pattern="[0-9]{10}"
                required>
            </div>
          </div>

          <!-- Photo -->
          <div class="mb-3">
            <label class="form-label">Photo</label>
            <input
              type="file"
              class="form-control"
              name="photo"
              id="photo"
              accept="image/png, image/jpeg">
          </div>

        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="submit" class="btn btn-dark" id="submitBtn">
            Save
          </button>

          <button
            type="button"
            class="btn btn-danger"
            data-bs-dismiss="modal">
            Close
          </button>

          <!-- Hidden Fields -->
          <input type="hidden" name="action" id="action" value="adduser">
          <input type="hidden" name="userId" id="userId">
        </div>
      </form>

    </div>
  </div>
</div>
