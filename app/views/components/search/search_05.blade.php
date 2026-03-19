@php
$placeholder = empty($placeholder) ? 'พิมพ์คำค้นหา' : $placeholder;
$lottoType = listLottoType();
@endphp

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">ค้นหา</h5>
            </div>
            <div class="card-body">
                <form action="{{ url($actionUrl) }}" method="get">

                    <div class="mb-2 row">
                        <label class="col-form-label col-sm-2 text-sm-end">ประเภทหวย :</label>
                        <div class="col-12 col-sm-10">
                            <div class="row">
                                @foreach ($lottoType as $item)
                                    <div class="col-sm-2">
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" value="">
                                            <label class="form-check-label">
                                                {{ $item->lotto_name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="row">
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
