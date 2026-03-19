@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    @include('/components/search/search_blank', [
        'actionUrl' => 'manage_credit',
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
                            <thead class="text-white" style="background-color: #746d94 !important;">
                                <tr>
                                    <th width="10%">ลำดับ</th>
                                    <th width="30%">ผู้ใช้ระบบ</th>
                                    <th width="30%">เครดิตคงเหลือ</th>
                                    <th width="30%">เครื่องมือ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($dataTable->count() > 0)
                                    @foreach ($dataTable as $key => $item)
                                        @include(
                                            '/pages/manage_credit/modal_credit',
                                            [
                                                'id' => $item->id,
                                                'actionUrl' => 'manage_credit',
                                                'mode' => 'deposit',
                                                'modalId' => 'modal-credit-deposit-' . $item->id,
                                                'modalContent' => $item,
                                            ]
                                        )
                                        @include(
                                            '/pages/manage_credit/modal_credit',
                                            [
                                                'id' => $item->id,
                                                'actionUrl' => 'manage_credit',
                                                'mode' => 'withdraw',
                                                'modalId' => 'modal-credit-withdraw-' . $item->id,
                                                'modalContent' => $item,
                                            ]
                                        )
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $item->username }}</td>
                                            <td>{{ number_format($item->credit_balance) }}</td>
                                            <td>
                                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                                    data-bs-target="#modal-credit-deposit-{{ $item->id }}">
                                                    เติมเครดิต
                                                </button>
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#modal-credit-withdraw-{{ $item->id }}">
                                                    ถอนเครดิต
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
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
