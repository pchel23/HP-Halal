document.addEventListener('DOMContentLoaded', () => {
    new CatalogManager({
        itemSelector: '.point-item',
        searchSelector: '#searchInput',
        sortSelectSelector: '#sortSelect',
        paginationSelector: '#paginationContainer',
        notFoundSelector: '#notFoundMsg',
        itemsPerPage: 5
    });

    const modal = document.getElementById('reviewsModal');
    const closeBtn = document.getElementById('closeReviewsModal');
    const modalTitle = document.getElementById('modalPointAddress');
    const modalList = document.getElementById('modalReviewsList');

    if (!modal) return;

    document.querySelectorAll('.open-reviews-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const reviews = JSON.parse(btn.dataset.reviews || '[]');
            modalTitle.textContent = `Отзывы: ${btn.dataset.address}`;
            modalList.innerHTML = '';

            reviews.forEach(rev => {
                const div = document.createElement('div');
                div.className = 'review-card';
                div.innerHTML = `
                    <div class="review-card-header">
                        <strong>Заказ №${rev.order_id}</strong>
                        <span class="rating-star">★ ${rev.evaluation} / 5</span>
                    </div>
                    <p class="review-card-text">${rev.comment || 'Без комментария'}</p>
                `;
                modalList.appendChild(div);
            });

            modal.classList.add('active');
        });
    });

    closeBtn?.addEventListener('click', () => modal.classList.remove('active'));
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.remove('active');
    });
});
