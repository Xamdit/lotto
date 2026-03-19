@extends('layouts.main_layout')

@section('content')

    <h1 class="h3 mb-3">{{ $title }}</h1>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">
                    <form action="{{ url('winner_result') }}" method="get">
                        <div class="row">
                            <label class="col-form-label col-sm-2 text-sm-end">ประเภทหวย :</label>
                            <div class="col-sm-2">
                                @include(
                                    '/components/select/status_lotto_type',
                                    [
                                        'val' => empty($search['statusLottoType'])
                                            ? 1
                                            : $search['statusLottoType'],
                                        'onEvent' => 'handleSelectLottoDate(this)',
                                    ]
                                )
                            </div>
                            <label class="col-form-label col-sm-1 text-sm-end">งวดวันที่ :</label>
                            <div class="col-sm-2">
                                <input type="text" name="startDate" id="startDate" class="form-control datepicker-notime"
                                    value="{{ $search['startDate'] }}">
                            </div>
                            <div class="col-sm-2">
                                <select name="flag" class="form-control form-select">
                                    <option value="all" @if ($search['flag'] == 'all') selected @endif>ทั้งหมด</option>
                                    <option value="0" @if (strval($search['flag']) == '0') selected @endif>ได้</option>
                                    <option value="1" @if (strval($search['flag']) == '1') selected @endif>เสีย</option>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                @include('/components/buttons/btn_search')
                            </div>
                        </div>
                    </form>

                    <hr>

                    <div class="table-responsive-sm mt-3" style="overflow-x: auto;">
                        <table id="table-dashbroad" class="table table-bordered text-center " style="font-size: 12px;">
                            <thead class="text-white" style="background-color: #746d94 !important;">
                                <tr>
                                    <th>#</th>
                                    <th>รายชื่อ</th>
                                    <th>งวดหวย</th>
                                    <th>อัตราจ่าย</th>
                                    <th>เวลา</th>
                                    <th>ยอดแทง</th>
                                    <th>ส่วนลด</th>
                                    <th>สุทธิ</th>
                                    <th>ยอดถูกรางวัล</th>
                                    <th>ได้เสีย</th>
                                    <th>สถานะ</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if ($dataTable[0]->user_id != null)
                                    @foreach ($dataTable as $key => $item)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $item->user->username }}</td>
                                            <td>{{ convertDateThaiNoTime2($item->lotto_date) }}</td>
                                            <td>{!! strGreenRed($item->reward) !!}</td>
                                            <td>{{ convertDateThaiNoTime2($item->lotto_date) }}</td>
                                            <td>{!! strGreenRed($item->received) !!}</td>
                                            <td>{!! strGreenRed($item->comm) !!}</td>
                                            <td>{!! strGreenRed($item->received_total) !!}</td>
                                            <td>{!! strGreenRed($item->winner_amount) !!}</td>
                                            <td>{!! strGreenRed($item->profit_lose) !!}</td>
                                            <td>{!! statusFlag($item->flag) !!}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="11">--ไม่พบข้อมูล--</td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive-sm mt-3" style="overflow-x: auto;">
                        <table id="table-dashbroad" class="table table-bordered text-center " style="font-size: 12px;">
                            <thead class="text-white" style="background-color: #746d94 !important;">
                                <tr>
                                    <th>#</th>
                                    <th>การแทง</th>
                                    <th>หมายเลข</th>
                                    <th>ยอด</th>
                                    <th>ส่วนลด</th>
                                    <th>สุทธิ</th>
                                    <th>จ่าย</th>
                                    <th>รวม</th>
                                    <th>สถานะ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($dataTableList[0]->user_id))
                                    @foreach ($dataTableList as $key => $item)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $item->lottoReward->description }}</td>
                                            <td>{{ $item->numbers }}</td>
                                            <td>{!! strGreenRed($item->received) !!}</td>
                                            <td>{!! strGreenRed($item->comm) !!}</td>
                                            <td>{!! strGreenRed($item->received_total) !!}</td>
                                            <td>{!! strGreenRed($item->reward) !!}</td>
                                            <td>{!! strGreenRed($item->profit_lose) !!}</td>
                                            <td>{!! statusWinnerFlag($item->winner_flg) !!}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8">--ไม่พบข้อมูล--</td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
