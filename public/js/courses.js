/**
 * Funcionalidad para la página de cursos
 */

// Filtros de cursos
const languageFilter = document.getElementById('language-filter');
const levelFilter = document.getElementById('level-filter');

if (languageFilter && levelFilter) {
    languageFilter.addEventListener('change', filterCourses);
    levelFilter.addEventListener('change', filterCourses);
}

function filterCourses() {
    const selectedLanguage = languageFilter.value;
    const selectedLevel = levelFilter.value;
    const courseCards = document.querySelectorAll('.course-card');

    courseCards.forEach(card => {
        const cardLanguage = card.getAttribute('data-language');
        const cardLevel = card.getAttribute('data-level');

        const languageMatch = !selectedLanguage || cardLanguage === selectedLanguage;
        const levelMatch = !selectedLevel || cardLevel === selectedLevel;

        if (languageMatch && levelMatch) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
