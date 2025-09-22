// Child Enroll page JavaScript
// Extracted from Blade and aligned with controller field names

(function() {
	function byId(id) { return document.getElementById(id); }
	function qsAll(sel) { return Array.prototype.slice.call(document.querySelectorAll(sel)); }

	// Google Translate API for name translation
	function translateName() {
		const englishName = byId('full_name') ? byId('full_name').value : '';
		const selectedLanguage = byId('languageSelect') ? byId('languageSelect').value : '';

		if (!selectedLanguage || selectedLanguage === 'en') {
			if (byId('full_name_in_local')) byId('full_name_in_local').value = englishName;
			return;
		}

		if (!englishName.trim()) {
			if (byId('full_name_in_local')) byId('full_name_in_local').value = '';
			return;
		}

		const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=${selectedLanguage}&dt=t&q=${encodeURIComponent(englishName)}`;

		fetch(url)
			.then(response => response.json())
			.then(data => {
				const text = (data[0] && data[0][0] && data[0][0][0]) ? data[0][0][0] : '';
				if (byId('full_name_in_local')) byId('full_name_in_local').value = text;
			})
			.catch(() => {
				if (byId('full_name_in_local')) byId('full_name_in_local').value = '';
				if (window.Swal) {
					Swal.fire({ icon: 'warning', title: 'Translation Error', text: 'Could not translate name. Please enter manually.' });
				}
			});
	}

	// Dynamic parent/guardian label updates
	function changeParentsData(value) {
		qsAll('.accordingToparent').forEach(el => el.textContent = value);
		const aadhaar = byId('aadhaar_no');
		if (aadhaar) aadhaar.value = '';
	}

	// Date formatting and validation
	function formatDate(input) {
		const v = input.value.replace(/\D/g, '');
		const day = v.substring(0, 2);
		const month = v.substring(2, 4);
		const year = v.substring(4, 8);
		let out = '';

		if (v.length > 4) out = `${day}/${month}/${year}`;
		else if (v.length > 2) out = `${day}/${month}`;
		else if (v.length > 0) out = day;

		input.value = out;
	}

	function validateDate(input) {
		const parts = input.value.split('/');
		if (parts.length !== 3) return false;

		const d = parseInt(parts[0], 10);
		const m = parseInt(parts[1], 10);
		const y = parseInt(parts[2], 10);
		const dt = new Date(y, m - 1, d);

		const ok = !isNaN(dt) && dt.getDate() === d && dt.getMonth() === (m - 1) && dt.getFullYear() === y;
		const today = new Date();
		const fiveYearsAgo = new Date(today.getFullYear() - 5, today.getMonth(), today.getDate() - 1);

		if (!ok || dt < fiveYearsAgo) {
			toggleFormEnabled(false);
			if (window.Swal) {
				Swal.fire({ icon: 'warning', title: 'Invalid Date', text: 'Date is invalid or child is older than 5 years.' });
			}
			return false;
		}

		toggleFormEnabled(true);
		return true;
	}

	function toggleFormEnabled(enabled) {
		const fields = ['parent_type', 'parent_name', 'aadhaar_no', 'photo', 'pob', 'mobile_no', 'email', 'purpose_id'];
		fields.forEach(id => { const el = byId(id); if (el) el.disabled = !enabled; });
		const btn = byId('submitBtn'); if (btn) btn.disabled = !enabled;
	}

	// Input formatters
	function bindFormatters() {
		const mobile = byId('mobile_no');
		if (mobile) mobile.addEventListener('input', function() { this.value = this.value.replace(/\D/g, '').slice(0, 10); });

		const aadhaar = byId('aadhaar_no');
		if (aadhaar) aadhaar.addEventListener('input', function() {
			const digits = this.value.replace(/\D/g, '').slice(0, 12);
			this.value = digits.replace(/(\d{4})(?=\d)/g, '$1 ').trim();
		});
	}

	// File previews
	function bindFilePreviews() {
		const photo = byId('photo');
		if (photo) photo.addEventListener('change', function() {
			const file = this.files[0];
			const nameEl = byId('file-name1');
			const preview = byId('imagePreview');
			if (nameEl) nameEl.textContent = file ? `Selected: ${file.name}` : '';
			if (preview) preview.innerHTML = '';
			if (file && file.type.match('image.*') && preview) {
				const reader = new FileReader();
				reader.onload = e => {
					preview.innerHTML = `<div class="mt-2"><img src="${e.target.result}" class="rounded border shadow-sm" style="max-width:150px; max-height:150px; object-fit: cover;"></div>`;
				};
				reader.readAsDataURL(file);
			}
		});

		const pob = byId('pob');
		if (pob) pob.addEventListener('change', function() {
			const file = this.files[0];
			const nameEl = byId('file-name2');
			const prev = byId('preview');
			if (nameEl) nameEl.textContent = file ? `Selected: ${file.name}` : '';
			if (prev) prev.innerHTML = '';
			if (file && file.type === 'application/pdf' && prev) {
				const url = URL.createObjectURL(file);
				prev.innerHTML = `<div class="mt-2"><iframe src="${url}" width="200" height="200" class="rounded border shadow-sm"></iframe></div>`;
			}
		});
	}

	// Fingerprint capture handled by fingerprintModule/capture.js; do not simulate values here.

	// Form validation and submit confirm
	function validateSubmit(event) {
		const errors = [];
		const req = byId;

		if (!req('full_name') || !req('full_name').value.trim()) errors.push("Please enter child's full name");
		if (!req('full_name_in_local') || !req('full_name_in_local').value.trim()) errors.push("Please enter child's name in local language");
		if (!req('aadhaar_no') || !req('aadhaar_no').value.replace(/\s/g, '')) errors.push('Please enter Aadhaar number');
		if (!req('birthdate') || !req('birthdate').value) errors.push('Please enter date of birth');
		if (!req('mobile_no') || !req('mobile_no').value) errors.push('Please enter mobile number');
		if (!req('parent_name') || !req('parent_name').value.trim()) errors.push('Please enter guardian name');
		if (!req('address') || !req('address').value.trim()) errors.push('Please enter address');
		const photo = byId('photo'); if (!photo || !photo.files.length) errors.push('Child photo is required');
		const pob = byId('pob'); if (!pob || !pob.files.length) errors.push('Birth certificate (PDF) is required');

		for (let i = 1; i <= 5; i++) {
			const hidden = byId('finger' + i);
			if (!hidden || !hidden.value) { errors.push('Please capture all five fingerprints'); break; }
		}

		if (errors.length) {
			if (window.Swal) {
				Swal.fire({ icon: 'error', title: 'Please fix the following errors:', html: errors.join('<br>'), confirmButtonText: 'OK' });
			}
			const btn = byId('submitBtn'); if (btn) btn.disabled = false;
			event.preventDefault();
			return false;
		}

		if (window.Swal) {
			event.preventDefault();
			Swal.fire({
				title: 'Confirm Submission',
				text: 'Are you sure you want to submit this child enrollment request?',
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Yes, submit it!',
				cancelButtonText: 'Cancel'
			}).then(res => {
				if (res.isConfirmed) {
					const form = byId('childEnrollForm'); if (form) form.submit();
				} else {
					const btn = byId('submitBtn'); if (btn) btn.disabled = false;
				}
			});
		}
		return true;
	}

	function bindDOB() {
		const birthdateInput = byId('birthdate');
		if (!birthdateInput) return;
		birthdateInput.addEventListener('input', function() { formatDate(this); });
		birthdateInput.addEventListener('change', function() { validateDate(this); });
	}

	document.addEventListener('DOMContentLoaded', function() {
		// Bind events
		const langSel = byId('languageSelect'); if (langSel) langSel.addEventListener('change', translateName);
		const selectedGuardian = byId('parent_type'); if (selectedGuardian) selectedGuardian.addEventListener('change', function(){ changeParentsData(this.options[this.selectedIndex].text); });
		bindDOB();
		bindFormatters();
		bindFilePreviews();
		// Fingerprint buttons are wired by capture.js and set #fingerN on success
		toggleFormEnabled(true);

		const submitBtn = byId('submitBtn');
		const form = byId('childEnrollForm');
		if (submitBtn) submitBtn.addEventListener('click', function(){ this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...'; });
		if (form) form.addEventListener('submit', function(e){ validateSubmit(e); });
	});

	// Expose for inline attribute fallbacks if any remain
	window.translateName = translateName;
	window.changeParentsData = changeParentsData;
})();

// Security functions (copied to match mobile update behavior)
function stopPrntScr() {
	var inpFld = document.createElement("input");
	inpFld.setAttribute("value", ".");
	inpFld.setAttribute("width", "0");
	inpFld.style.height = "0px";
	inpFld.style.width = "0px";
	inpFld.style.border = "0px";
	document.body.appendChild(inpFld);
	inpFld.select();
	document.execCommand("copy");
	inpFld.remove();
}

// Optional: block PrintScreen usage like on Mobile Update
document.addEventListener('keyup', function(e) {
	if (e.key === 'PrintScreen') {
		stopPrntScr();
	}
});

window.addEventListener('focus', function() {
	// Re-apply clipboard poison when user returns
	stopPrntScr();
});


