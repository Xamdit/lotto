<?php
defined('BASEPATH') or exit('No direct script access allowed');

// $csrf = array(
//     'name' => $this->security->get_csrf_token_name(),
//     'hash' => $this->security->get_csrf_hash()
// );

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login LottoHouse</title>
    <link rel="shortcut icon" href="<?= asset_url('img/logo/logo.png') ?>">
    <link rel="stylesheet" href="<?= asset_url('css/app_custom.css') ?>">
    <script src="<?= asset_url('js/jquery-3.6.0.js') ?>"></script>

    <style>
        .theme--dark {
            background: radial-gradient(circle, #e2222a 0, #5d0000 100%);
        }

        .card-login {
            background: radial-gradient(circle, #e2222a 0, #620707 100%);
            border-radius: 2rem;
            color: white;
        }

    </style>
</head>

<body class="main-hide-overflow">

    <main class="d-flex w-100 theme--dark">
        <div class="container d-flex flex-column">
            @yield('content')
        </div>
    </main>
    <script src="<?= asset_url('js/app.js') ?>"></script>

    @stack('scripts')
</body>

</html>
