// js/menu.js

document.addEventListener('DOMContentLoaded', () => {
    const buttons     = document.querySelectorAll('.menu-category-button');
    const resultsDiv  = document.getElementById('menu-results');
    const searchInput = document.getElementById('menu-search');

    if (!resultsDiv || buttons.length === 0) return;

    let currentCategory = 'all';
    let currentSearch   = '';

    function applySearchFilter() {
        const cards = resultsDiv.querySelectorAll('.menu-card');
        const term  = currentSearch.toLowerCase();

        cards.forEach(card => {
            const titleEl = card.querySelector('h3');
            const name    = titleEl ? titleEl.textContent.toLowerCase() : '';

            if (term === '' || name.includes(term)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function loadMenu() {
        fetch('get_menu_items.php?category=' + encodeURIComponent(currentCategory))
            .then(resp => resp.text())
            .then(html => {
                resultsDiv.innerHTML = html;
                applySearchFilter();   // run search on the new cards
            })
            .catch(err => {
                console.error('Error loading menu:', err);
                resultsDiv.innerHTML = '<p>Could not load menu items.</p>';
            });
    }

    // Category buttons
    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            currentCategory = btn.dataset.category;

            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            loadMenu();
        });
    });

    // Search box (filters current cards)
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            currentSearch = searchInput.value.trim();
            applySearchFilter();
        });
    }
});
