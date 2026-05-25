<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* CHECK LOGIN */
if(!isset($_SESSION['role'])){

    header("Location: ../login.php");
    exit();

}

/* CHECK ROLE */
if($_SESSION['role'] != 'admin'){

    header("Location: ../login.php");
    exit();

}

/* INCLUDE */
include "header.php";
include "navbar.php";
include "sibar.php";

?>
<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content pt-3">
    <div class="container-fluid">
      <!-- CARD TOP -->
      <div class="card card-primary">

        <div class="card-header">
          <h3 class="card-title">
            จำนวนนักเรียนทั้งหมด จำแนกตามสถานะการติดตาม
          </h3>
        </div>

        <div class="card-body">

          <!-- Small Box -->
          <div class="row">

            <!-- BOX 1 -->
            <div class="col-lg-4 col-6">
              <div class="small-box bg-info">

                <div class="inner">
                  <h3>2</h3>
                  <p>ทั้งหมด</p>
                </div>

                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>


              </div>
            </div>

            <!-- BOX 2 -->
            <div class="col-lg-4 col-6">
              <div class="small-box bg-success">

                <div class="inner">
                  <h3>1</h3>
                  <p>ติดตามแล้ว</p>
                </div>

                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>

              </div>
            </div>

            <!-- BOX 3 -->
            <div class="col-lg-4 col-6">
              <div class="small-box bg-warning">

                <div class="inner">
                  <h3>1</h3>
                  <p>ยังไม่ได้ติดตาม</p>
                </div>

                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
              </div>
            </div>



          </div>

        </div>
      </div>


<!-- ตาราง -->
<div class="row">
  <div class="col-12">

    <div class="card">

      <div class="card-header">
        <h3 class="card-title">ข้อมูลนักศึกษา</h3>
      </div>

      <div class="card-body">

        <table id="example1" class="table table-bordered table-striped">

          <thead class="bg-success text-white">
            <tr>
              <th>รหัสโรงเรียน</th>
              <th>ชื่อโรงเรียน</th>
              <th>เลขประจำตัว</th>
              <th>ชื่อ</th>
              <th>นามสกุล</th>
              <th>ชั้นปัจจุบัน</th>
              <th>สถานะการติดต่อ</th>
              <th>ที่ตั้ง</th>
            </tr>
          </thead>

          <tbody>

            <!-- ROW 1 -->
            <tr>
              <td>1010720040</td>
              <td>สตรีวิทยา</td>
              <td>50669</td>
              <td>ชนิษา</td>
              <td>สุขใส</td>
              <td>มัธยมศึกษาปีที่ 4</td>

              <td>
                <span class="badge badge-success">
                  ติดตามแล้วพบกัน
                </span>
              </td>

              <td class="text-center">

                <!-- ปุ่มเปิด Modal -->
                <button class="btn btn-success btn-sm"
                        data-toggle="modal"
                        data-target="#mapModal">

                  <i class="fas fa-map-marked-alt"></i>

                </button>

              </td>
            </tr>

            <!-- ROW 2 -->
            <tr>
              <td>1010720040</td>
              <td>สตรีวิทยา</td>
              <td>48535</td>
              <td>วรณัฐ</td>
              <td>จันทร์ทิม</td>
              <td>มัธยมศึกษาปีที่ 4</td>

              <td>
                <span class="badge badge-secondary">
                  ยังไม่ได้ติดตาม
                </span>
              </td>

              <td class="text-center">

                <button class="btn btn-secondary btn-sm"
                        data-toggle="modal"
                        data-target="#mapModal">

                  <i class="fas fa-map-marked-alt"></i>

                </button>

              </td>
            </tr>

          </tbody>

        </table>

      </div>
    </div>

  </div>
</div>

<!-- แผนที่ -->
<div class="row">

  <div class="col-12">

    <div class="card">

      <div class="card-header">
        <h3 class="card-title">แผนที่</h3>
      </div>

      <div class="card-body p-0">

        <iframe
          src="https://maps.google.com/maps?q=bangkok&t=&z=13&ie=UTF8&iwloc=&output=embed"
          width="100%"
          height="500"
          style="border:0;"
          allowfullscreen=""
          loading="lazy">
        </iframe>

      </div>

    </div>

  </div>

</div>

<!-- Modal -->
<div class="modal fade" id="mapModal">

  <div class="modal-dialog modal-lg">

    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header bg-success text-white">

        <h5 class="modal-title">
          ข้อมูลนักเรียน
        </h5>

        <button type="button"
                class="close text-white"
                data-dismiss="modal">

          <span>&times;</span>

        </button>

      </div>

      <!-- Body -->
      <div class="modal-body">

        <div class="text-center mb-4">

          <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
               width="90"
               class="rounded-circle border">

        </div>

        <table class="table table-bordered">

          <tr>
            <th width="35%">เลขประจำตัวประชาชน</th>
            <td>1234567890123</td>
          </tr>

          <tr>
            <th>ชื่อ - สกุล</th>
            <td>ชนิษา สุขใส</td>
          </tr>

          <tr>
            <th>ผู้ปกครอง</th>
            <td>สมหญิง สุขใส</td>
          </tr>

          <tr>
            <th>เบอร์โทรผู้ปกครอง</th>
            <td>081-234-5678</td>
          </tr>

        </table>

      </div>

      <!-- Footer -->
      <div class="modal-footer">

        <button type="button"
                class="btn btn-secondary"
                data-dismiss="modal">

          ปิด

        </button>

      </div>

    </div>

  </div>

</div>

<!-- DataTables -->
<script>
  $(function () {

    $("#example1").DataTable({
      responsive: true,
      lengthChange: true,
      autoWidth: false,
      pageLength: 10
    });

  });
</script>

</div>
<?php
include "footer.php";
?>