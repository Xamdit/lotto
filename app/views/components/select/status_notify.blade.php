@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'status' : $id;
$name = empty($name) ? $id : $name;
$value = empty($value) ? 0 : $value;
$hideOptionAll = empty($hideOptionAll) ? false : true;
$classStyle = empty($classStyle) ? '' : $classStyle;

$optionData = [['id' => 1, 'label' => 'อ่านแล้ว'], ['id' => 2, 'label' => 'ยังไม่ได้อ่าน']];
@endphp
<select id={{ $id }} name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    @if (!$hideOptionAll)<option value="0">ทั้งหมด</option> @endif
    @foreach ($optionData as $item)
        <option value="{{ $item['id'] }}" @if ($item['id'] == $value) selected @endif>{{ $item['label'] }}</option>
    @endforeach
</select>
