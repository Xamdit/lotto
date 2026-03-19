@extends('layouts.main_layout', ['classPaddingContent' => 'ps-2 pe-2'])

@section('content')
    @php
    $lottoRewardTypeArr = ['runup', '2down', '2up', '3tod', '3down', '3tong', 'rundown'];
    echo '<script>
        var lottoConfig = '.json_encode($lottoConfig).'
    </script>';
    $styleTd = 'background-color: #e7e6e6;color: black;';
    @endphp
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead class="table-primary">
                                <tr>
                                    <th rowspan="2" style="width:1%">ลำดับ</th>
                                    <th rowspan="2" style="width:8%">กลุ่มหวย</th>
                                    <th rowspan="2" style="width:5%">ชนิดหวย</th>
                                    <th rowspan="2" style="width:1%"><input type="checkbox" onchange="handleAll(this)"></th>
                                    <th style="width:8%">วิ่งบน</th>
                                    <th style="width:8%">2 ตัวล่าง</th>
                                    <th style="width:8%">2 ตัวบน</th>
                                    <th style="width:8%">3 ตัวโต๊ด</th>
                                    <th style="width:8%">3 ตัวล่าง</th>
                                    <th style="width:8%">3 ตัวบน</th>
                                    <th style="width:8%">วิ่งล่าง</th>
                                    <th rowspan="2" style="width:8%">
                                        <button type="button" class="btn btn-info btn-sm" onclick="handleSetLottoNumer()">
                                            <i class="fas fa-plus-circle"></i> นำไปใช้</button>
                                    </th>
                                </tr>
                                <tr>
                                    <th><input type="text" class="form-control" value="" id="input-runup"></th>
                                    <th><input type="text" class="form-control" value="" id="input-2down"></th>
                                    <th><input type="text" class="form-control" value="" id="input-2up"></th>
                                    <th><input type="text" class="form-control" value="" id="input-3tod"></th>
                                    <th><input type="text" class="form-control" value="" id="input-3down"></th>
                                    <th><input type="text" class="form-control" value="" id="input-3tong"></th>
                                    <th><input type="text" class="form-control" value="" id="input-rundown"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($lottoConfig as $key => $item)
                                    <tr>
                                        <td style="{{ $styleTd }}">{{ $i }}</td>
                                        <td style="{{ $styleTd }}">{{ $item[0]->group_name }}</td>
                                        <td style="{{ $styleTd }}">{{ $item[0]->lotto_name }}</td>
                                        <td style="{{ $styleTd }}"><input type="checkbox" class="check-list"
                                                data-lotto-type="{{ $key }}"></td>
                                        @foreach ($lottoRewardTypeArr as $key2 => $item2)
                                            <td style="{{ $styleTd }}">
                                                <input data-status-use="nouse" data-lotto-type="0" data-reward-type="0"
                                                    class="form-control list-lotto list-{{ $key }} list-{{ $item2 . '-' . $key }}"
                                                    type="text" id="list-award-{{ $item2 }}-{{ $key }}">
                                            </td>
                                        @endforeach
                                        <td style="{{ $styleTd }}">
                                            <button type="button" id="btn-save-{{ $key }}"
                                                class="btn btn-success btn-sm btn-save"
                                                onclick="handleSave({{ $key }})"><i class="fas fa-save"></i>
                                                บันทึก</button>
                                        </td>
                                    </tr>
                                    @php
                                        $i++;
                                    @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <div class="spinner-border" role="status" id="figthnumber-spinner" style="display: none;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function handleBtnAwardPermission(item) {
            if (item.permission.create_permission === 0) {
                $('.btn-save').css('display', 'none')
            }
        }
        var menus = {!! json_encode($_SESSION['menus']['menus'], JSON_HEX_QUOT) !!}

        var hostName = window.location.hostname
        var path = window.location.pathname
        var arrPath = path.split('/')

        var pathCurrent = hostName === 'localhost' ? arrPath[2] : arrPath[1]

        var findMenuLv1 = menus.menuLv1.find((item) => item.menu.path_menu === pathCurrent)

        if (findMenuLv1 !== undefined) {
            handleBtnAwardPermission(findMenuLv1)
        } else {
            let findMenuLv2 = menus.menuLv2.find((item) => item.menu.path_menu === pathCurrent)
            if (findMenuLv2 !== undefined) {
                handleBtnAwardPermission(findMenuLv2)
            }
        }
    </script>

    <script>
        function handleAll(node) {

            if ($(node).is(':checked')) {
                $('.check-list').prop('checked', true)
            } else {
                $('.check-list').prop('checked', false)
            }
        }

        function handleSetLottoNumer() {
            const valRunUp = $('#input-runup').val()
            const val2Down = $('#input-2down').val()
            const val2Up = $('#input-2up').val()
            const val3Tod = $('#input-3tod').val()
            const val3Down = $('#input-3down').val()
            const val3Tong = $('#input-3tong').val()
            const valRunDown = $('#input-rundown').val()

            $('.check-list:checked').each((key, item) => {

                const dataLottoType = $(item).attr('data-lotto-type')

                const idRunUp = `.list-runup-${dataLottoType}`
                const statusUseRunUp = $(idRunUp).attr('data-status-use')

                if (statusUseRunUp === 'use') {
                    $(idRunUp).val(valRunUp)
                }

                const id2Down = `.list-2down-${dataLottoType}`
                const statusUse2Down = $(id2Down).attr('data-status-use')
                if (statusUse2Down === 'use') {
                    $(id2Down).val(val2Down)
                }

                const id2Up = `.list-2up-${dataLottoType}`
                const statusUse2Up = $(id2Up).attr('data-status-use')
                if (statusUse2Up === 'use') {
                    $(id2Up).val(val2Up)
                }

                const id3Tod = `.list-3tod-${dataLottoType}`
                const statusUse3Tod = $(id3Tod).attr('data-status-use')
                if (statusUse3Tod === 'use') {
                    $(id3Tod).val(val3Tod)
                }

                const id3Down = `.list-3down-${dataLottoType}`
                const statusUse3Down = $(id3Down).attr('data-status-use')
                if (statusUse3Down === 'use') {
                    $(id3Down).val(val3Down)
                }

                const id3Tong = `.list-3tong-${dataLottoType}`
                const statusUse3Tong = $(id3Tong).attr('data-status-use')
                if (statusUse3Tong === 'use') {
                    $(id3Tong).val(val3Tong)
                }

                const idRunDown = `.list-rundown-${dataLottoType}`
                const statusUseRunDown = $(idRunDown).attr('data-status-use')
                if (statusUseRunDown === 'use') {
                    $(idRunDown).val(valRunDown)
                }
            })
        }



        function handleSave(lottoTypeId) {

            const hostName = window.location.hostname
            const urlOrigin = window.location.origin
            const urlPath = window.location.pathname
            const urlPathArr = urlPath.split('/')
            const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
            const idSpinner = '#figthnumber-spinner'

            let dataSave = []
            if ($('.check-list:checked').length > 0) {
                $('.check-list:checked').each((key, item) => {
                    const dataLottoType = $(item).attr('data-lotto-type')
                    const classList = `.list-${dataLottoType}`
                    $(classList).each((key2, item2) => {
                        const dataStatusUse = $(item2).attr('data-status-use')
                        const dataLottoType = $(item2).attr('data-lotto-type')
                        const dataRewardType = $(item2).attr('data-reward-type')
                        const valList = $(item2).val()
                        if (dataStatusUse === 'use') {
                            const obj = {
                                'lotto_type': dataLottoType,
                                'lotto_reward_type': dataRewardType,
                                'figth_max': valList
                            }
                            dataSave.push(obj)
                        }
                    })
                })
            } else {
                const classList = `.list-${lottoTypeId}`
                $(classList).each((key2, item2) => {
                    const dataStatusUse = $(item2).attr('data-status-use')
                    const dataLottoType = $(item2).attr('data-lotto-type')
                    const dataRewardType = $(item2).attr('data-reward-type')
                    const valList = $(item2).val()
                    if (dataStatusUse === 'use') {
                        const obj = {
                            'lotto_type': dataLottoType,
                            'lotto_reward_type': dataRewardType,
                            'figth_max': valList
                        }
                        dataSave.push(obj)
                    }
                })
            }

            $.ajax({
                type: "POST",
                url: urlFull + '/api/figthnumber',
                data: {
                    csrf_test_name: csrf_hash,
                    dataSave
                },
                dataType: "json",
                beforeSend: function() {
                    $(idSpinner).css('display', 'block')
                },
                complete: function() {
                    $(idSpinner).css('display', 'none')
                },
                success: function(data) {
                    alert('บันทึกข้อมูลสำเร็จ')
                },
                error: function(data) {
                    alert('บันทึกข้อมูลไม่สำเร็จ')
                    console.log(data);
                }
            })
        }

        $(function() {
            if (lottoConfig) {
                for (const item in lottoConfig) {
                    lottoConfig[item].forEach((item2) => {
                        const isListAward = `#list-award-${item2.reward_name}-${item2.lotto_type}`
                        $(isListAward).val(parseFloat(item2.figth_max).toFixed())
                        $(isListAward).attr('data-status-use', 'use')
                        $(isListAward).attr('data-reward-type', item2.lotto_reward_type)
                        $(isListAward).attr('data-lotto-type', item2.lotto_type)
                    })
                }

                $('.list-lotto').each((key, item) => {
                    const statusUse = $(item).attr('data-status-use')
                    if (statusUse === 'nouse') {
                        $(item).prop('disabled', true)
                    }
                })

            }
        })
    </script>
@endsection
