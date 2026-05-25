<?php
session_start();
include "connect.php";

/* LOGIN */
if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    /* CHECK USERNAME */
    $sql = "SELECT * FROM users
            WHERE username='$username'";

    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {

        $row = mysqli_fetch_assoc($query);

        /* CHECK PASSWORD */
        if (password_verify($password, $row['password'])) {

            /* SESSION */
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['fullname'] = $row['firstname'];
            $_SESSION['role']     = $row['role'];

            /* ADMIN */
            if ($row['role'] == 'admin') {

                header("Location: admin/index.php");
                exit();

            }

            /* USER */
            else if ($row['role'] == 'user') {

                header("Location: user/index.php");
                exit();

            }

        } else {

            $error = "รหัสผ่านไม่ถูกต้อง";

        }

    } else {

        $error = "ไม่พบ Username นี้";

    }

}
?>

<?php 
include "header.php";
include "navbar.php";
include "sidebar.php";
 ?>

<body class="hold-transition login-page">

<div class="login-box">

  <!-- TITLE -->
  <div class="login-logo">

    <h2>
      <b>ระบบพาน้องกลับเข้าเรียน</b>
    </h2>

  </div>

  <!-- CARD -->
  <div class="card card-outline card-primary">

    <div class="card-header text-center">

      <h4>เข้าสู่ระบบ</h4>

    </div>

    <div class="card-body">

      <p class="login-box-msg">
        กรุณากรอกข้อมูลเพื่อเข้าสู่ระบบ
      </p>

      <!-- ERROR -->
      <?php if(isset($error)){ ?>

        <div class="alert alert-danger">

          <?php echo $error; ?>

        </div>

      <?php } ?>

      <!-- FORM -->
      <form action="" method="POST">

        <!-- USERNAME -->
        <div class="input-group mb-3">

          <input type="text"
                 name="username"
                 class="form-control"
                 placeholder="Username"
                 required>

          <div class="input-group-append">

            <div class="input-group-text">

              <span class="fas fa-user"></span>

            </div>

          </div>

        </div>

        <!-- PASSWORD -->
        <div class="input-group mb-3">

          <input type="password"
                 name="password"
                 class="form-control"
                 placeholder="Password"
                 required>

          <div class="input-group-append">

            <div class="input-group-text">

              <span class="fas fa-lock"></span>

            </div>

          </div>

        </div>

        <!-- BUTTON -->
        <button type="submit"
                name="login"
                class="btn btn-primary btn-block">

          เข้าสู่ระบบ

        </button>

      </form>

      <!-- REGISTER -->
      <div class="text-center mt-3">

        <a href="register.php">

          ลงทะเบียนเข้าใช้งานระบบ

        </a>

      </div>

    </div>

  </div>

</div>

</body>

<?php include "footer.php"; ?>