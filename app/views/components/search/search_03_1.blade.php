@php
$placeholder = empty($placeholder) ? 'พิมพ์คำค้นหา' : $placeholder;
@endphp
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">ค้นหา</h5>
            </div>
            <div class="card-body">
                <form action="{{ url($actionUrl) }}" method="get">
                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">ค้นหา :</label>
                        <div class="col-sm-8">
                            <input type="text" name="keyword" class="form-control" placeholder="{{ $placeholder }}"
                                value="{{ $searchData['keyword'] }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">รูปแบบออกรางวัล :</label>
                        <div class="col-sm-2">
                            <select name="searchRewradType" class="form-select form-control">
                                <option value="0" @if ($searchData['searchRewradType'] == 0) selected @endif>กรอกผลรางวัลเอง
                                </option>
                                <option value="1" @if ($searchData['searchRewradType'] == 1) selected @endif>คำนวณออกรางวัล
                                </option>
                            </select>
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">ประเภทหวย :</label>
                        <div class="col-sm-2">
                            @include('/components/select/status_lotto_type', [
                                'val' => $searchData['statusLottoType'],
                                'onEvent' => 'handleSelectLottoDateValue(this)',
                            ])
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">วันที่ออกรางวัล :</label>
                        <div class="col-sm-2">
                            <select name="lottoDate" id="lotto-date" class="form-control form-select">

                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 text-center">
                            @include('/components/buttons/btn_search', [
                                'classStyle' => 'me-2',
                            ])
                            @include('/components/buttons/btn_reset', [
                                'actionUrl' => $actionUrl,
                            ])
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="{{ asset_url('/js/plugin_custom/lotto_select_type/select_lottotype.js') }}"></script>
<script>
    $(function() {
        handleSelectLottoDateValue('#statusLottoType')
    })
</script>
