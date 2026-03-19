@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>
    @include('/components/search/search_03', [
        'searchData' => $search,
        'actionUrl' => 'award_period',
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
                                'modalTarget' => '#modal-role-create',
                                'label' => 'เพิ่มงวดออกรางวัล',
                            ])
                            @include('/pages/award_period/modal_award_period', [
                                'mode' => 'create',
                                'modalId' => 'modal-role-create',
                            ])
                        </div>
                    </div>
                    <div class="table-responsive-sm">
                        <table class="table table-striped text-center">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">ลำดับ</th>
                                    <th style="width: 20%;">ประเภทหวย</th>
                                    <th style="width: 30%;">งวดวันที่</th>
                                    <th style="width: 10%;">เครื่องมือ</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($dataTable as $key => $item)
                                    @php
                                        $refId = $item->id;
                                        $modalIdEdit = 'modal-edit-' . $refId;
                                        $modalIdDelete = 'modal-delete-' . $refId;
                                        $propsBtnTool = [
                                            'btn_edit' => ['target' => '#' . $modalIdEdit],
                                            'btn_delete' => ['target' => '#' . $modalIdDelete],
                                        ];
                                    @endphp
                                    <tr>

                                        <td>{{ ++$key }}</td>
                                        <td>{{ $item->lottoType->lotto_name }}</td>
                                        <td>{{ convertDateThaiNoTime2($item->date_closed) }}</td>
                                        <td>
                                            @include('/pages/award_period/modal_award_period', [
                                                'mode' => 'edit',
                                                'modalId' => $modalIdEdit,
                                                'modalContent' => $item,
                                                'id' => $item->id,
                                                'lotto_type' => $item->id,
                                                'lotto_name' => $item->lottoType->lotto_name,
                                                'date' => $item->date_closed,
                                            ])
                                            @include('/components/buttons/btn_tool_award', [
                                                'props' => $propsBtnTool,
                                            ])
                                        </td>
                                    </tr>

                                    @include('/components/modals/modal_delete', [
                                        'modalId' => $modalIdDelete,
                                        'id' => $item->id,
                                        'url' => 'award_period/destory',
                                    ])
                                @endforeach

                                @if (count($dataTable) == 0)
                                    <tr>
                                        <td colspan="4">--ไม่พบข้อมูล--</td>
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
