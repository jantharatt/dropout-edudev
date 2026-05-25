<?php
include "header.php";
include "navbar.php";
include "sibar.php";
include "footer.php";

?>


 <?php

// ========================
// ข้อมูลเริ่มต้น
// ========================
$data = [
    "fullname" => "สมชาย ใจดี",
    "username" => "admin",
    "email" => "admin@gmail.com",
    "cardid" => "1234567891011",
    "work" => "school",
    "schoolcode" => "1010720040",
    "schoolname" => "มหาวิทยาลัย",
    "subdistrict" => "บางรัก",
    "district" => "เขตบางรัก",
    "province" => "กรุงเทพมหานคร",
    "office" => "สพป.กรุงเทพมหานคร เขต 1",
    "department" => "สำนักงานคณะกรรมการการศึกษาขั้นพื้นฐาน"
];

// ========================
// เมื่อกดบันทึกข้อมูล
// ========================
if(isset($_POST['save'])){

    foreach($data as $key => $value){
        $data[$key] = $_POST[$key];
    }

    $edit = false;

}else{

    // เมื่อกดแก้ไข
    $edit = isset($_GET['edit']);
}

?>

<div class="content-wrapper">

    <!-- ส่วนหัว -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="text-center">ข้อมูลของผู้ใช้งาน</h1>
        </div>
    </section>

    <!-- เนื้อหา -->
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">

                <div class="col-md-8">

                    <div class="card">

                        <div class="card-body">

                            <!-- รูปโปรไฟล์ -->
                            <div class="text-center mb-3">

                                <img src="../assets/dist/img/user4-128x128.jpg"
                                     class="img-circle elevation-2"
                                     width="80"
                                     height="80">

                            </div>

                            <!-- ฟอร์ม -->
                            <form method="post">

                                <table class="table table-bordered">

                                    <!-- ชื่อ -->
                                    <tr>
                                        <td width="30%">ชื่อ - สกุล</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="fullname"
                                                       class="form-control"
                                                       value="<?php echo $data['fullname']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['fullname']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- Username -->
                                    <tr>
                                        <td>Username</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="username"
                                                       class="form-control"
                                                       value="<?php echo $data['username']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['username']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- Email -->
                                    <tr>
                                        <td>Email</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="email"
                                                       name="email"
                                                       class="form-control"
                                                       value="<?php echo $data['email']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['email']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- บัตรประชาชน -->
                                    <tr>
                                        <td>หมายเลขบัตรประชาชน</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="cardid"
                                                       class="form-control"
                                                       value="<?php echo $data['cardid']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['cardid']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- สังกัดใช้งาน -->
                                    <tr>
                                        <td>สังกัดใช้งาน</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="work"
                                                       class="form-control"
                                                       value="<?php echo $data['work']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['work']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- รหัสโรงเรียน -->
                                    <tr>
                                        <td>รหัสโรงเรียน</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="schoolcode"
                                                       class="form-control"
                                                       value="<?php echo $data['schoolcode']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['schoolcode']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- ชื่อโรงเรียน -->
                                    <tr>
                                        <td>ชื่อโรงเรียน</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="schoolname"
                                                       class="form-control"
                                                       value="<?php echo $data['schoolname']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['schoolname']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- ตำบล -->
                                    <tr>
                                        <td>ตำบล/แขวง</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="subdistrict"
                                                       class="form-control"
                                                       value="<?php echo $data['subdistrict']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['subdistrict']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- อำเภอ -->
                                    <tr>
                                        <td>อำเภอ/เขต</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="district"
                                                       class="form-control"
                                                       value="<?php echo $data['district']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['district']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- จังหวัด -->
                                    <tr>
                                        <td>จังหวัด</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="province"
                                                       class="form-control"
                                                       value="<?php echo $data['province']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['province']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- เขตพื้นที่ -->
                                    <tr>
                                        <td>สำนักงานเขตพื้นที่การศึกษา</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="office"
                                                       class="form-control"
                                                       value="<?php echo $data['office']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['office']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                    <!-- สังกัด -->
                                    <tr>
                                        <td>สังกัด</td>
                                        <td>

                                            <?php if($edit){ ?>

                                                <input type="text"
                                                       name="department"
                                                       class="form-control"
                                                       value="<?php echo $data['department']; ?>">

                                            <?php }else{ ?>

                                                <?php echo $data['department']; ?>

                                            <?php } ?>

                                        </td>
                                    </tr>

                                </table>

                                <!-- ปุ่ม -->
                                <div class="text-center mt-3">

                                    <?php if($edit){ ?>

                                        <button type="submit"
                                                name="save"
                                                class="btn btn-success">

                                            บันทึกข้อมูล

                                        </button>

                                        <a href="profile.php"
                                           class="btn btn-secondary">

                                            ยกเลิก

                                        </a>

                                    <?php }else{ ?>

                                        <a href="?edit=true"
                                           class="btn btn-primary">

                                            แก้ไขข้อมูล

                                        </a>

                                    <?php } ?>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

</div>

<style>

.table td{
    vertical-align: middle;
    font-size: 14px;
}

.form-control{
    border-radius: 3px;
}

.card{
    border-radius: 5px;
}

.btn{
    min-width: 120px;
}

</style>