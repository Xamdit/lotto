<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">ค้นหา</h5>
            </div>
            <div class="card-body">
                <form action="{{ url($actionUrl) }}" method="get">
                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">ค้นหา :</label>
                        <div class="col-sm-8">
                            <input type="text" name="keyword" class="form-control"
                                placeholder="ชื่อ,นามสกุล,อีเมล,เบอร์โทร" value="{{ $searchData['keyword'] }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">สภานะ :</label>
                        <div class="col-sm-2">
                            @include('/components/select/status_user',['id'=>'statusUser','value'=>$searchData['statusUser']])
                        </div>

                        <label class="col-form-label col-sm-2 text-sm-end">สิทธิ์การใช้งาน :</label>
                        <div class="col-sm-2">
                            @include('/components/select/status_role_permission',['id'=>'statusRole','value'=>$searchData['statusRole']])
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 text-center">
                            @include('/components/buttons/btn_search',['classStyle'=>'me-2'])
                            @include('/components/buttons/btn_reset',['actionUrl'=>$actionUrl])
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
