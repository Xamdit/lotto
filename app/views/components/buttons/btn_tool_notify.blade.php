@php
$propArr = [
    'btn_detail' => ['target' => '', 'eventOnClick' => ''],
    'btn_edit' => ['target' => '', 'eventOnClick' => ''],
    'btn_delete' => ['target' => '', 'eventOnClick' => ''],
];

$props = empty($props) ? $propArr : $props;
@endphp

<div class="btn-group btn-group-sm">
    <button type="button" class="btn" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-ellipsis-v"></i>
    </button>
    <div class="dropdown-menu">
        <button class="dropdown-item" onclick="{{ $props['btn_edit']['eventOnClick'] }}">เปลี่ยนเป็นอ่านแล้ว</button>
        <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="{{ $props['btn_detail']['target'] }}"
            onClick="{{ empty($props['btn_detail']['eventOnClick']) ? '' : $props['btn_detail']['eventOnClick'] }}">ดูรายละเอียด</button>
        <button class="dropdown-item" data-bs-toggle="modal"
            data-bs-target="{{ $props['btn_delete']['target'] }}">ลบ</button>
    </div>
</div>
