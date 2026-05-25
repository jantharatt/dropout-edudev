
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- LEFT -->
    <ul class="navbar-nav">

      <li class="nav-item">

        <a class="nav-link"
           data-widget="pushmenu"
           href="#"
           role="button">

          <i class="fas fa-bars"></i>

        </a>

      </li>

    </ul>

    <!-- RIGHT -->
    <ul class="navbar-nav ml-auto align-items-center">

      <!-- PROFILE -->
      <li class="nav-item mr-2">

        <a href="#"
           class="btn btn-light border d-flex align-items-center px-3 py-2">

          <img src="../assets/dist/img/user1-128x128.jpg"
               alt="Admin"
               width="32"
               height="32"
               class="img-circle mr-2">

          <span class="text-dark">

            <?php echo $_SESSION['fullname']; ?>

          </span>

        </a>

      </li>

      <!-- LOGOUT -->
      <li class="nav-item">

        <a href="../login.php"
           class="btn btn-warning d-flex align-items-center px-3 py-2">

          <i class="fas fa-sign-out-alt mr-2"></i>

          <span class="text-dark font-weight-bold">

            ออกจากระบบ

          </span>

        </a>

      </li>

    </ul>

  </nav>
  <!-- /.navbar -->