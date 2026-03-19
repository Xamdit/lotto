@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">ข้อมูลผู้ใช้งานระบบ</h1>

    @include('/components/search/search_01', [
        'actionUrl' => 'users_manage',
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
                            <a class="btn btn-success" href="{{ base_url('/users_manage/create') }}">
                                <i class="fas fa-user-plus"></i> เพิ่มผู้ใช้งาน
                            </a>
                        </div>
                    </div>

                    @if (!empty($resultParent))
                        <div class="mb-3 row">
                            <label class="col-sm-1 col-form-label"><button class="btn btn-primary btn-sm"
                                    onclick="history.back()">ย้อนกลับ</button></label>

                            <label class="col-sm-2 col-form-label">Parent(ระดับผู้ใช้) :</label>
                            <div class="col-sm-1 mt-1">
                                {!! statusTypeUser($resultParent->type_user) !!}
                            </div>
                            <label class="col-sm-1 col-form-label">ชื่อผู้ใช้ :</label>
                            <div class="col-sm-1 mt-1">
                                {{ $resultParent->username }}
                            </div>
                        </div>
                        <hr>
                    @endif
                    <div class="table-responsive-sm">
                        <table class="table table-striped text-center">
                            <thead style="background-color: #746d94 !important;">
                                <tr>
                                    <th class="border-table" style="width: 5%;">ลำดับ</th>
                                    <th class="border-table" style="width: 10%;">REF-ID</th>
                                    <th class="border-table" style="width: 10%;">ระดับผู้ใช้</th>
                                    <th class="border-table" style="width: 10%;">ชื่อผู้ใช้</th>
                                    <th class="border-table" style="width: 13%;">ยอดเครดิตคงเหลือ</th>
                                    <th class="border-table" style="width: 12%;">จำนวนสมาชิก</th>
                                    <th class="border-table" style="width: 13%;">สิทธิ์การใช้งาน</th>
                                    <th class="border-table" style="width: 10%;">สถานะ</th>
                                    <th class="border-table" style="width: 10%;">เครื่องมือ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = $search['perPage'];
                                @endphp
                                @foreach ($dataTable as $key => $item)
                                    @php
                                        
                                        $refId = $item->ref_id;
                                        
                                        // $roleName = $item->roleUser->role->name_role;
                                        $roleName = getRoleUserByUserId($item->id);
                                        $modalIdCredit = 'modal-credit-' . $refId;
                                        $modalIdDetail = 'modal-detail-' . $refId;
                                        $hrefEdit = 'users_manage/' . $item->id;
                                        $modalIdDelete = 'modal-delete-' . $refId;
                                        $propsBtnTool = [
                                            'btn_credit' => ['target' => '#' . $modalIdCredit],
                                            'btn_detail' => ['target' => '#' . $modalIdDetail],
                                            'btn_edit' => ['target' => $hrefEdit],
                                            'btn_delete' => ['target' => '#' . $modalIdDelete],
                                        ];
                                    @endphp
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $refId }}</td>
                                        <td>{!! statusTypeUser($item->type_user) !!}</td>
                                        <td>{{ $item->username }}</td>
                                        <td>{{ number_format($item->credit_balance, 2) }}</td>
                                        <td><a
                                                href="{{ base_url('users_manage/show/' . $item->id) }}">{{ countChildrenUserLv($item->id) }}</a>
                                        </td>
                                        <td>{{ $roleName }}</td>
                                        <td>{!! statusConvert($item->sts) !!}</td>
                                        <td>
                                            @include('/components/buttons/btn_tool_edit_href', [
                                                'props' => $propsBtnTool,
                                            ])
                                            @include('/pages/user_manage/modal_usermanage', [
                                                'mode' => 'detail',
                                                'id' => $item->id,
                                                'modalContent' => $item,
                                                'modalId' => $modalIdDetail,
                                            ])
                                            @include('/components/modals/modal_delete', [
                                                'modalId' => $modalIdDelete,
                                                'id' => $item->id,
                                                'url' => 'users_manage/destory',
                                            ])
                                        </td>
                                    </tr>

                                    @include('/pages/user_manage/modal_credit', [
                                        'actionUrl' => 'user_credit',
                                        'modalId' => $modalIdCredit,
                                        'mode' => 'create',
                                        'modalContent' => $item,
                                    ])
                                @endforeach

                                @if (count($dataTable) == 0)
                                    <tr>
                                        <td colspan="10">--ไม่พบข้อมูล--</td>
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
