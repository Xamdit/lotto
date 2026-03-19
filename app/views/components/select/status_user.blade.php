@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? 'statusUser' : $id;
$name = empty($name) ? $id : $name;
$value = empty($value) ? 99 : $value;
$hideOptionAll = empty($hideOptionAll) ? false : true;
$classStyle = empty($classStyle) ? '' : $classStyle;

$optionData = [['id' => 1, 'label' => 'ใช้งาน'], ['id' => 2, 'label' => 'ระงับ'], ['id' => 0, 'label' => 'ลบ']];
@endphp
<select id={{ $id }} name="{{ $name }}" onchange="{{ $onEvent }}"
    class="form-control form-select {{ $classStyle }}">
    @if (!$hideOptionAll)
        <option value="99">ทั้งหมด</option>
    @endif
    @foreach ($optionData as $item)
        <option value="{{ $item['id'] }}" @if ($item['id'] == $value) selected @endif>{{ $item['label'] }}
        </option>
    @endforeach
</select>
