@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'statusLottoType' : $id;
$name = empty($name) ? 'statusLottoType' : $name;
$val = empty($val) ? 0 : $val;
$classStyle = empty($classStyle) ? '' : $classStyle;
$groupLotto = empty($groupLotto) ? 0 : $groupLotto;
$result = listLottoType($groupLotto);
@endphp
<select id="{{ $id }}" name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    <option data-lotto-date="" value="all">--เลือกประเภทหวย--</option>
    @foreach ($result as $item)
        <option data-lotto-date="{{ $item->lotto_date }}" value="{{ $item->id }}"
            @if ($item->id == $val) selected @endif>{{ $item->lotto_name }}
        </option>
    @endforeach
</select>
