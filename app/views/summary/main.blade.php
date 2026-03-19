<div class="container-fluid bg-white">
	<div class="row">
		<div class="col-12">
			<ul class="m-2 p-auto">
				<li class="d-flex justify-content-start align-items-center">
					<span class="text-right">ชื่อ : </span>
					<span class="text-left ps-1"><?= $summary->users->fullname ?></span>
				</li>
				<li class="d-flex justify-content-start align-items-center">
					<span class="text-right">ระดับ :</span>
					<span class="text-left ps-1"><?= $summary->users->role ?></span>
				</li>
				<li class="d-flex justify-content-start align-items-center">
					<span class="text-right">ยอดเครดิตคงเหลือ :</span>
					<span class="text-left ps-1"><?= $summary->remain ?></span>
				</li>
				<li class="d-flex justify-content-start align-items-center">
					<span class="text-right">ใช้ไป :</span>
					<span class="text-left ps-1"><?= $summary->used ?></span>
				</li>
				<li class="d-flex justify-content-start align-items-center">
					<span class="text-right">ได้เสีย :</span>
					<span class="text-left ps-1"><?= $summary->wl ?></span>
				</li>
				<li class="d-flex justify-content-start align-items-center">
					<a href="<?=base_url('dashbroad')?>"><span class="text-right">ข้อมูลเพิ่มเติม</span></a>
				</li>
			</ul>
		</div>
	</div>
</div>