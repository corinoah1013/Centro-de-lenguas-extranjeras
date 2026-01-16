/**
 * Funcionalidad para la página de lecciones
 */

// Verificar respuestas de ejercicios
const checkAnswerBtns = document.querySelectorAll('.check-answer-btn');
checkAnswerBtns.forEach(btn => {
    btn.addEventListener('click', async function() {
        const exerciseId = this.getAttribute('data-exercise-id');
        const exerciseCard = this.closest('.exercise-card');
        const feedbackDiv = exerciseCard.querySelector('.exercise-feedback');

        // Obtener respuesta del usuario
        let answer = '';
        const radioInput = exerciseCard.querySelector('input[type="radio"]:checked');
        const textInput = exerciseCard.querySelector('input[type="text"]');

        if (radioInput) {
            answer = radioInput.value;
        } else if (textInput) {
            answer = textInput.value.trim();
        }

        if (!answer) {
            alert('Por favor proporciona una respuesta');
            return;
        }

        try {
            const formData = new FormData();
            formData.append('exercise_id', exerciseId);
            formData.append('answer', answer);

            const response = await fetch('/public/index.php?page=check-answer', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                feedbackDiv.style.display = 'block';

                if (data.is_correct) {
                    feedbackDiv.className = 'exercise-feedback feedback-correct';
                    feedbackDiv.innerHTML = `
                        <p><strong>✓ ¡Correcto!</strong></p>
                        <p>Has ganado ${data.points_earned} puntos</p>
                    `;
                } else {
                    feedbackDiv.className = 'exercise-feedback feedback-incorrect';
                    feedbackDiv.innerHTML = `
                        <p><strong>✗ Incorrecto</strong></p>
                        <p>La respuesta correcta es: <strong>${data.correct_answer}</strong></p>
                    `;
                }
            } else {
                alert('Error al verificar respuesta');
            }
        } catch (error) {
            alert('Error al procesar la solicitud');
            console.error('Error:', error);
        }
    });
});

// Mostrar pistas
const showHintBtns = document.querySelectorAll('.show-hint-btn');
showHintBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        const exerciseCard = this.closest('.exercise-card');
        const hintsDiv = exerciseCard.querySelector('.exercise-hints');
        hintsDiv.style.display = 'block';
        this.style.display = 'none';
    });
});

// Marcar lección como completada
const completeLessonBtn = document.getElementById('complete-lesson-btn');
if (completeLessonBtn) {
    completeLessonBtn.addEventListener('click', async function() {
        const lessonId = this.getAttribute('data-lesson-id');

        if (!confirm('¿Marcar esta lección como completada?')) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('lesson_id', lessonId);

            const response = await fetch('/public/index.php?page=complete-lesson', {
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
            alert('Error al marcar la lección');
            console.error('Error:', error);
        }
    });
}
