@extends('layouts.main_layout')

@section('content')
    @php
    echo '<script>
        var lottoDataThai = '.json_encode($lottoDataThai).'
        var lottoData = '.json_encode($lottoData).'
    </script>';
    @endphp
    <h1 class="h3 mb-3">
        {{ $title }}</h1>

    @include('/pages/lotto_award_result/modal_lotto_award_result')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <h3>{{ $lottoTypeThai }}</h3>
                            <div class="table-responsive-sm">
                                <table class="table table-striped  text-center">
                                    <thead class="table-primary">
                                        <tr>
                                            <th style="width: 15%;">งวดประจำวันที่</th>
                                            <th style="width: 15%;">3 ตัวบน</th>
                                            <th style="width: 15%;">2 ตัวบน</th>
                                            <th style="width: 15%;">2 ตัวล่าง</th>
                                            <th style="width: 15%;">3 ตัวล่าง</th>
                                            <th style="width: 20%;">สถานะ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($lottoDataThai as $key => $item)
                                            <tr>
                                                <td>{{ convertDateThaiNoTime2($item->result_date) }}</td>
                                                <td>{{ $item->three_up }}</td>
                                                <td>{{ $item->two_up }}</td>
                                                <td>{{ $item->two_down }}</td>
                                                <td>{{ $item->three_front . ',' . $item->three_back }}</td>
                                                <td>
                                                    @if (!$item->flag)
                                                        @include('/components/buttons/btn_award_result', [
                                                            'label' => 'ตรวจรางวัลแล้ว',
                                                            'onEvent' => "handleExamineLottoResult($item->id,'detail')",
                                                            'classStyle' => 'btn-secondary',
                                                        ])
                                                    @else
                                                        @include('/components/buttons/btn_award_result', [
                                                            'label' => 'รอตรวจรางวัล',
                                                            'onEvent' => "handleExamineLottoResult($item->id,'examine')",
                                                            'classStyle' => 'btn-warning btn-pending-check',
                                                        ])
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <form action="{{ url('lotto_award_result') }}" method="get">
                        <div class="row">
                            <label class="col-form-label col-12 col-md-1 text-sm-end">ข้อมูลวันที่</label>
                            <div class="col-sm-4">
                                <div class="input-group ">
                                    <input type="text" name="dateResult" class="form-control datepicker-notime"
                                        value="{{ convertDateThaiNoTime2($date) }}">
                                    <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                @include('/components/buttons/btn_search')
                            </div>
                        </div>
                    </form>

                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-12">

                            <div class="table-responsive-sm">
                                <table class="table table-striped  text-center">
                                    <thead class="table-primary">
                                        <tr>
                                            <th style="width: 15%;">งวดประจำวันที่</th>
                                            <th style="width: 15%;">3 ตัวบน</th>
                                            <th style="width: 15%;">2 ตัวบน</th>
                                            <th style="width: 15%;">2 ตัวล่าง</th>
                                            <th style="width: 20%;">สถานะ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($lottoType as $key => $item)
                                            <thead class="table-primary">
                                                <tr>
                                                    <th colspan="5" style="text-align:left;background-color:#c6f6ff">
                                                        {{ $item->lotto_name }}</th>
                                                </tr>
                                            </thead>
                                            @if (count($lottoData) != 0)
                                                @foreach ($lottoData as $itemLotto)
                                                    @if ($itemLotto->lotto_type == $item->lotto_type)
                                                        <tr>
                                                            <td>{{ convertDateThaiNoTime2($date) }}</td>
                                                            <td>{{ $itemLotto->three_up }}</td>
                                                            <td>{{ $itemLotto->two_up }}</td>
                                                            <td>{{ $itemLotto->two_down }}</td>
                                                            <td>
                                                                @if (!$itemLotto->flag)
                                                                    @include('/components/buttons/btn_award_result', [
                                                                        'label' => 'ตรวจรางวัลแล้ว',
                                                                        'onEvent' => "handleExamineLottoResult($itemLotto->id,'detail'," . json_encode($itemLotto) . ')',
                                                                        'classStyle' => 'btn-secondary',
                                                                    ])
                                                                @else
                                                                    @include('/components/buttons/btn_award_result', [
                                                                        'label' => 'รอตรวจรางวัล',
                                                                        'onEvent' => "handleExamineLottoResult($itemLotto->id,'examine'," . json_encode($itemLotto) . ')',
                                                                        'classStyle' => 'btn-warning btn-pending-check',
                                                                    ])
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td>{{ convertDateThaiNoTime2($date) }}</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>

                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var varLottoResultId = 0

        function numberFormat(val) {
            return new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2
            }).format(parseFloat(val).toFixed(2))
        }

        function handleSave(node) {
            const hostName = window.location.hostname
            const urlOrigin = window.location.origin
            const urlPath = window.location.pathname
            const urlPathArr = urlPath.split('/')
            const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin

            $.ajax({
                type: "POST",
                url: urlFull + '/api/save-lotto-reward',
                data: {
                    csrf_test_name: csrf_hash,
                    lottoResultId: varLottoResultId
                },
                dataType: "json",
                beforeSend: function() {
                    $(node).text('กำลังบันทึก...')
                },
                complete: function() {
                    $(node).text('สำเร็จ')
                },
                success: function(data) {
                    $('#modal-lotto-close').click()
                    location.reload()
                },
                error: function(data) {
                    console.log(data);
                    alert('ระบบไม่สามารถบันทึกข้อมูลได้')
                    //location.reload()
                }
            })
        }

        function handleExamineLottoResult(lottoResultId, mode = 'examine', data) {
            const hostName = window.location.hostname
            const urlOrigin = window.location.origin
            const urlPath = window.location.pathname
            const urlPathArr = urlPath.split('/')
            const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin

            varLottoResultId = lottoResultId
            const myModal = new bootstrap.Modal(document.getElementById('modal-award-result'), {
                keyboard: false
            })
            myModal.show()

            const idTbody = '#tbody-lotto-thai'
            const idTbodyReward = '#tbody-lotto-reward-result'
            const idSpinner = '#spinner-lotto-reward'
            const idTitle = '#title'
            $(idTbody).children().remove()

            if (mode === 'examine') {
                $('#modal-submit').css('display', 'block')
            } else {
                $('#modal-submit').css('display', 'none')
            }
            const findLottoTh = lottoDataThai.find((item) => item.id === lottoResultId)
            if (findLottoTh) {
                $(idTitle).text(findLottoTh.lotto_name)
                const txtTr = `<tr>
                    <td>${findLottoTh.result_date}</td>
                    <td>${findLottoTh.three_up}</td>
                    <td>${findLottoTh.two_up}</td>
                    <td>${findLottoTh.two_down}</td>
                    <td>${findLottoTh.three_front},${findLottoTh.three_back}</td>
                    </tr>`
                $(idTbody).append(txtTr)
            } else if (data != undefined) {
                $(idTitle).text(data.lotto_name)
                const txtTr = `<tr>
                    <td>${data.result_date}</td>
                    <td>${data.three_up}</td>
                    <td>${data.two_up}</td>
                    <td>${data.two_down}</td>
                    <td>-</td>
                    </tr>`
                $(idTbody).append(txtTr)
            }


            $.ajax({
                type: "POST",
                url: urlFull + '/api/lotto-reward',
                data: {
                    csrf_test_name: csrf_hash,
                    lottoResultId
                },
                dataType: "json",
                beforeSend: function() {
                    $(idSpinner).css('display', 'block')
                },
                complete: function() {
                    $(idSpinner).css('display', 'none')
                },
                success: function(data) {
                    $(idTbodyReward).children().remove()
                    if (data.length > 0) {
                        data.forEach((item) => {
                            const txtTr = `<tr>
                                <td>${item.lotto_description}</td>
                                <td>${item.lotto_number}</td>
                                <td>${item.count_lotto}</td>
                                <td>${numberFormat(item.profit_lose)}</td>
                                </tr>`
                            $(idTbodyReward).append(txtTr)
                        })
                    } else {
                        const txtTr = `<tr><td colspan="4">--ไม่พบข้อมูลหรือยังไม่ได้ออกรางวัล--</td></tr>`
                        $(idTbodyReward).append(txtTr)
                        $('#modal-submit').css('display', 'none')
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            })
        }
    </script>
@endsection
