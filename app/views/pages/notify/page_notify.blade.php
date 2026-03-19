@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">ข้อความแจ้งเตือน</h1>

    @include('/components/search/search_06', [
        'searchData' => $search,
        'actionUrl' => 'notify',
    ])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">

                    <div class="table-responsive-sm">
                        <table class="table table-striped text-center ">
                            <thead>
                                <tr class="text-center">
                                    <th style="width: 7%;"><input type="checkbox" name="checkAll"
                                            onclick="handleCheckAll(this)">
                                        เลือก</th>
                                    <th style="width: 10%;">วันที่แจ้งเตือน</th>
                                    <th style="width: 20%;">ข้อความแจ้งเตือน</th>
                                    <th style="width: 30%;">รายเอียด</th>
                                    <th style="width: 10%;">สถานะ</th>
                                    <th style="width: 10%;">เครื่องมือ</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">

                                @php
                                    $i = $search['perPage'];
                                @endphp
                                @foreach ($dataTable as $item)
                                    @php
                                        $refId = $item->id;
                                        $modalIdDetail = 'modal-detail-' . $refId;
                                        $modalIdEdit = 'modal-edit-' . $refId;
                                        $modalIdDelete = 'modal-delete-' . $refId;
                                        $propsBtnTool = [
                                            'btn_detail' => ['target' => '#' . $modalIdDetail],
                                            'btn_edit' => ['target' => '#' . $modalIdEdit, 'eventOnClick' => 'readeMeNotify(' . $refId . ')'],
                                            'btn_delete' => ['target' => '#' . $modalIdDelete],
                                        ];
                                    @endphp

                                    <tr>
                                        <td>
                                            @if ($item->sts == '2')
                                                <input type="checkbox" class="check-all" value="{{ $refId }}"
                                                    name="listStatus[]">
                                            @endif
                                        </td>
                                        <td>{{ convertDateThaiTime($item->created_at->getTimestamp()) }}</td>
                                        <td>{{ $item->historyAction->action_name }}</td>
                                        <td class="text-start">
                                            {{ $item->notify_detail }}
                                        </td>
                                        <td>{!! statusNotify($item->sts) !!}</td>
                                        <td>
                                            @include(
                                                '/components/modals/modal_delete',
                                                [
                                                    'modalId' => $modalIdDelete,
                                                    'id' => $item->id,
                                                    'url' => 'notify/destory',
                                                ]
                                            )
                                            @include('/pages/notify/modal_notify', [
                                                'mode' => 'detail',
                                                'modalId' => $modalIdDetail,
                                                'modalContent' => $item,
                                            ])
                                            @include(
                                                '/components/buttons/btn_tool_notify',
                                                ['props' => $propsBtnTool]
                                            )
                                        </td>
                                    </tr>
                                @endforeach

                                @if (count($dataTable) == 0)
                                    <tr>
                                        <td colspan="6">--ไม่พบข้อมูล--</td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>

                    <form action="{{ url('notify') }}" method="POST" id="notify-form">
                        <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
                        <input type="hidden" name="data" value="" id="data-notify">
                    </form>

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

@push('scripts')
    <script>
        function handleCheckAll(node) {
            let statusCheckAll = $(node).is(':checked')
            if (statusCheckAll) {
                $('.check-all').prop('checked', true);
            } else {
                $('.check-all').prop('checked', false);
            }
        }

        function readeMeNotify(id) {
            let listNotify = ''
            let i = 0
            $('.check-all:checked').each(function(e) {
                if (i != 0) {
                    listNotify += ',' + $(this).val()
                } else {
                    listNotify += $(this).val()
                }
                i++
            })

            if (listNotify === '') {
                listNotify = id
            }

            $('#data-notify').val(listNotify)
            $('#notify-form').submit()
        }
    </script>
@endpush
