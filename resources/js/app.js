document.querySelectorAll('.hasil-add').forEach((details) => {
    details.addEventListener('toggle', () => {
        const summary = details.querySelector('summary');
        if (summary) summary.setAttribute('aria-expanded', details.open ? 'true' : 'false');
    });
});

const showAsyncToast = (message, isError = false) => {
    const toast = document.createElement('div');
    toast.className = `app-toast ${isError ? 'app-toast--overdue' : 'app-toast--success'}`;
    toast.setAttribute('role', isError ? 'alert' : 'status');
    toast.innerHTML = `<div class="app-toast__body"><strong>${isError ? 'Gagal' : 'Aktivitas berhasil'}</strong><p></p></div>`;
    toast.querySelector('p').textContent = message;
    document.querySelector('.toast-stack')?.appendChild(toast);
    window.setTimeout(() => toast.remove(), 8000);
};

const appendEvidenceTile = (gallery, url, deleteUrl = null, temporary = false) => {
    if (!gallery || gallery.querySelector(`[data-evidence-url="${CSS.escape(url)}"]`)) return;
    const tile = document.createElement('div');
    tile.className = `evidence-tile${temporary ? ' evidence-tile--new' : ''}`;
    tile.dataset.evidenceUrl = url;
    tile.innerHTML = `<a href="${url}" target="_blank" rel="noreferrer"><img class="evidence-thumbnail" src="${url}" alt="Bukti audit"></a><button class="evidence-remove" type="button" aria-label="Hapus bukti">&times;</button>`;
    const button = tile.querySelector('button');
    if (temporary) {
        button.addEventListener('click', () => tile.remove());
    } else if (deleteUrl) {
        button.dataset.deleteEvidence = deleteUrl;
        button.addEventListener('click', async () => {
            if (!window.confirm('Hapus bukti ini?')) return;
            const response = await fetch(deleteUrl, { method: 'DELETE', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'Bukti gagal dihapus.');
            tile.remove();
            showAsyncToast(payload.message);
        });
    }
    gallery.appendChild(tile);
};

const appendHasil = (form, hasil) => {
    const list = form.closest('.hasil-block')?.querySelector('.hasil-list');
    if (!list || !hasil) return;
    list.querySelector('.hasil-empty')?.remove();
    const card = document.createElement('div');
    card.className = 'hasil-card';
    card.id = `hasil-${hasil.id}`;
    card.innerHTML = `<p>${hasil.content || 'Tidak ada catatan hasil audit.'}</p>`;
    const gallery = document.createElement('div');
    gallery.className = 'evidence-gallery';
    gallery.dataset.evidenceGallery = 'true';
    if (hasil.evidence_url) appendEvidenceTile(gallery, hasil.evidence_url);
    (hasil.extra_evidence_urls || []).forEach((url) => appendEvidenceTile(gallery, url));
    card.appendChild(gallery);
    list.appendChild(card);
};

const submitEvidenceAsync = async (form) => {
    if (form.dataset.submitting === 'true') return;
    form.dataset.submitting = 'true';
    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) submitButton.disabled = true;
    const input = form.querySelector('input[type="file"][name^="evidence"]');
    const formData = new FormData(form);
    formData.delete('evidence[]');
    (form.selectedFiles || []).filter(Boolean).forEach((file) => formData.append('evidence[]', file));
    const response = await fetch(form.action, {
        method: form.method || 'POST',
        body: formData,
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.message || 'Upload bukti gagal.');
    if (payload.hasil && form.hasAttribute('data-hasil-list')) {
        appendHasil(form, payload.hasil);
    }
    form.querySelectorAll('[data-new-evidence], .evidence-tile--new').forEach((tile) => tile.remove());
    form.selectedFiles = [];
    if (input) input.value = '';
    (payload.hasil?.extra_evidence_urls || payload.extra_evidence_urls || []).forEach((url) => {
        appendEvidenceTile(form.closest('.hasil-card, .hasil-block')?.querySelector('[data-evidence-gallery]'), url);
    });
    if (payload.evidence_url && !payload.hasil) {
        const image = form.closest('.hasil-card, .checklist-item')?.querySelector('.evidence-preview-link img');
        if (image) image.src = `${payload.evidence_url}?updated=${Date.now()}`;
    }
    if (payload.hasil && !payload.hasil.evidence_url) {
        form.closest('.hasil-card')?.querySelectorAll('.evidence-preview-wrap, .hasil-evidence-link').forEach((element) => element.remove());
    }
    showAsyncToast(payload.message);
    form.dataset.submitting = 'false';
    if (submitButton) submitButton.disabled = false;
};

const submitFormAsync = async (form) => {
    const response = await fetch(form.action, {
        method: form.method || 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.message || 'Penyimpanan gagal.');
    showAsyncToast(payload.message);
};

const evidencePreviewAndSubmit = () => {
    document.querySelectorAll('form[data-async-evidence-form]').forEach((form) => {
        const gallery = form.querySelector('[data-evidence-gallery]');
        const legacyTiles = form.querySelectorAll('.hasil-actions > .evidence-preview-wrap');
        legacyTiles.forEach((tile) => gallery?.prepend(tile));
    });

    document.querySelectorAll('input[type="file"][name^="evidence"]').forEach((input) => {
        if (input.dataset.bound === 'true') {
            return;
        }

        input.dataset.bound = 'true';
        const form = input.closest('form');
        if (form && !form.selectedFiles) form.selectedFiles = [];

        input.addEventListener('change', () => {
            const files = Array.from(input.files || []);
            const currentForm = input.closest('form');
            if (files.length === 0 || !currentForm) {
                return;
            }
            let gallery = currentForm.querySelector('[data-evidence-gallery]');
            if (!gallery) {
                gallery = document.createElement('div');
                gallery.className = 'evidence-gallery';
                gallery.dataset.evidenceGallery = 'true';
                currentForm.querySelector('.hasil-actions')?.before(gallery);
            }
            files.forEach((selectedFile) => {
                if (!selectedFile.type.startsWith('image/')) return;
                const fileIndex = currentForm.selectedFiles.push(selectedFile) - 1;
                const tile = document.createElement('div');
                tile.className = 'evidence-tile evidence-tile--new';
                tile.dataset.newEvidence = 'true';
                tile.dataset.fileIndex = String(fileIndex);
                tile.innerHTML = '<img class="evidence-thumbnail" alt="Preview bukti baru"><button class="evidence-remove" type="button" aria-label="Batalkan bukti">&times;</button>';
                tile.querySelector('img').src = URL.createObjectURL(selectedFile);
                tile.querySelector('button').addEventListener('click', () => {
                    currentForm.selectedFiles[Number(tile.dataset.fileIndex)] = null;
                    tile.remove();
                });
                gallery.appendChild(tile);
            });
            input.value = '';
        });
    });

    document.querySelectorAll('form[data-async-evidence-form]').forEach((form) => {
        if (form.dataset.submitBound === 'true') return;
        form.dataset.submitBound = 'true';
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submitEvidenceAsync(form).catch((error) => {
                form.dataset.submitting = 'false';
                const button = form.querySelector('button[type="submit"]');
                if (button) button.disabled = false;
                showAsyncToast(error.message, true);
            });
        });
    });

    document.querySelectorAll('form[data-async-submit]').forEach((form) => {
        if (form.dataset.submitBound === 'true') return;
        form.dataset.submitBound = 'true';
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submitFormAsync(form).catch((error) => showAsyncToast(error.message, true));
        });
    });

    document.querySelectorAll('[data-remove-evidence]').forEach((button) => {
        if (button.dataset.bound === 'true') return;
        button.dataset.bound = 'true';
        button.addEventListener('click', () => {
            const form = button.closest('form');
            if (!form) return;
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'remove_evidence';
            input.value = '1';
            form.appendChild(input);
            form.requestSubmit();
        });
    });

    document.querySelectorAll('[data-delete-evidence]').forEach((button) => {
        if (button.dataset.bound === 'true') return;
        button.dataset.bound = 'true';
        button.addEventListener('click', async () => {
            if (!window.confirm('Hapus bukti ini?')) return;
            const response = await fetch(button.dataset.deleteEvidence, {
                method: 'DELETE',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'Bukti gagal dihapus.');
            button.closest('.evidence-preview-wrap')?.remove();
            showAsyncToast(payload.message);
        });
    });
};

evidencePreviewAndSubmit();

document.addEventListener('turbo:load', evidencePreviewAndSubmit);

document.querySelectorAll('[data-app-toast]').forEach((toast) => {
    const key = toast.dataset.toastKey;
    const storageKey = key ? `centang-verifikasi:${key}` : null;

    if (storageKey && sessionStorage.getItem(storageKey)) {
        toast.remove();
        return;
    }

    if (storageKey) {
        sessionStorage.setItem(storageKey, 'shown');
    }

    let dismissTimeout;
    const dismiss = () => {
        window.clearTimeout(dismissTimeout);
        toast.classList.add('app-toast--dismissed');
        window.setTimeout(() => toast.remove(), 220);
    };

    toast.querySelector('[data-toast-dismiss]')?.addEventListener('click', dismiss);
    dismissTimeout = window.setTimeout(dismiss, Number(toast.dataset.toastDuration) || 10000);
});
