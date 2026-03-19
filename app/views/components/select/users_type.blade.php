@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'user_type' : $id;
$name = empty($name) ? 'user_type' : $name;
$val = empty($val) ? 0 : $val;
$classStyle = empty($classStyle) ? '' : $classStyle;
$resultUserType = listUsersType();
$hideOptionAll = empty($hideOptionAll) ? false : true;
$hideOptionArrId = empty($hideOptionArrId) ? [] : $hideOptionArrId;
@endphp
<select id="{{ $id }}" name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    @if ($hideOptionAll)
        <option value="0" @if ($val == 0) selected @endif>ไม่มี</option>
    @endif
    @foreach ($resultUserType as $item)
        @if (!in_array($item->id, $hideOptionArrId))
            <option value="{{ $item->id }}" data-role-id="{{ $item->role_id }}"
                data-level-priority="{{ $item->level_priority }}" @if ($item->id == $val) selected @endif>
                {{ $item->type_name }}
            </option>
        @endif
    @endforeach
</select>
