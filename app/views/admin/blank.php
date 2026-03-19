<!DOCTYPE html>
<html lang="en">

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


</head>

<body>

    <div class="wrapper">

        <?php $this->load->view('/admin/nav3') ?>

        <div class="main">
            <?php $this->load->view('/admin/nav2') ?>

            <main class="content">
                <div class="container-fluid p-0">
                    <h1 class="h3 mb-3">Blank Page</h1>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Empty card</h5>
                                </div>
                                <div class="card-body">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
            <?php $this->load->view('/admin/footer') ?>

        </div>
    </div>

    <script src="<?= asset_url('js/app.js') ?>"></script>
    <script src="<?= asset_url('orgchart/dist/js/jquery.orgchart.min.js') ?>"></script>
    <script src="<?= asset_url('plugins/toastr/js/toastr.js') ?>"></script>


</body>

</html>