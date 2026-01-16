/**
 * Funcionalidad para la página de detalle del curso
 */

// Inscribirse en un curso
const enrollBtn = document.getElementById('enroll-btn');
if (enrollBtn) {
    enrollBtn.addEventListener('click', async () => {
        const courseId = enrollBtn.getAttribute('data-course-id');

        if (!confirm('¿Deseas inscribirte en este curso?')) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('course_id', courseId);

            const response = await fetch('/public/index.php?page=enroll', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message);
            }
        } catch (error) {
            alert('Error al inscribirse en el curso');
            console.error('Error:', error);
        }
    });
}
