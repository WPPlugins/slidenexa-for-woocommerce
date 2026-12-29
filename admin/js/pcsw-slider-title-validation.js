/* ==========================

PCSW ADMIN UI SLIDER TITLE JS

========================== */  

(function () {
	'use strict';

	// INITIALIZE TITLE VALIDATION

	function initTitleValidation() {
		const titleField = document.getElementById('title');
		const publishButton = document.getElementById('publish');
		const saveDraftButton = document.getElementById('save-post');
		const postForm = document.getElementById('post');

		if (!titleField) {
			return;
		}

		// VALIDATE SLIDER TITLE

		function validateTitle() {
			const isEmpty = titleField.value.trim() === '';

			if (publishButton) {
				publishButton.disabled = isEmpty;
			}

			if (saveDraftButton) {
				saveDraftButton.disabled = isEmpty;
			}

			titleField.setCustomValidity(
				isEmpty ? 'Please enter a slider name.' : ''
			);
		}

		titleField.addEventListener('input', validateTitle);

		// FORM SUBMISSION VALIDATION

		if (postForm) {
			postForm.addEventListener('submit', function (event) {
				validateTitle();

				if (!titleField.value.trim()) {
					event.preventDefault();
					titleField.reportValidity();
					titleField.focus();
				}
			});
		}

		validateTitle();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initTitleValidation);
	} else {
		initTitleValidation();
	}
})();
