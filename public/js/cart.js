document.addEventListener('DOMContentLoaded', () => {
    const cartContainer = document.getElementById('cartContainer');
    const grandTotalEl = document.getElementById('cartGrandTotal');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const checkoutBtn = document.getElementById('checkoutOpenBtn');
    const checkoutModal = document.getElementById('modal');
    const closeCheckoutBtn = document.getElementById('closeCheckoutModal');
    const confirmBlock = document.getElementById('confirmAddressBlock');
    const selectBlock = document.getElementById('selectAddressBlock');
    const changeAddressBtn = document.getElementById('changeAddressBtn');

    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.product-card').forEach(card => {
            const itemTotal = parseFloat(card.querySelector('.item-total-price').textContent) || 0;
            total += itemTotal;
        });
        grandTotalEl.textContent = Number(total.toFixed(2));

        if (document.querySelectorAll('.product-card').length === 0) {
            cartContainer.innerHTML = '<h3 id="emptyCartMsg">Ваша корзина пока пуста. <a href="/">Заполнить?</a></h3>';
        }
    }

    cartContainer.addEventListener('click', async (e) => {
        const btn = e.target.closest('.price-btn');
        if (!btn || btn.disabled) return;

        const card = btn.closest('.product-card');
        const cartId = card.dataset.id;
        const singlePrice = parseFloat(card.dataset.singlePrice) || 0;
        const action = btn.dataset.action;

        const amountEl = card.querySelector('.item-amount');
        const itemTotalEl = card.querySelector('.item-total-price');
        let currentAmount = parseInt(amountEl.textContent) || 1;

        btn.disabled = true;

        try {
            const url = (action === 'delete') ? '/cart/delete' : '/cart/update';
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ cart_id: Number(cartId), action })
            });

            if (response.ok) {
                if (action === 'delete' || (action === 'minus' && currentAmount <= 1)) {
                    card.remove();
                } else {
                    currentAmount = (action === 'plus') ? currentAmount + 1 : currentAmount - 1;
                    amountEl.textContent = currentAmount;
                    itemTotalEl.textContent = Number((singlePrice * currentAmount).toFixed(2));
                }
                updateGrandTotal();
            }
        } catch (error) {
            console.error('Ошибка при обновлении корзины:', error);
        } finally {
            btn.disabled = false;
        }
    });

    if (checkoutBtn && checkoutModal) {
        checkoutBtn.addEventListener('click', () => {
            if (document.querySelectorAll('.product-card').length === 0) return;

            if (confirmBlock && selectBlock) {
                confirmBlock.style.display = 'block';
                selectBlock.style.display = 'none';
            }
            checkoutModal.classList.add('active');
        });
    };

    if (changeAddressBtn && confirmBlock && selectBlock) {
        changeAddressBtn.addEventListener('click', () => {
            confirmBlock.style.display = 'none';
            selectBlock.style.display = 'block';
        });
    };

    if (closeCheckoutBtn && checkoutModal) {
        closeCheckoutBtn.addEventListener('click', () =>
            checkoutModal.classList.remove('active')
        );
    };

    const cartCatalog = new CatalogManager({
        itemSelector: '.product-card',
        paginationSelector: '#paginationContainer',
        itemsPerPage: 8
    });
});
