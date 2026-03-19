@extends('layouts.main_layout')

@section('content')
    @php

    $levelPriority = $_SESSION['users']['level_priority'];
    $userType = $_SESSION['users']['type_name'];
    echo '<script>
        var levelPriority = '.$levelPriority.'
        var userType = "'.$userType.'"
        var dataLottoConfig = '.$lottoUserConfig->toJson().'
    </script>';
    $id = empty($id) ? 0 : $id;
    $strRequired = '*';
    $classBorderBottom = '';
    switch ($mode) {
        case 'detail':
            $modelTitle = 'ดูรายละเอียด';
            $strRequired = '';
            $classBorderBottom = 'border-bottom';

            break;
        case 'create':
            $modelTitle = 'เพิ่ม';
            echo '<script>
                var dataLottoConfigCheckRate = undefined
            </script>';
            break;
        default:
            $modelTitle = 'แก้ไข';
            echo '<script>
                var dataUserEdit = '.$data->toJson().'
                var dataLottoConfigCheckRate = '.$lottoConfigCheckRate->toJson().'
            </script>';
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

    <form action="{{ base_url('users_manage') }}" method="POST" onsubmit="return handleSubmit(this)">
        <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
        <input type="hidden" name="id" value="{{ $id }}">
        <input type="hidden" name="mode" value="{{ $mode }}">

        <div class="row">
            <div class="col-12">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                            aria-selected="true">ข้อมูลพื้นฐาน</button>
                    </li>
                    <li class="nav-item d-none" role="presentation">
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
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">REF_ID</label>
                                                    <input type="text" class="form-control " name="data[ref_id]"
                                                        value="{{ $mode == 'create' ? $genRefId : $data->ref_id }}"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">ชื่อผู้ใช้</label>
                                                    <input type="text" class="form-control validateform"
                                                        name="data[username]"
                                                        value="{{ $mode == 'edit' ? trim($data->username) : '' }}"
                                                        minlength="5" placeholder="กรุณากรอกข้อมูล"
                                                        onkeyup="checkUsernameDuplicate(this,{{ $id }},'#spin-create')">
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
                                                        {{ $strRequired }} (รหัสผ่านอย่างน้อย 6 หลัก):</label>
                                                    <input type="password" class="form-control validateform" name="password"
                                                        value="{{ $mode == 'edit' ? 'xxxxxxxx' : '' }}"
                                                        placeholder="กรุณากรอกข้อมูล">
                                                </div>
                                            </div>

                                        </div>

                                        {{-- <div class="row">

                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">ชื่อ {{ $strRequired }}:</label>
                                                    <input type="text" class="form-control validateform"
                                                        name="data[firstname]"
                                                        value="{{ $mode == 'edit' ? $data->firstname : '' }}"
                                                        placeholder="กรุณากรอกข้อมูล">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">นามสกุล
                                                        {{ $strRequired }}:</label>
                                                    <input type="text" class="form-control validateform"
                                                        name="data[lastname]"
                                                        value="{{ $mode == 'edit' ? $data->lastname : '' }}"
                                                        placeholder="กรุณากรอกข้อมูล">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">เบอร์โทร :</label>
                                                    <input type="tel" class="form-control" name="data[tel]"
                                                        value="{{ $mode == 'edit' ? $data->tel : '' }}"
                                                        placeholder="กรุณากรอกข้อมูล">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">email
                                                        {{ $strRequired }}:</label>
                                                    <input type="email" class="form-control validateform" name="data[email]"
                                                        value="{{ $mode == 'edit' ? $data->email : '' }}"
                                                        placeholder="กรุณากรอกข้อมูล">
                                                </div>
                                            </div>

                                        </div> --}}

                                        <div class="row">
                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Credit
                                                        {{ $strRequired }} (สูงสุด
                                                        {{ number_format($creditBalance, 2) }}
                                                        บาท):</label>
                                                    <input type="hidden" name="creditWithdraw"
                                                        value="{{ $creditBalance }}">
                                                    <input type="number" class="form-control validateform"
                                                        name="data[credit]"
                                                        max="{{ $mode == 'create' ? $creditBalance : $data->credit_balance }}"
                                                        onchange="handleCheckCredit(this)"
                                                        value="{{ $mode == 'edit' ? $data->credit_balance : 0 }}"
                                                        placeholder="กรุณากรอกข้อมูล"
                                                        @if ($mode == 'edit') readonly @endif>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">สิทธิ์การใช้งาน :</label>
                                                    @include('/components/select/status_role_permission', [
                                                        'hideOptionAll' => true,
                                                        'value' => $mode == 'edit' ? $data->roleUser->role_id : 1,
                                                    ])
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">สถานะปัจจุบัน :</label>
                                                    @include('/components/select/status_user', [
                                                        'hideOptionAll' => true,
                                                        'name' => 'data[sts]',
                                                        'id' => 'status-lotto',
                                                        'value' => $mode == 'edit' ? $data->sts : 1,
                                                    ])
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">ระดับผู้ใช้ :</label>
                                                    @include('/components/select/users_type', [
                                                        'name' => 'data[type_user]',
                                                        'onEvent' => 'handleCheckUserType(this)',
                                                        'val' => $mode == 'edit' ? $data->type_user : 1,
                                                    ])
                                                </div>
                                            </div>
                                        </div>
                                        <div id="content-parent-typeuser">
                                            <h5 class="card-title">--ข้อมูล parent--</h5>
                                            <div class="row">
                                                <div class="col-12 col-md-3">
                                                    <div class="mb-3">
                                                        <input type="hidden" name="swicth_parent_type_user"
                                                            id="swicth-parent-typeuser" value="false">
                                                        <label class="form-label">Parent ชื่อผู้ใช้ :</label>
                                                        <select name="parent_type_user" id="id-type-user"
                                                            class="form-control form-select">

                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="div-partner-rate-set">

                                        <div class="input-group  w-25 ms-5 mt-3 mb-3 div-partner-rate-set">
                                            <span class="input-group-text">% หุ้นส่วน</span>
                                            <input id="partner-rate-set" type="number" class="form-control"
                                                onchange="handleSetPartnerRate(this)" value="" placeholder="หุ้นส่วน">
                                        </div>

                                        <hr>
                                        @include('/pages/discount_setting/_discount_setting', [
                                            'data' => $dataDiscount,
                                            'showUserSelect' => 'hide',
                                            'showBtnSave' => 'hide',
                                            'onChangeCheckBoxRate' => 'handleCheckRateInUserManage(this)',
                                        ])
                                        <hr>

                                    </div>
                                    <div class="card-footer text-center border-top">
                                        {{-- <div class="row">
                                            <div class="col-12">
                                                @include('/components/buttons/btn_next', [
                                                    'onEvent' => 'handleBtnNext()',
                                                ])
                                            </div>
                                        </div> --}}
                                        <div class="row">
                                            <div class="col-12">
                                                @include('/components/buttons/btn_save', ['id' => 'btn-submit'])
                                                @include('/components/buttons/btn_href_cancle', [
                                                    'href' => 'users_manage',
                                                    'id' => 'btn-cancle',
                                                ])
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
                                            <div class="col-12 col-md-3">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">เล่นสูงสุด</span>
                                                    <input type="number" id="set-play-max" class="form-control"
                                                        placeholder="เล่นสูงสุด" readonly>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">สูงสุดต่อเลข</span>
                                                    <input type="number" id="set-limit-number" class="form-control"
                                                        placeholder="สูงสุดต่อเลข" readonly>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">% หุ้นส่วน</span>
                                                    <input type="number" id="set-partner-rate" class="form-control"
                                                        placeholder="หุ้นส่วน">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <div class="input-group mb-3">
                                                    <button type="button" class="btn btn-primary"
                                                        onclick="handleSetLottoConfig()">นำไปใช้ทั้งหมด</button>
                                                </div>
                                            </div>
                                        </div>

                                        <h5 class="card-title">--ข้อมูลประเภทหวย--</h5>
                                        <div class="accordion accordion-flush" id="accordionFlushExample">
                                            @php
                                                $groupLotto = 0;
                                            @endphp
                                            @foreach ($lottoType as $key => $value)
                                                @if ($groupLotto != $value->reward_group_id)
                                                    <h5 class="card-title">
                                                        {{ empty($value->lottoGroup->group_name) ? '-' : $value->lottoGroup->group_name }}
                                                    </h5>
                                                @endif
                                                @php
                                                    $groupLotto = $value->reward_group_id;
                                                    $lottoRewardType = listLottoRewardType($groupLotto);
                                                    $lottoRateSet = getLottoListSet($value->id);
                                                    
                                                    $lottoRateListArr = [];
                                                    foreach ($lottoRateSet as $key1 => $value1) {
                                                        $lottoRateListArr[] = getLottoRateList($value1->id);
                                                    }
                                                    
                                                @endphp

                                                <div class="accordion accordion-flush"
                                                    id="accordionLottoType-{{ $value->id }}" style="display: none;">
                                                    <div class="accordion-item border-bottom">
                                                        <h2 class="accordion-header"
                                                            id="flush-headingOne-{{ $key }}">

                                                            <button class="accordion-button " type="button"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#flush-collapseOne-{{ $key }}"
                                                                aria-expanded="false" aria-controls="flush-collapseOne">
                                                                <div class="form-check form-switch">
                                                                    <input
                                                                        class="form-check-input check-lotto-type check-lotto-group-{{ $value->reward_group_id }}"
                                                                        type="checkbox"
                                                                        name="lottoConfig[{{ $key }}][check_lotto_type]"
                                                                        value="{{ $value->id }}"
                                                                        id="title-lotto-type-{{ $value->id }}" checked>
                                                                    <label class="form-check-label"
                                                                        for="flexSwitchCheckDefault">{{ $value->lotto_name }}</label>
                                                                </div>

                                                            </button>



                                                        </h2>
                                                        <div id="flush-collapseOne-{{ $key }}"
                                                            class="accordion-collapse collapse show"
                                                            aria-labelledby="flush-headingOne-{{ $key }}"
                                                            data-bs-parent="#accordionFlushExample">
                                                            <div class="input-group  w-25 ms-5 mt-3 mb-3">
                                                                <span class="input-group-text">% หุ้นส่วน</span>
                                                                <input type="number" class="form-control partner-rate"
                                                                    placeholder="หุ้นส่วน"
                                                                    name="lottoConfig[{{ $key }}][partner_rate]"
                                                                    id="partner-rate-{{ $value->id }}">
                                                            </div>
                                                            <table class="table table-bordered mt-3"
                                                                style="overflow-x: auto;">
                                                                <thead class="text-center">
                                                                    <tr>
                                                                        <th rowspan="2" width="10%"> รายการ</th>
                                                                        <th rowspan="2" width="10%">เล่นสูงสุด</th>
                                                                        <th rowspan="2" width="10%">สูงสุดต่อเลข</th>
                                                                        @if ($lottoRateSet->count() > 0)
                                                                            @foreach ($lottoRateSet as $keyR => $itemRate)
                                                                                <th colspan="2" width="12%">
                                                                                    <input type="hidden"
                                                                                        name="lottoConfig[{{ $key }}][check_rate][{{ $itemRate->id }}]"
                                                                                        value="">
                                                                                    <input type="checkbox"
                                                                                        class="check-lotto-group-list-{{ $itemRate->rate_order }}-{{ $value->reward_group_id }} check-rate d-none"
                                                                                        value="{{ $itemRate->id }}"
                                                                                        id="check-rate-list-{{ $value->id }}-{{ $itemRate->id }}"
                                                                                        checked>
                                                                                    <span style="display: none;"><i
                                                                                            class="fas fa-check-circle text-success"></i></span>

                                                                                    {{ $itemRate->rate_name }}
                                                                                </th>
                                                                            @endforeach
                                                                        @else
                                                                            <th colspan="2" width="15%">เรท1</th>
                                                                            <th colspan="2" width="15%">เรท2</th>
                                                                            <th colspan="2" width="15%">เรท3</th>
                                                                            <th colspan="2" width="15%">เรท4</th>
                                                                            <th colspan="2" width="15%">เรท5</th>
                                                                        @endif
                                                                    </tr>
                                                                    <tr>
                                                                        <th>จ่าย</th>
                                                                        <th>คอม%</th>
                                                                        <th>จ่าย</th>
                                                                        <th>คอม%</th>
                                                                        <th>จ่าย</th>
                                                                        <th>คอม%</th>
                                                                        <th>จ่าย</th>
                                                                        <th>คอม%</th>
                                                                        <th>จ่าย</th>
                                                                        <th>คอม%</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if (count($lottoRateListArr) > 0)
                                                                        @foreach ($lottoRewardType as $key2 => $value2)
                                                                            <tr class="text-center">
                                                                                <td>
                                                                                    {{ $value2->description }}
                                                                                </td>

                                                                                <td>

                                                                                    <input type="hidden"
                                                                                        id="playlotto-figth-max-{{ $value->id }}-{{ $value2->id }}"
                                                                                        name="play_lotto[{{ $value->id }}][{{ $value2->id }}][figth_max]"
                                                                                        value="{{ $lottoRateListArr[0][$key2]->figth_max }}"
                                                                                        class="form-control ">
                                                                                    <input type="hidden"
                                                                                        name="play_lotto[{{ $value->id }}][{{ $value2->id }}][play_min]"
                                                                                        value="{{ $lottoRateListArr[0][$key2]->play_min }}"
                                                                                        class="form-control play-min-{{ $value->reward_group_id }}-{{ $value2->id }}">
                                                                                    <input type="text"
                                                                                        id="playlotto-play-max-{{ $value->id }}-{{ $value2->id }}"
                                                                                        name="play_lotto[{{ $value->id }}][{{ $value2->id }}][play_max]"
                                                                                        value="{{ $lottoRateListArr[0][$key2]->play_max }}"
                                                                                        class="form-control play-max play-max-{{ $value->reward_group_id }}-{{ $value2->id }}"
                                                                                        readonly>
                                                                                </td>

                                                                                <td>
                                                                                    <input type="text"
                                                                                        id="playlotto-limit-number-{{ $value->id }}-{{ $value2->id }}"
                                                                                        name="play_lotto[{{ $value->id }}][{{ $value2->id }}][limit_number]"
                                                                                        value="{{ $lottoRateListArr[0][$key2]->limit_number }}"
                                                                                        class="form-control limit-number limit-number-{{ $value->reward_group_id }}-{{ $value2->id }}"
                                                                                        readonly>

                                                                                </td>

                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[0][$key2]->reward) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[0][$key2]->comm_rate) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[1][$key2]->reward) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[1][$key2]->comm_rate) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[2][$key2]->reward) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[2][$key2]->comm_rate) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[3][$key2]->reward) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[3][$key2]->comm_rate) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[4][$key2]->reward) }}</span>
                                                                                </td>
                                                                                <td>
                                                                                    <span>{{ number_format($lottoRateListArr[4][$key2]->comm_rate) }}</span>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @else
                                                                        <tr>
                                                                            <td class="text-center" colspan="12">
                                                                                --ไม่พบข้อมูล--</td>
                                                                        </tr>
                                                                    @endif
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
                                                @include('/components/buttons/btn_save', ['id' => 'btn-submit'])
                                                @include('/components/buttons/btn_href_cancle', [
                                                    'href' => 'users_manage',
                                                    'id' => 'btn-cancle',
                                                ])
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
    </form>

    <script>
        function handleCheckCredit(node) {
            const max = parseFloat($(node).attr('max'))
            const valCredit = parseFloat($(node).val())
            if (valCredit > max) {
                alert('จำนวนเงินมากกว่าเครดิต')
                $(node).val(max)
            }
        }

        function handleBtnNext() {
            $('#pills-profile-tab').click()
        }

        function handleSubmit(node) {
            let validateCount = $('.validateform').length
            let countValidate = 0;
            let countUnValidate = 0;
            $('.validateform').each((key, item) => {
                if ($(item).val() === '') {
                    countValidate++
                    $('#pills-home-tab').click()
                    setTimeout(function() {
                        $(item).focus()
                    }, 1000);
                } else {

                    if ($(item).attr('type') === 'password' && $(item).val().length <= 6) {
                        countValidate++
                        $('#pills-home-tab').click()
                        setTimeout(function() {
                            $(item).focus()
                        }, 1000);
                    } else {
                        countUnValidate++
                    }

                }
            })

            if (countUnValidate === validateCount) {
                $('#btn-submit').text('กำลังบันทึก...')
                $('#btn-cancle').css('display', 'none')
                return true
            }

            $('#btn-submit').text('บันทึก')
            return false;
        }

        function handleSelectRoleId(val) {
            $('#statusRole').children().each((key, item) => {
                $(item).css('display', 'block')
                if ($(item).val() == val) {
                    $(item).prop('selected', true)
                } else {
                    $(item).css('display', 'none')
                }
            })
        }

        function handleCheckUserType(node) {

            const userTypeLv = $(node).find(':selected').attr('data-level-priority')
            const roleId = $(node).find(':selected').attr('data-role-id')
            const parentLv = parseInt(userTypeLv) + 1
            const contentParentTypeuser = '#content-parent-typeuser'
            const swicthParentTypeuser = '#swicth-parent-typeuser'
            const partnerRateSet = '.div-partner-rate-set'
            let typeParent = 5;
            let findTypeId = []
            findTypeId.push(parentLv)
            handleSelectUserType(findTypeId)
            handleSelectRoleId(roleId)

            if (parseInt(userTypeLv) === 1) {
                $(partnerRateSet).css('display', 'none')
            } else {
                $(partnerRateSet).css('display', 'flex')
            }


            if (parseInt(userTypeLv) === typeParent || parseInt(userTypeLv) === 1) {
                $(contentParentTypeuser).css('display', 'none')
                $(swicthParentTypeuser).val('false')
            } else {
                $(swicthParentTypeuser).val('true')
                $(contentParentTypeuser).css('display', 'block')
            }

            $(node).children().each((key, item) => {
                if ($(item).attr('data-level-priority') != (levelPriority - 1)) {
                    if ($(item).attr('data-level-priority') != 1) {
                        $(item).css('display', 'none')
                    }
                } else {
                    $(item).attr('selected', 'selected');
                }
            })
        }

        function handleSelectUserType(userTypeId) {
            const idSelectUserType = '#id-type-user'
            $.ajax({
                type: "POST",
                url: '{{ base_url() }}' + 'api/get-usertype',
                data: {
                    csrf_test_name: csrf_hash,
                    userType: userTypeId,
                },
                dataType: "json",
                beforeSend: function() {},
                complete: function() {},
                success: function(data) {
                    $(idSelectUserType).children().remove();
                    if (data.length > 0) {
                        let statusParent = false
                        let textOptParent = `<option value="0">--ไม่พบข้อมูล--</option>`
                        data.forEach((item, key) => {
                            if (usersProfile.username === item.username) {
                                statusParent = true
                                textOptParent =
                                    `<option value="${item.id}">${item.type_user.type_name}: ${item.username}</option>`
                            }
                        })

                        if (statusParent) {
                            $(idSelectUserType).append(textOptParent)
                        } else {
                            data.forEach((item, key) => {
                                let textOpt =
                                    `<option value="${item.id}">${item.type_user.type_name}: ${item.username}</option>`
                                $(idSelectUserType).append(textOpt)
                            })
                        }

                    } else {
                        let textOpt =
                            `<option value="0">--ไม่พบข้อมูล--</option>`
                        $(idSelectUserType).append(textOpt)
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            })
        }

        function handeChackAll(node, key) {
            const classCheckAll = '.' + key + '-checkall'
            console.log($(node).is(':checked'), classCheckAll);
            if ($(node).is(':checked')) {
                $(classCheckAll).prop('checked', true)
            } else {
                $(classCheckAll).prop('checked', false)
            }
        }

        function handleSetLottoConfig() {
            const valPlaymax = $('#set-play-max').val()
            const valLimitNumber = $('#set-limit-number').val()
            const valPartnerRate = $('#set-partner-rate').val()

            if (valPartnerRate !== '') {
                $('.partner-rate').val(valPartnerRate)
            }
            if (valPlaymax !== '') {
                $('.play-max').val(valPlaymax)
            }
            if (valLimitNumber !== '') {
                $('.limit-number').val(valLimitNumber)
            }
        }

        function handleCheckRateInUserManage(node) {

            const lottoRate = $(node).attr('data-rate')
            const lottoGroup = $(node).attr('data-group')
            if ($(node).is(':checked')) {
                $(`.check-lotto-group-list-${lottoRate}-${lottoGroup}`).prop('checked', true)
            } else {
                $(`.check-lotto-group-list-${lottoRate}-${lottoGroup}`).prop('checked', false)
            }

            handleCheckRateCheckBox()
        }

        function handleCheckRateCheckBox() {
            $('.check-rate').each((key, item) => {
                if ($(item).is(':checked')) {
                    $(item).prev().val(1)
                    $(item).next().css('display', 'block')
                } else {
                    $(item).prev().val(0)
                    $(item).next().css('display', 'none')
                }
            })
        }

        function handleSetPartnerRate(node) {
            const partnerVal = $(node).val()
            $('.partner-rate').val(partnerVal)
        }
    </script>

    <script>
        var csrf_name = '{{ $csrf['name'] }}';
        var csrf_hash = '{{ $csrf['hash'] }}';

        function checkUsernameDuplicate(node, userId, idSpin) {
            let username = $(node).val()
            if (username.length >= 5) {
                $.ajax({
                    type: "POST",
                    url: '{{ base_url() }}' + 'api/check-username',
                    data: {
                        csrf_test_name: csrf_hash,
                        username: $(node).val(),
                        userId
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $(idSpin).css('display', 'block')
                    },
                    complete: function() {
                        $(idSpin).css('display', 'none')
                    },
                    success: function(data) {
                        const {
                            duplicate
                        } = data
                        if (duplicate) {
                            $(node).next().css('display', 'block')
                            $(node).next().text('ไม่สามารถใช้ชื่อนี้ได้')
                        } else {
                            $(node).next().css('display', 'none')
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                })
            }

        }
    </script>

    <script>
        $(function() {


            $('#statusRole').children().each((key, item) => {
                if (levelPriority == 5) {
                    return true
                } else {
                    const optLv = parseInt($(item).val())
                    if (optLv < levelPriority) {
                        $(item).remove()
                    }
                }
            })

            $('#user_type').children().each((key, item) => {
                if (levelPriority == 5) {
                    return true
                } else {
                    const optLv = parseInt($(item).attr('data-level-priority'))

                    if (optLv != 1) {
                        if (optLv >= levelPriority) {
                            $(item).remove()
                        }
                    }
                }
            })

            if (dataLottoConfig.length > 0) {
                $('.check-lotto-type').prop('checked', false)
                dataLottoConfig.forEach((item, key) => {
                    const titleLottoCheckbox = `#title-lotto-type-${item.lotto_type}`
                    const idAccordionLottoType = `#accordionLottoType-${item.lotto_type}`
                    $(titleLottoCheckbox).prop('checked', true)
                    $(idAccordionLottoType).css('display', 'block')
                })
            } else {

                $('.accordion-flush').css('display', 'block')
            }

            if (dataLottoConfigCheckRate) {
                const idPartnerSet = `#partner-rate-set`

                dataLottoConfigCheckRate.forEach((item, key) => {
                    const idPartner = `#partner-rate-${item.lotto_type}`
                    const idCheckRate = `#check-rate-list-${item.lotto_type}-${item.rate_set_id}`
                    $(idPartner).val(item.partner_rate)
                    $(idPartnerSet).val(item.partner_rate)
                    $(idCheckRate).prev().val(item.use_flag)
                    if (item.use_flag) {
                        $(idCheckRate).prop('checked', true)
                    } else {
                        $(idCheckRate).prop('checked', false)
                    }

                })
            }

            if (dataLottoConfig) {
                dataLottoConfig.forEach((item, key) => {
                    $(`#playlotto-figth-max-${item.lotto_type}-${item.lotto_reward_type}`).val(item
                        .figth_max)
                    $(`#playlotto-play-max-${item.lotto_type}-${item.lotto_reward_type}`).val(item
                        .play_max)
                    $(`#playlotto-limit-number-${item.lotto_type}-${item.lotto_reward_type}`).val(item
                        .limit_number)

                })
            }

            $('.play-lotto-reward').on('change', (event) => {
                const rewardGroupId = $(event.target).attr('data-reward-group_id')
                const lottoType = $(event.target).attr('data-type')
                const rewardType = $(event.target).attr('data-reward-type')
                const val = $(event.target).val()
                switch (lottoType) {
                    case 'play_min':
                        $(`.play-min-${rewardGroupId}-${rewardType}`).val(val)
                        break;
                    case 'play_max':
                        $(`.play-max-${rewardGroupId}-${rewardType}`).val(val)
                        break;

                    default:
                        $(`.limit-number-${rewardGroupId}-${rewardType}`).val(val)
                        break;
                }
            })

            handleCheckUserType($('select[name="data[type_user]"]'))
            handleCheckUserType('#user_type')
            handleCheckRateCheckBox()

            if (dataUserEdit != undefined) {
                $('select[name="data[type_user]"]').children().each((key, item) => {
                    if ($(item).val() == dataUserEdit.type_user) {
                        $(item).prop('selected', true)
                    } else {
                        $(item).prop('selected', false)
                    }
                })

                handleCheckUserType($('select[name="data[type_user]"]'))
            }
        })
    </script>
@endsection
