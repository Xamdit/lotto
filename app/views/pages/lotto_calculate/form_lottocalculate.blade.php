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
            <li class="breadcrumb-item"><a href="{{ base_url('lotto_award_calculate') }}">ประมวลผลออกรางวัล</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $modelTitle }} ประมวลผลออกรางวัล</li>
        </ol>
    </nav>

    <h1 class="h3 mb-3">{{ $title }}</h1>

    <form action="{{ base_url('lotto_award_calculate') }}" method="POST" id="form-lotto-calculate">
        <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
        <input type="hidden" name="id" value="{{ $id }}">
        <input type="hidden" name="data[label]" value="general">
        <input type="hidden" name="mode" value="{{ $mode }}">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">รายการ</h5>
                    </div>
                    <div class="card-body">

                        <div class="mb-3 row">
                            <label class="col-form-label col-sm-2 text-sm-end">ประเภทหวย :</label>
                            <div class="col-sm-2">
                                {{-- @include(
                                    '/components/select/status_lotto_type',
                                    [
                                        'val' => empty($data->lotto_type)
                                            ? 0
                                            : $data->lotto_type,
                                        'groupLotto' => 2,
                                        'onEvent' => 'handleSelectLottoDate(this,"#modal-lotto-date")',
                                        'name' => 'data[lotto_type]',
                                        'id' => 'modalLottoType',
                                    ]
                                ) --}}
                                <input type="hidden" class="form-control" name="data[lotto_type]" id="modalLottoType"
                                    value="{{ $data->id }}">
                                <input type="text" class="form-control" value="{{ $data->lotto_name }}" readonly>
                            </div>
                            <label class="col-form-label col-sm-2 text-sm-end">งวดวันที่ :</label>
                            <div class="col-sm-2">
                                <input type="text" class="form-control" name="data[result_date]" id="modal-lotto-date"
                                    value="{{ convertDateThaiNoTime2($data->lotto_date) }}" readonly>
                            </div>
                            @if ($data->auto_result == 0)
                                <label class="col-form-label col-sm-2 text-sm-end">ผลรางวัลที่ 1 :</label>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" name="data[special]" maxlength="6"
                                        id="cal-special" value="000000" onchange="autoSetLottoManual(this)">
                                </div>
                            @endif
                        </div>

                        <div class="mb-3 row">
                            <label class="col-form-label col-sm-2 text-sm-end">3 ตัวบน :</label>
                            <div class="col-sm-2">
                                <input type="number" class="form-control" name="data[three_up]" id="cal-three-up"
                                    maxlength="3" onchange="autoSetLottoUpDown(this)"
                                    value="{{ empty($data->three_up) ? '000' : $data->three_up }}">
                            </div>
                            <label class="col-form-label col-sm-2 text-sm-end">3 ตัวโต๊ด ขั้นด้วย , :</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" name="data[three_tod]" id="cal-three-tod"
                                    value="{{ empty($data->three_tod) ? '000' : $data->three_tod }}" readonly>
                            </div>
                            <label class="col-form-label col-sm-1 text-sm-end">2 ตัวบน :</label>
                            <div class="col-sm-2">
                                <input type="number" class="form-control" name="data[two_up]" id="cal-two-up"
                                    maxlength="2" value="{{ empty($data->two_up) ? '00' : $data->two_up }}">
                            </div>

                        </div>

                        @if ($data->auto_result == 0 && $data->reward_group_id == 1)
                            <div class="mb-3 row">
                                <label class="col-form-label col-sm-2 text-sm-end">3 ตัวล่าง 2 เบอร์ ขั้นด้วย ,</label>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" name="data[three_back]" id="cal-three-back"
                                        value="{{ empty($data->three_back) ? '000' : $data->three_back }}">
                                </div>
                                <label class="col-form-label col-sm-2 text-sm-end">3 ตัวหน้า 2 เบอร์ ขั้นด้วย ,</label>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" name="data[three_front]" id="cal-three-front"
                                        value="{{ empty($data->three_front) ? '000' : $data->three_front }}">
                                </div>
                            </div>
                        @endif

                        <div class="mb-3 row">

                            <label class="col-form-label col-sm-2 text-sm-end">2 ตัวล่าง :</label>
                            <div class="col-sm-2">
                                <input type="number" onchange="autoSetLottoDown(this)" class="form-control"
                                    name="data[two_down]" id="cal-two-down" maxlength="2"
                                    value="{{ empty($data->two_down) ? '00' : $data->two_down }}">
                            </div>
                            <label class="col-form-label col-sm-2 text-sm-end">วิ่งบน :</label>
                            <div class="col-sm-2">
                                <input type="text" class="form-control" name="data[run_up]" id="cal-run-up"
                                    value="{{ empty($data->run_up) ? '0' : $data->run_up }}" readonly>
                            </div>
                            <label class="col-form-label col-sm-2 text-sm-end">วิ่งล่าง :</label>
                            <div class="col-sm-2">
                                <input type="text" class="form-control" name="data[run_down]" id="cal-run-down"
                                    value="{{ empty($data->run_down) ? '0' : $data->run_down }}" readonly>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-form-label col-sm-2 text-sm-end">วันที่ปิดรับแทง :</label>
                            <div class="col-sm-2">
                                <input type="text" class="form-control datepicker" name="data[date_time_closed]"
                                    value="{{ empty($data->lotto_date)? date('d/m/Y H:i'): convertDateThaiTime2($data->lotto_date . ' ' . $data->time_close) }}">
                            </div>
                            <label class="col-form-label col-sm-2 text-sm-end">เวลาออกเลข :</label>
                            <div class="col-sm-2">
                                <input type="time" class="form-control" name="data[time]"
                                    value="{{ empty($data->reward_time) ? date('H:i') : $data->reward_time }}">
                            </div>

                        </div>
                        @if ($data->auto_result == 1)
                            <div class="row">
                                <div class="col-12">
                                    <button type="button" class="btn btn-info"
                                        onclick="calculateLottoRisk2('#modalLottoType', '#modal-lotto-date')">คำนวณใหม่</button>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-12 text-center">
                                @if ($mode == 'create' || $mode == 'edit')
                                    @include('/components/buttons/btn_save')
                                @endif
                                @include('/components/buttons/btn_href_cancle', [
                                    'href' => 'lotto_award_calculate',
                                ])
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-2">
                            <div class="col-12 col-12 offset-sm-5 col-sm-1">
                                <div class="spinner-border text-primary" id="modal-lotto-calculate-spinner" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="card-footer text-center">

                        @if ($data->auto_result == 1)
                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive-sm">
                                        <table class="table table-bordered border-primary text-center">
                                            <thead class="fw-bold bg-light bg-gradient">
                                                <tr class="">
                                                    <th colspan="7">เลขบน</th>
                                                </tr>
                                                <tr class="">
                                                    <th style="width: 10%;">ลำดับ</th>
                                                    <th style="width: 15%;">เลข</th>
                                                    <th style="width: 15%;">ยอดซื้อ</th>
                                                    <th style="width: 15%;">จ่าย</th>
                                                    <th style="width: 15%;">ค่าคอม</th>
                                                    <th style="width: 15%;">กำไร/ขาดทุน</th>
                                                    <th style="width: 15%;">กำไร/ขาดทุน %</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody-lotto-up">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="table-responsive-sm">
                                        <table class="table table-bordered border-primary text-center">
                                            <thead class="fw-bold bg-light bg-gradient">
                                                <tr class="">
                                                    <th colspan="7">เลขล่าง</th>
                                                </tr>
                                                <tr class="">
                                                    <th style="width: 10%;">ลำดับ</th>
                                                    <th style="width: 15%;">เลข</th>
                                                    <th style="width: 15%;">ยอดซื้อ</th>
                                                    <th style="width: 15%;">จ่าย</th>
                                                    <th style="width: 15%;">ค่าคอม</th>
                                                    <th style="width: 15%;">กำไร/ขาดทุน</th>
                                                    <th style="width: 15%;">กำไร/ขาดทุน %</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody-lotto-down">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="table-responsive-sm">
                                        <table class="table table-bordered border-primary text-center">
                                            <thead class="fw-bold bg-light bg-gradient">
                                                <tr class="">
                                                    <th colspan="8">สรุป</th>
                                                </tr>
                                                <tr class="">
                                                    <th colspan="4">มาสเตอร์</th>
                                                    <th colspan="4">บริษัท</th>
                                                </tr>
                                                <tr class="">
                                                    <th style="width: 15%;">ชื่อ</th>
                                                    <th style="width: 10%;">ยอดซื้อ</th>
                                                    <th style="width: 10%;">จ่าย</th>
                                                    <th style="width: 10%;">กำไร/ขาดทุน</th>
                                                    <th style="width: 10%;">ยอดซื้อ</th>
                                                    <th style="width: 10%;">จ่าย</th>
                                                    <th style="width: 10%;">ยอดซื้อทั้งหมด</th>
                                                    <th style="width: 10%;">กำไร/ขาดทุน</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody-lotto-risk">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>


                </div>
            </div>
        </div>
    </form>


    <script src="{{ asset_url('/js/plugin_custom/lotto_calculate_risk.js') }}"></script>
    <script>
        function handleSelectLottoDate(node, idSeLottoDate) {
            // const lottoDate = $(node).find(':selected').attr('data-lotto-date')
            // $(idSeLottoDate).val(lottoDate)
            calculateLottoRisk2('#modalLottoType', '#modal-lotto-date')
        }
    </script>
    <script>
        $(function() {
            handleSelectLottoDate('#modalLottoType', '#modal-lotto-date')
        })
    </script>
@endsection
