@extends('layouts.main_layout', ['classPaddingContent' => 'ps-2 pe-2'])
@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>
    @include('/components/search/search_07', [
        'searchData' => $search,
        'actionUrl' => 'award_discount',
    ])
    {{-- @php
        dd($dataTable);
    @endphp --}}
    @if (!empty($dataTable['id']))
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">ประเภทหวย : {{ $dataTable['name'] }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ url('award_discount') }}" method="post">
                            <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
                            <input type="hidden" class="form-control text-center" name="lotto_id"
                                value="{{ $dataTable['id'] }}">
                            <input type="hidden" name="statusLottoType" value="{{ $search['statusLottoType'] }}">
                            <div class="table-responsive">
                                <table class="table table-bordered" style="width: 120%; font-size: 12px;">
                                    <thead class="text-center table-primary">
                                        <tr>
                                            <th rowspan="2" style="width: 5%;">รายการเมนู</th>
                                            <th rowspan="2" style=" width: 6%;">เล่นขั้นต่ำ</th>
                                            <th rowspan="2" style=" width: 7%;">เล่นสูงสุด</th>
                                            <th rowspan="2" style=" width: 7%;">สูงสุดต่อเลข</th>
                                            <th colspan="2" style="width: 12%;">เรท 1</th>
                                            <th colspan="2" style="width: 12%;">เรท 2</th>
                                            <th colspan="2" style="width: 12%;">เรท 3</th>
                                            <th colspan="2" style="width: 12%;">เรท 4</th>
                                            <th colspan="2" style="width: 12%;">เรท 5</th>
                                        </tr>
                                        <tr>

                                            <th>จ่าย</th>
                                            <th>คอม%</th>
                                            <th>จ่าย</th>
                                            <th>คอม%</th>
                                            <th>จ่าย</th>
                                            <th>คอม%</th>
                                            <th>จ่าย</th>
                                            <th>คอม%</th>
                                            <th>จ่าย</th>
                                            <th>คอม%</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($dataTable['responseLotto'] as $key => $item)
                                            <tr>
                                                <td class="text-start text-center">{{ $item->reward_name }}</td>

                                                <td><input type="text" class="form-control text-center"
                                                        name="data[{{ $item->reward_type }}][play_min]"
                                                        value="{{ intval($dataTable['responseList'][$key]->play_min) }}">
                                                </td>
                                                <td><input type="text" class="form-control text-center"
                                                        name="data[{{ $item->reward_type }}][play_max]"
                                                        value="{{ intval($dataTable['responseList'][$key]->play_max) }}">
                                                </td>
                                                <td><input type="text" class="form-control text-center"
                                                        name="data[{{ $item->reward_type }}][limit_number]"
                                                        value="{{ intval($dataTable['responseList'][$key]->limit_number) }}">
                                                </td>
                                                @foreach ($dataTable['responseList'] as $key2 => $itemList)
                                                    @if ($itemList->rate_order == 1 && $itemList->reward_type == $item->reward_type)
                                                        <td>
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][set_id]"
                                                                value="{{ $itemList->set_id }}">
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][reward_type]"
                                                                value="{{ $itemList->reward_type }}">
                                                            <input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][reward]"
                                                                value="{{ intval($itemList->reward) }}">
                                                        </td>
                                                        <td><input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][comm_rate]"
                                                                value="{{ intval($itemList->comm_rate) }}">
                                                        </td>
                                                    @endif
                                                    @if ($itemList->rate_order == 2 && $itemList->reward_type == $item->reward_type)
                                                        <td>
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][set_id]"
                                                                value="{{ $itemList->set_id }}">
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][reward_type]"
                                                                value="{{ $itemList->reward_type }}">
                                                            <input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][reward]"
                                                                value="{{ intval($itemList->reward) }}">
                                                        </td>
                                                        <td><input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][comm_rate]"
                                                                value="{{ intval($itemList->comm_rate) }}">
                                                        </td>
                                                    @endif
                                                    @if ($itemList->rate_order == 3 && $itemList->reward_type == $item->reward_type)
                                                        <td>
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][set_id]"
                                                                value="{{ $itemList->set_id }}">
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][reward_type]"
                                                                value="{{ $itemList->reward_type }}">
                                                            <input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][reward]"
                                                                value="{{ intval($itemList->reward) }}">
                                                        </td>
                                                        <td><input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][comm_rate]"
                                                                value="{{ intval($itemList->comm_rate) }}">
                                                        </td>
                                                    @endif
                                                    @if ($itemList->rate_order == 4 && $itemList->reward_type == $item->reward_type)
                                                        <td>
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][set_id]"
                                                                value="{{ $itemList->set_id }}">
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][reward_type]"
                                                                value="{{ $itemList->reward_type }}">
                                                            <input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][reward]"
                                                                value="{{ intval($itemList->reward) }}">
                                                        </td>
                                                        <td><input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][comm_rate]"
                                                                value="{{ intval($itemList->comm_rate) }}">
                                                        </td>
                                                    @endif
                                                    @if ($itemList->rate_order == 5 && $itemList->reward_type == $item->reward_type)
                                                        <td>
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][set_id]"
                                                                value="{{ $itemList->set_id }}">
                                                            <input type="hidden"
                                                                name="rate_list[{{ $itemList->id }}][reward_type]"
                                                                value="{{ $itemList->reward_type }}">
                                                            <input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][reward]"
                                                                value="{{ intval($itemList->reward) }}">
                                                        </td>
                                                        <td><input type="text" class="form-control text-center"
                                                                name="rate_list[{{ $itemList->id }}][comm_rate]"
                                                                value="{{ intval($itemList->comm_rate) }}">
                                                        </td>
                                                    @endif
                                                @endforeach

                                            </tr>
                                        @endforeach

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-12" style="text-align:right !important;">
                                @include('/components/buttons/btn_save')
                                @include('/components/buttons/btn_href_cancle', ['href' => 'award_discount'])

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif




@endsection
