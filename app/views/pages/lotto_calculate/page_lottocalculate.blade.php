@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    @include('/components/search/search_03_1', [
        'searchData' => $search,
        'actionUrl' => 'lotto_award_calculate',
    ])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">

                    <div class="table-responsive-sm">
                        <table class="table table-striped text-center">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">ลำดับ</th>
                                    <th style="width: 15%;">ประเภทหวย</th>
                                    <th style="width: 15%;">รูปแบบออกรางวัล</th>
                                    <th style="width: 15%;">วันที่ออกรางวัล</th>
                                    <th style="width: 15%;">เวลาปิดรับ</th>
                                    <th style="width: 15%;">เวลาออกรางวัล</th>
                                    <th style="width: 20%;">เครื่องมือ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = $search['perPage'];
                                @endphp
                                @foreach ($dataTable as $item)
                                    @php
                                        $refId = $item->id;
                                        $modalIdEdit = 'modal-lottolimit';
                                        $modalIdDelete = 'modal-delete-' . $refId;
                                        $propsBtnTool = [
                                            'btn_detail' => ['target' => '', 'onShow' => false],
                                            'btn_edit' => ['target' => '#' . $modalIdEdit, 'eventOnClick' => 'handleModalLottoLimit(' . $item->toJson() . ')'],
                                            'btn_delete' => ['target' => '#' . $modalIdDelete],
                                        ];
                                    @endphp
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $item->lotto_name }}</td>
                                        <td>{!! convertToSpanLottoResult($item->auto_result) !!}</td>
                                        <td>{{ convertDateThaiNoTime2($item->lotto_date) }}</td>
                                        <td>{{ $item->time_close }}</td>
                                        <td>{{ $item->reward_time }}</td>
                                        <td>
                                            @include(
                                                '/components/buttons/btn_href_cal_award',
                                                [
                                                    'href' =>
                                                        'lotto_award_calculate/create?lotto_type=' .
                                                        $item->id,
                                                ]
                                            )
                                        </td>
                                    </tr>
                                @endforeach

                                @if (count($dataTable) == 0)
                                    <tr>
                                        <td colspan="7">--ไม่พบข้อมูล--</td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>

                    <nav aria-label="Page navigation example">
                        <ul class="pagination">
                            {!! $pagination !!}
                        </ul>
                    </nav>

                </div>
            </div>
        </div>
    </div>
@endsection
