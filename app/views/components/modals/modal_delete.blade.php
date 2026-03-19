      @php
          $id = empty($id) ? '' : $id;
          $modalId = empty($modalId) ? '' : $modalId;
          $url = empty($url) ? '' : $url;
      @endphp
      <!-- Modal -->
      <div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false"
          tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">

              <div class="modal-content">
                  <form action="{{ url($url) }}" method="post">
                      <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
                      <input type="hidden" name="id" value="{{ $id }}">
                      <div class="modal-header">
                          <h5 class="modal-title" id="staticBackdropLabel">แจ้งเตือน</h5>
                      </div>
                      <div class="modal-body bg-card-bgray">
                          <span>คุณต้องการลบข้อมูลนี้ ใช่หรือไม่</span>
                      </div>
                      <div class="modal-footer">
                          <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">
                              <i class="fas fa-check-circle"></i> ใช่
                          </button>
                          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                              <i class="fas fa-times-circle"></i> ไม่ใช่
                          </button>
                      </div>
                  </form>
              </div>
          </div>
      </div>
      <!-- End Modal -->
