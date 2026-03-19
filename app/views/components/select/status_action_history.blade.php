@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'statusHistory' : $id;
$name = empty($name) ? 'statusHistory' : $name;
$value = empty($value) ? 0 : $value;
$classStyle = empty($classStyle) ? '' : $classStyle;
$resultAgency = listHistoryName();
@endphp
<select id="{{ $id }}" name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    <option value="0">ทั้งหมด</option>
    @foreach ($resultAgency as $item)
        <option value="{{ $item->id }}" @if ($item->id == $value) selected @endif>{{ $item->action_name }}</option>
    @endforeach
</select>
