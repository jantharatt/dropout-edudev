<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- Left navbar -->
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

    <!-- Right navbar -->
    <ul class="navbar-nav ml-auto align-items-center">

      <?php if(isset($_SESSION['user_id'])){ ?>

      <!-- USER -->
      <li class="nav-item mr-2">

        <a href="#"
           class="btn btn-success btn-sm">

          <i class="fas fa-user-circle mr-1"></i>

          <?php echo $_SESSION['fullname']; ?>

        </a>

      </li>

      <!-- ROLE -->
      <li class="nav-item mr-2">

        <span class="badge badge-primary p-2">

          <?php echo strtoupper($_SESSION['role']); ?>

        </span>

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

      <?php } else { ?>

      <!-- LOGIN -->
      <li class="nav-item mr-2">

        <a href="login.php"
           class="btn btn-success btn-sm">

          <i class="fas fa-key mr-1"></i>

          เข้าสู่ระบบ

        </a>

      </li>

      <!-- REGISTER -->
      <li class="nav-item">

        <a href="register.php"
           class="btn btn-primary btn-sm">

          <i class="fas fa-user-plus mr-1"></i>

          ลงทะเบียนใช้งานระบบ

        </a>

      </li>

      <?php } ?>

    </ul>

  </nav>
  <!-- /.navbar -->