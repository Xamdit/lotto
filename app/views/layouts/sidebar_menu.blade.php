@php
$menus = $_SESSION['menus'];
$userId = $_SESSION['users']['user_id'];
$username = $_SESSION['users']['username'];
$typeName = $_SESSION['users']['type_name'];
$credit = getCreditBalanceByUser($userId);
$countUserRegister = countUserRegister($userId, $typeName);
function searchMenuLv2($id, $menus)
{
    $menuLv2 = [];
    foreach ($menus['menus']['menuLv2'] as $key => $value) {
        if ($value['menu']['parent_lv1'] == $id) {
            $menuLv2[] = $value;
        }
    }
    return $menuLv2;
}

@endphp
<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar" style="background-color:#343a40!important">
        <a class="sidebar-brand" href="dashbroad">
            <span class="align-middle">All-newlotto Panel</span>
        </a>

        <div class="row text-white-50 ms-3">
            <div class="col-12 col-md-4 text-end">
                <span>ชื่อ :</span>
            </div>
            <div class="col-12 col-md-8">
                <span>{{ $username }}</span>
            </div>
        </div>
        <div class="row text-white-50 ms-3">
            <div class="col-12 col-md-4 text-end">
                <span>ระดับ :</span>
            </div>
            <div class="col-12 col-md-8">
                <span>{{ $typeName }}</span>
            </div>
        </div>
        <div class="row text-white-50 ms-3">
            <div class="col-12 col-md-4 text-end">
                <span>เครดิต :</span>
            </div>
            <div class="col-12 col-md-8">
                <span>{{ number_format($credit, 2) }}</span>
            </div>
        </div>
        <div class="row text-white-50 ms-3">
            <div class="col-12 col-md-4 text-end">
                <span>ใช้ไป :</span>
            </div>
            <div class="col-12 col-md-8">
                <span>{{ $summary->used }}</span>
            </div>
        </div>
        {{-- <div class="row text-white-50 ms-3">
            <div class="col-12 col-md-4 text-end">
                <span>เหลือ :</span>
            </div>
            <div class="col-12 col-md-8">
                <span>{{}}</span>
            </div>
        </div> --}}
        <div class="row text-white-50 ms-3">
            <div class="col-12 col-md-4 text-end">
                <span>ได้เสีย :</span>
            </div>
            <div class="col-12 col-md-8">
                <span>{{ $summary->wl }}</span>
            </div>
        </div>
        <div class="row text-white-50 ms-3">
            <div class="col-12 col-md-4 text-end">
                <span>สมาชิก :</span>
            </div>
            <div class="col-12 col-md-8">
                <span>{{ number_format($countUserRegister) }}</span>
            </div>
        </div>
        <ul class="sidebar-nav">
            <li class="sidebar-header">
                Menu
            </li>
            @foreach ($menus['menus']['menuLv1'] as $key => $value)
                @php
                    $pathName = $value['menu']['path_menu'];
                    $menuId = $value['menu']['id'];
                    $menuName = $value['menu']['name_menu'];
                    $menuIcon = $value['menu']['menu_icon'];
                    $menuLv2 = searchMenuLv2($menuId, $menus);
                    $permissionView = $value['permission']['sts'];
                    $textSpanWithdraw = '';
                    
                @endphp

                @if ($permissionView)
                    <li class="sidebar-item" id="li-lv1-{{ $menuId }}">
                        <a id="a-{{ $menuId }}" class="sidebar-link check-active" href="{{ url($pathName) }}"
                            data-path="{{ $pathName }}" data-typelv="lv1" data-lv1="" data-lv2="" data-lv3=""
                            @if (count($menuLv2) > 0) data-bs-toggle="collapse" data-bs-target="#ul-lv1-{{ $menuId }}" @endif>
                            <i class="{{ $menuIcon }}"></i> <span
                                class="align-middle">{{ $menuName }}</span>&nbsp;&nbsp;{!! $textSpanWithdraw !!}
                        </a>
                        @if (count($menuLv2) > 0)
                            <ul id="ul-lv1-{{ $menuId }}" class="sidebar-dropdown list-unstyled collapse "
                                data-bs-parent="#sidebar" style="">
                                @foreach ($menuLv2 as $key2 => $value2)
                                    @php
                                        $pathName2 = $value2['menu']['path_menu'];
                                        $menuId2 = $value2['menu']['id'];
                                        $menuName2 = $value2['menu']['name_menu'];
                                        $menuIcon2 = $value2['menu']['menu_icon'];
                                        $permissionView2 = $value2['permission']['sts'];
                                        $textSpanWithdraw = '';
                                        if ($pathName2 == 'withdraw' && $countListWithdraw > 0) {
                                            $textSpanWithdraw = '<span class="badge btn-danger">' . $countListWithdraw . '</span>';
                                        }
                                    @endphp
                                    @if ($permissionView2)
                                        <li class="sidebar-item" id="li-lv2-{{ $menuId2 }}">
                                            <a id="a-{{ $menuId2 }}"
                                                href="{{ $pathName2 != 'javascript:void();' ? url($pathName2) : $pathName2 }}"
                                                class="sidebar-link check-active" data-path="{{ $pathName2 }}"
                                                data-typelv="lv2" data-lv1="{{ $menuId }}" data-lv2=""
                                                data-lv3="">{{ $menuName2 }}&nbsp;&nbsp;{!! $textSpanWithdraw !!}</a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif

                    </li>
                @endif
            @endforeach
        </ul>

    </div>
</nav>

<script>
    var csrf_name = '{{ $csrf['name'] }}';
    var csrf_hash = '{{ $csrf['hash'] }}';
</script>
{{-- <script>
    $(function() {
        $.ajax({
            type: "POST",
            url: '{{ base_url() }}' + 'api/gen_menu',
            data: {
                csrf_test_name: csrf_hash,
            },
            dataType: "json",
            success: function(data) {
                alert(data); //as a debugging message.
            },
            error: function(data) {
                alert(data); //as a debugging message.
            }
        })
    })
</script> --}}

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const hostName = window.location.hostname
        var path = window.location.pathname
        var arrPath = path.split('/')

        var pathCurrent = hostName === 'localhost' ? arrPath[2] : arrPath[1]

        var tagActive = document.querySelectorAll(".check-active");

        if (tagActive.length > 0) {
            tagActive.forEach(element => {
                let dataPath = element.getAttribute('data-path')
                let dataTypeLv = element.getAttribute('data-typelv')
                let dataLv1 = element.getAttribute('data-lv1')
                let dataLv2 = element.getAttribute('data-lv2')
                let dataLv3 = element.getAttribute('data-lv3')

                if (pathCurrent === dataPath) {

                    if (dataTypeLv === 'lv1') {
                        element.parentNode.classList.add('active')
                    } else if (dataTypeLv === 'lv2') {
                        element.parentNode.classList.add('active')
                        document.getElementById('a-' + dataLv1).classList.remove('collapsed')
                        document.getElementById('a-' + dataLv1).setAttribute('aria-expanded', 'true')
                        document.getElementById('ul-lv1-' + dataLv1).classList.add('show')
                        document.getElementById('li-lv1-' + dataLv1).classList.add('active')
                    } else if (dataTypeLv === 'lv3') {
                        document.getElementById('a-' + dataLv1).classList.remove('collapsed')
                        document.getElementById('a-' + dataLv1).setAttribute('aria-expanded', 'true')
                        document.getElementById('ul-lv1-' + dataLv1).classList.add('show')
                        document.getElementById('li-lv1-' + dataLv1).classList.add('active')

                        document.getElementById('a-' + dataLv2).classList.remove('collapsed')
                        document.getElementById('a-' + dataLv2).setAttribute('aria-expanded', 'true')
                        document.getElementById('ul-lv2-' + dataLv2).classList.add('show')
                        document.getElementById('li-lv2-' + dataLv2).classList.add('active')
                    }
                }
            });
        }

    });
</script>
