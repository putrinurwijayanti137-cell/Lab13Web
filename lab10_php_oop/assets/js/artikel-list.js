(() => {
  'use strict';
  const config = window.ARTIKEL_LIST_CONFIG || {};
  const endpoint = config.endpoint || '/lab10_php_oop/api/artikel-list.php';
  const body = document.getElementById('artikel-list-body');
  const status = document.getElementById('artikel-status');
  const search = document.getElementById('artikel-search');
  const prev = document.getElementById('artikel-prev');
  const next = document.getElementById('artikel-next');
  const pageInfo = document.getElementById('artikel-page-info');
  const perPage = document.getElementById('artikel-per-page');
  if (!body || !status || !search || !prev || !next || !pageInfo || !perPage) return;

  let currentPage = 1;
  let totalPages = 1;
  let debounceTimer = null;
  let activeController = null;

  function cell(row, value) {
    const td = document.createElement('td');
    td.textContent = value == null ? '' : String(value);
    row.appendChild(td);
  }

  function showMessage(message) {
    body.replaceChildren();
    const tr = document.createElement('tr');
    const td = document.createElement('td');
    td.colSpan = 4;
    td.textContent = message;
    tr.appendChild(td);
    body.appendChild(tr);
  }

  async function loadArticles() {
    if (activeController) activeController.abort();
    activeController = new AbortController();
    status.textContent = 'Memuat data...';
    showMessage('Memuat...');
    const params = new URLSearchParams({
      page: String(currentPage),
      per_page: perPage.value,
      q: search.value.trim()
    });
    try {
      const response = await fetch(`${endpoint}?${params.toString()}`, {
        method: 'GET',
        headers: { 'Accept': 'application/json' },
        signal: activeController.signal
      });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);
      const result = await response.json();
      if (!result.success || !Array.isArray(result.data)) throw new Error('Format respons API tidak sesuai.');

      body.replaceChildren();
      if (result.data.length === 0) {
        showMessage('Tidak ada artikel yang sesuai.');
      } else {
        result.data.forEach(article => {
          const tr = document.createElement('tr');
          cell(tr, article.id);
          cell(tr, article.judul);
          cell(tr, article.isi);
          cell(tr, article.created_at);
          body.appendChild(tr);
        });
      }
      currentPage = result.pagination.page;
      totalPages = result.pagination.total_pages;
      pageInfo.textContent = `Halaman ${currentPage} dari ${totalPages} — ${result.pagination.total} artikel`;
      prev.disabled = currentPage <= 1;
      next.disabled = currentPage >= totalPages;
      status.textContent = `Data berhasil dimuat (${result.data.length} artikel pada halaman ini).`;
    } catch (error) {
      if (error.name === 'AbortError') return;
      showMessage('Data gagal dimuat. Periksa koneksi server dan endpoint API.');
      status.textContent = `Terjadi kesalahan: ${error.message}`;
      prev.disabled = true;
      next.disabled = true;
    }
  }

  prev.addEventListener('click', () => {
    if (currentPage > 1) { currentPage--; loadArticles(); }
  });
  next.addEventListener('click', () => {
    if (currentPage < totalPages) { currentPage++; loadArticles(); }
  });
  perPage.addEventListener('change', () => { currentPage = 1; loadArticles(); });
  search.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => { currentPage = 1; loadArticles(); }, 350);
  });
  loadArticles();
})();
