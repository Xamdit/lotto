@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">ข้อมูลประวัติต่างๆ</h1>

    @include('/components/search/search_04', [
        'actionUrl' => 'history',
        'searchData' => $search,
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
                                    <th style="width: 15%;">วันที่ทำรายการ</th>
                                    <th style="width: 15%;">ชื่อสมาชิก</th>
                                    <th style="width: 10%;">ประเภทประวัติ</th>
                                    <th style="width: 30%;">กิจกรรม</th>
                                    <th style="width: 10%;">เครื่องมือ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = $search['perPage'];
                                @endphp

                                @foreach ($data as $item)
                                    @php
                                        $id = $item->id;
                                        $modalIdDetail = 'modal-detail-' . $id;
                                        $modalIdActivity = 'modal-activity-' . $id;
                                    @endphp
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ convertDateThaiTime($item->created_at->getTimestamp()) }}</td>
                                        <td>{{ $item->firstname . ' ' . $item->lastname }}</td>
                                        <td>{{ $item->historyAction->action_name }}</td>
                                        <td>{{ $item->history_activity }}</td>
                                        <td>
                                            @include('/pages/history/modal_history', [
                                                'modalId' => $modalIdDetail,
                                                'mode' => 'detail',
                                                'modalContent' => $item,
                                            ])
                                            @include(
                                                '/pages/history/modal_history_activity',
                                                [
                                                    'modalId' => $modalIdActivity,
                                                    'modalDate' => $item->created_at,
                                                    'modalUserId' => $item->user_id,
                                                    'modalContent' => $item,
                                                ]
                                            )
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn" data-bs-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <button class="dropdown-item" data-bs-toggle="modal"
                                                        data-bs-target="#{{ $modalIdDetail }}">ดูรายละเอียด</button>
                                                    <button class="dropdown-item" data-bs-toggle="modal"
                                                        data-bs-target="#{{ $modalIdActivity }}">ดูมุมมองกิจกรรม</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach


                                @if (count($data) == 0)
                                    <tr>
                                        <td colspan="6"><span>--ไม่พบข้อมูล--</span></td>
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
