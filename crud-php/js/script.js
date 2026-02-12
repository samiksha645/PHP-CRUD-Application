//  PAGINATION 
function pagination(totalPages, currentPage) {
  let pageList = "";

  if (totalPages > 1) {
    currentPage = parseInt(currentPage);

    pageList += `<ul class="pagination justify-content-center">`;

    // Previous button
    const prevClass = currentPage === 1 ? "disabled" : "";
    pageList += `
      <li class="page-item ${prevClass}">
        <a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a>
      </li>
    `;

  // Page numbers
    for (let p = 1; p <= totalPages; p++) {
      const activeClass = currentPage === p ? "active" : "";
      pageList += `
        <li class="page-item ${activeClass}">
          <a class="page-link" href="#" data-page="${p}">${p}</a>
        </li>
      `;
    }

 // Next button
    const nextClass = currentPage === totalPages ? "disabled" : "";
    pageList += `
      <li class="page-item ${nextClass}">
        <a class="page-link" href="#" data-page="${currentPage + 1}">Next</a>
      </li>
    `;

    pageList += `</ul>`;
  }

  $("#pagination").html(pageList);
}

//  USER ROW 
function getUserRow(user) {
  return `
    <tr>
      <td><img src="uploads/${user.photo}" width="50" alt="${user.name}"></td>
      <td>${user.name}</td>
      <td>${user.email}</td>
      <td>${user.mobile}</td>
      <td>
        <a href="#" class="me-3 text-primary"><i class="fas fa-eye" data-id="${user.id}"></i></a>
        <a href="#" class="me-3 text-success"><i class="fas fa-edit" data-id="${user.id}"></i></a>
        <a href="#" class="text-danger"><i class="fas fa-trash-alt" data-id="${user.id}"></i></a>
      </td>
    </tr>
  `;
}

// SHOW MESSAGE 
function showMessage(message, type = "success") {
  const alertClass = type === "success" ? "alert-success" : "alert-danger";

  $(".displaymsg")
    .removeClass("alert-success alert-danger")
    .addClass(`alert ${alertClass}`)
    .html(message)
    .fadeIn()
    .delay(2500)
    .fadeOut();
}

//USER CARD 
function getUserCard(user) {
  const photo = user.photo ?? "default.png";

  return `
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm h-100">
        <img src="uploads/${photo}" class="card-img-top" alt="${user.name}">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">${user.name}</h5>
          <p class="card-text mb-1"><i class="fa fa-envelope"></i> ${user.email}</p>
          <p class="card-text mb-3"><i class="fa fa-phone"></i> ${user.mobile}</p>
          <div class="mt-auto d-flex justify-content-between">
            <button class="btn btn-sm btn-primary view-btn" data-id="${user.id}"><i class="fas fa-eye"></i> View</button>
            <button class="btn btn-sm btn-success edit-btn" data-id="${user.id}"><i class="fas fa-edit"></i> Edit</button>
            <button class="btn btn-sm btn-danger delete-btn" data-id="${user.id}"><i class="fas fa-trash-alt"></i> Delete</button>
          </div>
        </div>
      </div>
    </div>
  `;
}

// GET USERS 
function getUsers() {
  const pageno = $("#currentpage").val() || 1;

  $.ajax({
    url: "ajax.php",
    type: "GET",
    dataType: "json",
    data: { action: "getallusers", page: pageno },
    success: (res) => {
      let usersHTML = "";
      $.each(res.rows, (_, user) => {
        usersHTML += getUserCard(user);
      });

      $("#usercards").html(usersHTML);

      const totalPages = Math.ceil(res.total / 4);
      pagination(totalPages, pageno);
    },
    error: (xhr) => console.error("AJAX Error:", xhr.responseText)
  });
}

// INITIAL LOAD 
$(document).ready(() => getUsers());

//  PAGINATION CLICK 
$(document).on("click", ".page-link", function (e) {
  e.preventDefault();
  const page = $(this).data("page");
  if (page) {
    $("#currentpage").val(page);
    getUsers();
  }
});

//  ADD / UPDATE USER 
$(document).on("submit", "#addform", function (e) {
  e.preventDefault();

  const formData = new FormData(this);
  formData.set("action", "adduser");

  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    dataType: "json",
    success: (res) => {
      console.log("SERVER:", res);

      if (res.status === "added" || res.status === "updated") {
        showMessage(res.message, "success");

        $("#usermodal").modal("hide");
        $("#addform")[0].reset();
        $("#userId").val("");
        $("#currentpage").val(1);
        getUsers();
      } else {
        showMessage(res.message || "Operation failed", "error");
      }
    },
    error: (xhr) => {
      console.error("AJAX Error:", xhr.responseText);
      showMessage("AJAX error occurred", "error");
    }
  });
});

//  ADD NEW USER MODAL 
$("#addUserBtn").on("click", () => {
  $("#addform")[0].reset();
  $("#userId").val("");
  $("#modalTitle").text("Add User");
  $("#submitBtn").text("Save");

  new bootstrap.Modal(document.getElementById("usermodal")).show();
});

//  EDIT USER 
$(document).on("click", ".edit-btn, .fa-edit", function () {
  const uid = $(this).data("id");
  if (!uid) {
    showMessage("Invalid user ID", "error");
    return;
  }

  $.getJSON("ajax.php", { action: "edituserdata", id: uid }, (user) => {
    if (!user || !user.id) {
      showMessage("User not found", "error");
      return;
    }

    $("#pname").val(user.name || "");
    $("#email").val(user.email || "");
    $("#phone").val(user.mobile || "");
    $("#userId").val(user.id);

    $("#modalTitle").text("Edit User");
    $("#submitBtn").text("Update");

    $("#usermodal").modal("show");
  }).fail(() => {
    showMessage("Failed to load user data for editing. Check console for details.", "error");
  });
});


//  DELETE USER 
$(document).on("click", ".delete-btn, .fa-trash-alt", function () {
  const uid = $(this).data("id");

  if (!confirm("Are you sure you want to delete this user?")) return;

  $.post("ajax.php", { action: "deleteuserdata", id: uid }, (res) => {
    if (res.status === "deleted") {
      showMessage("User deleted successfully");
      getUsers();  
    } else {
      showMessage(res.message || "Delete failed", "error");
    }
  }, "json").fail(() => {
    showMessage("Delete request failed. Check console for details.", "error");
  });
});

//  VIEW USER 
$(document).on("click", ".view-btn, .fa-eye", function () {
  const uid = $(this).data("id");
  if (!uid) {
    showMessage("Invalid user ID", "error");
    return;
  }

  $.post("ajax.php", { action: "getuserdata", id: uid }, (user) => {
    if (!user || !user.id) {
      showMessage("User not found", "error");
      return;
    }

    const photo = user.photo ?? "default.png";
    $("#profile").html(
      `<img src="uploads/${photo}" class="mb-3" width="120" alt="${user.name || 'User'}">
      <h5>${user.name || 'N/A'}</h5>
      <p>${user.email || 'N/A'}</p>
      <p>${user.mobile || 'N/A'}</p>`
    );

    $("#userViewModal").modal("show");
  }, "json").fail(() => {
    showMessage("Failed to load user details. Check console for details.", "error");
  });
});

// SEARCH 
$(document).on("keyup", "#search", function () {
  const searchText = $(this).val().trim();
  if (searchText.length > 1) {
    $.ajax({
      url: "ajax.php",
      type: "POST",
      dataType: "json",
      data: { action: "searchuser", searchQuery: searchText },
      success: (res) => {
        let usersHTML = "";
        const users = res.rows || [];
        if (users.length) {
          users.forEach(user => usersHTML += getUserCard(user));
        } else {
          usersHTML = `<div class="col-12 text-center">No users found</div>`;
        }
        $("#usercards").html(usersHTML);
        $("#pagination").hide();
      }
    });
  } else {
    getUsers();
    $("#pagination").show();
  }
});
