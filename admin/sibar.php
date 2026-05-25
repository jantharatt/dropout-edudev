<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-light-success elevation-2">

  <!-- Brand Logo -->
  <a href="#" class="brand-link text-center">

    <img src="../assets/dist/img/map.PNG"
         alt="Logo"
         class="brand-image img-circle elevation-2"
         style="opacity: .9">

    <span class="brand-text font-weight-normal">
      พาน้องกลับเข้าเรียน
    </span>

  </a>

  <!-- Sidebar -->
  <div class="sidebar">

    <!-- Sidebar Menu -->
    <nav class="mt-2">

      <ul class="nav nav-pills nav-sidebar flex-column"
          data-widget="treeview"
          role="menu"
          data-accordion="false">

        <li class="nav-item">

          <a href="index.php" class="nav-link">

            <i class="nav-icon fas fa-home"></i>

            <p>หน้าหลัก</p>

          </a>

        </li>
        <li class="nav-item">

          <a href="school.php" class="nav-link">

            <i class="nav-icon fas fa-university"></i>

            <p>รายชื่อสถานศึกษา</p>

          </a>

        </li>

        <!-- ยังไม่ได้ติดตาม -->
        <li class="nav-item">

          <a href="not_follow.php" class="nav-link">

            <i class="nav-icon fas fa-user-times"></i>

            <p>ยังไม่ได้ติดตาม</p>

          </a>

        </li>

        <!-- ติดตามแล้ว -->
        <li class="nav-item">

          <a href="followed.php" class="nav-link">

            <i class="nav-icon fas fa-user-check"></i>

            <p>ติดตามแล้ว</p>

          </a>

        </li>

        <!-- ติดตามไม่พบ -->
        <li class="nav-item">

          <a href="not_found.php" class="nav-link">

            <i class="nav-icon fas fa-user-slash"></i>

            <p>ติดตามไม่พบ</p>

          </a>

        </li>

                        <!-- จัดการผู้ใช้งาน -->
                <li class="nav-item has-treeview">

                    <a href="#" class="nav-link">

                        <i class="nav-icon fas fa-users"></i>

                        <p>
                            จัดการผู้ใช้งาน
                            <i class="right fas fa-angle-left"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">

                            <a href="user_list.php"
                               class="nav-link">

                                <i class="far fa-circle nav-icon"></i>

                                <p>รายการผู้ใช้งาน</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="add_user.php"
                               class="nav-link">

                                <i class="far fa-circle nav-icon"></i>

                                <p>เพิ่มผู้ใช้งาน</p>

                            </a>

                        </li>

                    </ul>

                </li>

        <!-- Logout -->
        <li class="nav-item">

          <a href="../login.php" class="nav-link">

            <i class="nav-icon fas fa-sign-out-alt"></i>

            <p>ออกจากระบบ</p>

          </a>

        </li>

      </ul>

    </nav>
    <!-- /.sidebar-menu -->

  </div>
  <!-- /.sidebar -->

</aside>


