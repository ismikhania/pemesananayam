document.addEventListener('DOMContentLoaded', function () {
	const wrapper = document.getElementById('wrapper');
	const buttons = document.querySelectorAll('.menu-toggle');

	buttons.forEach(function (button) {
		button.addEventListener('click', function () {
			wrapper.classList.toggle('toggled');
		});
	});

	// Pratinjau total harga pada form pesanan (harga per kg x berat)
	const layanan = document.getElementById('trans_id_layanan');
	const berat = document.getElementById('trans_berat');
	const total = document.getElementById('trans_total');

	if (layanan && berat && total) {
		const hitung = function () {
			const opt = layanan.options[layanan.selectedIndex];
			const harga = parseInt(opt.getAttribute('data-harga') || 0, 10);
			const jml = parseInt(berat.value || 0, 10);
			total.value = 'Rp ' + (harga * jml).toLocaleString('id-ID');
		};

		layanan.addEventListener('change', hitung);
		berat.addEventListener('input', hitung);
		hitung();
	}
});
