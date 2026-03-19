@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'ref_id' : $id;
$name = empty($name) ? 'ref_id' : $name;
$value = empty($value) ? 0 : $value;
$classStyle = empty($classStyle) ? '' : $classStyle;
$resultAgency = listAgency();
@endphp
<select id="{{ $id }}" name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    <option value="0">ไม่มี</option>
    @foreach ($resultAgency as $item)
        <option value="{{ $item->id }}" @if ($item->id == $value) selected @endif>
            {{ $item->ref_id . ':' . $item->firstname . ' ' . $item->lastname }}</option>
    @endforeach
</select>
