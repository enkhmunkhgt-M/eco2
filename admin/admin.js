// Eco2 админ: устгахын өмнө асуух, зураг урьдчилан харах, бүгдийг сонгох
document.addEventListener('click', e => {
  const b = e.target.closest('[data-confirm]');
  if (b && !confirm(b.dataset.confirm)) e.preventDefault();
});

document.querySelectorAll('[data-preview]').forEach(inp => {
  inp.addEventListener('change', () => {
    const box = inp.closest('.panel, .f').querySelector('[data-preview-box]');
    if (!box) return;
    box.innerHTML = '';
    [...inp.files].forEach(f => {
      const img = document.createElement('img');
      img.src = URL.createObjectURL(f);
      box.appendChild(img);
    });
  });
});

const all = document.querySelector('[data-check-all]');
all && all.addEventListener('change', () => {
  document.querySelectorAll('input[name="ids[]"]').forEach(c => { c.checked = all.checked; });
});
