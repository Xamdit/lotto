<?php
$menus = $_SESSION['menus'];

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
?>
<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="index.html">
            <img src="<?= asset_url('img/logo/logo.png') ?>" alt="Charles Hall" class="img-fluid rounded-circle"
                width="30" height="20" /> <span class="align-middle">all-newlotto.com Panel</span>
        </a>
        <ul class="sidebar-nav">
            <li class="sidebar-header">
                Menu
            </li>
            <?php foreach ($menus['menus']['menuLv1'] as $key => $value): 
                
                    $pathName = $value['menu']['path_menu'];
                    $menuId = $value['menu']['id'];
                    $menuName = $value['menu']['name_menu'];
                    $menuIcon = $value['menu']['menu_icon'];
                    $menuLv2 = searchMenuLv2($menuId, $menus);
                    
                ?>
            <li class="sidebar-item" id="li-lv1-<?= $menuId ?>">
                <a id="a-<?= $menuId ?>" class="sidebar-link check-active" href="<?= url($pathName) ?>"
                    data-path="<?= $pathName ?>" data-typelv="lv1" data-lv1="" data-lv2="" data-lv3=""
                    <?php if (count($menuLv2) > 0): ?> data-bs-toggle="collapse" data-bs-target="#ul-lv1-<?= $menuId ?>"
                    <?php endif ?>>
                    <i class="<?= $menuIcon ?>"></i> <span class="align-middle"><?= $menuName ?></span>
                </a>
                <?php if (count($menuLv2) > 0): ?>

                <ul id="ul-lv1-<?= $menuId ?>" class="sidebar-dropdown list-unstyled collapse "
                    data-bs-parent="#sidebar">
                    <?php foreach ($menuLv2 as $key2 => $value2):
                        
                            $pathName2 = $value2['menu']['path_menu'];
                            $menuId2 = $value2['menu']['id'];
                            $menuName2 = $value2['menu']['name_menu'];
                            $menuIcon2 = $value2['menu']['menu_icon'];
                        ?>
                    <li class="sidebar-item" id="li-lv2-<?= $menuId2 ?>">
                        <a id="a-<?= $menuId2 ?>" href="<?= url($pathName2) ?>" class="sidebar-link check-active"
                            data-path="<?= $pathName2 ?>" data-typelv="lv2" data-lv1="<?= $menuId ?>" data-lv2=""
                            data-lv3=""><?= $menuName2 ?></a>
                    </li>
                    <?php endforeach ?>
                </ul>

                <?php endif ?>

            </li>
            <?php endforeach ?>
        </ul>

    </div>
</nav>

<script>
var csrf_name = '<?= $csrf['name'] ?>';
var csrf_hash = '<?= $csrf['hash'] ?>';
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var path = window.location.pathname
    var arrPath = path.split('/')

    var pathCurrent = arrPath[2]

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