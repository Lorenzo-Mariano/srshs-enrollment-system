<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar with Full Logo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Logo Style */
    .logo-full {
      height: 55px;            /* good default size */
      width: auto;
      object-fit: contain;
      transition: transform 0.2s ease-in-out;
    }

    /* Hover effect */
    .logo-full:hover {
      transform: scale(1.05);
    }

    /* Navbar height control */
    .navbar {
      height: 70px;
    }
  </style>
</head>
<body>
  
  <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom px-3">

  

    <!-- Logo centered -->
    <a class="navbar-brand mx-auto" href="#">
      <img src="{{ asset('images/logos/logos.png') }}" 
           class="logo-full" 
           alt="Logo">
    </a>
  </nav>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Bootstrap Icons (for the sidebar toggle icon) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>
