@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">บทบาท และ สิทธิ์การใช้งาน</h1>

    @include('/components/search/search_02', [
        'actionUrl' => 'role_manage',
        'searchData' => $search,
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
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal-role-create">
                                <i class="fas fa-user-plus"></i> เพิ่มบทบาท
                            </button>
                            @include('/pages/role_manage/modal_role', [
                                'mode' => 'create',
                                'modalId' => 'modal-role-create',
                                'contentMenu' => $menus,
                            ])
                        </div>
                    </div>
                    <div class="table-responsive-sm">
                        <table class="table table-striped text-center">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">ลำดับ</th>
                                    <th style="width: 20%;">บทบาท</th>
                                    <th style="width: 30%;">รายเอียด</th>
                                    <th style="width: 20%;">จำนวนผู้ใช้</th>
                                    <th style="width: 10%;">สถานะ</th>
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
                                        $modalIdDetail = 'modal-detail-' . $refId;
                                        $modalIdEdit = 'modal-edit-' . $refId;
                                        $modalIdDelete = 'modal-delete-' . $refId;
                                        $propsBtnTool = [
                                            'btn_detail' => ['target' => '#' . $modalIdDetail],
                                            'btn_edit' => ['target' => '#' . $modalIdEdit],
                                            'btn_delete' => ['target' => '#' . $modalIdDelete],
                                        ];
                                    @endphp
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $item->name_role }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td>{{ countUserRoleById($refId) }}</td>
                                        <td>{!! statusConvert($item->sts) !!}</td>
                                        <td>
                                            @include('/pages/role_manage/modal_role', [
                                                'mode' => 'detail',
                                                'modalId' => $modalIdDetail,
                                                'modalContent' => $item,
                                                'contentMenu' => $menus,
                                                'roleId' => $refId,
                                            ])
                                            @include('/pages/role_manage/modal_role', [
                                                'mode' => 'edit',
                                                'modalId' => $modalIdEdit,
                                                'modalContent' => $item,
                                                'contentMenu' => $menus,
                                                'roleId' => $refId,
                                            ])
                                            @include('/components/buttons/btn_tool', [
                                                'props' => $propsBtnTool,
                                            ])
                                        </td>
                                    </tr>

                                    @include('/components/modals/modal_delete', [
                                        'modalId' => $modalIdDelete,
                                        'id' => $item->id,
                                        'url' => 'role_manage/destory',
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
