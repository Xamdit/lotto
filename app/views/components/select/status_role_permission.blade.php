@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'statusRole' : $id;
$name = empty($name) ? 'statusRole' : $name;
$value = empty($value) ? 0 : $value;
$hideOptionAll = empty($hideOptionAll) ? false : true;
$classStyle = empty($classStyle) ? '' : $classStyle;

$resultRole = statusRole();
@endphp
<select id={{ $id }} name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    @if (!$hideOptionAll) <option value="0">ทั้งหมด</option> @endif
    @foreach ($resultRole as $item)
        <option value="{{ $item->id }}" @if ($item->id == $value) selected @endif>{{ $item->name_role }}</option>
    @endforeach
</select>
