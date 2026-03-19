@extends('layouts.main_layout')

@section('content')
    @php
    $id = empty($id) ? 0 : $id;
    $strRequired = '*';
    $classBorderBottom = '';
    switch ($mode) {
        case 'create':
            $modelTitle = 'เพิ่ม';
            break;
        default:
            $modelTitle = 'แก้ไข';
            break;
    }
    @endphp
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ base_url('users_manage') }}">ข้อมูลผู้ใช้งานระบบ</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $modelTitle }} ข้อมูลผู้ใช้งานระบบ</li>
        </ol>
    </nav>

    <h1 class="h3 mb-3">{{ $modelTitle }} ข้อมูลผู้ใช้งานระบบ</h1>

    <div class="row">
        <div class="col-12">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
                        type="button" role="tab" aria-controls="pills-home" aria-selected="true">ข้อมูลพื้นฐาน</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                        aria-selected="false">ข้อมูลประเภทหวย</button>
                </li>
            </ul>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">--ข้อมูลพื้นฐาน--</h5>
                                    <div class="row">
                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1" class="form-label">REF_ID</label>
                                                <input type="text" class="form-control " name="data[ref_id]"
                                                    value="{{ $mode == 'create' ? $genRefId : $data->ref_id }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput1"
                                                    class="form-label">ชื่อผู้ใช้</label>
                                                <input type="text" class="form-control" name="data[username]"
                                                    value="{{ $mode == 'edit' ? trim($data->username) : '' }}" id=""
                                                    minlength="5"
                                                    onkeyup="checkUsernameDuplicate(this,{{ $id }},'#spin-create')"
                                                    required>
                                                <span class="text-danger" style="display:none;"></span>
                                            </div>
                                            @if ($mode != 'detail')
                                                <div class="col-sm-1">
                                                    <div class="spinner-border text-primary" id="spin-create"
                                                        style="display:none;" role="status">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">รหัสผ่าน
                                                    {{ $strRequired }}:</label>
                                                <input type="password" class="form-control" name="password"
                                                    value="{{ $mode == 'edit' ? 'xxxxxxxx' : '' }}" id="" minlength="8"
                                                    required>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">ชื่อ {{ $strRequired }}:</label>
                                                <input type="text" class="form-control" name="data[firstname]"
                                                    value="{{ $mode == 'edit' ? $data->firstname : '' }}" id="" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">นามสกุล
                                                    {{ $strRequired }}:</label>
                                                <input type="text" class="form-control" name="data[lasttname]"
                                                    value="{{ $mode == 'edit' ? $data->lastname : '' }}" id="" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">เบอร์โทร :</label>
                                                <input type="tel" class="form-control" name="data[tel]"
                                                    value="{{ $mode == 'edit' ? $data->tel : '' }}" id="" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">email
                                                    {{ $strRequired }}:</label>
                                                <input type="email" class="form-control" name="data[email]"
                                                    value="{{ $mode == 'edit' ? $data->email : '' }}" id="" required>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">สิทธิ์การใช้งาน :</label>
                                                @include(
                                                    '/components/select/status_role_permission',
                                                    [
                                                        'hideOptionAll' => true,
                                                        'value' =>
                                                            $mode == 'edit'
                                                                ? $data->roleUser->role_id
                                                                : 1,
                                                    ]
                                                )
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">สถานะปัจจุบัน :</label>
                                                @include(
                                                    '/components/select/status_user',
                                                    [
                                                        'hideOptionAll' => true,
                                                        'name' => 'data[status]',
                                                        'value' => $mode == 'edit' ? $data->sts : 1,
                                                    ]
                                                )
                                            </div>
                                        </div>
                                    </div>

                                    <h5 class="card-title">--ข้อมูล parent--</h5>
                                    <div class="row">
                                        <div class="col-12 col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">ระดับผู้ใช้ :</label>
                                                @include(
                                                    '/components/select/users_type',
                                                    [
                                                        'name' => 'data[type_user]',
                                                        'hideOptionArrId' => [5],
                                                        'value' => $mode == 'edit' ? $data->type_user : 1,
                                                    ]
                                                )
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-center border-top">
                                    <div class="row">
                                        <div class="col-12">
                                            @include('/components/buttons/btn_next')
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">--ข้อมูลการเปลี่ยนแปลง--</h5>
                                    <div class="row">
                                        <div class="col-12 col-md-2">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text">THB</span>
                                                <input type="text" class="form-control" placeholder="ยอดสูงสุด">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-2">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text">THB</span>
                                                <input type="text" class="form-control" placeholder="limit/ยอด">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-2">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text">THB</span>
                                                <input type="text" class="form-control" placeholder="รางวัล">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-2">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text">%</span>
                                                <input type="text" class="form-control" placeholder="ส่วนลด">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-2">
                                            <div class="input-group mb-3">
                                                <button type="button" class="btn btn-primary">นำไปใช้ทั้งหมด</button>
                                            </div>
                                        </div>
                                    </div>

                                    <h5 class="card-title">--ข้อมูลประเภทหวย--</h5>
                                    <div class="accordion accordion-flush" id="accordionFlushExample">

                                        @foreach ($lottoType as $key => $value)
                                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                                <div class="accordion-item border-bottom">
                                                    <h2 class="accordion-header" id="flush-headingOne-{{ $key }}">
                                                        <button class="accordion-button collapsed" type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#flush-collapseOne-{{ $key }}"
                                                            aria-expanded="false" aria-controls="flush-collapseOne">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="flexSwitchCheckDefault">
                                                                <label class="form-check-label"
                                                                    for="flexSwitchCheckDefault">{{ $value->lotto_name }}</label>
                                                            </div>
                                                        </button>
                                                    </h2>
                                                    <div id="flush-collapseOne-{{ $key }}"
                                                        class="accordion-collapse collapse"
                                                        aria-labelledby="flush-headingOne-{{ $key }}"
                                                        data-bs-parent="#accordionFlushExample">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <th><input class="form-check-input me-3" type="checkbox"
                                                                        value=""> รานการ</th>
                                                                <th>ยอดสูงสุด</th>
                                                                <th>limit/ยอด</th>
                                                                <th>รางวัล</th>
                                                                <th>ส่วนลด</th>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($lottoRewardType as $key2 => $value2)
                                                                    <tr>
                                                                        <td><input class="form-check-input me-3"
                                                                                type="checkbox" value="">
                                                                            {{ $value2->description }}</td>
                                                                        <td><input type="text" class="form-control"
                                                                                name="" value="">
                                                                        </td>
                                                                        <td><input type="text" class="form-control"
                                                                                name="" value="">
                                                                        </td>
                                                                        <td><input type="text" class="form-control"
                                                                                name="" value="">
                                                                        </td>
                                                                        <td><input type="text" class="form-control"
                                                                                name="" value="">
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                            </div>
                                        @endforeach
                                    </div>

                                </div>

                                <div class="card-footer border-top text-center">
                                    <div class="row">
                                        <div class="col-12">
                                            @include('/components/buttons/btn_save')
                                            @include(
                                                '/components/buttons/btn_close_modal'
                                            )
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
