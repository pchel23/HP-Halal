class CatalogManager {
    constructor({
        itemSelector,
        searchSelector,
        categoryBtnSelector,
        categorySelectSelector,
        sortSelectSelector,
        paginationSelector,
        titleSelector,
        notFoundSelector,
        itemsPerPage = 8
    }) {
        this.itemSelector = itemSelector;
        this.items = [...document.querySelectorAll(itemSelector)];
        this.searchInput = document.querySelector(searchSelector);
        this.categoryBtns = document.querySelectorAll(categoryBtnSelector);
        this.categorySelect = document.querySelector(categorySelectSelector);
        this.sortSelect = document.querySelector(sortSelectSelector);
        this.sortOrder = 'default';
        this.paginationContainer = document.querySelector(paginationSelector);
        this.titleElement = document.querySelector(titleSelector);
        this.notFoundElement = document.querySelector(notFoundSelector);

        this.itemsPerPage = itemsPerPage;
        this.currentPage = 1;
        this.activeCategory = 'all';
        this.searchQuery = '';

        this.init();
    }

    init() {
        this.searchInput?.addEventListener('input', (e) => {
            this.searchQuery = e.target.value.trim().toLowerCase();
            this.resetAndUpdate();
        });

        this.categorySelect?.addEventListener('change', (e) => {
            this.activeCategory = e.target.value;
            this.resetAndUpdate();
        });

        this.sortSelect?.addEventListener('change', (e) => {
            this.sortOrder = e.target.value;
            this.resetAndUpdate();
        });

        this.categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                this.categoryBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                this.activeCategory = btn.dataset.category;
                if (this.titleElement) this.titleElement.textContent = btn.textContent.trim();
                this.resetAndUpdate();
            });
        });

        this.update();
    }

    refreshItems() {
        this.items = [...document.querySelectorAll(this.itemSelector)];
        this.update();
    }

    resetAndUpdate() {
        this.currentPage = 1;
        this.update();
    }

    update() {
        const filtered = this.items.filter(item => {
            const matchCat = this.activeCategory === 'all' || item.dataset.category === this.activeCategory;
            const matchSearch = (item.dataset.name || '').toLowerCase().includes(this.searchQuery);
            return matchCat && matchSearch;
        });

        if (this.sortOrder === 'rating_desc') {
            filtered.sort((a, b) => (parseFloat(b.dataset.rating) || 0) - (parseFloat(a.dataset.rating) || 0));
        } else if (this.sortOrder === 'rating_asc') {
            filtered.sort((a, b) => (parseFloat(a.dataset.rating) || 0) - (parseFloat(b.dataset.rating) || 0));
        }

        if (this.notFoundElement) {
            this.notFoundElement.style.display = (!filtered.length && this.items.length) ? 'block' : 'none';
        }

        const totalPages = Math.ceil(filtered.length / this.itemsPerPage) || 1;
        this.currentPage = Math.min(this.currentPage, totalPages);

        const start = (this.currentPage - 1) * this.itemsPerPage;
        const visibleSet = new Set(filtered.slice(start, start + this.itemsPerPage));

        this.items.forEach(item => {
            item.style.display = visibleSet.has(item) ? '' : 'none';
        });

        const parent = this.items[0]?.parentElement;
        const visibleSlice = filtered.slice(start, start + this.itemsPerPage);

        this.items.forEach(item => item.style.display = 'none');
        visibleSlice.forEach(item => {
            item.style.display = '';
            if (parent) parent.appendChild(item);
        });

        this.renderPagination(totalPages);
    }

    renderPagination(totalPages) {
        if (!this.paginationContainer) return;
        this.paginationContainer.innerHTML = '';
        if (totalPages <= 1) return;

        const pages = new Set([1, totalPages, this.currentPage - 1, this.currentPage, this.currentPage + 1]);
        const sortedPages = [...pages].filter(p => p >= 1 && p <= totalPages).sort((a, b) => a - b);

        sortedPages.forEach((page, idx) => {
            if (idx > 0 && page - sortedPages[idx - 1] > 1) {
                this.paginationContainer.appendChild(this.createPageBtn('...', null, false, true));
            }
            this.paginationContainer.appendChild(this.createPageBtn(page, page, page === this.currentPage));
        });
    }

    createPageBtn(text, page, isActive = false, isDots = false) {
        const btn = document.createElement('div');
        btn.className = `page-btn ${isActive ? 'active' : ''} ${isDots ? 'dots' : ''}`.trim();
        btn.textContent = text;

        if (!isDots) {
            btn.addEventListener('click', () => {
                this.currentPage = page;
                this.update();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
        return btn;
    }
}

function initCategorySlider(listSelector, prevSelector, nextSelector) {
    const list = document.querySelector(listSelector);
    const prevBtn = document.querySelector(prevSelector);
    const nextBtn = document.querySelector(nextSelector);
    if (!list || !prevBtn || !nextBtn) return;

    const updateArrows = () => {
        const hasScroll = list.scrollWidth > list.clientWidth;
        prevBtn.style.display = nextBtn.style.display = hasScroll ? 'flex' : 'none';
        if (!hasScroll) return;

        prevBtn.classList.toggle('hidden', list.scrollLeft <= 5);
        nextBtn.classList.toggle('hidden', list.scrollLeft + list.clientWidth >= list.scrollWidth - 5);
    };

    const scrollList = (offset) => list.scrollBy({ left: offset, behavior: 'smooth' });

    prevBtn.addEventListener('click', () => scrollList(-250));
    nextBtn.addEventListener('click', () => scrollList(250));
    list.addEventListener('wheel', (e) => {
        if (e.deltaY) {
            e.preventDefault();
            list.scrollLeft += e.deltaY;
        }
    }, { passive: false });

    list.addEventListener('scroll', updateArrows);
    window.addEventListener('resize', updateArrows);
    updateArrows();
}
