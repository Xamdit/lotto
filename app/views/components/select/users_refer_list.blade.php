@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'usersReferList' : $id;
$name = empty($name) ? 'usersReferList' : $name;
$value = empty($value) ? 0 : $value;
$classStyle = empty($classStyle) ? '' : $classStyle;
$hideOptionAll = empty($hideOptionAll) ? false : true;
$resultUsers = listUsers();
@endphp
<select id="{{ $id }}" name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    @if ($hideOptionAll)<option value="0">ทั้งหมด</option> @endif
    @foreach ($resultUsers as $item)
        @php
            $persentCommision = empty($item->commisionSetting->commision_value) ? '' : '(ค่าแนะนำเพื่อน ' . $item->commisionSetting->commision_value . '%)';
        @endphp
        <option value="{{ $item->id }}" @if ($item->id == $value) selected @endif>
            {{ $item->ref_id . ':' . $item->firstname . ' ' . $item->lastname . ' ' . $persentCommision }}
        </option>
    @endforeach
</select>
