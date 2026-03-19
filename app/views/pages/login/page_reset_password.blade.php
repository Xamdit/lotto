<?php
defined('BASEPATH') or exit('No direct script access allowed');

// $csrf = array(
//     'name' => $this->security->get_csrf_token_name(),
//     'hash' => $this->security->get_csrf_hash()
// );

?>
@extends('layouts.master')
@section('content')

    <div class="row vh-100">
        <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
            <div class="d-table-cell align-middle">
                <div class="card card-login">
                    <div class="card-body">
                        <form action="<?= url('renew-password') ?>" method="post" id="form-renew">
                            <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
                            <input type="hidden" name="ref"
                                value="<?= htmlspecialchars($token, ENT_COMPAT | ENT_QUOTES | ENT_HTML5) ?>">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label fs-4 ">รหัสผ่านใหม่ :</label>
                                    <input class="form-control " type="password" name="renewPassword" id="renewPassword"
                                        placeholder="ตัวอักษรพิมพ์เล็ก-ใหญ่และผสมตัวเลขอย่าง 8 ตัวอักษรขึ้นไป" />
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label fs-4 ">ยืนยันรหัสผ่าน :</label>
                                    <input class="form-control " type="password" name="renewPasswordConfirm"
                                        id="renewPasswordConfirm"
                                        placeholder="ตัวอักษรพิมพ์เล็ก-ใหญ่และผสมตัวเลขอย่าง 8 ตัวอักษรขึ้นไป" />
                                </div>
                            </div>



                            <div class="row">
                                <div class="col-12 text-center">
                                    <button type="button" onclick="renewPassword2()" class="btn btn-primary">รีเซ็ต</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('/components/modals/modal_alert',['modalId'=>'modal-alert-sm','title'=>'แจ้งเตือน','content'=>empty($_SESSION['alert_login'])
    ? '' : $_SESSION['alert_login']])

@endsection

@push('scripts')

    <script>
        function renewPassword2() {
            let passVal = $('#renewPassword').val()
            let passConfirm = $('#renewPasswordConfirm').val()
            var myModal = new bootstrap.Modal(document.getElementById('modal-alert-sm'), {
                keyboard: false
            })

            if (passVal === '' || passConfirm === '') {
                $('#modal-sm-content').text('กรุณาระบุข้อมูลให้ครบถ้วน')
                myModal.show()
            } else if (passVal !== passConfirm) {
                $('#modal-sm-content').text('กรุณาระบุข้อมูลให้เหมือนกัน')
                myModal.show()
            } else {
                $('#form-renew').submit()
            }
        }
    </script>


@endpush
