<?php
include "connect.php";

/* REGISTER */
if(isset($_POST['register'])){

    $citizen_id = $_POST['citizen_id'];
    $firstname  = $_POST['firstname'];
    $lastname   = $_POST['lastname'];
    $password   = $_POST['password'];
    $confirm    = $_POST['confirm_password'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $role       = $_POST['role'];

    /* USERNAME */
    $username = $citizen_id;

    /* CHECK PASSWORD */
    if($password != $confirm){

        $error = "รหัสผ่านไม่ตรงกัน";

    }else{

        /* CHECK USER */
        $check = "SELECT * FROM users
                  WHERE username='$username'";

        $query_check = mysqli_query($conn,$check);

        if(mysqli_num_rows($query_check) > 0){

            $error = "มีผู้ใช้งานนี้แล้ว";

        }else{

            /* HASH PASSWORD */
            $hashPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            /* INSERT */
            $sql = "INSERT INTO users(

                        citizen_id,
                        firstname,
                        lastname,
                        email,
                        phone,
                        username,
                        password,
                        role

                    ) VALUES(

                        '$citizen_id',
                        '$firstname',
                        '$lastname',
                        '$email',
                        '$phone',
                        '$username',
                        '$hashPassword',
                        '$role'

                    )";

            if(mysqli_query($conn,$sql)){

                echo "
                <script>

                    alert('สมัครสมาชิกสำเร็จ');

                    window.location='login.php';

                </script>
                ";

            }else{

                $error = "เกิดข้อผิดพลาด";

            }

        }

    }

}
?>

<?php
include "header.php";
include "navbar.php";
include "sidebar.php";
?>

<div class="content-wrapper">

  <section class="content pt-4">

    <div class="container-fluid">

      <div class="row justify-content-center">

        <div class="col-lg-10">

          <div class="card card-outline card-primary shadow">

            <!-- HEADER -->
            <div class="card-header text-center">

              <h3 style="font-weight:600;">

                ลงทะเบียนเข้าใช้งานระบบ

              </h3>

            </div>

            <!-- BODY -->
            <div class="card-body">

              <!-- ERROR -->
              <?php if(isset($error)){ ?>

                <div class="alert alert-danger">

                  <?php echo $error; ?>

                </div>

              <?php } ?>

              <form action="" method="POST">

                <!-- USER -->
                <div class="bg-light p-2 mb-3 border rounded">

                  <strong>
                    ข้อมูลผู้ใช้งาน
                  </strong>

                </div>

                <!-- CID -->
                <div class="form-group mb-3">

                  <label>เลขประจำตัวประชาชน</label>

                  <input type="text"
                         name="citizen_id"
                         maxlength="13"
                         class="form-control"
                         required>

                </div>

                <!-- NAME -->
                <div class="row">

                  <div class="col-md-6">

                    <div class="form-group mb-3">

                      <label>ชื่อจริง</label>

                      <input type="text"
                             name="firstname"
                             class="form-control"
                             required>

                    </div>

                  </div>

                  <div class="col-md-6">

                    <div class="form-group mb-3">

                      <label>นามสกุล</label>

                      <input type="text"
                             name="lastname"
                             class="form-control"
                             required>

                    </div>

                  </div>

                </div>

                <!-- PASSWORD -->
                <div class="row">

                  <div class="col-md-6">

                    <div class="form-group mb-3">

                      <label>รหัสผ่าน</label>

                      <input type="password"
                             name="password"
                             class="form-control"
                             required>

                    </div>

                  </div>

                  <div class="col-md-6">

                    <div class="form-group mb-3">

                      <label>ยืนยันรหัสผ่าน</label>

                      <input type="password"
                             name="confirm_password"
                             class="form-control"
                             required>

                    </div>

                  </div>

                </div>

                <!-- CONTACT -->
                <div class="row">

                  <div class="col-md-6">

                    <div class="form-group mb-3">

                      <label>Email</label>

                      <input type="email"
                             name="email"
                             class="form-control">

                    </div>

                  </div>

                  <div class="col-md-6">

                    <div class="form-group mb-3">

                      <label>เบอร์โทร</label>

                      <input type="text"
                             name="phone"
                             class="form-control">

                    </div>

                  </div>

                </div>

                <!-- ROLE -->
                <div class="form-group mb-4">

                  <label>กลุ่มผู้ใช้งาน</label>

                  <select name="role"
                          class="form-control"
                          required>

                    <option value="">
                      -- กรุณาเลือก --
                    </option>

                    <option value="admin">
                      Admin
                    </option>

                    <option value="user">
                      User
                    </option>

                  </select>

                </div>

                <!-- BUTTON -->
                <div class="text-center">

                  <button type="submit"
                          name="register"
                          class="btn btn-primary px-5">

                    <i class="fas fa-user-plus mr-2"></i>

                    ลงทะเบียนเข้าใช้งานระบบ

                  </button>

                </div>

              </form>

            </div>

          </div>

        </div>

      </div>

    </div>

  </section>

</div>

<?php
include "footer.php";
?>