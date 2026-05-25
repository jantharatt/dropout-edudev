<?php
include "header.php";
include "navbar.php";
include "sidebar.php";
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Header -->
  <section class="content-header">

    <div class="container-fluid">

      <div class="row mb-2">

        <div class="col-sm-6">
          <h1>ข้อมูลสถานศึกษา</h1>
        </div>

        <div class="col-sm-6">

          <ol class="breadcrumb float-sm-right">

            <li class="breadcrumb-item">
              <a href="#">หน้าหลัก</a>
            </li>

            <li class="breadcrumb-item active">
              DataTables
            </li>

          </ol>

        </div>

      </div>

    </div>

  </section>

  <!-- Main content -->
  <section class="content">

    <div class="container-fluid">

      <div class="row">

        <div class="col-12">

          <div class="card">

            <div class="card-header">

              <h3 class="card-title">
                รายชื่อสถานศึกษา
              </h3>

            </div>

            <!-- card body -->
            <div class="card-body">

              <table id="example1"
                     class="table table-bordered table-striped">

                <thead>

                  <tr>

                    <th>รหัส</th>
                    <th>สถานศึกษา</th>
                    <th>ตำบล</th>
                    <th>อำเภอ</th>
                    <th>จังหวัด</th>
                    <th>สพท.</th>
                    <th>หน่วยงาน</th>
                    <th>
                      จำนวนนักเรียนที่หลุดจากระบบ
                    </th>

                  </tr>

                </thead>

                <tbody>

                  <!-- แถวที่ 1 -->
                  <tr>

                    <td>1010720039</td>

                    <td>
                      สวนกุหลาบวิทยาลัย
                    </td>

                    <td>
                      วังบูรพาภิรมย์
                    </td>

                    <td>
                      เขตพระนคร
                    </td>

                    <td>
                      กรุงเทพมหานคร
                    </td>

                    <td>
                      สพม.กรุงเทพมหานคร เขต 1
                    </td>

                    <td>
                      สำนักงานคณะกรรมการการศึกษาขั้นพื้นฐาน
                    </td>

                    <td class="text-center">
                      1
                    </td>

                  </tr>

                  <!-- แถวที่ 2 -->
                  <tr>

                    <td>1010720040</td>

                    <td>
                      สตรีวิทยา
                    </td>

                    <td>
                      บวรนิเวศ
                    </td>

                    <td>
                      เขตพระนคร
                    </td>

                    <td>
                      กรุงเทพมหานคร
                    </td>

                    <td>
                      สพม.กรุงเทพมหานคร เขต 1
                    </td>

                    <td>
                      สำนักงานคณะกรรมการการศึกษาขั้นพื้นฐาน
                    </td>

                    <td class="text-center">
                      2
                    </td>

                  </tr>

                  <!-- แถวที่ 3 -->
                  <tr>

                    <td>1010720042</td>

                    <td>
                      วัดราชบพิธ
                    </td>

                    <td>
                      พระบรมมหาราชวัง
                    </td>

                    <td>
                      เขตพระนคร
                    </td>

                    <td>
                      กรุงเทพมหานคร
                    </td>

                    <td>
                      สพม.กรุงเทพมหานคร เขต 1
                    </td>

                    <td>
                      สำนักงานคณะกรรมการการศึกษาขั้นพื้นฐาน
                    </td>

                    <td class="text-center">
                      3
                    </td>

                  </tr>

                </tbody>

              </table>

            </div>
            <!-- /.card-body -->

          </div>
          <!-- /.card -->

        </div>

      </div>

    </div>

  </section>

</div>

<!-- DataTables Script -->
<script>

$(function () {

  $("#example1").DataTable({

    "responsive": true,
    "lengthChange": true,
    "autoWidth": false,
    "pageLength": 10,

    "buttons": [
      "excel",
      "print"
    ],

    "language": {

      "search": "ค้นหา:",

      "lengthMenu":
        "แสดง _MENU_ รายการ",

      "info":
        "แสดง _START_ ถึง _END_ จาก _TOTAL_ รายการ",

      "paginate": {

        "previous": "ก่อนหน้า",
        "next": "ถัดไป"

      }

    }

  }).buttons().container().appendTo(
    '#example1_wrapper .col-md-6:eq(0)'
  );

});

</script>

<?php
include "footer.php";
?>