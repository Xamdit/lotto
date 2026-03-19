@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'statusLottoGroup' : $id;
$name = empty($name) ? 'statusLottoGroup' : $name;
$val = empty($val) ? 0 : $val;
$classStyle = empty($classStyle) ? '' : $classStyle;

$result = listLottoGroupId();
@endphp
<select id="{{ $id }}" name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    <option value="all">--เลือกกลุ่มหวย--</option>
    @foreach ($result as $item)
        <option value="{{ $item->lotto_group_id }}" @if ($item->lotto_group_id == intval($val)) selected @endif>
            {{ $item->group_name }}
        </option>
    @endforeach
</select>
