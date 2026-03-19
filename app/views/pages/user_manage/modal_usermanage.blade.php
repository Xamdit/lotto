@php
$actionUrl = empty($actionUrl) ? 'users_manage' : $actionUrl;
$id = empty($id) ? 0 : $id;
$modalId = empty($modalId) ? 'modal-usersmanage' : $modalId;
$modelTitle = '';
$strRequired = '*';
$classBorderBottom = '';
switch ($mode) {
    case 'detail':
        $modelTitle = 'ดูรายละเอียด';
        $strRequired = '';
        $classBorderBottom = 'border-bottom';
        break;
    case 'create':
        $modelTitle = 'เพิ่มข้อมูล';
        break;
    default:
        $modelTitle = 'แก้ไขข้อมูล';
        break;
}
$modalContent = empty($modalContent) ? new stdClass() : $modalContent;
$roleNameModal = getRoleUserByUserId($modalContent->id);
@endphp

<!-- Modal -->
<div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">

    <div class="modal-dialog">
        <form action="{{ url($actionUrl) }}" method="POST">
            <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
            <input type="hidden" name="id" value="{{ $id }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modelTitle }}</h5>
                </div>
                <div class="modal-body text-start">

                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                                type="button" role="tab" aria-controls="home"
                                aria-selected="true">--ข้อมูลพื้นฐาน--</button>
                        </li>
                        {{-- <li class="nav-item" role="presentation">
                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                data-bs-target="#profile" type="button" role="tab" aria-controls="profile"
                                aria-selected="false">--ข้อมูลประเภทหวย--</button>
                        </li> --}}

                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="row mb-2">
                                <label class="col-form-label col-sm-4 text-sm-start">REF_ID
                                    :</label>
                                <div class="col-sm-6 {{ $classBorderBottom }}">
                                    @if ($mode == 'detail')
                                        <label class="col-form-label">{{ $modalContent->ref_id }}</label>
                                    @else
                                        <input type="text" class="form-control " name="data[ref_id]"
                                            value="{{ $mode == 'create' ? $genRefId : $modalContent->ref_id }}"
                                            readonly>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-2">
                                <label class="col-form-label col-sm-4 text-sm-start">ระดับผู้ใช้
                                    :</label>
                                <div class="col-sm-6 {{ $classBorderBottom }}">
                                    {!! statusTypeUser($modalContent->type_user) !!}
                                </div>
                            </div>

                            <div class="row mb-2">
                                <label class="col-form-label col-sm-4 text-sm-start">ชื่อผู้ใช้
                                    {{ $strRequired }}:</label>
                                <div class="col-sm-6 {{ $classBorderBottom }}">
                                    @if ($mode == 'detail')
                                        <label class="col-form-label">{{ $modalContent->username }}</label>
                                    @else
                                        <input type="text" class="form-control" name="data[username]"
                                            value="{{ $mode == 'edit' ? trim($modalContent->username) : '' }}" id=""
                                            minlength="5"
                                            onkeyup="checkUsernameDuplicate(this,{{ $id }},'#spin-create-{{ $modalId }}')"
                                            required>
                                        <span class="text-danger" style="display:none;"></span>
                                    @endif
                                </div>
                                @if ($mode != 'detail')
                                    <div class="col-sm-1">
                                        <div class="spinner-border text-primary" id="spin-create-{{ $modalId }}"
                                            style="display:none;" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                @endif

                            </div>

                            @if ($mode != 'detail')
                                <div class="row mb-2">
                                    <label class="col-form-label col-sm-4 text-sm-start">รหัสผ่าน
                                        {{ $strRequired }}:</label>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control" name="password"
                                            value="{{ $mode == 'edit' ? 'xxxxxxxx' : '' }}" id="" minlength="8"
                                            required>
                                    </div>
                                </div>
                            @endif

                            {{-- @if ($mode == 'detail')
                                <div class="row mb-2">
                                    <label class="col-form-label col-sm-2 text-sm-start">ชื่อ-นามสกุล :</label>
                                    <div class="col-sm-8 {{ $classBorderBottom }}">
                                        <label
                                            class="col-form-label">{{ $modalContent->firstname . ' ' . $modalContent->lastname }}</label>
                                    </div>
                                </div>
                            @else
                                <div class="row mb-2">
                                    <label class="col-form-label col-sm-2 text-sm-start">ชื่อ
                                        {{ $strRequired }}:</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="data[firstname]"
                                            value="{{ $mode == 'edit' ? $modalContent->firstname : '' }}" id=""
                                            required>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <label class="col-form-label col-sm-2 text-sm-start">นามสกุล
                                        {{ $strRequired }}:</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="data[lastname]"
                                            value="{{ $mode == 'edit' ? $modalContent->lastname : '' }}" id=""
                                            required>
                                    </div>
                                </div>
                            @endif --}}
                            {{-- <div class="row mb-2">
                                <label class="col-form-label col-sm-2 text-sm-start">อีเมล
                                    {{ $strRequired }}:</label>
                                <div class="col-sm-8 {{ $classBorderBottom }}">
                                    @if ($mode == 'detail')
                                        <label class="col-form-label">{{ $modalContent->email }}</label>
                                    @else
                                        <input type="email" class="form-control" name="data[email]"
                                            value="{{ $mode == 'edit' ? $modalContent->email : '' }}" id="" required>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-2">
                                <label class="col-form-label col-sm-2 text-sm-start">เบอร์โทร
                                    {{ $strRequired }}:</label>
                                <div class="col-sm-8 {{ $classBorderBottom }}">
                                    @if ($mode == 'detail')
                                        <label class="col-form-label">{{ $modalContent->tel }}</label>
                                    @else
                                        <input type="tel" class="form-control" name="data[tel]"
                                            value="{{ $mode == 'edit' ? $modalContent->tel : '' }}" id="" required>
                                    @endif
                                </div>
                            </div> --}}

                            <div class="row mb-2">
                                <label class="col-form-label col-sm-4 text-sm-start">สิทธิ์การใช้งาน
                                    :</label>
                                <div class="col-sm-6 {{ $classBorderBottom }}">
                                    @if ($mode == 'detail')
                                        <label class="col-form-label">{{ $roleNameModal }}</label>
                                    @else
                                        @include(
                                            '/components/select/status_role_permission',
                                            [
                                                'hideOptionAll' => true,
                                                'value' =>
                                                    $mode == 'edit'
                                                        ? $modalContent->roleUser->role_id
                                                        : 1,
                                            ]
                                        )
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-2">
                                <label class="col-form-label col-sm-4 text-sm-start">สถานะปัจจุบัน
                                    :</label>
                                <div class="col-sm-6">
                                    @if ($mode == 'detail')
                                        <label class="col-form-label">{!! statusConvert($modalContent->sts) !!}</label>
                                    @else
                                        @include('/components/select/status_user', [
                                            'hideOptionAll' => true,
                                            'name' => 'data[status]',
                                            'value' => $mode == 'edit' ? $modalContent->sts : 1,
                                        ])
                                    @endif
                                </div>
                            </div>

                        </div>
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">...</div>
                    </div>

                </div>
                <div class="modal-footer">
                    @if ($mode == 'create' || $mode == 'edit')
                        @include('/components/buttons/btn_save')
                    @endif
                    @include('/components/buttons/btn_close_modal')
                </div>
            </div>
        </form>
    </div>
</div>
<!-- End Modal -->
