@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    @include('/components/search/search_03', [
        'searchData' => $search,
        'actionUrl' => 'lotto_limit',
    ])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">

                    <div class="row mb-2">
                        <div class="col-12">

                            @include('/components/buttons/btn_add_modal', [
                                'modalTarget' => '#modal-lottolimit',
                                'label' => 'เพิ่มเลข',
                            ])
                            @include('/pages/lotto_limit/modal_lotto_limit', [
                                'mode' => 'create',
                                'modalId' => 'modal-lottolimit',
                            ])
                        </div>
                    </div>

                    <div class="table-responsive-sm">
                        <table class="table table-striped text-center">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">ลำดับ</th>
                                    <th style="width: 20%;">เลข</th>
                                    <th style="width: 20%;">ราคาจ่าย</th>
                                    <th style="width: 20%;">งวด</th>
                                    <th style="width: 20%;">ผู้ออกเลขอั้น</th>
                                    <th style="width: 10%;">เครื่องมือ</th>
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
                                        <td>{{ !empty($item->lotto_date) ? convertDateThaiNoTime2($item->lotto_date) : '-' }}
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
                                        <td colspan="6">--ไม่พบข้อมูล--</td>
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
