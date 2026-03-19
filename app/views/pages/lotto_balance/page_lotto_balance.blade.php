@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>
    @include('/components/search/search_05', [
        'searchData' => $search,
        'actionUrl' => 'lotto_balance',
    ])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">

                    <div class="table-responsive-sm">
                        <table class="table table-bordered text-center">
                            <thead class="fs-6 table-light">
                                <tr>
                                    <th rowspan="2" style="width: 10%;">ผู้ใช้งาน</th>
                                    <th rowspan="2" style="width: 10%;">ระดับชั้น</th>
                                    <th rowspan="2" style="width: 10%%;">ยอดทั้งหมด</th>
                                    <th colspan="4" style="width: 20%;">สมาชิก</th>
                                    <th colspan="4" style="width: 20%;">agent/subagent</th>
                                    <th colspan="4" style="width: 20%;">master</th>
                                    <th colspan="4" style="width: 20%;">company</th>
                                </tr>
                                <tr>

                                    <th>ยอดส่งออก</th>
                                    <th>ถูกรางวัล</th>
                                    <th>ค่าคอม</th>
                                    <th>รวม</th>
                                    <th>ยอดส่งออก</th>
                                    <th>ถูกรางวัล</th>
                                    <th>ค่าคอม</th>
                                    <th>รวม</th>
                                    <th>ยอดส่งออก</th>
                                    <th>ถูกรางวัล</th>
                                    <th>ค่าคอม</th>
                                    <th>รวม</th>
                                    <th>ถูกรางวัล</th>
                                    <th>ยอดส่งออก</th>
                                    <th>ค่าคอม</th>
                                    <th>รวม</th>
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
                                        <td>{{ $item->number }}</td>
                                        <td>{{ $item->reward }}</td>
                                        <td>{{ !empty($item->lottoDate->date_closed) ? $item->lottoDate->date_closed : '-' }}
                                        </td>
                                        <td>{{ getFirstNameById($item->user_id) }}</td>
                                        <td>
                                            @include('/components/buttons/btn_tool', [
                                                'props' => $propsBtnTool,
                                            ])
                                        </td>
                                    </tr>

                                    @include('/components/modals/modal_delete', [
                                        'modalId' => $modalIdDelete,
                                        'id' => $item->id,
                                        'url' => 'lotto_limit/destory',
                                    ])
                                @endforeach

                                @if (count($dataTable) == 0)
                                    <tr>
                                        <td colspan="19">--ไม่พบข้อมูล--</td>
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
