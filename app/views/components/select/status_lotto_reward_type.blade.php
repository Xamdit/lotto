@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'statusLottoRewardType' : $id;
$name = empty($name) ? 'statusLottoRewardType' : $name;
$val = empty($val) ? 0 : $val;
$classStyle = empty($classStyle) ? '' : $classStyle;
$result = listLottoRewardType();
@endphp
<select id="{{ $id }}" name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    @foreach ($result as $item)
        <option value="{{ $item->id }}" @if ($item->id == $val) selected @endif>{{ $item->description }}
        </option>
    @endforeach
</select>
