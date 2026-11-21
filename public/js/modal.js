document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('productModalOverlay');
    const modalBtn = document.getElementById('modalAddBtn');
    const addonRows = [...document.querySelectorAll('.addon-row')];

    let basePrice = 0;
    let currentProductId = null;

    const getActiveAddons = () => addonRows.filter(row =>
        row.style.display !== 'none' && row.querySelector('.addon-checkbox.checked')
    );

    const updateTotal = () => {
        const addonsSum = getActiveAddons().reduce((sum, row) => sum + Number(row.dataset.price || 0), 0);
        modalBtn.textContent = `Добавить за ${Number((basePrice + addonsSum).toFixed(2))} руб+`;
    };

    document.addEventListener('click', (e) => {
        const card = e.target.closest('.product-card');
        if (card) {
            currentProductId = card.dataset.id;
            basePrice = Number(card.dataset.price || 0);

            document.getElementById('modalProductName').textContent = card.dataset.name;
            document.getElementById('modalProductDesc').textContent = 'Состав: ' + card.dataset.description;

            const img = document.getElementById('modalProductImg');
            img.src = card.dataset.image || '';
            img.style.display = card.dataset.image ? 'block' : 'none';

            let hasVisibleAddons = false;
            addonRows.forEach(row => {
                row.querySelector('.addon-checkbox')?.classList.remove('checked');
                const isMatch = row.dataset.category === card.dataset.category;
                row.style.display = isMatch ? 'flex' : 'none';
                if (isMatch) hasVisibleAddons = true;
            });

            document.getElementById('addonsTitle').style.display = hasVisibleAddons ? 'block' : 'none';
            updateTotal();
            overlay.classList.add('active');
            return;
        }

        const addonRow = e.target.closest('.addon-row');
        if (addonRow) {
            addonRow.querySelector('.addon-checkbox')?.classList.toggle('checked');
            updateTotal();
            return;
        }

        if (e.target.id === 'closeModalBtn') {
            overlay.classList.remove('active');
        }
    });

    modalBtn.addEventListener('click', async () => {
        if (!currentProductId || modalBtn.disabled) return;

        const originalText = modalBtn.textContent;
        modalBtn.disabled = true;
        modalBtn.textContent = 'Добавляем...';

        const addons = getActiveAddons().map(row => Number(row.dataset.id)).sort((a, b) => a - b);
        const token = document.querySelector('meta[name="csrf-token"]').content;
        try{
            const response = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ product_id: Number(currentProductId), addons })
            });

            if (response.ok) {
                overlay.classList.remove('active');
                alert('Товар добавлен в корзину!');
            }else {
                alert('Не удалось добавить товар. Попробуйте ещё раз.');
            }
        } catch (error) {
            console.error('Ошибка сети:', error);
            alert('Ошибка соединения с сервером.');
        } finally {
            modalBtn.disabled = false;
            modalBtn.textContent = originalText;
        }

    });
});


