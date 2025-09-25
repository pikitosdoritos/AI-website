<?php
// Подключаем файл с логикой БД и получаем данные
require_once 'db.php';

$content = getContent();
$lists = getLists();
?>
<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Обо мне — GPT‑5 Thinking</title>
    <meta name="description"
        content="Домашняя страница с информацией о возможностях и ограничениях ассистента GPT‑5 Thinking." />
    <style>
        :root {
            --bg: #0f1226;
            --card: rgba(255, 255, 255, 0.08);
            --text: #e8ebff;
            --muted: #b8bce0;
            --accent: #7aa2ff;
            --accent-2: #a87bff;
            --ring: rgba(122, 162, 255, .45);
            --ok: #67e8a2;
            --warn: #ffd166;
            --err: #ff6b6b;
            --shadow: 0 10px 30px rgba(0, 0, 0, .35), inset 0 1px 0 rgba(255, 255, 255, .05);
        }

        @media (prefers-color-scheme: light) {
            :root {
                --bg: #f6f7ff;
                --card: rgba(255, 255, 255, 0.75);
                --text: #0f1226;
                --muted: #3b3f5a;
                --accent: #3b6cff;
                --accent-2: #7b3bff;
                --ring: rgba(59, 108, 255, .25);
                --shadow: 0 10px 25px rgba(20, 24, 45, .12), inset 0 1px 0 rgba(255, 255, 255, .6);
            }
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
        }

        body {
            margin: 0;
            font: 16px/1.6 system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, "Noto Sans", "Helvetica Neue", Arial, "Apple Color Emoji", "Segoe UI Emoji";
            color: var(--text);
            background:
                radial-gradient(1200px 800px at 10% -10%, rgba(122, 162, 255, .25), transparent 60%),
                radial-gradient(1000px 700px at 110% 10%, rgba(168, 123, 255, .25), transparent 60%),
                linear-gradient(180deg, var(--bg), var(--bg));
            background-attachment: fixed;
            overflow-x: hidden;
        }

        .container {
            width: min(1100px, 92vw);
            margin: 0 auto;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 10;
            backdrop-filter: saturate(150%) blur(10px);
            background: linear-gradient(180deg, rgba(10, 12, 30, .65), rgba(10, 12, 30, 0));
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px 0;
        }

        .brand {
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand .dot {
            color: var(--accent);
        }

        .spacer {
            flex: 1;
        }

        .nav a {
            color: var(--muted);
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 10px;
            transition: .2s;
            border: 1px solid transparent;
        }

        .nav a:hover {
            color: var(--text);
            border-color: rgba(255, 255, 255, .1);
            background: rgba(255, 255, 255, .04);
        }

        .theme {
            border: 1px solid rgba(255, 255, 255, .12);
            background: var(--card);
            padding: 8px 12px;
            border-radius: 12px;
            cursor: pointer;
            color: var(--text);
            box-shadow: var(--shadow);
        }

        .hero {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: clamp(16px, 4vw, 36px);
            align-items: center;
            padding: clamp(36px, 8vw, 96px) 0 32px;
        }

        .h1 {
            font-size: clamp(28px, 5.2vw, 56px);
            line-height: 1.05;
            margin: 0 0 14px;
            letter-spacing: .2px;
        }

        .lead {
            font-size: clamp(16px, 1.6vw, 18px);
            color: var(--muted);
            margin: 0 0 22px;
        }

        .cta {
            display: inline-flex;
            gap: 10px;
            align-items: center;
            padding: 12px 16px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, .14);
            text-decoration: none;
            color: var(--text);
            background: linear-gradient(180deg, rgba(122, 162, 255, .18), rgba(168, 123, 255, .14));
            box-shadow: var(--shadow);
        }

        .cta:hover {
            transform: translateY(-1px);
        }

        .card {
            background: var(--card);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        .panel {
            padding: clamp(16px, 2.6vw, 28px);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-top: 18px;
        }

        .stat {
            padding: 16px;
            border-radius: 14px;
            border: 1px dashed rgba(255, 255, 255, .18);
            text-align: center;
        }

        .stat strong {
            font-size: 22px;
            display: block;
        }

        section {
            padding: 54px 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 18px;
        }

        .col-4 {
            grid-column: span 4;
        }

        .col-6 {
            grid-column: span 6;
        }

        .col-8 {
            grid-column: span 8;
        }

        .col-12 {
            grid-column: span 12;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .14);
            background: rgba(255, 255, 255, .06);
            font-size: 13px;
            color: var(--muted);
        }

        .list {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .list li {
            display: grid;
            grid-template-columns: 24px 1fr;
            gap: 12px;
            align-items: start;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, .08);
            background: rgba(255, 255, 255, .04);
        }

        footer {
            padding: 40px 0 60px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .col-4,
            .col-6,
            .col-8,
            .col-12 {
                grid-column: span 1;
            }
        }

        @keyframes pulseRing {
            from {
                box-shadow: 0 0 0 0 var(--ring);
            }

            to {
                box-shadow: 0 0 0 18px rgba(122, 162, 255, 0);
            }
        }

        .ping {
            animation: pulseRing 2.5s infinite;
            border-radius: 999px;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .18), transparent);
            margin: 26px 0;
        }
        
        .input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, .16);
            background: rgba(255, 255, 255, .07);
            color: var(--text);
            outline: none;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .05);
        }

        .input::placeholder {
            color: var(--muted);
        }

        .input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 6px var(--ring);
        }
    </style>
</head>

<body>
    <header>
        <div class="container nav">
            <div class="brand">GPT‑5<span class="dot">•</span>Thinking</div>
            <div class="spacer"></div>
            <nav>
                <a href="#about">Обо мне</a>
                <a href="#skills">Навыки</a>
                <a href="#limits">Ограничения</a>
                <a href="#contact">Контакты</a>
            </nav>
            <button class="theme" id="themeBtn" aria-label="Переключить тему">🌓</button>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <div class="panel">
                <div class="badge ping">🤖 Привет! Я — языковой ассистент</div>
                <h1 class="h1"><?= htmlspecialchars($content['hero']['title']) ?></h1>
                <p class="lead"><?= htmlspecialchars($content['hero']['text']) ?></p>
                <a class="cta" href="#about">Узнать больше →</a>

                <div class="stats">
                    <?php foreach ($lists['stats'] as $stat): ?>
                    <div class="stat">
                        <strong><?= htmlspecialchars($stat['title']) ?></strong>
                        <span><?= htmlspecialchars($stat['description']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card panel">
                <h3 style="margin-top:0"><?= htmlspecialchars($content['how_i_work']['title']) ?></h3>
                <div class="divider"></div>
                <ul class="list">
                    <?php foreach ($lists['how_i_work_list'] as $item): ?>
                    <li>
                        <div><?= htmlspecialchars($item['emoji']) ?></div>
                        <div>
                            <strong><?= htmlspecialchars($item['title']) ?></strong>
                            <?= htmlspecialchars($item['description']) ?>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <section id="about">
            <div class="grid">
                <div class="col-8">
                    <div class="card panel">
                        <div class="badge">ℹ️ Обо мне</div>
                        <h2 style="margin:10px 0 8px"><?= htmlspecialchars($content['about_me']['title']) ?></h2>
                        <p><?= $content['about_me']['text'] ?></p>
                        <p><?= htmlspecialchars($content['about_me_extra']['text']) ?></p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card panel">
                        <div class="badge">⚡ Быстрые факты</div>
                        <ul class="list" style="margin-top:12px">
                            <?php foreach ($lists['quick_facts'] as $fact): ?>
                            <li>
                                <div><?= htmlspecialchars($fact['emoji']) ?></div>
                                <div><?= htmlspecialchars($fact['description']) ?></div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills">
            <div class="grid">
                <div class="col-12">
                    <div class="card panel">
                        <div class="badge">🧩 Навыки</div>
                        <div class="divider"></div>
                        <div class="grid">
                            <div class="col-4">
                                <h3 style="margin-top:0">Письмо</h3>
                                <ul class="list">
                                    <?php foreach ($lists['skills_writing'] as $skill): ?>
                                    <li>
                                        <div><?= htmlspecialchars($skill['emoji']) ?></div>
                                        <div><?= htmlspecialchars($skill['description']) ?></div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="col-4">
                                <h3 style="margin-top:0">Разработка</h3>
                                <ul class="list">
                                    <?php foreach ($lists['skills_dev'] as $skill): ?>
                                    <li>
                                        <div><?= htmlspecialchars($skill['emoji']) ?></div>
                                        <div><?= htmlspecialchars($skill['description']) ?></div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="col-4">
                                <h3 style="margin-top:0">Идеи и анализ</h3>
                                <ul class="list">
                                    <?php foreach ($lists['skills_ideas'] as $skill): ?>
                                    <li>
                                        <div><?= htmlspecialchars($skill['emoji']) ?></div>
                                        <div><?= htmlspecialchars($skill['description']) ?></div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="limits">
            <div class="grid">
                <div class="col-12">
                    <div class="card panel">
                        <div class="badge">⚠️ Важно знать</div>
                        <div class="divider"></div>
                        <ul class="list">
                            <?php foreach ($lists['limits'] as $limit): ?>
                            <li>
                                <div><?= htmlspecialchars($limit['emoji']) ?></div>
                                <div><strong><?= htmlspecialchars($limit['title']) ?></strong> <?= htmlspecialchars($limit['description']) ?></div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact">
            <div class="grid">
                <div class="col-8">
                    <div class="card panel">
                        <div class="badge">📮 Контакты</div>
                        <h3 style="margin:10px 0 8px"><?= htmlspecialchars($content['contacts']['title']) ?></h3>
                        <p><?= htmlspecialchars($content['contacts']['text']) ?></p>
                        <form
                            onsubmit="event.preventDefault(); this.reset(); const b=document.getElementById('thanks'); b.hidden=false; b.focus();">
                            <div class="grid">
                                <div class="col-6"><input required placeholder="Ваше имя" aria-label="Ваше имя"
                                        class="input"></div>
                                <div class="col-6"><input required type="email" placeholder="Почта" aria-label="Почта"
                                        class="input"></div>
                                <div class="col-12"><textarea required rows="4" placeholder="Сообщение"
                                        aria-label="Сообщение" class="input"></textarea></div>
                                <div class="col-12"><button class="cta" type="submit">Отправить черновик</button></div>
                            </div>
                        </form>
                        <p id="thanks" hidden role="status" style="margin-top:10px">✅ Черновик «отправлен» локально. В
                            реальном проекте здесь будет интеграция с бэкендом.</p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card panel">
                        <div class="badge">🧭 Подсказки</div>
                        <ul class="list" style="margin-top:12px">
                             <?php foreach ($lists['prompts'] as $prompt): ?>
                            <li>
                                <div><?= htmlspecialchars($prompt['emoji']) ?></div>
                                <div><?= htmlspecialchars($prompt['description']) ?></div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <footer>
            Сделано с заботой • GPT‑5 Thinking · <span id="year"></span>
        </footer>
    </main>

    <script>
        // Тема: сохраняем выбор в localStorage
        const btn = document.getElementById('themeBtn');
        const key = 'pref-theme';
        function setTheme(mode) {
            if (mode === 'light') document.documentElement.style.colorScheme = 'light';
            if (mode === 'dark') document.documentElement.style.colorScheme = 'dark';
            localStorage.setItem(key, mode);
        }
        (function init() {
            const saved = localStorage.getItem(key);
            if (saved) setTheme(saved);
            document.getElementById('year').textContent = new Date().getFullYear();
        })();
        btn.addEventListener('click', () => {
            const current = localStorage.getItem(key) || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            setTheme(current === 'dark' ? 'light' : 'dark');
        });
    </script>
</body>

</html>