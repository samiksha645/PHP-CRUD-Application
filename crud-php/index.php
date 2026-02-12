<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP CRUD</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

  <!-- Font Imports (Updated for Professional Fonts) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
</head>
<body> 
<div class="container my-4"> 

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">PHP Advanced CRUD</h2> 
    <button class="btn btn-dark" id="addUserBtn">Add New User</button>
  </div>

  <!-- Message -->
  <div class="displaymsg text-center mb-3" style="display:none;"></div>

  <!-- Search -->
  <div class="input-group mb-4">
    <span class="input-group-text bg-dark text-light">
      <i class="fas fa-search"></i>
    </span>
    <input
      type="text"
      class="form-control"
      id="search"
      placeholder="Search user..."
      autocomplete="off">
  </div>

  <!-- User Cards -->
  <div class="row g-4" id="usercards">
  </div>

  <!-- Pagination -->
  <div id="pagination" class="mt-4 d-flex justify-content-center"></div>
  <input type="hidden" id="currentpage" value="1">
</div>

<!-- Modals -->
<?php include 'form.php'; ?>
<?php include 'profile.php'; ?>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="js/script.js"></script>

</body>
</html>