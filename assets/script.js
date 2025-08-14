document.addEventListener('DOMContentLoaded', () => {
  const $categoryList = $('#categoryList');
  const $productList = $('#productList');
  const $emptyState = $('#emptyState');
  const $sort = $('#sort');

  // Технічна перевірка, чи підвантажився Bootstrap JS
  console.log('BootstrapJS present:', !!window.bootstrap);

  let params = new URLSearchParams(window.location.search);
  let currentCategory = params.get('cat') || null;
  let currentSort = params.get('sort') || 'price_asc';

  function setActiveCategoryUI() {
    $('.category-item').removeClass('active');
    if (currentCategory) {
      $categoryList.find(`[data-id="${currentCategory}"]`).addClass('active');
    }
  }

  function renderProducts(items) {
    if (!items || items.length === 0) {
      $productList.empty();
      $emptyState.show();
      return;
    }
    $emptyState.hide();

    const cards = items.map(p => `
      <div class="col-12">
        <div class="card shadow-sm">
          <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
              <h5 class="card-title mb-1">${p.name}</h5>
              <div class="text-muted small">ID: ${p.id} • Дата: ${p.created_at}</div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <div class="fw-bold">${Number(p.price).toFixed(2)} грн</div>
              <button
                class="btn btn-primary btn-sm buy-btn"
                data-id="${p.id}"
                data-bs-toggle="modal"
                data-bs-target="#productModal"
              >
                Купити
              </button>
            </div>
          </div>
        </div>
      </div>
    `);
    $productList.html(cards.join(''));
  }

  function loadProducts(push = true) {
    $.getJSON('products.php', { cat: currentCategory, sort: currentSort }, (data) => {
      renderProducts(data);
      setActiveCategoryUI();
      $sort.val(currentSort);

      if (push) {
        const url = new URL(window.location.href);
        if (currentCategory) url.searchParams.set('cat', currentCategory); else url.searchParams.delete('cat');
        if (currentSort) url.searchParams.set('sort', currentSort); else url.searchParams.delete('sort');
        history.pushState({cat: currentCategory, sort: currentSort}, '', url);
      }
    });
  }

  $categoryList.on('click', '.category-item', function(e) {
    e.preventDefault();
    currentCategory = String($(this).data('id'));
    loadProducts(true);
  });

  $('#clearFilters').on('click', function() {
    currentCategory = null;
    loadProducts(true);
  });

  $sort.on('change', function() {
    currentSort = $(this).val();
    loadProducts(true);
  });

  $(document).on('click', '.buy-btn', function() {
    const id = $(this).data('id');
    $.getJSON('products.php', { id }, (p) => {
      if (p && p.id) {
        $('#modalBody').html(`
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h5 class="mb-1">${p.name}</h5>
              <div class="text-muted small">ID: ${p.id} • Дата: ${p.created_at}</div>
            </div>
            <div class="fw-bold">${Number(p.price).toFixed(2)} грн</div>
          </div>
        `);
      } else {
        $('#modalBody').html('<div class="text-danger">Не вдалося завантажити товар.</div>');
      }
    }).fail(() => {
      $('#modalBody').html('<div class="text-danger">Помилка завантаження товару.</div>');
    });
  });

  window.addEventListener('popstate', () => {
    const sp = new URLSearchParams(window.location.search);
    currentCategory = sp.get('cat');
    currentSort = sp.get('sort') || 'price_asc';
    loadProducts(false);
  });

  loadProducts(false);
});
