document.addEventListener('DOMContentLoaded', () => {
    console.log('CineBook Loaded');

    // Auto-submit form when genre is selected
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        const genreSelect = searchForm.querySelector('select[name="genre"]');
        if (genreSelect) {
            genreSelect.addEventListener('change', () => {
                searchForm.submit();
            });
        }
    }
});
