<?php
include "header.php";
include "navbar.php";
include "sidebar.php";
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
            <div class="col-lg-3 col-6">
              <div class="small-box bg-info">

                <div class="inner">
                  <h3>137,607</h3>
                  <p>ทั้งหมด</p>
                </div>

                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>

                <a href="#" class="small-box-footer">
                  เพิ่มเติม
                  <i class="fas fa-arrow-circle-right"></i>
                </a>

              </div>
            </div>

            <!-- BOX 2 -->
            <div class="col-lg-3 col-6">
              <div class="small-box bg-success">

                <div class="inner">
                  <h3>5,058</h3>
                  <p>ติดตามพบตัว</p>
                </div>

                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>

                <a href="#" class="small-box-footer">
                  เพิ่มเติม
                  <i class="fas fa-arrow-circle-right"></i>
                </a>

              </div>
            </div>

            <!-- BOX 3 -->
            <div class="col-lg-3 col-6">
              <div class="small-box bg-warning">

                <div class="inner">
                  <h3>132,549</h3>
                  <p>ยังไม่ได้ติดตาม</p>
                </div>

                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>

                <a href="#" class="small-box-footer">
                  เพิ่มเติม
                  <i class="fas fa-arrow-circle-right"></i>
                </a>

              </div>
            </div>

            <!-- BOX 4 -->
            <div class="col-lg-3 col-6">
              <div class="small-box bg-danger">

                <div class="inner">
                  <h3>0</h3>
                  <p>ติดตามแล้วไม่พบตัว</p>
                </div>

                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>

                <a href="#" class="small-box-footer">
                  เพิ่มเติม
                  <i class="fas fa-arrow-circle-right"></i>
                </a>

              </div>
            </div>

          </div>

        </div>
      </div>

      <!-- CHART ROW -->
      <div class="row">

        <!-- CHART 1 -->
        <div class="col-md-6">

          <div class="card card-primary">

            <div class="card-header">
              <h3 class="card-title">
                จำนวนนักเรียนทั้งหมด
              </h3>
            </div>

            <div class="card-body">
              <canvas id="donutChart1"
                style="min-height:300px;height:300px;max-width:100%;">
              </canvas>
            </div>

          </div>

        </div>

        <!-- CHART 2 -->
        <div class="col-md-6">

          <div class="card card-warning">

            <div class="card-header">
              <h3 class="card-title">
                จำนวนนักเรียนที่ยังไม่ได้ติดตาม
              </h3>
            </div>

            <div class="card-body">
              <canvas id="donutChart2"
                style="min-height:300px;height:300px;max-width:100%;">
              </canvas>
            </div>

          </div>

        </div>

      </div>

      <!-- SECOND ROW -->
      <div class="row">

        <!-- CHART 3 -->
        <div class="col-md-6">

          <div class="card card-success">

            <div class="card-header">
              <h3 class="card-title">
                จำนวนนักเรียนที่ติดตามพบตัว
              </h3>
            </div>

            <div class="card-body">
              <canvas id="donutChart3"
                style="min-height:300px;height:300px;max-width:100%;">
              </canvas>
            </div>

          </div>

        </div>

        <!-- CHART 4 -->
        <div class="col-md-6">

          <div class="card card-danger">

            <div class="card-header">
              <h3 class="card-title">
                จำนวนนักเรียนที่ติดตามไม่พบตัว
              </h3>
            </div>

            <div class="card-body">
              <canvas id="donutChart4"
                style="min-height:300px;height:300px;max-width:100%;">
              </canvas>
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