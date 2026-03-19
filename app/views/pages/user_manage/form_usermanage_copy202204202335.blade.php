@extends('layouts.main_layout')

@section('content')
    @php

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
                var dataLottoConfig = '.$lottoUserConfig->toJson().'
            </script>';
            break;
        default:
            $modelTitle = 'แก้ไข';
            echo '<script>
                var dataUserEdit = '.$data->toJson().'
                var dataLottoConfig = '.$lottoUserConfig->toJson().'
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

                                        <div class="row">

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

                                        </div>

                                        <div class="row">
                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Credit
                                                        {{ $strRequired }} (สูงสุด 0 บาท):</label>
                                                    <input type="number" class="form-control validateform"
                                                        name="data[credit]"
                                                        value="{{ $mode == 'edit' ? $data->credit : 0 }}"
                                                        placeholder="กรุณากรอกข้อมูล">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">ได้รับมา : 95.00% แบ่งให้:</label>
                                                    <select name="" id="" class="form-control form-select ">

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">เก็บเอง:</label>
                                                    <select name="" id="" class="form-control form-select ">

                                                    </select>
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
                                                            'name' => 'data[sts]',
                                                            'value' => $mode == 'edit' ? $data->sts : 1,
                                                        ]
                                                    )
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">ระดับผู้ใช้ :</label>
                                                    @include(
                                                        '/components/select/users_type',
                                                        [
                                                            'name' => 'data[type_user]',
                                                            'onEvent' => 'handleCheckUserType(this)',
                                                            'val' => $mode == 'edit' ? $data->type_user : 1,
                                                        ]
                                                    )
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
                                    </div>
                                    <div class="card-footer text-center border-top">
                                        <div class="row">
                                            <div class="col-12">
                                                @include(
                                                    '/components/buttons/btn_next',
                                                    [
                                                        'onEvent' => 'handleBtnNext()',
                                                    ]
                                                )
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
                                                    <input type="text" class="form-control set-play-max"
                                                        placeholder="ยอดสูงสุด">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">THB</span>
                                                    <input type="text" class="form-control set-limit-number"
                                                        placeholder="limit/ยอด">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">THB</span>
                                                    <input type="text" class="form-control set-reward"
                                                        placeholder="รางวัล">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">%</span>
                                                    <input type="text" class="form-control set-comm-rate"
                                                        placeholder="ส่วนลด">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">% หุ้นส่วน</span>
                                                    <input type="text" class="form-control set-comm-rate"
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
                                                @if ($groupLotto != $value->lotto_group_id)
                                                    <h5 class="card-title">
                                                        {{ empty($value->lottoGroup->group_name) ? '-' : $value->lottoGroup->group_name }}
                                                    </h5>
                                                @endif
                                                @php
                                                    $groupLotto = $value->lotto_group_id;
                                                    $lottoRewardType = listLottoRewardType($groupLotto);
                                                @endphp

                                                <div class="accordion accordion-flush" id="accordionFlushExample">
                                                    <div class="accordion-item border-bottom">
                                                        <h2 class="accordion-header"
                                                            id="flush-headingOne-{{ $key }}">
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#flush-collapseOne-{{ $key }}"
                                                                aria-expanded="false" aria-controls="flush-collapseOne">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="lottoConfig[{{ $key }}][check_lotto_type]"
                                                                        value="{{ $value->id }}"
                                                                        id="title-lotto-type-{{ $value->id }}">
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
                                                                    <th><input class="form-check-input me-3"
                                                                            type="checkbox" value=""
                                                                            onchange="handeChackAll(this,{{ $key }})">
                                                                        รานการ</th>
                                                                    <th>ยอดสูงสุด</th>
                                                                    <th>limit/ยอด</th>
                                                                    <th>รางวัล</th>
                                                                    <th>ส่วนลด</th>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($lottoRewardType as $key2 => $value2)
                                                                        @php
                                                                            $classCheckAll = $key . '-checkall';
                                                                        @endphp
                                                                        <tr>
                                                                            <td>
                                                                                <input type="hidden"
                                                                                    name="lottoConfig[{{ $key }}][list][{{ $key2 }}][data][lotto_type]"
                                                                                    value="{{ $value->id }}">
                                                                                <input type="hidden"
                                                                                    name="lottoConfig[{{ $key }}][list][{{ $key2 }}][data][lotto_reward_type]"
                                                                                    value="{{ $value2->id }}">
                                                                                <input type="hidden"
                                                                                    name="lottoConfig[{{ $key }}][list][{{ $key2 }}][data][play_min]"
                                                                                    value="1">
                                                                                <input
                                                                                    id="list-lotto-reward-{{ $value->id }}-{{ $value2->id }}"
                                                                                    class="form-check-input me-3 {{ $classCheckAll }}"
                                                                                    data-check-all="{{ $classCheckAll }}"
                                                                                    type="checkbox"
                                                                                    name="lottoConfig[{{ $key }}][list][{{ $key2 }}][check_lotto_reward_type]"
                                                                                    value="{{ $value2->id }}">
                                                                                {{ $value2->description }}
                                                                            </td>
                                                                            <td><input type="text"
                                                                                    id="lotto-val-play-max-{{ $value->id }}-{{ $value2->id }}"
                                                                                    class="form-control play-max"
                                                                                    name="lottoConfig[{{ $key }}][list][{{ $key2 }}][data][play_max]"
                                                                                    value="">
                                                                            </td>
                                                                            <td><input type="text"
                                                                                    id="lotto-val-limit-number-{{ $value->id }}-{{ $value2->id }}"
                                                                                    class="form-control limit-number"
                                                                                    name="lottoConfig[{{ $key }}][list][{{ $key2 }}][data][limit_number]"
                                                                                    value="">
                                                                            </td>
                                                                            <td><input type="text"
                                                                                    id="lotto-val-reward-{{ $value->id }}-{{ $value2->id }}"
                                                                                    class="form-control reward"
                                                                                    name="lottoConfig[{{ $key }}][list][{{ $key2 }}][data][reward]"
                                                                                    value="">
                                                                            </td>
                                                                            <td><input type="text"
                                                                                    id="lotto-val-comm-rate-{{ $value->id }}-{{ $value2->id }}"
                                                                                    class="form-control comm-rate"
                                                                                    name="lottoConfig[{{ $key }}][list][{{ $key2 }}][data][comm_rate]"
                                                                                    value="">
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
                                                    '/components/buttons/btn_href_cancle',
                                                    ['href' => 'users_manage']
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
    </form>

    <script>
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
                return true
            }
            return false;
        }

        function handleCheckUserType(node) {
            const userTypeLv = $(node).find(':selected').attr('data-level-priority')
            const parentLv = parseInt(userTypeLv) + 1
            const contentParentTypeuser = '#content-parent-typeuser'
            const swicthParentTypeuser = '#swicth-parent-typeuser'
            let typeParent = 0;
            let findTypeId = []
            $(node).children('option').each((key, item) => {
                let optLv = $(item).attr('data-level-priority')
                optLv = parseInt(optLv)
                if (key === 0) typeParent = optLv
                if (parentLv === optLv) {
                    findTypeId.push($(item).val())
                }
            })

            if (findTypeId.length > 0) {
                console.log(findTypeId);
                handleSelectUserType(findTypeId)
            }

            if (parseInt(userTypeLv) === typeParent) {
                $(contentParentTypeuser).css('display', 'none')
                $(swicthParentTypeuser).val('false')
            } else {
                $(swicthParentTypeuser).val('true')
                $(contentParentTypeuser).css('display', 'block')
            }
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
                        data.forEach((item, key) => {
                            let textOpt =
                                `<option value="${item.id}">${item.type_user.type_name}: ${item.firstname} ${item.lastname}</option>`
                            $(idSelectUserType).append(textOpt)
                        })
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
            const playMaxVal = $('.set-play-max').val()
            const limitNumberVal = $('.set-limit-number').val()
            const rewardVal = $('.set-reward').val()
            const commRateVal = $('.set-comm-rate').val()

            $('.play-max').val(playMaxVal)
            $('.limit-number').val(limitNumberVal)
            $('.reward').val(rewardVal)
            $('.comm-rate').val(commRateVal)


        }

        handleCheckUserType($('select[name="data[type_user]"]'))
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
            if (dataLottoConfig != undefined) {
                dataLottoConfig.forEach((item, key) => {
                    let titleLottoCheckbox = `#title-lotto-type-${item.lotto_type}`
                    let listLottoRewardCheckbox =
                        `#list-lotto-reward-${item.lotto_type}-${item.lotto_reward_type}`
                    let valLottoPlayMax = `#lotto-val-play-max-${item.lotto_type}-${item.lotto_reward_type}`
                    let valLottoLimitNumber =
                        `#lotto-val-limit-number-${item.lotto_type}-${item.lotto_reward_type}`
                    let valLottoReward = `#lotto-val-reward-${item.lotto_type}-${item.lotto_reward_type}`
                    let valLottoCommRate =
                        `#lotto-val-comm-rate-${item.lotto_type}-${item.lotto_reward_type}`

                    $(titleLottoCheckbox).prop('checked', true)
                    $(listLottoRewardCheckbox).prop('checked', true)
                    $(valLottoPlayMax).val(item.play_max)
                    $(valLottoLimitNumber).val(item.limit_number)
                    $(valLottoReward).val(item.reward)
                    $(valLottoCommRate).val(item.comm_rate)
                })
            }
        })
    </script>
@endsection
