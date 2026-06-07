// ============================================
// SIJARAK - Main JavaScript
// ============================================

// Flash message auto-hide
document.addEventListener('DOMContentLoaded', function () {
  const flashes = document.querySelectorAll('.flash');
  flashes.forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(function () { el.remove(); }, 500);
    }, 4000);
  });

  // File upload drag & drop
  const uploadZone = document.getElementById('upload-zone');
  const fileInput = document.getElementById('foto');
  const previewContainer = document.getElementById('preview-container');

  if (uploadZone && fileInput) {
    uploadZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function () {
      showPreviews(this.files);
    });

    uploadZone.addEventListener('dragover', function (e) {
      e.preventDefault();
      uploadZone.classList.add('dragging');
    });

    uploadZone.addEventListener('dragleave', function () {
      uploadZone.classList.remove('dragging');
    });

    uploadZone.addEventListener('drop', function (e) {
      e.preventDefault();
      uploadZone.classList.remove('dragging');
      const dt = new DataTransfer();
      Array.from(e.dataTransfer.files).forEach(f => dt.items.add(f));
      fileInput.files = dt.files;
      showPreviews(e.dataTransfer.files);
    });

    function showPreviews(files) {
      if (!previewContainer) return;
      previewContainer.innerHTML = '';
      Array.from(files).forEach(function (file) {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function (e) {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.className = 'preview-img';
          previewContainer.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    }
  }

  // Photo lightbox
  document.querySelectorAll('.detail-photos img').forEach(function (img) {
    img.addEventListener('click', function () {
      const overlay = document.createElement('div');
      overlay.className = 'lightbox-overlay';
      const bigImg = document.createElement('img');
      bigImg.src = this.src;
      overlay.appendChild(bigImg);
      overlay.addEventListener('click', function () { overlay.remove(); });
      document.body.appendChild(overlay);
    });
  });

  // Confirm delete
  document.querySelectorAll('.confirm-delete').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm('Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')) {
        e.preventDefault();
      }
    });
  });

  // Table search
  const searchInput = document.getElementById('table-search');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      const query = this.value.toLowerCase();
      document.querySelectorAll('table.data-table tbody tr').forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
      });
    });
  }
});

// Map init (Leaflet, if loaded)
function initMap(lat, lng, title) {
  if (typeof L === 'undefined') return;
  const map = L.map('map').setView([lat, lng], 16);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);
  L.marker([lat, lng]).addTo(map).bindPopup(title).openPopup();
}
