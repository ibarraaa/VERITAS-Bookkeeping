document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('click', (event) => {
      if (!confirm(el.getAttribute('data-confirm'))) event.preventDefault();
    });
  });
  const fileInput = document.querySelector('input[type="file"][data-validate-file]');
  if (fileInput) {
    fileInput.addEventListener('change', () => {
      const file = fileInput.files[0];
      if (!file) return;
      const allowed = ['application/pdf', 'image/jpeg'];
      if (!allowed.includes(file.type) || file.size > 10 * 1024 * 1024) {
        alert('Choose a PDF or JPG/JPEG file up to 10 MB.');
        fileInput.value = '';
      }
    });
  }
});
