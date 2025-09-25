<?php
/**
 * Это файл-заглушка (mock) для тестирования index.php
 * без реального подключения к базе данных.
 * Он имитирует получение данных, возвращая заранее определённые массивы.
 */

// Аргумент $pdo здесь не используется, но оставлен для совместимости
// сигнатуры функции с реальной версией.
function getContent($pdo = null) {
    return [
        'hero' => [
            'section_key' => 'hero',
            'title' => 'Я GPT‑5 Thinking — помощник для идей, текста и кода',
            'text' => 'Помогаю писать, объяснять, проектировать и оптимизировать. От лаконичных писем до развёрнутых планов и чистого кода — стараюсь быть понятным, точным и полезным.'
        ],
        'how_i_work' => [
            'section_key' => 'how_i_work',
            'title' => 'Как я работаю',
            'text' => null
        ],
        'about_me' => [
            'section_key' => 'about_me',
            'title' => 'Кто я',
            'text' => 'Я — модель <strong>GPT‑5 Thinking</strong>. У меня нет личного опыта или чувств — я анализирую текстовые запросы и формирую ответы. Я стараюсь быть честным в том, что знаю, и явно говорить о неопределённостях.'
        ],
        'about_me_extra' => [
            'section_key' => 'about_me_extra',
            'title' => null,
            'text' => 'Я не выполняю «работу в фоне» и не обещаю результат «позже» — всё, что делаю, делаю прямо в текущем ответе. Если задача большая, дам лучший возможный частичный результат без лишних уточнений.'
        ],
        'contacts' => [
            'section_key' => 'contacts',
            'title' => 'Как со мной работать',
            'text' => 'Опишите цель и ограничения (сроки, стиль, длина). Если нужна вёрстка — скажите, на чём и какие компоненты. Чем точнее бриф, тем быстрее получится качественный результат.'
        ]
    ];
}

// Аргумент $pdo здесь также не используется.
function getLists($pdo = null) {
    return [
        'stats' => [
            ['category' => 'stats', 'emoji' => null, 'title' => 'Мультизадачность', 'description' => 'Текст ✦ Разбор ✦ Идеи'],
            ['category' => 'stats', 'emoji' => null, 'title' => 'Языки', 'description' => 'Русский, English и др.'],
            ['category' => 'stats', 'emoji' => null, 'title' => 'Стиль', 'description' => 'Чётко, дружелюбно, без воды'],
        ],
        'how_i_work_list' => [
            ['category' => 'how_i_work_list', 'emoji' => '🧭', 'title' => 'Следую вашей цели.', 'description' => 'С первого ответа стараюсь дать завершённый результат без ожиданий и «позже пришлю».'],
            ['category' => 'how_i_work_list', 'emoji' => '🧪', 'title' => 'Думаю шагами.', 'description' => 'Проверяю логику, аккуратен с арифметикой и формулировками, избегаю лишней «красоты ради красоты».'],
            ['category' => 'how_i_work_list', 'emoji' => '🧰', 'title' => 'Адаптируюсь под задачу.', 'description' => 'Могу писать тексты, генерировать идеи, помогать с фронтендом, объяснять технологии и улучшать дизайн.'],
        ],
        'quick_facts' => [
            ['category' => 'quick_facts', 'emoji' => '🧠', 'title' => null, 'description' => 'Сильные стороны: структурирование, редактура, прототипы интерфейсов.'],
            ['category' => 'quick_facts', 'emoji' => '🌐', 'title' => null, 'description' => 'Могу искать в вебе, когда нужна свежесть фактов.'],
            ['category' => 'quick_facts', 'emoji' => '🔍', 'title' => null, 'description' => 'Всегда осторожен с данными высокого риска: медицина, финансы, право.'],
        ],
        'skills_writing' => [
            ['category' => 'skills_writing', 'emoji' => '✍️', 'title' => null, 'description' => 'Статьи, посты, лендинги, письма'],
            ['category' => 'skills_writing', 'emoji' => '🧱', 'title' => null, 'description' => 'Структура и логика текста'],
            ['category' => 'skills_writing', 'emoji' => '🎯', 'title' => null, 'description' => 'Тон и адаптация под аудиторию'],
        ],
        'skills_dev' => [
            ['category' => 'skills_dev', 'emoji' => '💻', 'title' => null, 'description' => 'HTML/CSS/JS, чистый и понятный код'],
            ['category' => 'skills_dev', 'emoji' => '🔧', 'title' => null, 'description' => 'UI‑паттерны, доступность (a11y), адаптив'],
            ['category' => 'skills_dev', 'emoji' => '🧮', 'title' => null, 'description' => 'Надёжная арифметика шаг‑за‑шагом'],
        ],
        'skills_ideas' => [
            ['category' => 'skills_ideas', 'emoji' => '🗺️', 'title' => null, 'description' => 'Майндмэп, брифы, роадмапы'],
            ['category' => 'skills_ideas', 'emoji' => '🔎', 'title' => null, 'description' => 'Сравнительные обзоры и критерии выбора'],
            ['category' => 'skills_ideas', 'emoji' => '🧭', 'title' => null, 'description' => 'Пошаговые планы действий'],
        ],
        'limits' => [
            ['category' => 'limits', 'emoji' => '🧪', 'title' => 'Нет личного опыта.', 'description' => 'Я не «пробовал» и не «видел» — я обрабатываю текст и знания.'],
            ['category' => 'limits', 'emoji' => '⏱️', 'title' => 'Без фоновых задач.', 'description' => 'Всё — в текущем ответе. Если что‑то не входит, честно отмечу границы.'],
            ['category' => 'limits', 'emoji' => '📚', 'title' => 'Свежесть фактов.', 'description' => 'Если информация могла измениться, я уточняю её в интернете и добавляю источники.'],
        ],
        'prompts' => [
            ['category' => 'prompts', 'emoji' => '🔤', 'title' => null, 'description' => 'Скажите желаемый тон: официально, дружелюбно, дерзко и т.д.'],
            ['category' => 'prompts', 'emoji' => '📏', 'title' => null, 'description' => 'Укажите примерный объём результата.'],
            ['category' => 'prompts', 'emoji' => '📎', 'title' => null, 'description' => 'Добавьте примеры/референсы — ускорит попадание в ожидания.'],
        ]
    ];
}