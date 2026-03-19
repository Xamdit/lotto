@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ url('finance_history') }}" method="get">
                        <div class="row">
                            <label class="col-form-label col-12 col-md-1 text-sm-end">ข้อมูลวันที่</label>
                            <div class="col-sm-4">
                                <div class="input-group ">
                                    <input type="text" name="startDate" class="form-control datepicker-notime"
                                        value="{{ $search['startDate'] }}">
                                    <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                    <input type="text" name="endDate" class="form-control datepicker-notime"
                                        value="{{ $search['endDate'] }}">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                @include('/components/buttons/btn_search')
                            </div>
                        </div>
                    </form>
                    <br>
                    <br>

                    {{-- <h1 class="m-5 text-center">Comming soon</h1> --}}
                    <div class="table-responsive-sm">
                        <table class="table table-striped  text-center">
                            <thead class="table-primary">
                                <tr>
                                    <th style="width: 10%;">ประเภท</th>
                                    <th style="width: 15%;">วันที่/เวลา</th>
                                    <th style="width: 30%;">รายการ</th>
                                    <th style="width: 10%;">ทำรายการโดย</th>
                                    <th style="width: 10%;">ยอดออก</th>
                                    <th style="width: 10%;">ยอดเข้า</th>
                                    <th style="width: 15%;">คงเหลือ</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @php
                                    dd($dataPage);
                                    dd($dataPage->response);
                                @endphp --}}
                                @foreach ($dataPage as $item)
                                    <tr>
                                        <td>{!! $item->trans_type == 1 ? 'เครดิต' : 'ได้/เสีย' !!}</td>
                                        <td>{{ $item->trans_date }}</td>
                                        <td>{{ $item->note }}</td>
                                        <td>{{ $item->username }}</td>
                                        <td>{!! $item->withdraw != '0.00' ? '<span style="color:red">' . number_format($item->withdraw, 2) . '</span>' : '-' !!}</td>
                                        <td>{!! $item->deposit != '0.00' ? '<span style="color:green">' . number_format($item->deposit, 2) . '</span>' : '-' !!}</td>
                                        <td>{!! $item->balance ? number_format($item->balance) : '' !!}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        var csrf_name = '{{ $csrf['name'] }}'
        var csrf_hash = '{{ $csrf['hash'] }}'
    </script>
@endpush
