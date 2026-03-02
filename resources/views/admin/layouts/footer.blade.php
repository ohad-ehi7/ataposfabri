<footer id="footer" class="footer fixed-bottom">
	<div class="copyright">
		&copy; {{ __('page.Copyright') }} {{ date('Y') }} <strong><span>Atapos</span></strong>.{{ __('page.All Rights Reserved') }} 
	</div>
	<div class="credits">
		
		{{ __('page.Designed by') }} <a href="https://atalou.com" target="_blank">Atalou Micro System</a>
	</div>
</footer>
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i	class="bi bi-arrow-up-short"></i></a>

<!-- Add Calculator Modal HTML -->
<div id="calculateModal" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="calculator">
				<div class="input" id="input"></div>
				<div class="buttons">
					<div class="operators">
						<div>+</div>
						<div>-</div>
						<div>&times;</div>
						<div>&divide;</div>
					</div>

					<div class="leftPanel">
						<div class="numbers">
							<div>7</div>
							<div>8</div>
							<div>9</div>
						</div>

						<div class="numbers">
							<div>4</div>
							<div>5</div>
							<div>6</div>
						</div>

						<div class="numbers">
							<div>1</div>
							<div>2</div>
							<div>3</div>
						</div>

						<div class="numbers">
							<div>0</div>
							<div>.</div>
							<div id="clear">C</div>
						</div>
					</div>
					<div class="equal" id="result">=</div>
				</div>
			</div>
		</div>
	</div>
</div>