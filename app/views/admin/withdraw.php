<!DOCTYPE html>
<html lang="en">

<?php

$data = $this->admin_model->withdraw_manage();

$count = $this->admin_model->count_withdraw();

$withdraw_success = $this->admin_model->last_Withdraw_sucess();

$withdraw_Unsuccess = $this->admin_model->last_Withdraw_Unsuccess();

$user = $this->session->userdata('admin');

$check = $this->admin_model->admin_stats($user);

$balance2_7 = $this->load->library('scb');

$bank = $this->admin_model->bank();

?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="shortcut icon" href="<?= asset_url('img/logo/logo.png') ?>">

    <title>รายการถอน</title>

    <link href="<?= asset_url('css/app_custom.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('fontawesome/css/all.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('plugins/toastr/css/toastr.min.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('orgchart/dist/css/jquery.orgchart.min.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('plugins/bootstrap-datetimepicker-master/css/bootstrap-datetimepicker.min.css') ?>"
        rel="stylesheet">
    <script src="<?= asset_url('js/jquery-3.6.0.js') ?>"></script>

    <style>
    .card-ai {
        background-color: #333333 !important;
    }

    .scb {
        color: #fff;
        background-color: #5c2583 !important;
    }
    </style>
</head>

<body>

    <div class="wrapper">

        <?php $this->load->view('/admin/nav3') ?>

        <div class="main">
            <?php $this->load->view('/admin/nav2') ?>

            <main class="content">
                <div class="container-fluid p-0">
                    <h1 class="h3 mb-3">รายการถอน</h1>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">รายการถอน</h5>
                                </div>
                                <div class="card-body">

                                    <div class="container-fluid">
                                        <div class='col-md-12'>

                                            <div class="shadow p-3 mb-5 bg-white rounded bg-silver">

                                                <div class="card card-header card-ai text-light">

                                                    <p style="color:DeepPink;"><i
                                                            class="fas fa-credit-card"></i>&nbsp;การถอน
                                                        <button class="btn btn-outline-success btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#balance_info"
                                                            id='balance_pro2'>ดูยอดเงินบัญชี</button>
                                                    </p>
                                                </div>

                                                <div class="table-responsive table-responsive-data2">

                                                    <table class="table" style="width:100%" id="tb_ufa">
                                                        <thead>
                                                            <tr>
                                                                <td>ชื่อผู้ใช้งาน</td>
                                                                <td>ชื่อ-สกุล</td>
                                                                <td>เลขบัญชี</td>
                                                                <td>ธนาคาร</td>
                                                                <td>จำนวนเงิน</td>
                                                                <td>จัดการ</td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($data as $row) { ?>

                                                            <tr class="tr-shadow">
                                                                <td><?= $row['username'] ?></td>
                                                                <td><?= $row['name'] ?></td>
                                                                <td><?= $row['accnum'] ?></td>
                                                                <td><?= $row['bank_name'] ?></td>
                                                                <td><?= number_format($row['amount']) ?></td>
                                                                <td>
                                                                    <!-- <a id='approve' amount='<?= $row['amount'] ?>' id-w='<?= $row['tid'] ?>' class='btn btn-outline-success btn-sm'> อนุมัติ(ออโต้)</a> -->
                                                                    <button id='approve' amount='<?= $row['amount'] ?>'
                                                                        id-w='<?= $row['tid'] ?>'
                                                                        class='btn btn-outline-success btn-sm'>
                                                                        อนุมัติ(โอนออโต้)</button>
                                                                    <a href='?manage&id=<?= $row['tid'] ?>&stats=approve'
                                                                        class='btn btn-outline-info btn-sm'>
                                                                        อนุมัติ(โอนมือ)</a>

                                                                    <a href='?manage&id=<?= $row['tid'] ?>&stats=Notapproved'
                                                                        class='btn btn-outline-danger btn-sm'>
                                                                        ไม่อนุมัติ</a>
                                                                </td>
                                                            </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class='col-md-12'>
                                            <div class="shadow p-3 mb-5 bg-white rounded bg-silver">
                                                <div class="card card-header card-ai text-light">
                                                    <p style="color:DeepPink;"><i
                                                            class="fas fa-credit-card"></i>&nbsp;รายการถอนล่าสุดที่สำเร็จ
                                                    </p>
                                                </div>
                                                <div class="table-responsive table-responsive-data2">
                                                    <table class="table" style="width:100%" id="tb_ds">
                                                        <thead>
                                                            <tr class="tr-shadow">
                                                                <td>ชื่อผู้ใช้งาน</td>
                                                                <td>ชื่อ-สกุล</td>
                                                                <td>เลขบัญชี</td>
                                                                <td>ธนาคาร</td>
                                                                <td>จำนวนเงิน</td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($withdraw_success  as $row) { ?>

                                                            <tr class="tr-shadow">
                                                                <td><?= $row['username'] ?></td>
                                                                <td><?= $row['name'] ?></td>
                                                                <td><?= $row['accnum'] ?></td>
                                                                <td><?= $row['bank_name'] ?></td>
                                                                <td><?= number_format($row['amount']) ?></td>
                                                            </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class='col-md-12'>

                                            <div class="shadow p-3 mb-5 bg-white rounded bg-silver">
                                                <div class="card card-header card-ai text-light">
                                                    <p style="color:DeepPink;"><i
                                                            class="fas fa-credit-card"></i>&nbsp;รายการถอนล่าสุดที่ไม่สำเร็จ
                                                    </p>
                                                </div>
                                                <div class="table-responsive table-responsive-data2">
                                                    <table class="table" style="width:100%" id="tb_du">
                                                        <thead>
                                                            <tr>
                                                                <td>ชื่อผู้ใช้งาน</td>
                                                                <td>ชื่อ-สกุล</td>
                                                                <td>เลขบัญชี</td>
                                                                <td>ธนาคาร</td>
                                                                <td>จำนวนเงิน</td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($withdraw_Unsuccess  as $row) { ?>

                                                            <tr class="tr-shadow">
                                                                <td><?= $row['username'] ?></td>
                                                                <td><?= $row['name'] ?></td>
                                                                <td><?= $row['accnum'] ?></td>
                                                                <td><?= $row['bank_name'] ?></td>
                                                                <td><?= number_format($row['amount']) ?></td>
                                                            </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <?php $this->load->view('/admin/footer') ?>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="balance_info" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">ยอดเงินคงเหลือ</h5>

                </div>
                <div class="modal-body">
                    <div class="col-12 mb-2 ">


                        <div class="list-group-item scb ">
                            <div class="d-flex w-100 justify-content-between">
                                <div style="text-align: left;">
                                    <h5 class="mb-1 text-light"><?= $bank["account_number"] ?></h5>
                                    <!-- <div class="small">ชื่อบัญชี นาฎยา เกษศรัทธา<br>ธนาคารไทยพาณิช<br><p id="balance2"></p></div> -->
                                    <div class="small">ชื่อบัญชี <?= $bank["account_name"] ?><br>ธนาคารไทยพาณิช<br>
                                        <p id="balance3"></p>
                                        <div class="spinner-border text-primary" style="display:none;" role="status"
                                            id="load-spiner">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="check_re_baba">refresh</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                </div>
            </div>
        </div>
    </div>



    <script src="<?= asset_url('js/app.js') ?>"></script>
    <script src="<?= asset_url('orgchart/dist/js/jquery.orgchart.min.js') ?>"></script>
    <script src="<?= asset_url('plugins/toastr/js/toastr.js') ?>"></script>

    <!-- data table-->
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>


    <script>
    $(document).ready(function() {
        $('#tb_ufa').DataTable();
        $('#tb_ds').DataTable();
        $('#tb_du').DataTable();
    });
    </script>

    <script>
    $(document).ready(function() {

        $('#balance_pro2,#check_re_baba').click(() => {
            $.ajax({
                url: "<?= base_url('/api/checkbaba') ?>",
                method: 'get',
                beforeSend: function() {
                    $('#load-spiner').css('display', 'block')
                    $('#balance3').text('')
                },
                complete: function() {
                    $('#load-spiner').css('display', 'none')
                },
                success: function(data) {
                    console.log(data);
                    if (data.status != 500) {


                        dd = data.result
                        //html = '<div class="progress"> <div class="progress-bar" role="progressbar" aria-valuenow="'+ Number(dd [0])+'" aria-valuemin="0" aria-valuemax="'+ Number(dd [1])+'" style="width:'+ Number(dd [0])+'%">'+ Number(dd [0])+' </div> </div>'
                        console.log(dd);
                        $('#balance3').text("ยอดเงินในบัญชี SCB (ฝากถอน) : " + data.result +
                            " บาท")

                    } else {
                        $('#balance3').text(
                            "ระบบไม่สามารถเช็คยอดเงินได้ กรุณาเว้นช่วงเวลา หรือลองใหม่อีกครั้ง"
                        )
                    }
                }
            });
        })

    })
    </script>


</body>

</html>