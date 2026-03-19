@php
extract($data);
$showUserSelect = empty($showUserSelect) ? 'show' : 'hide';
$showBtnSave = empty($showBtnSave) ? 'show' : 'hide';
$onChangeCheckBoxRate = empty($onChangeCheckBoxRate) ? '' : $onChangeCheckBoxRate;
@endphp
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">จัดการ อัตราจ่าย/คอมมิชชั่น</h5>
            </div>
            <div class="card-body">
                @if ($showUserSelect == 'show')
                    <div class="row">
                        <label class="col-form-label col-12 col-md-2 text-sm-end">ชื่อผู้ใช้</label>
                        <div class="col-sm-3">
                            <select id="user-child" class="form-control form-select" onchange="handleLocationHref(this)"
                                name="userIdSelect">
                                @foreach ($selectUserChild as $item)
                                    <option value="{{ $item->UserId->id }}"
                                        @if ($userId == $item->UserId->id) selected @endif>
                                        {{ $item->UserId->username }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>
                @endif
                <h4><b>ตั้งค่าการแทง</b></h3>
                    <div class="table-responsive">
                        <table class="table table-bordered" style="font-size: 12px;">
                            <thead class="text-center table-primary text-white">
                                <tr>
                                    <th width="10%">ประเภท</th>
                                    <th width="10%">ต่ำสุด</th>
                                    <th width="10%">สูงสุด</th>
                                    <th width="10%">สูงสุดต่อหมายเลข</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $groupName = '';
                                @endphp
                                @foreach ($dataLottoPlayMinMax as $item)
                                    @if ($item->group_name != $groupName)
                                        <tr class="bg-light">
                                            <td colspan="4">{{ $item->group_name }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td>{{ $item->description }}</td>
                                        <td><input type="text" class="form-control play-lotto-reward"
                                                data-reward-group_id="{{ $item->reward_group_id }}"
                                                data-type="play_min" data-reward-type="{{ $item->lotto_reward_type }}"
                                                name="playLotto[{{ $item->reward_group_id }}][play_min][{{ $item->lotto_reward_type }}]"
                                                value="{{ $item->play_min }}"></td>
                                        <td><input type="text" class="form-control play-lotto-reward"
                                                data-reward-group_id="{{ $item->reward_group_id }}"
                                                data-type="play_max"
                                                data-reward-type="{{ $item->lotto_reward_type }}"
                                                name="playLotto[{{ $item->reward_group_id }}][play_max][{{ $item->lotto_reward_type }}]"
                                                value="{{ $item->play_max }}"></td>
                                        <td><input type="text" class="form-control play-lotto-reward"
                                                data-reward-group_id="{{ $item->reward_group_id }}"
                                                data-type="limit_number"
                                                data-reward-type="{{ $item->lotto_reward_type }}"
                                                name="playLotto[{{ $item->reward_group_id }}][limit_number][{{ $item->lotto_reward_type }}]"
                                                value="{{ $item->limit_number }}"></td>
                                    </tr>
                                    @php
                                        $groupName = $item->group_name;
                                    @endphp
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <h4><b>อัตราจ่าย/คอมมิชชั่น</b></h3>
                        <div class="table-responsive">
                            <table class="table table-bordered" style="font-size: 12px;">
                                <thead class="text-center table-primary text-white">
                                    <tr>
                                        <th rowspan="2" width="3%">ประเภท</th>
                                        <th rowspan="2" width="2%">เปิด/ปิด การแทง</th>
                                        <th colspan="{{ $dataLottoGroup->count() }}" width="95%">
                                            กลุ่มหวยที่ใช้งาน
                                        </th>
                                    </tr>
                                    <tr>
                                        @foreach ($dataLottoGroup as $item)
                                            <th width="2%">{{ $item->group_name }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    @foreach ($dataLottoConfigGroup as $item)
                                        <tr>
                                            <td>{{ $item->group_name . ' ' . $item->rate_order }}</td>
                                            <td><input type="checkbox"
                                                    value="rate_{{ $item->rate_order }}_{{ $item->reward_group_id }}"
                                                    data-group="{{ $item->reward_group_id }}"
                                                    data-rate="{{ $item->rate_order }}" name="checkboxRate[]"
                                                    onchange="handleCheckRate(this);{{ $onChangeCheckBoxRate }}"
                                                    @if ($item->use_flag) checked @endif></td>
                                            @foreach ($dataLottoGroup as $item2)
                                                <td>{!! $item->lotto_group_id == $item2->lotto_group_id ? '<i class="fas fa-check"></i>' : '' !!}
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <div class="table-responsive">
                            <table class="table table-bordered" style="font-size: 12px;">
                                <thead class="text-center table-primary text-white">
                                    <tr>
                                        <th colspan="2" width="20%">ประเภท</th>
                                        @foreach ($dataLottoReward as $item)
                                            <th>{{ $item->description }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    @foreach ($dataListLottoGroup as $item)
                                        @php
                                            $lottoGroupId = $item['lottoGroup']['lotto_group_id'];
                                            $lottoGroupRewardId = $item['lottoGroup']['reward_group_id'];
                                            $lottoRate = $item['lottoGroup']['rate_order'];
                                            $lottoRateName = $item['lottoGroup']['group_name'] . ' ' . $item['lottoGroup']['rate_order'];
                                            $i = 0;
                                            $j = 0;
                                        @endphp
                                        <tr class="tr-{{ $lottoRate }}-{{ $lottoGroupRewardId }}">
                                            <td rowspan="2">{{ $lottoRateName }}</td>
                                            <td>ราคาจ่าย</td>
                                            @foreach ($dataLottoReward as $item2)
                                                @php
                                                    $lottoReward = empty($item['lottoList'][$i]['reward']) ? 0 : $item['lottoList'][$i]['reward'];
                                                @endphp
                                                <td><input type="text" class="form-control"
                                                        name="dataDiscountSetting[rate][{{ $lottoGroupId }}][{{ $lottoRate }}][{{ $item2->id }}]"
                                                        value="{{ $lottoReward }}" readonly></td>
                                                @php
                                                    $i++;
                                                @endphp
                                            @endforeach
                                        </tr>
                                        <tr class="tr-{{ $lottoRate }}-{{ $lottoGroupRewardId }}">
                                            <td>คอมมิสชั่น</td>
                                            @foreach ($dataLottoReward as $item2)
                                                @php
                                                    $lottoComm = empty($item['lottoList'][$j]['comm_rate']) ? 0 : $item['lottoList'][$j]['comm_rate'];
                                                @endphp
                                                <td><input type="text" class="form-control"
                                                        name="dataDiscountSetting[comm][{{ $lottoGroupId }}][{{ $lottoRate }}][{{ $item2->id }}]"
                                                        value="{{ $lottoComm }}" readonly></td>
                                                @php
                                                    $j++;
                                                @endphp
                                            @endforeach
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
            </div>
            @if ($showBtnSave == 'show')
                <div class="card-footer border-top text-center">
                    <div class="row">
                        <div class="col-12">
                            @include('/components/buttons/btn_save', ['id' => 'btn-submit'])
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function handleCheckRate(node) {
        const lottoRate = $(node).attr('data-rate')
        const lottoGroup = $(node).attr('data-group')
        if ($(node).is(':checked')) {
            $(`.tr-${lottoRate}-${lottoGroup}`).css('display', 'revert')
        } else {
            $(`.tr-${lottoRate}-${lottoGroup}`).css('display', 'none')
        }
    }

    function handleLocationHref(node) {
        const hostName = window.location.hostname
        const urlOrigin = window.location.origin
        const urlPath = window.location.pathname
        const urlPathArr = urlPath.split('/')
        const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
        const userId = $(node).val()
        window.location = urlFull + '/discount_setting?userId=' + userId
    }

    $(function() {
        $('input[type="checkbox"]').each((key, item) => {
            const lottoRate = $(item).attr('data-rate')
            const lottoGroup = $(item).attr('data-group')
            if ($(item).is(':checked')) {
                $(`.tr-${lottoRate}-${lottoGroup}`).css('display', 'revert')
            } else {
                $(`.tr-${lottoRate}-${lottoGroup}`).css('display', 'none')
            }
        })
    })
</script>
