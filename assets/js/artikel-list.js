const keywordInput        = document.getElementById('keyword');
const listContainer       = document.getElementById('article-list');
const statusElement       = document.getElementById('status');
const paginationContainer = document.getElementById('pagination');

let currentPage = 1;
let debounceTimer = null;

async function loadArticles(page = 1) {
  if (!listContainer || !statusElement || !paginationContainer) return;

  currentPage = page;
  const keyword = keywordInput ? keywordInput.value.trim() : '';
  statusElement.textContent = 'Memuat data...';

  const params = new URLSearchParams({
    q: keyword,
    page: String(currentPage)
  });

  try {
    const response = await fetch(`/Lab10Web/api/artikel-list.php?${params}`);
    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    const result = await response.json();
    if (!result.success) throw new Error(result.message || 'Permintaan gagal');

    renderArticles(result.data);
    renderPagination(result.pagination);
    statusElement.textContent = `${result.pagination.total} data ditemukan.`;
  } catch (error) {
    listContainer.textContent = 'Data gagal dimuat.';
    paginationContainer.replaceChildren();
    statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
    console.error(error);
  }
}

function renderArticles(items) {
  listContainer.replaceChildren();

  if (!Array.isArray(items) || items.length === 0) {
    listContainer.textContent = 'Data tidak ditemukan.';
    return;
  }

  items.forEach((item) => {
    const article = document.createElement('article');
    const title   = document.createElement('h3');
    const meta    = document.createElement('small');
    const excerpt = document.createElement('p');

    title.textContent   = item.judul ?? '';
    meta.textContent    = item.kategori ? `Kategori: ${item.kategori}` : '';
    excerpt.textContent = item.isi ?? '';

    if (item.kategori) {
      article.append(title, meta, excerpt);
    } else {
      article.append(title, excerpt);
    }
    listContainer.append(article);
  });
}

function renderPagination(info) {
  paginationContainer.replaceChildren();
  if (!info || info.total_pages <= 1) return;

  const prev = document.createElement('button');
  prev.type = 'button';
  prev.textContent = 'Sebelumnya';
  prev.disabled = info.current_page <= 1;
  prev.addEventListener('click', () => loadArticles(info.current_page - 1));

  const label = document.createElement('span');
  label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;

  const next = document.createElement('button');
  next.type = 'button';
  next.textContent = 'Berikutnya';
  next.disabled = info.current_page >= info.total_pages;
  next.addEventListener('click', () => loadArticles(info.current_page + 1));

  paginationContainer.append(prev, label, next);
}

if (keywordInput) {
  keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      loadArticles(1);
    }, 350);
  });
}

loadArticles(1);