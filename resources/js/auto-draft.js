document.addEventListener('DOMContentLoaded', function () {

        // Delete pending drafts only after Laravel reports success.
    if (window.__draftSubmissionSucceeded) {

        const pendingDrafts = JSON.parse(
            sessionStorage.getItem('pendingDrafts') || '[]'
        );

        Promise.all(
            pendingDrafts.map(draft =>
                fetch(draft.url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': draft.csrf
                    }
                })
            )
        )
        .then(() => {
            sessionStorage.removeItem('pendingDrafts');
            console.log('Submitted drafts cleared successfully.');
        })
        .catch(error => {
            console.error('Draft cleanup error:', error);
        });
    }

    // Find all forms on the current page.
    const forms = document.querySelectorAll('form');

   forms.forEach(function (form, formIndex) {

        // Skip forms that should not have automatic drafts.
        if (
            form.id === 'logout-form' ||
            form.hasAttribute('data-no-draft') ||
            form.querySelector('input[type="file"]')
        ) {
            return;
        }

        // Skip forms already using their own draft system.
      if (
    form.id === 'stockInForm' ||
    form.id === 'stockOutForm' ||
    form.id === 'stockOpeningForm' ||
    form.id === 'stockAdjustmentForm'
) {
    return;
}
const safePageName = window.location.pathname.replace(/[^a-zA-Z0-9_-]/g, '-');

const formKey = 'global-' + safePageName + '-' + (form.id || 'form-' + formIndex);

        const showUrl = '/form-drafts/' + encodeURIComponent(formKey);
        const storeUrl = '/form-drafts/' + encodeURIComponent(formKey);
        const deleteUrl = '/form-drafts/' + encodeURIComponent(formKey);

        const csrfToken = form.querySelector('input[name="_token"]')?.value;

        if (!csrfToken) {
            return;
        }

        let draftReady = false;
        let saveTimer = null;

        // Collect form values.
        function collectFormData() {

            const data = {};

            form.querySelectorAll('input, textarea, select').forEach(function (field) {

                if (!field.name || field.disabled) {
                    return;
                }

                if (field.type === 'file' || field.type === 'password') {
                    return;
                }

                if (field.type === 'checkbox') {

                    data[field.name] = field.checked;

                } else if (field.type === 'radio') {

                    if (field.checked) {
                        data[field.name] = field.value;
                    }

                } else {

                    data[field.name] = field.value;

                }

            });

            return data;
        }

        // Restore saved values.
        function restoreFormData(data) {

            form.querySelectorAll('input, textarea, select').forEach(function (field) {

                if (!field.name || !(field.name in data)) {
                    return;
                }

                if (field.type === 'file' || field.type === 'password') {
                    return;
                }

                if (field.type === 'checkbox') {

                    field.checked = data[field.name];

                } else if (field.type === 'radio') {

                    field.checked = field.value === data[field.name];

                } else {

                    field.value = data[field.name];

                }

            });

            form.dispatchEvent(new Event('change', { bubbles: true }));
        }

        // Load existing draft.
        fetch(showUrl, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to load draft.');
            }

            return response.json();
        })
        .then(result => {

            if (result.draft) {
                restoreFormData(result.draft);
                console.log('Draft restored:', formKey);
            }

            draftReady = true;

        })
        .catch(error => {

            console.error('Draft loading error:', error);
            draftReady = true;

        });

        // Save draft to database.
        function saveDraft() {

            if (!draftReady) {
                return;
            }

            clearTimeout(saveTimer);

            saveTimer = setTimeout(function () {

                fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        draft_data: collectFormData()
                    })
                })
                .then(response => {

                    if (!response.ok) {
                        throw new Error('Draft saving failed.');
                    }

                    return response.json();

                })
                .then(() => {
                    console.log('Draft saved:', formKey);
                })
                .catch(error => {
                    console.error('Draft saving error:', error);
                });

            }, 800);
        }

        // Automatically save changes.
        form.addEventListener('input', saveDraft);
        form.addEventListener('change', saveDraft);

       // Remember the submitted draft.
// It will be deleted only after Laravel reports success.
form.addEventListener('submit', function () {

    clearTimeout(saveTimer);

    const pendingDrafts = JSON.parse(
        sessionStorage.getItem('pendingDrafts') || '[]'
    );

    pendingDrafts.push({
        url: deleteUrl,
        csrf: csrfToken
    });

    sessionStorage.setItem(
        'pendingDrafts',
        JSON.stringify(pendingDrafts)
    );

});

    });

});
