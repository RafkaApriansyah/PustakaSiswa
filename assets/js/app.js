document
    .querySelector('.menu-toggle')
    ?.addEventListener('click', () => document.body.classList.toggle('menu-open'));
document.querySelectorAll('form[data-validate]').forEach((form) =>
    form.addEventListener('submit', (event) => {
        for (const field of form.querySelectorAll('[required]')) {
            if (!field.value.trim()) {
                event.preventDefault();
                field.focus();
                field.reportValidity();
                return;
            }
        }
    }),
);
document.querySelectorAll('form[data-confirm]').forEach((form) =>
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    }),
);
const results = document.querySelector('#catalog-results');
if (results) {
    const search = document.querySelector('#catalog-search'),
        filter = document.querySelector('#category-filter');
    let timer;
    const load = async () => {
        results.innerHTML = '<div class="loading">Mencari koleksi...</div>';
        try {
            const params = new URLSearchParams({ q: search.value, category: filter.value });
            const response = await fetch(`${window.CATALOG_URL}?${params}`, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error();
            const books = await response.json();
            results.innerHTML = books.length
                ? books
                      .map(
                          (book) =>
                              `<article class="book-card"><div class="book-cover ${book.cover_url ? 'has-cover' : ''}" ${book.cover_url ? `style="background-image:url('${escapeAttribute(book.cover_url)}')"` : ''}><span>${escapeHtml(
                                  (book.title || '?')
                                      .split(/\s+/)
                                      .slice(0, 2)
                                      .map((w) => w[0])
                                      .join('')
                                      .toUpperCase(),
                              )}</span></div><div class="book-info"><span class="book-category">${escapeHtml(book.category)}</span><h3>${escapeHtml(book.title)}</h3><p>${escapeHtml(book.author)}</p><div class="book-meta"><span>ISBN ${escapeHtml(book.isbn || '-')}</span><b class="${Number(book.stock) > 0 ? 'stock-ready' : 'stock-empty'}">${Number(book.stock) > 0 ? `${book.stock} tersedia` : 'Habis'}</b></div>${window.CATALOG_ROLE === 'anggota' && Number(book.stock) > 0 ? `<form method="post" action="actions/create_loan.php" class="catalog-loan-form"><input type="hidden" name="csrf" value="${escapeAttribute(window.CATALOG_CSRF)}"><input type="hidden" name="book_id" value="${Number(book.id)}"><button class="button button-primary button-wide" type="submit">Pinjam buku</button></form>` : ''}</div></article>`,
                      )
                      .join('')
                : '<div class="empty-state">Buku tidak ditemukan. Coba kata kunci lain.</div>';
        } catch {
            results.innerHTML =
                '<div class="empty-state">Katalog belum dapat dimuat. Coba beberapa saat lagi.</div>';
        }
    };
    search.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(load, 220);
    });
    filter.addEventListener('change', load);
    load();
}
function escapeHtml(value) {
    return String(value ?? '').replace(
        /[&<>"']/g,
        (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c],
    );
}
function escapeAttribute(value) {
    return escapeHtml(value);
}
