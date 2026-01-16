-- Schema para plataforma de aprendizaje de lenguas extranjeras
-- Base de datos: language_learning_platform

-- Eliminar tablas si existen (para desarrollo)
DROP TABLE IF EXISTS exercise_answers CASCADE;
DROP TABLE IF EXISTS student_progress CASCADE;
DROP TABLE IF EXISTS exercises CASCADE;
DROP TABLE IF EXISTS lessons CASCADE;
DROP TABLE IF EXISTS course_enrollments CASCADE;
DROP TABLE IF EXISTS courses CASCADE;
DROP TABLE IF EXISTS languages CASCADE;
DROP TABLE IF EXISTS users CASCADE;

-- Tabla de usuarios
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) DEFAULT 'student' CHECK (role IN ('student', 'teacher', 'admin')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Tabla de idiomas disponibles
CREATE TABLE languages (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    code VARCHAR(5) UNIQUE NOT NULL, -- es, en, fr, de, etc.
    flag_emoji VARCHAR(10),
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de cursos
CREATE TABLE courses (
    id SERIAL PRIMARY KEY,
    language_id INTEGER REFERENCES languages(id) ON DELETE CASCADE,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    level VARCHAR(20) CHECK (level IN ('beginner', 'elementary', 'intermediate', 'advanced', 'proficient')),
    difficulty INTEGER CHECK (difficulty BETWEEN 1 AND 5),
    created_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
    image_url VARCHAR(255),
    is_published BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de inscripciones a cursos
CREATE TABLE course_enrollments (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    course_id INTEGER REFERENCES courses(id) ON DELETE CASCADE,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progress_percentage DECIMAL(5,2) DEFAULT 0.00,
    completed_at TIMESTAMP,
    UNIQUE(user_id, course_id)
);

-- Tabla de lecciones
CREATE TABLE lessons (
    id SERIAL PRIMARY KEY,
    course_id INTEGER REFERENCES courses(id) ON DELETE CASCADE,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    content TEXT NOT NULL,
    order_index INTEGER NOT NULL,
    duration_minutes INTEGER,
    video_url VARCHAR(255),
    audio_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de ejercicios
CREATE TABLE exercises (
    id SERIAL PRIMARY KEY,
    lesson_id INTEGER REFERENCES lessons(id) ON DELETE CASCADE,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    exercise_type VARCHAR(50) CHECK (exercise_type IN ('multiple_choice', 'fill_blank', 'translation', 'listening', 'speaking')),
    question TEXT NOT NULL,
    options JSONB, -- Para opciones de respuesta múltiple
    correct_answer TEXT NOT NULL,
    points INTEGER DEFAULT 10,
    order_index INTEGER NOT NULL,
    hints TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de progreso del estudiante por lección
CREATE TABLE student_progress (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    lesson_id INTEGER REFERENCES lessons(id) ON DELETE CASCADE,
    completed BOOLEAN DEFAULT FALSE,
    score DECIMAL(5,2),
    time_spent_minutes INTEGER,
    completed_at TIMESTAMP,
    last_accessed TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_id, lesson_id)
);

-- Tabla de respuestas de ejercicios
CREATE TABLE exercise_answers (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    exercise_id INTEGER REFERENCES exercises(id) ON DELETE CASCADE,
    answer TEXT NOT NULL,
    is_correct BOOLEAN NOT NULL,
    points_earned INTEGER DEFAULT 0,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Crear índices para mejorar el rendimiento
CREATE INDEX idx_courses_language ON courses(language_id);
CREATE INDEX idx_course_enrollments_user ON course_enrollments(user_id);
CREATE INDEX idx_course_enrollments_course ON course_enrollments(course_id);
CREATE INDEX idx_lessons_course ON lessons(course_id);
CREATE INDEX idx_exercises_lesson ON exercises(lesson_id);
CREATE INDEX idx_student_progress_user ON student_progress(user_id);
CREATE INDEX idx_student_progress_lesson ON student_progress(lesson_id);
CREATE INDEX idx_exercise_answers_user ON exercise_answers(user_id);
CREATE INDEX idx_exercise_answers_exercise ON exercise_answers(exercise_id);

-- Insertar idiomas de ejemplo
INSERT INTO languages (name, code, flag_emoji, description) VALUES
('Inglés', 'en', '🇺🇸', 'Aprende inglés desde cero o mejora tu nivel'),
('Francés', 'fr', '🇫🇷', 'Domina el idioma del amor y la cultura francesa'),
('Alemán', 'de', '🇩🇪', 'Aprende alemán para negocios o turismo'),
('Italiano', 'it', '🇮🇹', 'Descubre el italiano y su rica cultura'),
('Portugués', 'pt', '🇧🇷', 'Aprende portugués brasileño o europeo'),
('Japonés', 'ja', '🇯🇵', 'Sumérgete en el idioma y cultura japonesa'),
('Chino Mandarín', 'zh', '🇨🇳', 'Aprende el idioma más hablado del mundo');

-- Insertar usuario administrador de ejemplo (password: admin123)
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@lenguasextranjeras.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador', 'admin');

-- Comentarios sobre la estructura
COMMENT ON TABLE users IS 'Almacena información de todos los usuarios de la plataforma';
COMMENT ON TABLE courses IS 'Cursos disponibles en la plataforma';
COMMENT ON TABLE lessons IS 'Lecciones individuales que pertenecen a cada curso';
COMMENT ON TABLE exercises IS 'Ejercicios prácticos para cada lección';
COMMENT ON TABLE student_progress IS 'Seguimiento del progreso de estudiantes en cada lección';
