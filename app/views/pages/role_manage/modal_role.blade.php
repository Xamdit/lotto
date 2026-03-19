       @php
           $actionUrl = empty($actionUrl) ? 'role_manage' : $actionUrl;
           $roleId = empty($roleId) ? 0 : $roleId;
           $modalId = empty($modalId) ? 'modal-role' : $modalId;
           $modelTitle = '';
           switch ($mode) {
               case 'detail':
                   $modelTitle = 'ดูรายละเอียด';
                   break;
               case 'create':
                   $modelTitle = 'เพิ่มข้อมูล';
                   break;
               default:
                   $modelTitle = 'แก้ไขข้อมูล';
                   break;
           }
           $modalContent = empty($modalContent) ? [] : $modalContent;
           $contentMenu = empty($contentMenu) ? [] : $contentMenu;
           
       @endphp
       <!-- Modal -->
       <div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false"
           tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
           <div class="modal-dialog modal-lg ">
               <form action="{{ url($actionUrl) }}" method="POST">
                   <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
                   <input type="hidden" name="roleId" value="{{ $roleId }}">
                   <div class="modal-content">
                       <div class="modal-header">
                           <h5 class="modal-title" id="staticBackdropLabel">{{ $modelTitle }}
                           </h5>
                       </div>
                       <div class="modal-body">

                           <div class="row mb-2">
                               <label class="col-form-label col-sm-2 text-sm-start">บทบาท
                                   *:</label>
                               <div class="col-sm-10 text-start">
                                   @if ($mode == 'create' || $mode == 'edit')
                                       <input type="text" class="form-control" name="data[name_role]"
                                           value="{{ $mode == 'edit' ? trim($modalContent->name_role) : '' }}"
                                           required>
                                   @else
                                       <label class="col-form-label ">{{ $modalContent->name_role }}</label>
                                   @endif

                               </div>
                           </div>

                           <div class="row mb-2">
                               <label class="col-form-label col-sm-2 text-sm-start">คำอธิบาย
                                   :</label>
                               <div class="col-sm-10 text-start">
                                   @if ($mode == 'create' || $mode == 'edit')
                                       <input type="text" class="form-control" name="data[description]"
                                           value="{{ $mode == 'edit' ? trim($modalContent->description) : '' }}">
                                   @else
                                       <label
                                           class="col-form-label">{{ $modalContent->description ? $modalContent->description : '-' }}</label>
                                   @endif
                               </div>
                           </div>

                           <div class="row">
                               <label class="col-form-label col-sm-2 text-sm-start">สถานะ
                                   :</label>
                               <div class="col-sm-2 text-start">
                                   @if ($mode == 'create' || $mode == 'edit')
                                       @include('/components/select/status_user', [
                                           'hideOptionAll' => true,
                                           'name' => 'data[sts]',
                                           'value' => $mode == 'edit' ? $modalContent->sts : 1,
                                       ])
                                   @else
                                       <label class="col-form-label">{!! statusConvert($modalContent->sts) !!}</label>
                                   @endif
                               </div>
                           </div>

                           <div class="row mt-3">
                               <div class="col-12">

                                   @if ($mode == 'detail')
                                       <table class="table table-bordered">
                                           <thead class="text-center">
                                               <tr>
                                                   <th rowspan="2">รายการเมนู</th>
                                                   <th colspan="6">สิทธิ์การใช้งาน</th>
                                               </tr>
                                               <tr>
                                                   <th>view</th>
                                                   <th>add</th>
                                                   <th>edit</th>
                                                   <th>delete</th>
                                                   <th>export</th>
                                               </tr>
                                           </thead>
                                           <tbody class="text-center">

                                               @foreach ($modalContent->menuPermission as $item)
                                                   @php
                                                       $paragrap = '';
                                                       if ($item->menu->lv_menu == 'lv2') {
                                                           $paragrap = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                                                       }
                                                   @endphp
                                                   <tr>
                                                       <td class="text-start"> {!! $paragrap . $item->menu->name_menu !!}</td>
                                                       <td>
                                                           @if ($item->sts == 1)
                                                               <span><i
                                                                       class="fas fa-check-square text-success"></i></span>
                                                           @endif
                                                       </td>
                                                       <td>
                                                           @if ($item->create_permission == 1)
                                                               <span><i
                                                                       class="fas fa-check-square text-success"></i></span>
                                                           @endif
                                                       </td>
                                                       <td>
                                                           @if ($item->edit_permission == 1)
                                                               <span><i
                                                                       class="fas fa-check-square text-success"></i></span>
                                                           @endif
                                                       </td>
                                                       <td>
                                                           @if ($item->delete_permission == 1)
                                                               <span><i
                                                                       class="fas fa-check-square text-success"></i></span>
                                                           @endif
                                                       </td>
                                                       <td>
                                                           @if ($item->export_permission == 1)
                                                               <span><i
                                                                       class="fas fa-check-square text-success"></i></span>
                                                           @endif
                                                       </td>
                                                   </tr>
                                               @endforeach
                                           </tbody>
                                       </table>
                                   @else
                                       <table class="table table-bordered">
                                           <thead class="text-center">
                                               <tr>
                                                   <th rowspan="2">รายการเมนู</th>
                                                   <th colspan="6">สิทธิ์การใช้งาน</th>
                                               </tr>
                                               <tr>
                                                   <th>all</th>
                                                   <th>view</th>
                                                   <th>add</th>
                                                   <th>edit</th>
                                                   <th>delete</th>
                                                   <th>export</th>
                                               </tr>
                                           </thead>
                                           <tbody class="text-center">

                                               @if ($mode == 'create')
                                                   @foreach ($contentMenu as $item)
                                                       @php
                                                           $menuId = $item->id;
                                                           $paragrap = '';
                                                           if ($item->lv_menu == 'lv2') {
                                                               $paragrap = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                                                           }
                                                       @endphp

                                                       @if ($item->path_menu != '#')
                                                           <tr>
                                                               <td class="text-start"> {!! $paragrap . $item->name_menu !!}</td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][all_permission]"
                                                                       onclick="checkAll(this)" value="1"></td>
                                                               <td>
                                                                   <input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][sts]" value="1">
                                                               </td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][create_permission]"
                                                                       value="1"></td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][edit_permission]"
                                                                       value="1">
                                                               </td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][delete_permission]"
                                                                       value="1"></td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][export_permission]"
                                                                       value="1"></td>
                                                               </td>
                                                           </tr>
                                                       @else
                                                           <tr>
                                                               <td class="text-start"> {!! $paragrap . $item->name_menu !!}</td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][all_permission]"
                                                                       onclick="checkAll(this)" value="1"></td>
                                                               <td>

                                                                   <input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][sts]" value="1">

                                                               </td>
                                                               <td colspan="4"></td>
                                                           </tr>
                                                       @endif
                                                   @endforeach
                                               @else
                                                   @php
                                                       $menuEdit = getMenuByRole($roleId);
                                                   @endphp

                                                   @foreach ($menuEdit as $item)
                                                       @php
                                                           $paragrap = '';
                                                           $menuId = $item->id;
                                                           if ($item->lv_menu == 'lv2') {
                                                               $paragrap = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                                                           }
                                                       @endphp
                                                       @if ($item->path_menu != '#')
                                                           <tr>
                                                               <td class="text-start"> {!! $paragrap . $item->name_menu !!}</td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][all_permission]"
                                                                       onclick="checkAll(this)" value="1"
                                                                       @if ($item->all_permission == 1) checked @endif>
                                                               </td>

                                                               <td>
                                                                   <input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][sts]" value="1"
                                                                       @if ($item->sts == 1) checked @endif>
                                                               </td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][create_permission]"
                                                                       value="1"
                                                                       @if ($item->create_permission == 1) checked @endif>
                                                               </td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][edit_permission]"
                                                                       value="1"
                                                                       @if ($item->edit_permission == 1) checked @endif>
                                                               </td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][delete_permission]"
                                                                       value="1"
                                                                       @if ($item->delete_permission == 1) checked @endif>
                                                               </td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][export_permission]"
                                                                       value="1"
                                                                       @if ($item->export_permission == 1) checked @endif>
                                                               </td>

                                                           </tr>
                                                       @else
                                                           <tr>
                                                               <td class="text-start"> {!! $paragrap . $item->name_menu !!}</td>
                                                               <td><input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][all_permission]"
                                                                       onclick="checkAll(this)" value="1"
                                                                       @if ($item->all_permission == 1) checked @endif>
                                                               </td>
                                                               <td>
                                                                   <input type="checkbox"
                                                                       class="menu-check-{{ $menuId }}"
                                                                       name="menu[{{ $menuId }}][sts]" value="1"
                                                                       @if ($item->sts == 1) checked @endif>
                                                               </td>
                                                               <td colspan="4"></td>
                                                           </tr>
                                                       @endif
                                                   @endforeach
                                               @endif


                                           </tbody>
                                       </table>
                                   @endif

                               </div>
                           </div>

                       </div>
                       <div class="modal-footer">
                           @if ($mode == 'create' || $mode == 'edit')
                               @include('/components/buttons/btn_save')
                           @endif
                           @include('/components/buttons/btn_close_modal')
                       </div>
                   </div>
               </form>
           </div>
       </div>
       <!-- End Modal -->

       <script>
           function checkAll(node) {
               const classCheckbox = $(node).attr('class')
               const checkAll = $(node).prop('checked')
               if (checkAll) {
                   $('.' + classCheckbox).prop('checked', true)
               } else {
                   $('.' + classCheckbox).prop('checked', false)
               }

           }
       </script>
