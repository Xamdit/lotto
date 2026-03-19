@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">จัดการประเภทหวย</h1>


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
                                'modalTarget' => '#create_lotto_type',
                                'label' => 'เพิ่มประเภทหวย',
                            ])
                            @include('/pages/lotto_category/modal_lottocategory', [
                                'mode' => 'create',
                                'modalId' => 'create_lotto_type',
                            ])
                        </div>
                    </div>
                    <div class="table-responsive-sm">
                        <table class="table table-striped text-center">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">ลำดับ</th>
                                    <th style="width: 12%;">ชื่อประเภทหวย</th>
                                    <th style="width: 10%;">รอบกาารออกรางวัล</th>
                                    <th style="width: 13%;">เวลาเปิดคีย์</th>
                                    <th style="width: 13%;">กำหนดเวลาคีย์</th>
                                    <th style="width: 13%;">เวลาออกรางวัล</th>
                                    <th style="width: 13%;">สถานะ</th>
                                    <th style="width: 10%;">เครื่องมือ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    
                                    $i = 1;
                                @endphp
                                @foreach ($data as $key => $item)
                                    @php
                                        $modalIdSuspend = 'modal-suspend-' . $item->id;
                                        $modalIdEdit = 'modal-edit-' . $item->id;
                                        $modalIdDelete = 'modal-delete-' . $item->id;
                                    @endphp
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $item->lotto_name }}</td>
                                        <td>{{ $item->lotto_period }}</td>
                                        <td>{{ $item->lotto_date_open }}</td>
                                        <td>{{ $item->time_close }}</td>
                                        <td>{{ $item->reward_time }}</td>
                                        <td>{!! $item->sts == 1 ? '<span style="color:green">เปิดใช้งาน</span>' : '<span style="color:red">ปิดใช้งาน</span>' !!}</td>
                                        <td>

                                            @include('/components/buttons/btn_tool', [
                                                'props' => [
                                                    'btn_detail' => ['target' => '#' . $modalIdSuspend, 'label' => $item->sts == 1 ? 'ระงับ' : 'ยกเลิกระงับ'],
                                                    'btn_edit' => [
                                                        'target' => '#' . $modalIdEdit,
                                                    ],
                                                    'btn_delete' => ['target' => '#' . $modalIdDelete],
                                                ],
                                            ])

                                            @include('/components/modals/modal_suspend', [
                                                'modalId' => $modalIdSuspend,
                                                'id' => $item->id,
                                                'url' => 'lotto_category/suspend',
                                                'sts' => $item->sts,
                                            ])
                                            @include('/pages/lotto_category/modal_lottocategory', [
                                                'mode' => 'edit',
                                                'id' => $item->id,
                                                'modalContent' => $item,
                                                'modalId' => $modalIdEdit,
                                            ])
                                            @include('/components/modals/modal_delete', [
                                                'modalId' => $modalIdDelete,
                                                'id' => $item->id,
                                                'url' => 'lotto_category/destory',
                                            ])
                                        </td>
                                    </tr>
                                @endforeach
                                @if (count($data) == 0)
                                    <tr>
                                        <td colspan="9">--ไม่พบข้อมูล--</td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var csrf_name = '{{ $csrf['name'] }}';
        var csrf_hash = '{{ $csrf['hash'] }}';
    </script>
@endsection
