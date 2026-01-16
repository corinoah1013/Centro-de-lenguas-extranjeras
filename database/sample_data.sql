-- Datos de ejemplo para la plataforma
-- Centro de Lenguas Extranjeras

-- Insertar usuarios de ejemplo
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('maria_garcia', 'maria@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'María García', 'teacher'),
('juan_perez', 'juan@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Juan Pérez', 'student'),
('ana_lopez', 'ana@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ana López', 'student');
-- Contraseña para todos: admin123

-- Insertar cursos de ejemplo
INSERT INTO courses (language_id, title, description, level, difficulty, created_by, is_published) VALUES
(1, 'Inglés para Principiantes', 'Curso completo de inglés desde cero. Aprende vocabulario básico, gramática fundamental y conversaciones cotidianas.', 'beginner', 1, 2, TRUE),
(1, 'Inglés Conversacional Intermedio', 'Mejora tu fluidez en inglés con diálogos reales y expresiones idiomáticas.', 'intermediate', 3, 2, TRUE),
(2, 'Francés Básico', 'Introducción al idioma francés: pronunciación, gramática básica y vocabulario esencial.', 'beginner', 1, 2, TRUE),
(3, 'Alemán para Negocios', 'Alemán orientado al mundo empresarial y profesional.', 'intermediate', 4, 2, TRUE),
(4, 'Italiano desde Cero', 'Aprende italiano de manera práctica y divertida.', 'beginner', 1, 2, TRUE),
(6, 'Japonés Básico', 'Introducción al idioma japonés: hiragana, katakana y kanji básico.', 'beginner', 2, 2, TRUE);

-- Insertar lecciones para "Inglés para Principiantes" (curso_id = 1)
INSERT INTO lessons (course_id, title, description, content, order_index, duration_minutes) VALUES
(1, 'El Alfabeto y Pronunciación', 'Aprende las 26 letras del alfabeto inglés y su pronunciación correcta.',
'El alfabeto inglés tiene 26 letras:

A (ei), B (bi), C (si), D (di), E (i), F (ef), G (yi), H (eich), I (ai), J (yei), K (kei), L (el), M (em), N (en), O (ou), P (pi), Q (kiu), R (ar), S (es), T (ti), U (iu), V (vi), W (dabel iu), X (eks), Y (uai), Z (si)

Practica pronunciar cada letra en voz alta. Presta especial atención a las letras que suenan diferente al español como: H, J, R, V, W.

VOCALES:
- A: se pronuncia "ei" como en "day"
- E: se pronuncia "i" como en "see"
- I: se pronuncia "ai" como en "eye"
- O: se pronuncia "ou" como en "go"
- U: se pronuncia "iu" como en "you"

Consejo: Practica deletreando tu nombre en inglés.', 1, 15),

(1, 'Saludos y Presentaciones', 'Frases esenciales para saludar y presentarse en inglés.',
'SALUDOS BÁSICOS:
- Hello! / Hi! - ¡Hola!
- Good morning - Buenos días
- Good afternoon - Buenas tardes
- Good evening - Buenas noches
- Good night - Buenas noches (despedida)

PRESENTACIONES:
- My name is... - Mi nombre es...
- I am... / I''m... - Yo soy...
- Nice to meet you - Mucho gusto
- How are you? - ¿Cómo estás?
- I''m fine, thank you - Estoy bien, gracias

DESPEDIDAS:
- Goodbye / Bye - Adiós
- See you later - Hasta luego
- Have a nice day - Que tengas un buen día

EJEMPLO DE DIÁLOGO:
A: Hello! My name is John. What''s your name?
B: Hi John! I''m Maria. Nice to meet you.
A: Nice to meet you too, Maria. How are you?
B: I''m fine, thank you. And you?
A: I''m great, thanks!', 2, 20),

(1, 'Números del 1 al 20', 'Aprende a contar en inglés del 1 al 20.',
'NÚMEROS 1-10:
1 - one
2 - two
3 - three
4 - four
5 - five
6 - six
7 - seven
8 - eight
9 - nine
10 - ten

NÚMEROS 11-20:
11 - eleven
12 - twelve
13 - thirteen
14 - fourteen
15 - fifteen
16 - sixteen
17 - seventeen
18 - eighteen
19 - nineteen
20 - twenty

NOTA: Los números del 13 al 19 terminan en "-teen"

USOS PRÁCTICOS:
- Edad: I am 25 years old (Tengo 25 años)
- Teléfono: My number is 555-1234
- Dirección: I live at number 15

Practica contando en voz alta del 1 al 20 varias veces.', 3, 15),

(1, 'Los Colores', 'Vocabulario de colores en inglés.',
'COLORES BÁSICOS:
- Red - Rojo
- Blue - Azul
- Yellow - Amarillo
- Green - Verde
- Orange - Naranja
- Purple - Morado/Púrpura
- Pink - Rosa
- Brown - Marrón/Café
- Black - Negro
- White - Blanco
- Gray - Gris

FRASES ÚTILES:
- What color is it? - ¿De qué color es?
- It is blue - Es azul
- My favorite color is... - Mi color favorito es...
- The sky is blue - El cielo es azul
- The grass is green - El pasto es verde

EJEMPLOS:
- I have a red car - Tengo un carro rojo
- Her eyes are brown - Sus ojos son marrones
- The apple is green - La manzana es verde', 4, 15);

-- Insertar ejercicios para las lecciones
INSERT INTO exercises (lesson_id, title, description, exercise_type, question, options, correct_answer, points, order_index, hints) VALUES
(1, 'Pronunciación de Vocales', 'Selecciona la pronunciación correcta de la vocal A', 'multiple_choice',
'¿Cómo se pronuncia la letra A en inglés?',
'["ei", "a", "e", "i"]',
'ei', 10, 1, 'Suena como en la palabra "day"'),

(1, 'Deletrear Palabras', 'Completa el deletreo', 'fill_blank',
'¿Cómo se deletrea CAT en inglés? C - A - ___',
NULL,
'T', 10, 2, 'La última letra de CAT'),

(2, 'Saludo Formal', 'Elige el saludo correcto', 'multiple_choice',
'¿Cuál es la forma correcta de decir "Buenos días" en inglés?',
'["Good morning", "Good day", "Morning good", "Day good"]',
'Good morning', 10, 1, NULL),

(2, 'Presentación', 'Completa la presentación', 'fill_blank',
'Completa: My name ___ John',
NULL,
'is', 10, 2, 'Forma del verbo "to be" para tercera persona'),

(3, 'Número Trece', 'Identifica el número', 'multiple_choice',
'¿Cómo se escribe el número 13 en inglés?',
'["thirteen", "threeteen", "thirty", "thrteen"]',
'thirteen', 10, 1, 'Termina en -teen'),

(3, 'Contar', 'Completa la secuencia', 'fill_blank',
'Completa: 10, 11, 12, ___',
NULL,
'thirteen', 10, 2, 'El siguiente número después de twelve'),

(4, 'Color del Cielo', 'Vocabulario de colores', 'multiple_choice',
'¿De qué color es el cielo? The sky is ___',
'["blue", "green", "red", "yellow"]',
'blue', 10, 1, 'El cielo es azul'),

(4, 'Color de la Manzana', 'Completa la oración', 'fill_blank',
'The apple is ___ (verde)',
NULL,
'green', 10, 2, 'Color del pasto también');

-- Insertar lecciones para "Francés Básico" (curso_id = 3)
INSERT INTO lessons (course_id, title, description, content, order_index, duration_minutes) VALUES
(3, 'Introducción al Francés', 'Conceptos básicos y pronunciación',
'Bienvenido al curso de Francés Básico.

El francés es un idioma romance hablado por más de 275 millones de personas en el mundo.

ALFABETO FRANCÉS:
El alfabeto francés tiene las mismas 26 letras que el inglés, pero con pronunciación diferente.

ACENTOS EN FRANCÉS:
- é (accent aigu) - café
- è (accent grave) - très
- ê (accent circonflexe) - fête
- ë (tréma) - Noël
- ç (cédille) - français

SALUDOS BÁSICOS:
- Bonjour - Buenos días/Hola
- Bonsoir - Buenas noches
- Salut - Hola (informal)
- Au revoir - Adiós
- Merci - Gracias
- S''il vous plaît - Por favor

El francés tiene género (masculino/femenino) y sus artículos son:
- le (el - masculino)
- la (la - femenino)
- les (los/las - plural)', 1, 25),

(3, 'Números en Francés', 'Aprende a contar del 1 al 10',
'NÚMEROS DEL 1 AL 10:

1 - un
2 - deux
3 - trois
4 - quatre
5 - cinq
6 - six
7 - sept
8 - huit
9 - neuf
10 - dix

PRONUNCIACIÓN:
- un (an)
- deux (dö)
- trois (trua)
- quatre (katr)
- cinq (sank)
- six (sis)
- sept (set)
- huit (uit)
- neuf (nöf)
- dix (dis)

Practica estos números varias veces al día.', 2, 20);

-- Insertar ejercicios para francés
INSERT INTO exercises (lesson_id, title, description, exercise_type, question, options, correct_answer, points, order_index) VALUES
(5, 'Saludo en Francés', 'Identifica el saludo correcto', 'multiple_choice',
'¿Cómo se dice "Buenos días" en francés?',
'["Bonjour", "Salut", "Bonsoir", "Au revoir"]',
'Bonjour', 10, 1),

(6, 'Número Cinco', 'Escribe el número', 'fill_blank',
'¿Cómo se escribe el número 5 en francés?',
NULL,
'cinq', 10, 1);

-- Inscribir estudiantes en cursos
INSERT INTO course_enrollments (user_id, course_id, progress_percentage) VALUES
(3, 1, 25.00),
(3, 3, 0.00),
(4, 1, 50.00);

-- Registrar progreso de estudiantes
INSERT INTO student_progress (user_id, lesson_id, completed, score, completed_at) VALUES
(3, 1, TRUE, 90.00, CURRENT_TIMESTAMP - INTERVAL '2 days'),
(4, 1, TRUE, 100.00, CURRENT_TIMESTAMP - INTERVAL '5 days'),
(4, 2, TRUE, 85.00, CURRENT_TIMESTAMP - INTERVAL '4 days');

-- Registrar respuestas de ejercicios
INSERT INTO exercise_answers (user_id, exercise_id, answer, is_correct, points_earned, attempted_at) VALUES
(3, 1, 'ei', TRUE, 10, CURRENT_TIMESTAMP - INTERVAL '2 days'),
(3, 2, 'T', TRUE, 10, CURRENT_TIMESTAMP - INTERVAL '2 days'),
(4, 1, 'ei', TRUE, 10, CURRENT_TIMESTAMP - INTERVAL '5 days'),
(4, 2, 'T', TRUE, 10, CURRENT_TIMESTAMP - INTERVAL '5 days'),
(4, 3, 'Good morning', TRUE, 10, CURRENT_TIMESTAMP - INTERVAL '4 days'),
(4, 4, 'is', TRUE, 10, CURRENT_TIMESTAMP - INTERVAL '4 days');

-- Actualizar progreso de cursos
UPDATE course_enrollments
SET progress_percentage = 25.00
WHERE user_id = 3 AND course_id = 1;

UPDATE course_enrollments
SET progress_percentage = 50.00
WHERE user_id = 4 AND course_id = 1;
