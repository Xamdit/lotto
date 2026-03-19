@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">
                    <form action="{{ url('figth_number_category') }}" method="get">
                        <div class="mb-3 row">
                            <label class="col-form-label col-sm-2 text-sm-end">ประเภทหวย :</label>
                            <div class="col-sm-2">
                                @include(
                                    '/components/select/status_lotto_type',
                                    [
                                        'val' => $lotto_type ? $lotto_type : 1,
                                        'onEvent' => 'handleSelectLottoDate(this)',
                                        'name' => 'statusLottoType',
                                    ]
                                )
                            </div>
                            <label class="col-form-label col-sm-2 text-sm-end">วันที่ออกรางวัล :</label>
                            <div class="col-sm-2">
                                <input type="text" name="dateResult" class="form-control datepicker-notime"
                                    value="{{ $date }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 text-center">
                                @include('/components/buttons/btn_search', [
                                    'classStyle' => 'me-2',
                                ])
                            </div>
                        </div>
                    </form>
                    @if ($lotto_type)
                        <div class="row">
                            @foreach ($group as $rr)
                                <div class="col px-0 text-center">
                                    <table class="table table-sm table-bordered col-container" cellpadding="7"
                                        cellspacing="0">
                                        <thead class="text-center">
                                            <tr>
                                                <th scope="col" colspan="7">{{ $rr->description }}</th>
                                            </tr>
                                            <tr>
                                                <form action="{{ url('lotto_figth_number') }}" method="post"
                                                    class="text-center m-auto">
                                                    <td colspan="7">
                                                        <div class="row">
                                                            <div class="col">
                                                                <input type="hidden" name="{{ $csrf['name'] }}"
                                                                    value="{{ $csrf['hash'] }}" />
                                                                <input type="hidden" name="reward_type"
                                                                    value="{{ $rr->id }}">
                                                                <input type="hidden" name="lotto_type"
                                                                    value="{{ $lotto_type }}">
                                                                <input type="hidden" name="lotto_date"
                                                                    value="{{ $dategen }}">
                                                                <div class="form-group">
                                                                    <div class="input-group">
                                                                        <input type="text"
                                                                            class="form-control text-center p-1"
                                                                            name="fight_number" value="">
                                                                        <input type="text"
                                                                            class="form-control text-center p-1"
                                                                            name="fight_amount" value="">
                                                                        <button class="btn-sm btn-success" type="submit"
                                                                            name="update">เพิ่ม</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </form>
                                            </tr>
                                            <tr>
                                                <td><span>เลขตั้งรับ</span></td>
                                                <td colspan="2"><span>ยอดรับ</span></td>
                                                <td colspan="1" class="text-white"><span>#</span></td>
                                            </tr>
                                            @foreach ($data as $key => $item)
                                                @if ($rr->id == $item->reward_type_id)
                                                    <tr>
                                                        <form id="upDate{{ $item->id }}"
                                                            action="{{ url('lotto_figth_number/destory') }}"
                                                            method="post" class="text-center m-auto">
                                                            <td>{{ $item->figth_number }}</td>
                                                            <td colspan="2">{{ $item->fight_amount }}</td>
                                                            <td colspan="1">
                                                                <div class="row">
                                                                    <div class="col">
                                                                        <input type="hidden" name="{{ $csrf['name'] }}"
                                                                            value="{{ $csrf['hash'] }}" />
                                                                        <input type="hidden" name="lotto_type"
                                                                            value="{{ $lotto_type }}">
                                                                        <input type="hidden" name="lotto_date"
                                                                            value="{{ $dategen }}">
                                                                        <input type="hidden" name="id"
                                                                            value="{{ $item->id }}">
                                                                        <button type="submit" name="update"
                                                                            class="btn-sm btn-pill btn-danger m-auto">ยกเลิก</button>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </form>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </thead>
                                    </table>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
    <script src="{{ asset_url('/js/plugin_custom/lotto_select_type/select_lottotype.js') }}"></script>
    <script>
        $(function() {
            handleSelectLottoDate('#statusLottoType')
        })
    </script>
@endsection
