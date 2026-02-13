<nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow">

  <div class="container-fluid">

    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="#">
        Buku Tamu Digital
    </a>

    <!-- Toggle -->
    <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse"
         id="navbarSupportedContent">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link active"
             href="tabel.php">
             Data Tamu
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="form.php">
             Input Tamu
          </a>
        </li>

        <!-- Dropdown -->
        <li class="nav-item dropdown">

          <a class="nav-link dropdown-toggle"
             href="#"
             role="button"
             data-bs-toggle="dropdown">

             Menu Lain
          </a>

          <ul class="dropdown-menu">

            <li>
              <a class="dropdown-item"
                 href="pagination.php">
                 Pagination
              </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item"
                 href="#">
                 About
              </a>
            </li>

          </ul>

        </li>

      </ul>

    </div>
  </div>
</nav>

<!-- CSS Theme -->
<style>

/* Navbar Gradient */
.custom-navbar{
    background: linear-gradient(45deg, #c44392, #e042f8);
}

/* Brand */
.navbar-brand{
    font-size:20px;
}

/* Hover menu */
.nav-link:hover{
    color: #ffd6f4 !important;
}

</style>
