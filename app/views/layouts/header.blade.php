@php
$userId = $_SESSION['users']['user_id'];
$mappingUserId = $_SESSION['users']['mapping_user_id'];
$originUserId = $_SESSION['users']['origin_user_id'];
$userJson = json_encode($_SESSION['users']);
// $resultNotify = getNotifyUnReadByUser($userId);

if ($userId == $mappingUserId) {
    $resultProfile = getProfileById($originUserId);
} else {
    $resultProfile = getProfileById($userId);
}

echo '<script>
    var usersProfile = '.$userJson.'
</script>';
@endphp

<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>
    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            <li class="nav-item dropdown">

                {{-- <a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">

                    <div class="position-relative">
                        <i class="align-middle" data-feather="bell"></i>
                        @if ($resultNotify['countNotifyUnRead'] > 0)
                            <span class="indicator">{{ $resultNotify['countNotifyUnRead'] }}</span>
                        @endif
                    </div>
                </a> --}}

                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
                    <div class="dropdown-menu-header">
                        {{ $resultNotify['countNotifyUnRead'] }} ข้อความใหม่
                    </div>
                    <div class="list-group">
                        @foreach ($resultNotify['listNotify'] as $item)
                            <a href="{{ url('notify') }}" class="list-group-item">
                                <div class="row g-0 align-items-center">
                                    <div class="col-2">
                                        <i class="text-warning" data-feather="bell"></i>
                                    </div>
                                    <div class="col-10">
                                        <div class="text-dark">{{ $item->historyAction->action_name }}</div>
                                        <div class="text-muted small mt-1">{{ $item->notify_detail }}</div>
                                        <div class="text-muted small mt-1">
                                            {{ time_elapsed_string($item->created_at) }}</div>
                                    </div>
                                </div>
                            </a>
                        @endforeach

                    </div>
                    <div class="dropdown-menu-footer">
                        <a href="<?= url('notify') ?>" class="text-muted">แสดงรายการแจ้งเตือน ทั้งหมด</a>
                    </div>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                    <i class="align-middle" data-feather="settings"></i>
                </a>

                <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                    <img src="<?= asset_url('img/users/user-default.png') ?>"
                        class="avatar img-fluid rounded-circle me-1" alt="Charles Hall" /> <span
                        class="text-dark">{{ $resultProfile->username }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#showProfile"><i
                            class="align-middle me-1" data-feather="user"></i> โปรไฟล์</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ url('logout') }}">ออกจากระบบ</a>
                </div>
            </li>
        </ul>
    </div>
</nav>

<!-- Modal -->
<div class="modal fade" id="showProfile" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">ดูรายละเอียด</h5>
            </div>
            <div class="modal-body">


                <div class="row mb-2">
                    <label class="col-form-label col-sm-3 text-sm-start">รูปโปรไฟล์ :</label>
                    <div class="col-sm-5 text-center">
                        <img src="<?= asset_url('img/users/user-default.png') ?>" class="mb-2" alt=""
                            width="100" height="100">
                    </div>
                </div>

                <hr>

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">ชื่อผู้ใช้ :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">{{ $resultProfile->username }}</label>
                    </div>
                </div>

                <div class="row ">
                    <input type="hidden" id="user-id" value="{{ $resultProfile->id }}">
                    <label class="col-form-label col-sm-3 text-sm-start">รหัสผ่าน :</label>
                    <div class="col-sm-5" id="input-password" style="display: none;">
                        <input type="password" id="password" class="form-control" minlength="6" value=""
                            name="password">
                    </div>
                    <div class="col-sm-5 border-bottom" id="btn-reset-password">
                        <label class="col-form-label text-primary" style="cursor: pointer;"
                            onclick="resetPassword(this)">เปลี่ยนรหัสผ่าน</label>
                    </div>
                    <div class="col-sm-5 offset-sm-3 border-bottom" style="display: none;"
                        id="btn-confirm-reset-password">
                        <label class="col-form-label text-primary " style="cursor: pointer;"
                            onclick="confirmResetPassword(this)">ยืนยัน เปลี่ยนรหัสผ่าน</label>
                    </div>
                </div>

                {{-- <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">ชื่อ-นามสกุล :</label>
                    <div class="col-sm-5 border-bottom">
                        <label
                            class="col-form-label">{{ $resultProfile->firstname . ' ' . $resultProfile->lastname }}</label>
                    </div>
                </div> --}}

                {{-- <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">ชื่อบัญชี :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">นาย สมมุติ ใจดี</label>
                    </div>
                </div>

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">เลขที่บัญชี :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">987-654321-0</label>
                    </div>
                </div>

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">บัญชีธนาคาร :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">ไทยพานิชย์</label>
                    </div>
                </div> --}}

                {{-- <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">อีเมล :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">{{ $resultProfile->email }}</label>
                    </div>
                </div>

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">เบอร์โทร :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">{{ $resultProfile->tel }}</label>
                    </div>
                </div> --}}

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">วันที่สมัครสมาชิก :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">{{ DateThai($resultProfile->created_at) }}</label>
                    </div>
                </div>

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">วันที่อนุมัติ :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">{{ DateThai($resultProfile->updated_at) }}</label>
                    </div>
                </div>

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">อายุการใช้งาน :</label>
                    <div class="col-sm-5 border-bottom">
                        <label
                            class="col-form-label">{{ DateDiff($resultProfile->created_at, date('Y-m-d H:i:s', strtotime('now'))) }}
                            วัน</label>
                    </div>
                </div>

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">ผู้อนุมัติ :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">{{ getFirstNameById($resultProfile->created_by) }}</label>
                    </div>
                </div>

                <div class="row ">
                    <label class="col-form-label col-sm-3 text-sm-start">สถานะปัจจุบัน :</label>
                    <div class="col-sm-5 border-bottom">
                        <label class="col-form-label">
                            {!! statusConvert($resultProfile->sts) !!}
                        </label>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times-circle"></i> ปิด
                </button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->
@push('scripts')
    <script>
        function resetPassword(node) {

            const idInputPass = '#input-password'
            const idBtnConfirmPass = '#btn-confirm-reset-password'
            $(node).parent().css('display', 'none')
            $(idInputPass).css('display', 'block')
            $(idBtnConfirmPass).css('display', 'block')
        }

        function confirmResetPassword(node) {
            const hostName = window.location.hostname
            const urlOrigin = window.location.origin
            const urlPath = window.location.pathname
            const urlPathArr = urlPath.split('/')
            const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin

            const idInputPass = '#input-password'
            const idBtnResetPass = '#btn-reset-password'
            const userId = $('#user-id').val()
            const password = $('#password').val()

            if (password.length < 6) {
                alert('รหัสผ่านต้องมีความยาว 6 ตัวอักษรขึ้นไป')
            } else {
                $.ajax({
                    type: "POST",
                    url: urlFull + '/api/resetpassword',
                    data: {
                        csrf_test_name: csrf_hash,
                        userId,
                        password
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $(node).text('กำลังบันทึก...')
                    },
                    complete: function() {
                        $(node).text('บันทึกสำเร็จ')
                    },
                    success: function(data) {
                        $(node).css('display', 'none')
                        $(idInputPass).css('display', 'none')
                        $(idBtnResetPass).css('display', 'block')
                    },
                    error: function(data) {
                        console.log(data);
                        alert('ขออภัย ไม่สามารถบันทึกข้อมูลได้')

                    }
                })
            }



        }
    </script>
@endpush
