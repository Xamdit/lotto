<?php
defined('BASEPATH') or exit('No direct script access allowed');

// $csrf = array(
//     'name' => $this->security->get_csrf_token_name(),
//     'hash' => $this->security->get_csrf_hash()
// );

?>
@extends('layouts.master')
@section('content')
    <input type="hidden" value="{{ empty($_SESSION['alert_login']) ? '' : $_SESSION['alert_login'] }}" id="alert-login">
    <div class="row vh-100">
        <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
            <div class="d-table-cell align-middle">
                <div class="card card-login" style="border-radius: 3rem;">
                    <div class="card-body card-login">
                        <div class="m-sm-4">

                            <div class="text-center mt-3">
                                <img src="{{ asset_url('/img/logo/allnewlotto.png') }}" class="img-fluid mb-3" width="50%">
                                <h1 class="text-light"><b>เข้าสู่ระบบการใช้งาน</b></h1>
                            </div>
                            <form action="<?= url('checklogin') ?>" method="post">
                                <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="mb-3">
                                    <label class="form-label fs-4">ชื่อผู้ใช้ :</label>
                                    <input id="username" class="form-control form-control-lg" type="text" name="username"
                                        placeholder="กรอก ชื่อผู้ใช้งาน" value="{{ $username }}"
                                        oninvalid="this.setCustomValidity('กรุณากรอข้อมูลให้ครบถ้วน')"
                                        oninput="setCustomValidity('')" required />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fs-4">รหัสผ่าน :</label>
                                    <input id="password" class="form-control form-control-lg mb-2" type="password"
                                        name="password" placeholder="กรอก รหัสผ่าน" value="{{ $password }}"
                                        oninvalid="this.setCustomValidity('กรุณากรอข้อมูลให้ครบถ้วน')"
                                        oninput="setCustomValidity('')" required />
                                </div>
                                {{-- <div class="text-end">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                        ลืมรหัสผ่าน?
                                    </a>
                                </div> --}}
                                <div>

                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" value="remember" name="remember"
                                            id="remember-me" {{ $token ? 'checked' : '' }}>
                                        <span class="form-check-label">
                                            จำฉันไว้ในระบบ
                                        </span>
                                    </label>
                                </div>
                                <div class="text-center mt-3">
                                    @include('components/buttons/btn_login')
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-reset" method="POST" action="{{ base_url('forgot-password') }}">
                    <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">ลืมรหัสผ่าน</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label fs-4 ">อีเมล *:</label>
                                <input class="form-control " type="text" id="email-reset" name="email" placeholder="อีเมล"
                                    required />
                                <input type="hidden" name="usernameReset" value="" id="username-reset">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="resetPassword()" class="btn btn-primary">ส่งข้อมูล</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('/components/modals/modal_alert', [
        'modalId' => 'modal-alert-sm',
        'title' => 'แจ้งเตือน',
        'content' => empty($_SESSION['alert_login']) ? '' : $_SESSION['alert_login'],
    ])
@endsection

@push('scripts')
    <script>
        function resetPassword() {
            let username = $('#username').val()
            let emailVal = $('#email-reset').val()
            $('#username-reset').val(username)
            if (emailVal === '') {
                $('#email-reset').focus()
            } else {
                $('#form-reset').submit()
            }
        }
        $(function() {
            var myModal = new bootstrap.Modal(document.getElementById('modal-alert-sm'))
            if ($('#alert-login').val() != '') {
                myModal.show()
            }
        })
    </script>
    {{-- <script src="{{ asset_url('js-cookie/dist/js.cookie.js') }}"></script>
    <script>
        var idUser = $('#username')
        var idPass = $('#password')

        function rememberMe(node) {
            if ($(node).prop('checked')) {
                Cookies.set('remember', 'remember')
                console.log(idUser);
                Cookies.set('remember_username', idUser.val())
            } else {
                Cookies.set('remember', 'unremember')
            }
        }
        $(function() {
            let isRemember = Cookies.get('remember')

            if (isRemember == 'remember') {
                $('#remember-me').prop('checked', true)
                idUser.val(Cookies.get('remember_username'))
                idPass.val('xxxxxxxx')
            } else {
                $('#remember-me').prop('checked', false)
            }
        })
    </script> --}}
@endpush
