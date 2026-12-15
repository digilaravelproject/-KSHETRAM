document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('globalCropModal');
  const image = document.getElementById('globalCropImage');
  const progress = document.getElementById('globalCropProgress');
  const applyButton = document.getElementById('applyGlobalCrop');
  const cancelButton = document.getElementById('cancelGlobalCrop');
  let input = null;
  let cropper = null;
  let queue = [];
  let croppedFiles = [];
  let queueIndex = 0;

  const closeCropper = (clearInput = false) => {
    cropper?.destroy();
    cropper = null;
    modal?.classList.remove('open');
    modal?.setAttribute('aria-hidden', 'true');
    image?.removeAttribute('src');
    if (clearInput && input) input.value = '';
    input = null;
    queue = [];
    croppedFiles = [];
    queueIndex = 0;
  };

  const openQueuedFile = () => {
    const file = queue[queueIndex];
    if (!file || !modal || !image || typeof Cropper === 'undefined') return closeCropper(true);
    progress.textContent = queue.length > 1 ? `Crop photo ${queueIndex + 1} of ${queue.length}` : 'Adjust the crop before uploading.';
    const reader = new FileReader();
    reader.onload = event => {
      image.src = event.target.result;
      modal.classList.add('open');
      modal.setAttribute('aria-hidden', 'false');
      cropper?.destroy();
      const ratio = input?.name === 'logo' ? 3 : ['hero', 'gallery[]'].includes(input?.name) ? 16 / 9 : NaN;
      cropper = new Cropper(image, { viewMode: 1, autoCropArea: .9, responsive: true, background: false, aspectRatio: ratio });
    };
    reader.readAsDataURL(file);
  };

  document.querySelectorAll('input[type="file"][accept*="image"]').forEach(fileInput => {
    if (fileInput.id === 'imageInput' || fileInput.dataset.noGlobalCrop !== undefined) return;
    fileInput.addEventListener('change', () => {
      if (!fileInput.files?.length) return;
      input = fileInput;
      queue = Array.from(fileInput.files);
      croppedFiles = [];
      queueIndex = 0;
      openQueuedFile();
    });
  });

  cancelButton?.addEventListener('click', () => closeCropper(true));
  modal?.addEventListener('click', event => { if (event.target === modal) closeCropper(true); });
  document.addEventListener('keydown', event => { if (event.key === 'Escape' && modal?.classList.contains('open')) closeCropper(true); });
  applyButton?.addEventListener('click', () => {
    if (!cropper || !input) return;
    applyButton.disabled = true;
    cropper.getCroppedCanvas({ maxWidth: 2400, maxHeight: 2400, imageSmoothingQuality: 'high' }).toBlob(blob => {
      applyButton.disabled = false;
      if (!blob) return;
      const source = queue[queueIndex];
      const baseName = source.name.replace(/\.[^.]+$/, '');
      croppedFiles.push(new File([blob], `${baseName}-cropped.webp`, { type: 'image/webp', lastModified: Date.now() }));
      queueIndex += 1;
      cropper.destroy();
      cropper = null;
      if (queueIndex < queue.length) return openQueuedFile();
      const transfer = new DataTransfer();
      croppedFiles.forEach(file => transfer.items.add(file));
      input.files = transfer.files;
      const completedInput = input;
      const completedCount = croppedFiles.length;
      const preview = completedInput.closest('.preview');
      if (preview && croppedFiles[0]) {
        let previewImage = preview.querySelector('img');
        if (!previewImage) {
          previewImage = document.createElement('img');
          preview.prepend(previewImage);
        }
        previewImage.src = URL.createObjectURL(croppedFiles[0]);
        previewImage.alt = 'Cropped photo preview';
      }
      closeCropper(false);
      completedInput.dispatchEvent(new CustomEvent('image:cropped', { bubbles: true }));
      Swal?.fire({ icon: 'success', title: completedCount > 1 ? 'Photos cropped' : 'Photo cropped', timer: 1100, showConfirmButton: false });
    }, 'image/webp', .9);
  });

  document.querySelectorAll('form[data-confirm-delete]').forEach(form => {
    form.addEventListener('submit', async event => {
      if (form.dataset.confirmed === 'true') return;
      event.preventDefault();
      const result = await Swal.fire({
        icon: 'warning',
        title: form.dataset.confirmTitle || 'Delete this record?',
        text: form.dataset.confirmText || 'This action cannot be undone.',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#9d342d',
      });
      if (result.isConfirmed) {
        form.dataset.confirmed = 'true';
        form.submit();
      }
    });
  });
});
