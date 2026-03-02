
<div class="modal fade" id="admAccountCheck" tabindex="-1" aria-labelledby="admAccountLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog" style="border-radius: 5px; border: 1px solid rgba(0, 0, 0, 0.247);">
		<div class="modal-content" style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
			<div class="modal-header">
				<h1 class="modal-title fs-5 fw-bold text-grey" id="admAccountLabel" style="margin: 0;">Admin Account Check</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			{{-- <form action="{{ route('admin.user.admAccountCheck') }}" method="POST" @submit.prevent="handleSubmit"> --}}
			<form id="admCheck" method="POST" @submit.prevent="handleSubmit">
				@csrf
				<div class="modal-body">
					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;" type="email" id="admEmail" name="adm_email" placeholder="Adm email here" autocomplete="" required>

						<label style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">Email<span class="text-danger">*</span></label>
					</div>

					<div style="position: relative;	margin: 10px auto;	width: 300px;" class="mb-4">
						<input style="width: 100%;	padding: 10px; border: none;	border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2;	background: none; box-sizing: border-box;	outline: none; font-weight: bold;	font-style: normal; margin: 2px;	padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;" type="password" id="admPswd" name="adm_pswd" placeholder="Adm password here"  autocomplete="" required>

						<label style="position: absolute;	top: -15px; left: 0;	color: #000000; font-size: 16px;	font-weight: bold;	pointer-events: none; transition: 0.2s ease all;	transform-origin: 0 0;	opacity: 1;">Password<span class="text-danger">*</span></label>
					</div>
				</div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="border-radius: 5px;">Cancel</button>
					<button type="submit" class="btn btn-primary" style="border-radius: 5px;">Save</button>
				</div>
			</form>
		</div>
	</div>
</div>
