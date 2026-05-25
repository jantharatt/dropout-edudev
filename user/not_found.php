<?php
include "header.php";
include "navbar.php";
include "sibar.php";
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Main content -->
  <section class="content pt-3">

    <div class="container-fluid">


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

  <div class="modal-dialog modal-xl">

    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header bg-light">

        <h5 class="modal-title text-success">
          ข้อมูลนักเรียน
        </h5>

        <button type="button"
                class="close"
                data-dismiss="modal">

          <span>&times;</span>

        </button>

      </div>

      <!-- Body -->
      <div class="modal-body bg-light">



        <!-- ตารางข้อมูล -->
        <table class="table table-bordered table-sm bg-white">

        </table>

        <!-- ปุ่ม -->
        <div class="text-center mb-3">

          <button class="btn btn-success">
            บันทึกการติดตาม
          </button>

        </div>

        <!-- Google Map -->
        <iframe
          src="https://maps.google.com/maps?q=13.7563,100.5018&z=13&output=embed"
          width="100%"
          height="350"
          style="border:0;"
          allowfullscreen=""
          loading="lazy">
        </iframe>

      </div>

    </div>

  </div>

</div>

<?php
include "footer.php";
?>