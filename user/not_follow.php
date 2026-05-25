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

        <!-- รูป -->
        <div class="text-center mb-3">

          <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
               class="rounded-circle shadow"
               width="90"
               height="90">

          <div class="mt-2 font-weight-bold">
            ชนิษา สุขใส
          </div>

        </div>

        <!-- ตารางข้อมูล -->
        <table class="table table-bordered table-sm bg-white">

          <tr>
            <td width="25%">เลขประจำตัวประชาชน</td>
            <td>1234567890123</td>
          </tr>

          <tr>
            <td>เลขประจำตัวนักเรียน</td>
            <td>50669</td>
          </tr>

          <tr>
            <td>ที่อยู่ปัจจุบัน</td>
            <td>
              บ้านเลขที่ 99/9 แขวงบางเขน เขตบางเขน กรุงเทพมหานคร
            </td>
          </tr>

          <tr>
            <td>ผู้ปกครอง</td>
            <td>สมหญิง สุขใส</td>
          </tr>

          <tr>
            <td>เบอร์โทรผู้ปกครอง</td>
            <td>081-234-5678</td>
          </tr>

          <tr>
            <td>บิดา</td>
            <td>สมชาย สุขใส</td>
          </tr>

          <tr>
            <td>เบอร์โทรบิดา</td>
            <td>089-888-9999</td>
          </tr>

          <tr>
            <td>มารดา</td>
            <td>สมหญิง สุขใส</td>
          </tr>

          <tr>
            <td>เบอร์โทรมารดา</td>
            <td>088-777-6666</td>
          </tr>

          <tr>
            <td>ที่อยู่ตามทะเบียนบ้าน</td>
            <td>
              บ้านเลขที่ 99/9 แขวงบางเขน เขตบางเขน กรุงเทพมหานคร
            </td>
          </tr>

          <tr>
            <td>สถานะการติดตาม</td>

            <td>
              <span class="badge badge-success p-2">
                ติดตามแล้วพบกัน
              </span>
            </td>
          </tr>

          <tr>
            <td>ภาพถ่ายบ้านปัจจุบัน</td>

            <td>
              ไม่มี
            </td>
          </tr>

          <tr>
            <td>ความเห็นถึงของชุมชน</td>

            <td>
              นักเรียนพักอาศัยอยู่กับญาติ
            </td>
          </tr>

          <tr>
            <td>บันทึกเมื่อ</td>

            <td>
              1/24/2022 11:58:26 AM
            </td>
          </tr>

          <tr>
            <td>ปรับปรุงล่าสุดโดย</td>

            <td>
              0000000000000
            </td>
          </tr>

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