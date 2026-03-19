<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="shortcut icon" href="<?= asset_url('img/logo/logo.png') ?>">

    <title>@yield('title')</title>

    <link href="<?= asset_url('css/app_custom.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('fontawesome/css/all.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('plugins/toastr/css/toastr.min.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('orgchart/dist/css/jquery.orgchart.min.css') ?>" rel="stylesheet">
    <link href="<?= asset_url('plugins/bootstrap-datetimepicker-master/css/bootstrap-datetimepicker.min.css') ?>"
        rel="stylesheet">
    <script src="<?= asset_url('js/jquery-3.6.0.js') ?>"></script>
    <script src="<?= asset_url('/js/plugin_custom/jquery-cookie-master/src/jquery.cookie.js') ?>"></script>


    <style>
        .loader {
            position: fixed;
            z-index: 99;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loader>img {
            width: 100px;
        }

        .loader.hidden {
            animation: fadeOut 0.1s;
            animation-fill-mode: forwards;
        }

        @keyframes fadeOut {
            100% {
                opacity: 0;
                visibility: hidden;
            }
        }

        .table .thead th {
            color: #fff;
            background-color: #746d94;
            border-color: #49597b;
        }

    </style>

    <script>
        window.addEventListener("load", function() {
            const loader = document.querySelector(".loader");
            loader.className += " hidden"; // class "loader hidden"
        });
    </script>
    @stack('css')

</head>

<body>
    <div class="loader">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <div class="wrapper">

        <input type="hidden" id="csrf-name" value="{{ $csrf['name'] }}">
        <input type="hidden" id="csrf-hash" value="{{ $csrf['hash'] }}">

        @include('layouts/sidebar_menu')

        <div class="main" style="background-color:#e9e7f7!important">
            @include('layouts/header')

            <main class="content {{ empty($classPaddingContent) ? '' : $classPaddingContent }}">
                <div class="container-fluid p-0">

                    @yield('content')
                </div>
            </main>
            @include('layouts/footer')

        </div>
    </div>

    <script src="<?= asset_url('js/app.js') ?>"></script>
    <script src="<?= asset_url('orgchart/dist/js/jquery.orgchart.min.js') ?>"></script>
    <script src="<?= asset_url('plugins/toastr/js/toastr.js') ?>"></script>

    <script src="{{ asset_url('plugins/bootstrap-datetimepicker-master/js/bootstrap-datetimepicker.min.js') }}"></script>
    <script src="{{ asset_url('plugins/bootstrap-datetimepicker-master/js/locales/bootstrap-datetimepicker.th.js') }}">
    </script>

    <script>
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-center",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
    </script>

    <script>
        $(function() {
            // $("#loader").hide();

            $('.datepicker,.input-daterange').datetimepicker({
                format: 'dd/mm/yyyy hh:ii',
                autoclose: true,
                language: 'th',
                todayBtn: true
            });

            $('.datepicker-notime').datetimepicker({
                format: 'dd/mm/yyyy',
                autoclose: true,
                minView: 2,
                language: 'th',
                pickTime: false,
            })
        });
    </script>



    @if (!empty($_SESSION['alert_show']) && $_SESSION['alert_show'] == true)

        @if ($_SESSION['alert_type'] == 'success')
            <script>
                toastr.success("{{ $_SESSION['alert_msg'] }}")
            </script>
        @else
            <script>
                toastr.error("{{ $_SESSION['alert_msg'] }}")
            </script>
        @endif
        @php unset($_SESSION['alert_show']); @endphp
    @endif

    @stack('scripts')

</body>

</html>
