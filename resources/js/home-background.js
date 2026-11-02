import heic2any from 'heic2any';

const isHeic = (file) => /\.(heic|heif)$/i.test(file.name);

const convertToJpeg = async (blob, filename) => {
    const converted = await heic2any({
        blob,
        toType: 'image/jpeg',
        quality: 0.9,
    });
    const jpeg = Array.isArray(converted) ? converted[0] : converted;
    const jpegName = filename.replace(/\.(heic|heif)$/i, '.jpg');

    return new File([jpeg], jpegName, { type: 'image/jpeg' });
};

const setInputFile = (input, file) => {
    const files = new DataTransfer();
    files.items.add(file);
    input.files = files.files;
};

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form[enctype="multipart/form-data"]');

    if (!form) {
        return;
    }

    form.querySelectorAll('input[type="file"]').forEach((input) => {
        const preview = form.querySelector(`label[for="${input.id}"] + img`);
        const status = input.parentElement.querySelector('.heic-conversion-status');

        const showStatus = (message, isError = false) => {
            status.textContent = message;
            status.classList.toggle('text-danger', isError);
            status.classList.toggle('text-success', !isError && message !== '');
        };

        const convertAndPreview = async (source, filename) => {
            input.dataset.converting = 'true';
            input.dataset.conversionError = 'false';
            showStatus('Mengonversi HEIC/HEIF ke JPEG...');

            try {
                const jpeg = await convertToJpeg(source, filename);
                setInputFile(input, jpeg);
                preview.src = URL.createObjectURL(jpeg);
                input.dataset.conversionError = 'false';
                showStatus('Foto dikonversi ke JPEG dan siap disimpan.');
            } catch (error) {
                input.dataset.conversionError = 'true';
                showStatus('HEIC/HEIF gagal dikonversi. Coba pilih ulang atau gunakan JPG/PNG.', true);
                console.error('Gagal mengonversi foto HEIC/HEIF:', error);
            } finally {
                input.dataset.converting = 'false';
            }
        };

        input.addEventListener('change', () => {
            const file = input.files[0];

            if (file && isHeic(file)) {
                convertAndPreview(file, file.name);
            } else if (file) {
                input.dataset.conversionError = 'false';
                preview.src = URL.createObjectURL(file);
                showStatus('');
            }
        });

        if (preview.dataset.heicUrl) {
            fetch(preview.dataset.heicUrl)
                .then((response) => {
                    if (!response.ok) {
                        throw new Error(`Gagal memuat foto tersimpan (${response.status}).`);
                    }

                    return response.blob();
                })
                .then((blob) => convertAndPreview(blob, preview.dataset.heicUrl.split('/').pop()))
                .catch((error) => {
                    showStatus('Pratinjau HEIC tidak dapat dikonversi. Pilih ulang foto atau gunakan JPG/PNG.', true);
                    console.error('Gagal memuat foto HEIC tersimpan:', error);
                });
        }
    });

    form.addEventListener('submit', (event) => {
        const converting = [...form.querySelectorAll('input[type="file"]')]
            .some((input) => input.dataset.converting === 'true');
        const failed = [...form.querySelectorAll('input[type="file"]')]
            .some((input) => input.dataset.conversionError === 'true');

        if (converting || failed) {
            event.preventDefault();
            window.alert(converting
                ? 'Tunggu sampai konversi foto selesai.'
                : 'Foto HEIC/HEIF belum berhasil dikonversi. Gunakan JPG/PNG atau coba unggah ulang.');
        }
    });
});
