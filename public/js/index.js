document.addEventListener('DOMContentLoaded', () => {
    // Запускаем стрелки слайдера
    initCategorySlider('#categoryList', '#catPrev', '#catNext');

    // Запускаем фильтр, поиск и пагинацию товаров
    new CatalogManager({
        itemSelector: '.product-card',          // класс карточки товара
        searchSelector: '#searchInput',         // id поля поиска
        categoryBtnSelector: '.category-btn',   // класс кнопок категорий
        paginationSelector: '#paginationContainer', // id блока пагинации
        titleSelector: '#currentCategoryTitle', // id заголовка текущей категории
        notFoundSelector: '#notFoundMsg',       // id надписи "Ничего не найдено"
        itemsPerPage: 8                         // сколько товаров показывать на 1 странице
    });
});
