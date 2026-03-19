@extends('layouts.main_layout',['classPaddingContent'=>'ps-2 pe-2'])

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">ประเภทหวย :</label>
                        <div class="col-sm-3">
                            @include('/components/select/status_lotto_type', [
                                'onEvent' => 'handleNumberPredict()',
                                'id' => 'lotto-type',
                            ])
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">คำนวณเลข :</label>
                        <div class="col-sm-3">
                            <select class="form-control form-select" id="lotto-category" onchange="handleNumberPredict()">
                                <option value="up">เลขบน</option>
                                <option value="down">เลขล่าง</option>
                            </select>
                        </div>

                    </div>
                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">คำนวณเลข :</label>
                        <div class="col-sm-3">
                            <input type="number" maxlength="2" class="form-control" id="lotto-number" value="00"
                                onchange="handleNumberPredict()">
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-center">
                        <div class=" spinner-border" role="status" id="spinner-loading" style="display: none;">
                            <span class=" visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div class="table-responsive-sm mt-2" id="table-summary-lotto-up">
                        <table class="table table-striped  text-center">
                            <thead style="background-color: #746d94 !important;">
                                <tr>
                                    <th class="border-table" style="width: 15%;">รายการ</th>
                                    <th class="border-table" style="width: 15%;">ผลรวม/ผลออก</th>
                                    <th class="border-table" style="width: 10%;">3 ตัวบน</th>
                                    <th class="border-table" style="width: 10%;">3 ตัวโต๊ด</th>
                                    <th class="border-table" style="width: 10%;">2 ตัวบน</th>
                                    <th class="border-table" style="width: 10%;">วิ่งบน</th>
                                    <th class="border-table" rowspan="2">จำนวนถูก(รวม)</th>
                                    <th class="border-table" rowspan="2">กำไร/ขาดทุน(บาท)</th>
                                    <th class="border-table" rowspan="2">กำไร/ขาดทุน(%)</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-summary-lotto">
                                <tr>
                                    <td colspan="9">--ไม่พบข้อมูล--</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive-sm mt-2" id="table-summary-lotto-down" style="display: none">
                        <table class="table table-striped  text-center">
                            <thead style="background-color: #746d94 !important;">
                                <tr>
                                    <th class="border-table" style="width: 15%;">รายการ</th>
                                    <th class="border-table" style="width: 15%;">ผลรวม/ผลออก</th>
                                    <th class="border-table" style="width: 15%;">3 ตัวล่าง</th>
                                    <th class="border-table" style="width: 15%;">2 ตัวล่าง</th>
                                    <th class="border-table" style="width: 10%;">วิ่งล่าง</th>
                                    <th class="border-table" rowspan="2">จำนวนถูก(รวม)</th>
                                    <th class="border-table" rowspan="2">กำไร/ขาดทุน(บาท)</th>
                                    <th class="border-table" rowspan="2">กำไร/ขาดทุน(%)</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-summary-lotto-down">
                                <tr>
                                    <td colspan="8">--ไม่พบข้อมูล--</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="table-responsive-sm" id="table-list-lotto-up">
                        <table class="table table-bordered   text-center">
                            <thead style="background-color: #746d94 !important;">
                                <tr>
                                    <th class="border-table" colspan="2">ตัวเลข</th>
                                    <th class="border-table" colspan="2">3 ตัวบน</th>
                                    <th class="border-table" colspan="2">3 ตัวโต๊ด</th>
                                    <th class="border-table" colspan="2">2 ตัวบน</th>
                                    <th class="border-table" colspan="2">วิ่งบน</th>
                                    <th class="border-table" rowspan="2">จำนวนถูก(รวม)</th>
                                    <th class="border-table" rowspan="2">กำไร/ขาดทุน(บาท)</th>
                                    <th class="border-table" rowspan="2">กำไร/ขาดทุน(%)</th>
                                </tr>
                                <tr>
                                    <th class="border-table">3 ตัวบน</th>
                                    <th class="border-table">2 ตัวบน</th>
                                    <th class="text-success border-table">ถูก</th>
                                    <th class="text-danger border-table">ได้/เสีย</th>
                                    <th class="text-success border-table">ถูก</th>
                                    <th class="text-danger border-table">ได้/เสีย</th>
                                    <th class="text-success border-table">ถูก</th>
                                    <th class="text-danger border-table">ได้/เสีย</th>
                                    <th class="text-success border-table">ถูก</th>
                                    <th class="text-danger border-table">ได้/เสีย</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-predict-lotto">
                                <tr>
                                    <td colspan="13">--ไม่พบข้อมูล--</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive-sm" id="table-list-lotto-down" style="display: none">
                        <table class="table table-bordered   text-center">
                            <thead style="background-color: #746d94 !important;">
                                <tr>
                                    <th class="border-table" colspan="2">ตัวเลข</th>
                                    <th class="border-table" colspan="2">3 ตัวล่าง</th>
                                    <th class="border-table" colspan="2">2 ตัวล่าง</th>
                                    <th class="border-table" colspan="2">วิ่งล่าง</th>
                                    <th class="border-table" rowspan="2">จำนวนถูก(รวม)</th>
                                    <th class="border-table" rowspan="2">กำไร/ขาดทุน(บาท)</th>
                                    <th class="border-table" rowspan="2">กำไร/ขาดทุน(%)</th>
                                </tr>
                                <tr>
                                    <th class="border-table">3 ตัวล่าง</th>
                                    <th class="border-table">2 ตัวล่าง</th>
                                    <th class="text-success border-table">ถูก</th>
                                    <th class="text-danger border-table">ได้/เสีย</th>
                                    <th class="text-success border-table">ถูก</th>
                                    <th class="text-danger border-table">ได้/เสีย</th>
                                    <th class="text-success border-table">ถูก</th>
                                    <th class="text-danger border-table">ได้/เสีย</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-predict-lotto-down">
                                <tr>
                                    <td colspan="11">--ไม่พบข้อมูล--</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <script>
                function numberFormat(val) {
                    return new Intl.NumberFormat('en-US', {
                        minimumFractionDigits: 2
                    }).format(parseFloat(val).toFixed(2))
                }

                function spanGreenRed(val) {
                    const res = numberFormat(val)

                    if (isNaN(res)) {
                        return `<span class="text-success">0.00</span>`
                    }
                    if (val < 0) {
                        return `<span class="text-danger">${res}</span>`
                    } else {
                        return `<span class="text-success">${res}</span>`
                    }
                }

                function handleNumberPredict() {
                    const hostName = window.location.hostname
                    const urlOrigin = window.location.origin
                    const urlPath = window.location.pathname
                    const urlPathArr = urlPath.split('/')
                    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin

                    const lottoType = $('#lotto-type').val()
                    const lottoCategory = $('#lotto-category').val()
                    const lottoNumber = $('#lotto-number').val()

                    const idSpinner = '#spinner-loading'
                    const idTbodySummary = '#tbody-summary-lotto'
                    const idTbodyList = '#tbody-predict-lotto'
                    const idTbodySummaryDown = '#tbody-summary-lotto-down'
                    const idTbodyListDown = '#tbody-predict-lotto-down'
                    const idTableSumUp = '#table-summary-lotto-up'
                    const idTableListUp = '#table-list-lotto-up'
                    const idTableSumDown = '#table-summary-lotto-down'
                    const idTableListDown = '#table-list-lotto-down'

                    if (lottoCategory === 'up') {
                        $(idTableSumUp).css('display', 'block')
                        $(idTableListUp).css('display', 'block')
                        $(idTableSumDown).css('display', 'none')
                        $(idTableListDown).css('display', 'none')
                    } else {
                        $(idTableSumUp).css('display', 'none')
                        $(idTableListUp).css('display', 'none')
                        $(idTableSumDown).css('display', 'block')
                        $(idTableListDown).css('display', 'block')
                    }

                    if (lottoType !== 'all') {
                        $.ajax({
                            type: "POST",
                            url: urlFull + '/api/number-predict',
                            data: {
                                csrf_test_name: csrf_hash,
                                lottoType,
                                lottoCategory,
                                lottoNumber
                            },
                            dataType: "json",
                            beforeSend: function() {
                                $(idSpinner).css('display', 'block')
                            },
                            complete: function() {
                                $(idSpinner).css('display', 'none')
                            },
                            success: function(data) {
                                const {
                                    lotto_summary: lottoSum,
                                    lotto_list: lottoList
                                } = data

                                if (lottoCategory === 'up') {
                                    $(idTbodySummary).children().remove()
                                    $(idTbodyList).children().remove()
                                    const txtTrSum = `
                                            <tr>
                                                <td>ซื้อ</td>
                                                <td >${spanGreenRed(lottoSum.received)}</td>
                                                <td >${spanGreenRed(lottoSum.received_3tong)}</td>
                                                <td >${spanGreenRed(lottoSum.received_3tod)}</td>
                                                <td >${spanGreenRed(lottoSum.received_2up)}</td>
                                                <td >${spanGreenRed(lottoSum.received_runup)}</td>
                                                <td >${spanGreenRed(lottoSum.winner_amount)}</td>
                                                <td >${spanGreenRed(lottoSum.winner_amount)}</td>
                                                <td >-</td>
                                            </tr>
                                            <tr>
                                                <td>คอม</td>
                                                <td >${spanGreenRed(lottoSum.comm)}</td>
                                                <td >${spanGreenRed(lottoSum.comm_3tong)}</td>
                                                <td >${spanGreenRed(lottoSum.comm_3tod)}</td>
                                                <td >${spanGreenRed(lottoSum.comm_2up)}</td>
                                                <td >${spanGreenRed(lottoSum.comm_runup)}</td>
                                                <td >-</td>
                                                <td >-</td>
                                                <td >-</td>
                                            </tr>
                                            <tr>
                                                <td>รับ</td>
                                                <td >${spanGreenRed(lottoSum.summary)}</td>
                                                <td >${spanGreenRed(lottoSum.summary_3tong)}</td>
                                                <td >${spanGreenRed(lottoSum.summary_3tod)}</td>
                                                <td >${spanGreenRed(lottoSum.summary_2up)}</td>
                                                <td >${spanGreenRed(lottoSum.summary_runup)}</td>                                                <td class="text-danger">-</td>
                                                <td >-</td>
                                                <td >-</td>
                                               
                                            </tr>
                                        `
                                    $(idTbodySummary).append(txtTrSum)

                                    if (lottoList.length > 0 && lottoList[0] != null) {

                                        lottoList.forEach((item) => {
                                            const txtTr = `<tr>
                                            <td>${item.lotto_3number}</td>
                                            <td>${item.lotto_2number}</td>
                                            <td>${spanGreenRed(item.amount_3tong)}</td>
                                            <td>${spanGreenRed(item.profit_lose_3tong)}</td>
                                            <td>${spanGreenRed(item.amount_3tod)}</td>
                                            <td>${spanGreenRed(item.profit_lose_3tod)}</td>
                                            <td>${spanGreenRed(item.amount_2up)}</td>
                                            <td>${spanGreenRed(item.profit_lose_2up)}</td>
                                            <td>${spanGreenRed(item.amount_runup)}</td>
                                            <td>${spanGreenRed(item.profit_lose_runup)}</td>
                                            <td>${spanGreenRed(item.winner_all)}</td>
                                            <td>${spanGreenRed(item.profit_lose)}</td>
                                            <td>${spanGreenRed(item.persen_profit_lose)}</td>
                                            </tr>`
                                            $(idTbodyList).append(txtTr)
                                        })

                                    } else {
                                        const txtTr = `
                                <tr>
                                    <td colspan="13">--ไม่พบข้อมูล--</td>
                                </tr>
                                `
                                        $(idTbodyList).append(txtTr)
                                    }
                                } else {
                                    $(idTbodySummaryDown).children().remove()
                                    $(idTbodyListDown).children().remove()
                                    const txtTrSum = `
                            <tr>
                                    <td>ซื้อ</td>
                                    <td >${spanGreenRed(lottoSum.received)}</td>
                                    <td >${spanGreenRed(lottoSum.received_3down)}</td>
                                    <td >${spanGreenRed(lottoSum.received_2down)}</td>
                                    <td >${spanGreenRed(lottoSum.received_rundown)}</td>
                                    <td >-</td>
                                    <td >-</td>
                                    <td >-</td>
                                </tr>
                                <tr>
                                    <td>คอม</td>
                                    <td >${spanGreenRed(lottoSum.comm)}</td>
                                    <td >${spanGreenRed(lottoSum.comm_3down)}</td>
                                    <td >${spanGreenRed(lottoSum.comm_2down)}</td>
                                    <td >${spanGreenRed(lottoSum.comm_rundown)}</td>
                                    <td >-</td>
                                    <td >-</td>
                                    <td >-</td>
                                </tr>
                                <tr>
                                    <td>รับ</td>
                                    <td >${spanGreenRed(lottoSum.summary)}</td>
                                    <td >${spanGreenRed(lottoSum.summary_3down)}</td>
                                    <td >${spanGreenRed(lottoSum.summary_2down)}</td>
                                    <td >${spanGreenRed(lottoSum.summary_rundown)}</td>
                                    <td >-</td>
                                    <td >-</td>
                                    <td >-</td>
                                </tr>
                            `
                                    $(idTbodySummaryDown).append(txtTrSum)

                                    if (lottoList.length > 0 && lottoList[0] != null) {

                                        lottoList.forEach((item) => {
                                            const txtTr = `<tr>
                                            <td>${item.lotto_3number}</td>
                                            <td>${item.lotto_2number}</td>
                                            <td>${spanGreenRed(item.amount_3down)}</td>
                                            <td>${spanGreenRed(item.profit_lose_3down)}</td>
                                            <td>${spanGreenRed(item.amount_2down)}</td>
                                            <td>${spanGreenRed(item.profit_lose_2down)}</td>
                                            <td>${spanGreenRed(item.amount_rundown)}</td>
                                            <td>${spanGreenRed(item.profit_lose_rundown)}</td>
                                            <td>${spanGreenRed(item.winner_all)}</td>
                                            <td>${spanGreenRed(item.profit_lose)}</td>
                                            <td>${spanGreenRed(item.persen_profit_lose)}</td>
                                            </tr>`
                                            $(idTbodyListDown).append(txtTr)
                                        })

                                    } else {
                                        const txtTr = `
                                            <tr>
                                                <td colspan="11">--ไม่พบข้อมูล--</td>
                                            </tr>
                                            `
                                        $(idTbodyListDown).append(txtTr)
                                    }
                                }
                            },
                            error: function(data) {
                                console.log(data);
                            }
                        })
                    }
                }
            </script>
        @endsection
