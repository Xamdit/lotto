@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'usersList' : $id;
$name = empty($name) ? $id : $name;
$value = empty($value) ? 0 : $value;
$classStyle = empty($classStyle) ? '' : $classStyle;
$hideOptionAll = empty($hideOptionAll) ? false : true;
$resultUsers = listUsers();
@endphp
<select id="{{ $id }}" name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    @if ($hideOptionAll)
        <option value="0">ทั้งหมด</option>
    @endif
    @foreach ($resultUsers as $item)
        <option value="{{ $item->id }}" @if ($item->id == $value) selected @endif>
            {{ $item->typeUser->type_name . ':' . $item->firstname . ' ' . $item->lastname }}</option>
    @endforeach
</select>
