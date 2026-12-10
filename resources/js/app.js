import './bootstrap';
import '../css/design-overrides.css';
import '../css/reference-tweaks.css';

document.querySelectorAll('.menu-toggle').forEach((button) => {
    button.addEventListener('click', () => {
        const target = button.classList.contains('dash-menu')
            ? document.querySelector('.app-sidebar')
            : document.querySelector('.site-nav');
        const expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));
        target?.classList.toggle('open', !expanded);
    });
});

const landingHeader = document.querySelector('.landing-header');
if (landingHeader) {
    const updateLandingHeader = () => {
        landingHeader.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    updateLandingHeader();
    window.addEventListener('scroll', updateLandingHeader, { passive: true });
}

document.querySelectorAll('[data-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.password);
        if (!input) return;
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        button.textContent = showing ? 'Sembunyikan' : 'Lihat';
        button.setAttribute('aria-label', showing ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
});

document.querySelectorAll('[data-prompt]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.querySelector('[name="question"]');
        if (input) { input.value = button.dataset.prompt; input.focus(); }
    });
});

document.querySelectorAll('[data-chat-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');
        if (!button || button.disabled) return;
        button.disabled = true;
        button.textContent = 'Mengirim…';
    });
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('[data-chat-form] button[type="submit"]').forEach((button) => {
        button.disabled = false;
        button.textContent = 'Kirim';
    });
});

document.querySelector('[data-share]')?.addEventListener('click', async (event) => {
    const button = event.currentTarget;
    const data = { title: document.title, url: window.location.href };
    try {
        if (navigator.share) await navigator.share(data);
        else { await navigator.clipboard.writeText(data.url); button.textContent = 'Tautan disalin ✓'; }
    } catch (error) {
        if (error.name !== 'AbortError') button.textContent = 'Tidak dapat membagikan';
    }
});

document.querySelectorAll('[data-debounce-search]').forEach((input) => {
    let timer;
    input.addEventListener('input', () => {
        window.clearTimeout(timer);
        timer = window.setTimeout(() => input.form?.requestSubmit(), 350);
    });
});

document.querySelectorAll('.filter-selects select').forEach((select) => {
    select.addEventListener('change', () => select.form?.requestSubmit());
});

const contributionForm = document.querySelector('[data-contribution-form]');
const imageInput = document.querySelector('#contribution-image');
if (contributionForm && imageInput) {
    const previewHost = document.querySelector('[data-image-preview-host]');
    const previewTemplate = document.querySelector('[data-image-preview-template]');
    const error = document.querySelector('[data-image-error]');
    const maxBytes = 5 * 1024 * 1024;
    let previewUrl = null;
    let previewNode = null;
    let invalidFile = false;

    const clearPreview = () => {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;
        previewNode?.remove();
        previewNode = null;
    };

    imageInput.addEventListener('change', () => {
        error.hidden = true;
        error.textContent = '';
        invalidFile = false;
        const file = imageInput.files?.[0];
        if (!file) { clearPreview(); return; }

        const allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        const allowedName = /\.(jpe?g|png|webp)$/i.test(file.name);
        if (!allowedMime.includes(file.type) && !allowedName) {
            invalidFile = true;
            imageInput.value = '';
            clearPreview();
            error.textContent = 'Pilih foto berformat JPG, JPEG, PNG, atau WebP.';
            error.hidden = false;
            return;
        }
        if (file.size > maxBytes) {
            invalidFile = true;
            imageInput.value = '';
            clearPreview();
            error.textContent = 'Ukuran foto melebihi batas 5 MB.';
            error.hidden = false;
            return;
        }

        clearPreview();
        previewUrl = URL.createObjectURL(file);
        previewNode = previewTemplate.content.firstElementChild.cloneNode(true);
        previewNode.querySelector('[data-image-preview-target]').src = previewUrl;
        previewNode.querySelector('[data-image-name]').textContent = file.name;
        previewNode.querySelector('[data-image-size]').textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
        previewHost.append(previewNode);

        previewNode.querySelector('[data-image-change]').addEventListener('click', () => imageInput.click());
        previewNode.querySelector('[data-image-remove]').addEventListener('click', () => {
            imageInput.value = '';
            invalidFile = false;
            error.hidden = true;
            clearPreview();
            imageInput.focus();
        });
    });
    contributionForm.addEventListener('submit', (event) => {
        if (invalidFile) {
            event.preventDefault();
            error.hidden = false;
            imageInput.focus();
        }
    });
    window.addEventListener('pagehide', () => { if (previewUrl) URL.revokeObjectURL(previewUrl); }, { once: true });
}

const categoryField = document.querySelector('#contribution-category');
if (categoryField) {
    const descriptionLabel = document.querySelector('[data-description-label]');
    const descriptionField = document.querySelector('[data-description]');
    const descriptionHint = document.querySelector('[data-description-hint]');
    const meaningLabel = document.querySelector('[data-meaning-label]');
    const meaningField = document.querySelector('[name="meaning"]');
    const guidance = {
        'Cerita Rakyat': ['Isi cerita', 'Ceritakan versi yang kamu kenal, tokoh, dan bagaimana kisah itu dituturkan.'],
        'Peribahasa': ['Peribahasa atau ungkapan', 'Tuliskan ungkapannya, arti yang dikenal, dan situasi penggunaannya.'],
        'Bahasa Daerah': ['Kata atau ungkapan', 'Tuliskan kata, arti, ragam bahasa jika diketahui, dan contoh pemakaiannya.'],
        'Tradisi': ['Gambaran tradisi', 'Jelaskan kegiatan, waktu pelaksanaan jika diketahui, dan komunitas yang menjaganya.'],
        'Kesenian': ['Gambaran kesenian', 'Ceritakan bentuk seni, cara penyajian, dan para pelaku atau komunitasnya.'],
        'Kuliner': ['Gambaran kuliner', 'Jelaskan hidangan, bahan yang dikenal, dan konteks penyajiannya.'],
        'Kerajinan': ['Gambaran kerajinan', 'Ceritakan bahan, teknik, dan daerah atau komunitas pembuatnya.'],
        'Arsitektur Tradisional': ['Gambaran bangunan', 'Jelaskan bentuk, fungsi, dan konteks masyarakat setempat.'],
        'Lainnya': ['Informasi budaya', 'Jelaskan pengetahuan budaya yang ingin kamu bagikan dan konteks daerahnya.'],
    };
    const updateGuidance = () => {
        const [label, hint] = guidance[categoryField.value] || ['Deskripsi budaya', 'Jelaskan informasi budaya dengan kata-katamu sendiri.'];
        descriptionLabel.textContent = label;
        descriptionField.placeholder = hint;
        descriptionHint.textContent = `${hint} Minimal 30 karakter.`;
        const meaningPrompts = {
            'Cerita Rakyat': ['Nilai atau pesan cerita', 'Pesan atau nilai apa yang kamu tangkap dari kisah ini?'],
            'Peribahasa': ['Arti dan penggunaan', 'Apa arti ungkapan ini dan kapan biasanya digunakan?'],
            'Bahasa Daerah': ['Arti dan contoh penggunaan', 'Tuliskan arti kata dan contoh kalimat jika mengetahuinya.'],
            'Tradisi': ['Makna atau konteks tradisi', 'Apa makna atau konteks tradisi ini bagi komunitas setempat?'],
            'Kesenian': ['Makna atau konteks kesenian', 'Apa konteks kesenian ini bagi para pelaku atau komunitasnya?'],
            'Kuliner': ['Makna atau konteks kuliner', 'Kapan hidangan ini disajikan atau dianggap bermakna?'],
            'Kerajinan': ['Makna atau konteks kerajinan', 'Apa konteks bahan, teknik, atau pemakaiannya?'],
            'Arsitektur Tradisional': ['Makna atau konteks bangunan', 'Apa fungsi dan konteks bangunan ini bagi masyarakat?'],
        };
        const [meaning, placeholder] = meaningPrompts[categoryField.value] || ['Makna atau nilai budaya', 'Apa konteksnya bagi masyarakat setempat?'];
        meaningLabel.textContent = meaning;
        meaningField.placeholder = placeholder;
    };
    categoryField.addEventListener('change', updateGuidance);
    updateGuidance();
}
