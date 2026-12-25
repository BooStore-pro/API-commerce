<?php
// Boostore.pro AI Manager v2 — control center page
/** @var array $modules */
/** @var array $moduleSites */
/** @var array $allDomains */
/** @var string $activeSite */
/** @var callable $firstDomainForModule */
/** @var string $i18nJson */
/** @var string $pageTitle */
$aiDomain = $activeSite !== '' ? $activeSite : (string)($allDomains[0] ?? 'site.boostore.pro');
$aiBase = 'https://' . $aiDomain . '/api/commerce/';
$aiSyncUrl = 'sync.php?site=' . urlencode($aiDomain);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="system/assets/css/app.css">
</head>
<body>
<div class="wrap">
  <div class="index-header">
    <h1 data-i18n="index_title">⚙ Центр управления</h1>
    <p data-i18n="index_subtitle">Импорт и экспорт данных через API Boostore.pro</p>
    <div class="badges">
      <span class="badge">📡 Commerce API</span>
      <span class="badge ok">v2.0</span>
      <select id="lang_switcher" class="lang-switcher">
        <option value="ru" data-i18n="lang_ru">Русский</option>
        <option value="en" data-i18n="lang_en">English</option>
        <option value="ua" data-i18n="lang_ua">Українська</option>
        <option value="pl" data-i18n="lang_pl">Polski</option>
        <option value="de" data-i18n="lang_de">Deutsch</option>
        <option value="fr" data-i18n="lang_fr">Français</option>
        <option value="es" data-i18n="lang_es">Español</option>
        <option value="uz" data-i18n="lang_uz">O‘zbekcha</option>
      </select>
    </div>
  </div>

  <div class="panel" style="text-align:center">
    <h3 data-i18n="site_selection">🎯 ВЫБОР САЙТА</h3>
    <?php if (!empty($_GET['global_key_saved'])): ?>
      <div class="success-msg">✓ Единый ключ полного доступа сохранён для всех разделов сайта.</div>
    <?php endif; ?>
    <?php if (!empty($allDomains)): ?>
      <form method="get" action="index.php">
        <select name="site" class="site-select" data-index-switcher style="width:100%">
          <option value="" data-i18n="select_domain">— выберите домен —</option>
          <?php foreach ($allDomains as $d): ?>
            <option value="<?= e($d) ?>"<?= $activeSite === $d ? ' selected' : '' ?>><?= e($d) ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    <?php else: ?>
      <p style="color:#888" data-i18n="no_sites">Нет настроенных сайтов</p>
    <?php endif; ?>
    <?php if (!empty($allDomains)): ?>
    <div style="margin-top:14px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
      <a class="btn btn-success" href="system/sync.php?site=<?= urlencode($aiDomain) ?>" data-i18n="sync_nav">🔄 Все данные</a>
      <a class="btn" href="system/styles.php?site=<?= urlencode($aiDomain) ?>">🎨 CSS-стиль сайта</a>
    </div>
    <?php endif; ?>
  </div>

  <div class="module-grid">
    <?php foreach ($modules as $key => $desc):
      $domain = $firstDomainForModule($key);
      $url = 'system/' . $desc['route'] . '?site=' . urlencode($domain);
    ?>
    <div class="module-card" style="--accent:<?= e($desc['color'] ?? '#00d4ff') ?>">
      <div class="module-icon"><?= e($desc['icon'] ?? '📦') ?></div>
      <h2 data-i18n="mod_<?= e($key) ?>_title"><?= e($key) ?></h2>
      <p data-i18n="mod_<?= e($key) ?>_desc"><?= e($key) ?></p>
      <a href="<?= e($url) ?>" class="btn"><span data-i18n="go_to">📥 Перейти</span> <span>→</span></a>
    </div>
    <?php endforeach; ?>
  </div>

  <details class="panel ai-help" id="ai-instructions">
    <summary>🤖 Инструкции для работы с AI</summary>
    <div class="ai-help-body">
    <p class="ai-lead">Ниже — что именно передать AI-агенту (или человеку), чтобы он получал и отправлял данные сайта <strong><?= e($aiDomain) ?></strong> через Commerce API на лету, а также как сделать то же самое через веб-интерфейс этого скрипта.</p>

      <div class="ai-card">
        <div class="ai-card-title">📄 Как ИИ-агенту править готовые локальные файлы</div>
        <ul class="ai-steps" style="margin-bottom:8px">
          <li>Каждая запись раздела хранится в отдельном HTML-файле. В начале файла идут мета-теги <code>&lt;meta name="..." content="..."&gt;</code> — это поля записи (<code>id</code>, <code>slug</code>, <code>language</code>, <code>status</code>, SEO и другие). Их нельзя удалять и переименовывать.</li>
          <li>После мета-тегов идёт содержимое записи. В статьях и других материалах используются комментарии-разделители <code>&lt;!-- CONTENT SEPARATOR BELOW --&gt;</code> и <code>&lt;!-- MAIN CONTENT --&gt;</code>; текст после них — HTML-контент, который нужно редактировать, сохраняя разметку.</li>
          <li>Для удаления записи добавьте <code>&lt;meta name="delete" content="true"&gt;</code> и сохраните <code>id</code>. CSS-файл <code>style.css</code> содержит обычный CSS без HTML-обёрток.</li>
          <li>Задача ИИ: сохранять кодировку UTF-8, не удалять мета-теги и разделители, менять только нужные поля или контент и возвращать файл целиком в исходном формате.</li>
        </ul>
        <pre><code>&lt;meta name="title" content="..." /&gt;
&lt;meta name="slug" content="..." /&gt;
&lt;!-- CONTENT SEPARATOR BELOW --&gt;
...текст статьи...
&lt;!-- MAIN CONTENT --&gt;
...</code></pre>
      </div>

    <details class="ai-section ai-subdetails">
      <summary>1. Вариант через веб-интерфейс скрипта (без агента)</summary>
      <ol class="ai-steps">
        <li>Вверху выберите <strong>домен сайта</strong>, затем нужный раздел (Статьи, Страницы, Блоки, Товары, Категории магазина, Производители, Коллекции, <strong>Категории каталога статей</strong>, <strong>Стили сайта (CSS)</strong>, Отзывы). Для всех разделов сразу используйте кнопку <strong>🔄 Все данные</strong> (<a href="<?= e($aiSyncUrl) ?>">system/<?= e($aiSyncUrl) ?></a>).</li>
        <li>В разделе «⚙ Конфигурация» укажите <strong>Ключ доступа (Consumer Secret)</strong>, категории/фильтры, папки, исправления по эталону, даты, статусы и лимит пакета. Нажмите <strong>Сохранить конфигурацию</strong>.</li>
        <li><strong>Скачивание:</strong> «📥 СКАЧАТЬ» → при необходимости фильтры (язык, поиск по slug, ID, категории, даты) → «📥 СКАЧАТЬ». Файлы сохраняются в папке сайта внутри папки скрипта: <code>&lt;домен&gt;/&lt;раздел&gt;/</code> в формате <code>{id}-{name}-{lang}.html</code>.</li>
        <li><strong>Отправка:</strong> отредактируйте HTML-файлы (мета-теги и контент), затем «📤 ОТПРАВИТЬ» → фильтр / язык / batch / режим (<em>добавление+обновление</em>, <em>только новые</em>, <em>только обновление</em>) → «➡ ДАЛЕЕ» → отметьте файлы → «📤 ЭКСПОРТИРОВАТЬ ВЫДЕЛЕННЫЕ». Для проверки без запросов используйте <strong>Dry run</strong>.</li>
        <li><strong>Полная отправка всех данных:</strong> <a href="<?= e($aiSyncUrl) ?>">🔄 Все данные</a> → выберите разделы → режим экспорта (<em>all / insert / update</em>) → «📤 ОТПРАВИТЬ ВСЕ». Настройки каждого раздела (даты, статусы, фиксы, категории, лимит пакета) применяются автоматически; файлы отправляются пачками.</li>
        <li>В «Все данные» также есть <strong>«📥 СКАЧАТЬ ВСЕ»</strong> — последовательно скачивает все страницы API по выбранным разделам с учётом настроек импорта.</li>
        <li>Для <strong>CSS-стиля сайта</strong> откройте раздел <a href="system/styles.php?site=<?= urlencode($aiDomain) ?>">🎨 Стили сайта (CSS)</a>: «📥 СКАЧАТЬ CSS» сохраняет файл в папке сайта: <code>&lt;домен&gt;/style.css</code> (тот же CSS из «Редактора дизайна → CSS стили»), отредактируйте файл и нажмите «📤 ОТПРАВИТЬ CSS».</li>
      </ol>
    </details>

    <details class="ai-section ai-subdetails">
      <summary>2. Вариант напрямую из любого AI-агента (Commerce API на лету)</summary>
      <p>Агенту достаточно передать <strong>base URL</strong>, <strong>API-ключ</strong> и <strong>краткую схему</strong> ниже. Все запросы — JSON по HTTPS.</p>

      <div class="ai-grid">
        <div class="ai-card">
          <div class="ai-card-title">🔗 Base URL и авторизация</div>
          <pre><code>Base URL: <?= e($aiBase) ?>
Header:   Authorization: Bearer ВАШ_КЛЮЧ
Content-Type: application/json
(или параметр запроса: ?consumer_secret=ВАШ_КЛЮЧ)</code></pre>
          <p class="ai-note">Ключ создаётся в админке сайта: <strong>Настройка → Магазин → Доступ к статистике продаж</strong> (блок «Commerce API KEY»). В этом скрипте ключ хранится в настройках соответствующего раздела (<code>_setting_*.inc</code> в папке скрипта, поле <code>key</code>).</p>
        </div>
        <div class="ai-card">
          <div class="ai-card-title">🔑 Типы ключей (дайте агенту нужный)</div>
          <table class="ai-table">
            <tr><th>Тип</th><th>Что разрешено</th></tr>
            <tr><td>1</td><td>Полный доступ (чтение + запись всего)</td></tr>
            <tr><td>2</td><td>Только чтение всех данных</td></tr>
            <tr><td>3</td><td>Чтение товаров, категорий, производителей, коллекций</td></tr>
            <tr><td>4</td><td>Чтение всего + запись товаров, категорий магазина, производителей, коллекций</td></tr>
            <tr><td>5 / 6</td><td>Чтение заказов / управление заказами</td></tr>
            <tr><td>7</td><td>Чтение всего + запись статей блога (<code>/blog/articles</code>)</td></tr>
            <tr><td>8</td><td>Чтение всего + запись страниц (<code>/pages</code>)</td></tr>
            <tr><td>9</td><td>Чтение всего + запись блоков/меню (<code>/blocks</code>)</td></tr>
            <tr><td>10</td><td>Чтение всего + запись отзывов/комментариев (<code>/comments</code>)</td></tr>
            <tr><td>11</td><td>Чтение всего + запись категорий каталога статей (<code>/blog/categories</code>)</td></tr>
            <tr><td>12</td><td>Чтение всего + запись CSS-стилей сайта (<code>/styles</code>)</td></tr>
          </table>
        </div>
      </div>

      <div class="ai-card">
        <div class="ai-card-title">📚 Ресурсы API (эндпоинты)</div>
        <table class="ai-table">
          <tr><th>Раздел</th><th>Эндпоинты</th><th>Поля / документация</th></tr>
          <tr><td>Статьи блога</td><td><code>/blog/articles</code>, <code>/blog/articles/{id}</code>, <code>/blog/articles/slug/{slug}</code></td><td>title, slug, language, category_id, description, short_description, meta_title, tags, status, datestamp; <a href="https://boostore.pro/ru/docs/api-integration/#api-blog-articles" target="_blank">#api-blog-articles</a></td></tr>
          <tr><td>Категории каталога статей</td><td><code>/blog/categories</code>, <code>/blog/categories/{id}</code>, <code>/blog/categories/name/{name}</code>, <code>/blog/categories/slug/{slug}</code></td><td>category_name (slug), category_title, category_parent_id (или category_parent_name="main"), category_lang, category_visible (0 показ / 1 скрыть), category_text, category_image, category_onpage; <a href="https://boostore.pro/ru/docs/api-integration/#api-blog-categories" target="_blank">#api-blog-categories</a></td></tr>
          <tr><td>Товары</td><td><code>/products</code>, <code>/products/{id}</code>, <code>/products/sku/{sku}</code></td><td>title, slug, sku, price, regular_price, stock_status, stock_quantity, categories, producer, images, attributes, variations, status; <a href="https://boostore.pro/ru/docs/api-integration/#api-products" target="_blank">#api-products</a></td></tr>
          <tr><td>Категории магазина</td><td><code>/products/categories</code>, <code>/products/categories/{id}</code>, <code>/products/categories/name/{name}</code></td><td>category_name, category_title, category_parent_id, category_lang, category_visible, category_text, category_image; <a href="https://boostore.pro/ru/docs/api-integration/#api-categories" target="_blank">#api-categories</a></td></tr>
          <tr><td>Производители / Коллекции</td><td><code>/products/producers</code>, <code>/products/collections</code></td><td>аналогично категориям магазина, префиксы <code>producer_*</code> / <code>collection_*</code></td></tr>
          <tr><td>Страницы</td><td><code>/pages</code>, <code>/pages/{id}</code>, <code>/pages/slug/{slug}</code></td><td>title, slug, language, description, meta_*, status, show, datestamp; <a href="https://boostore.pro/ru/docs/api-integration/#api-pages" target="_blank">#api-pages</a></td></tr>
          <tr><td>Блоки/Меню</td><td><code>/blocks</code>, <code>/blocks/{id}</code>, <code>/blocks/slug/{slug}</code></td><td>name, title, language, description, position, show, show_on_page, script; <a href="https://boostore.pro/ru/docs/api-integration/#api-blocks" target="_blank">#api-blocks</a></td></tr>
          <tr><td>Отзывы/Комментарии</td><td><code>/comments</code>, <code>/comments/{id}</code>, <code>/comments?type=...&amp;page_type=...&amp;page_id=...</code></td><td>type, page_type, page_id, parent_id, author_name, author_email, rating, text, hide; <a href="https://boostore.pro/ru/docs/api-integration/#api-comments" target="_blank">#api-comments</a></td></tr>
          <tr><td>Заказы</td><td><code>/orders</code>, <code>/orders/{id}</code>, <code>/crm_orders/{id}</code></td><td><a href="https://boostore.pro/ru/docs/api-integration/#api-orders" target="_blank">#api-orders</a></td></tr>
          <tr><td>Стили сайта (Design CSS)</td><td><code>/styles</code>, <code>/styles/css</code>, <code>/design/css</code></td><td>GET — JSON с CSS; GET <code>/styles/css</code> — скачать готовый файл <code>style.css</code>; PUT/POST — загрузить CSS (сырой <code>text/css</code> или JSON <code>{"css":"..."}</code>); DELETE — очистить пользовательский CSS; <a href="https://boostore.pro/ru/docs/api-integration/#api-styles" target="_blank">#api-styles</a></td></tr>
        </table>
        <p class="ai-note">Документация: <a href="https://boostore.pro/ru/docs/api-integration/#hotengine-CommerceAPI" target="_blank">https://boostore.pro/ru/docs/api-integration/#hotengine-CommerceAPI</a></p>
      </div>

      <div class="ai-grid">
        <div class="ai-card">
          <div class="ai-card-title">📥 Получение данных (GET)</div>
          <pre><code># Список статей (пагинация)
curl -H "Authorization: Bearer ВАШ_КЛЮЧ" \
  "<?= e($aiBase) ?>blog/articles?per_page=50&amp;page=1&amp;lang=ru"

# Статья по slug
curl -H "Authorization: Bearer ВАШ_КЛЮЧ" \
  "<?= e($aiBase) ?>blog/articles/slug/novaya-statya"

# Категории каталога статей
curl -H "Authorization: Bearer ВАШ_КЛЮЧ" \
  "<?= e($aiBase) ?>blog/categories?per_page=200&amp;orderby=position"

# CSS стиля сайта (файлом)
curl -H "Authorization: Bearer ВАШ_КЛЮЧ" \
  "<?= e($aiBase) ?>styles/css" -o style.css</code></pre>
          <p class="ai-note">Ответ списка содержит <code>page</code>, <code>per_page</code>, <code>total</code>, <code>total_pages</code> и массив записей (<code>articles</code>, <code>categories</code>, <code>products</code>, <code>pages</code>, <code>blocks</code> и т.д.).</p>
        </div>
        <div class="ai-card">
          <div class="ai-card-title">📤 Отправка данных (POST / PUT / DELETE)</div>
          <pre><code># Создать или обновить статью (update_exists = true)
curl -X POST "<?= e($aiBase) ?>blog/articles" \
 -H "Authorization: Bearer ВАШ_КЛЮЧ" \
 -H "Content-Type: application/json" \
 -d '{"articles":[{"title":"Моя статья","slug":"moya-statya","language":"ru","category_id":1,"description":"&lt;p&gt;Текст&lt;/p&gt;","short_description":"Анонс","status":1,"update_exists":true}]}'

# Создать категорию каталога статей
curl -X POST "<?= e($aiBase) ?>blog/categories" \
 -H "Authorization: Bearer ВАШ_КЛЮЧ" \
 -H "Content-Type: application/json" \
 -d '{"categories":[{"category_name":"novosti","category_title":"Новости","category_parent_id":1,"category_lang":"ru","category_visible":0,"category_text":"&lt;p&gt;Описание&lt;/p&gt;","update_exists":true}]}'</code></pre>
          <p class="ai-note"><strong>Правила методов:</strong> <code>GET</code> — чтение; <code>POST</code> — создание (или обновление при <code>update_exists: true</code>); <code>PUT/PATCH/UPDATE</code> — <strong>только обновление</strong> существующих записей; <code>DELETE</code> — удаление по ID/slug/name. В одном запросе можно передавать массив в обёртке: <code>{"articles":[...]}</code>, <code>{"categories":[...]}</code>, <code>{"products":[...]}</code>, <code>{"pages":[...]}</code>, <code>{"blocks":[...]}</code>, <code>{"comments":[...]}</code>. Лимит: до 3000 новых / 5000 обновлений за запрос. Всегда проверяйте ответ: <code>code</code>, <code>results[].errors_global</code>, <code>errors</code>, <code>skipped</code>.</p>
        </div>
      </div>

      <div class="ai-card" id="ai-styles">
        <div class="ai-card-title">🎨 CSS-стиль сайта: скачать и обновить из файла</div>
        <pre><code># Скачать CSS стиля сайта файлом (style.css)
curl -H "Authorization: Bearer ВАШ_КЛЮЧ" \
  "<?= e($aiBase) ?>styles/css" -o style.css

# Получить CSS в JSON
curl -H "Authorization: Bearer ВАШ_КЛЮЧ" \
  "<?= e($aiBase) ?>styles"

# Загрузить CSS из файла — стили сайта обновятся сразу, кеш сбросится
curl -X PUT "<?= e($aiBase) ?>styles" \
  -H "Authorization: Bearer ВАШ_КЛЮЧ" \
  -H "Content-Type: text/css" \
  --data-binary @style.css

# Очистить пользовательский CSS
curl -X DELETE -H "Authorization: Bearer ВАШ_КЛЮЧ" \
  "<?= e($aiBase) ?>styles"</code></pre>
        <p class="ai-note">Алиасы: <code>/design/css</code> и <code>/styles?format=css</code>. Принимается только CSS (без JavaScript и HTML-обёрток), максимум 655350 символов. После сохранения кеш сбрасывается. Для скачивания и записи стилей нужен ключ типа 12 (запись стилей сайта).</p>
      </div>

      <div class="ai-card">
        <div class="ai-card-title">🤖 Готовый текст-промпт: скопируйте и передайте агенту (замените DOMAIN и API_KEY)</div>
        <pre class="ai-prompt"><code>Ты — AI-агент для управления контентом сайта через Boostore.pro Commerce API.

Сайт: DOMAIN
Base URL: https://DOMAIN/api/commerce/
Авторизация: заголовок Authorization: Bearer API_KEY (или ?consumer_secret=API_KEY)
Ключ: API_KEY
Тип ключа: укажи нужный уровень доступа (полный / только чтение / конкретный раздел).
Документация: https://boostore.pro/ru/docs/api-integration/#hotengine-CommerceAPI
Разделы и эндпоинты:
- Статьи: /blog/articles (GET список, GET /{id}, GET /slug/{slug}, POST/PUT/PATCH, DELETE)
- Категории статей: /blog/categories (GET список, GET /{id}, GET /name/{name}, GET /slug/{slug}, POST/PUT/PATCH, DELETE)
- Товары: /products (GET список, GET /{id}, GET /sku/{sku}, POST/PUT/PATCH, DELETE)
- Категории магазина: /products/categories
- Производители: /products/producers
- Коллекции: /products/collections
- Страницы: /pages
- Блоки/меню: /blocks
- Отзывы: /comments (параметры type, page_type, page_id)
- Заказы: /orders
- Стили сайта: /styles (GET JSON {css}), GET /styles/css — скачать CSS-файл text/css, PUT/POST — отправить CSS или файл, DELETE — очистить CSS

Правила работы:
1. Сначала GET с per_page/page (учитывай total_pages), затем изменяй данные.
2. Отправка: POST для создания/обновления (update_exists:true для обновления существующих), PUT/PATCH только для обновления, DELETE для удаления. Массовые операции — массив в ключе ресурса (articles/categories/products/pages/blocks/comments), до 3000 новых / 5000 обновлений за запрос.
3. Для категорий статей обязательны category_name (slug) и category_lang; родитель — category_parent_id или category_parent_name:"main" + category_lang.
4. Всегда проверяй HTTP-код и поля code/errors_global/errors/skipped в ответе. Не повторяй запрос при 429 (лимит), подожди.
5. Не используй ключ в публичных местах; работай только с сайтом DOMAIN.
6. Если нужных полей нет в этом сообщении — открой документацию по ссылке выше или локальные инструкции index.php#ai-instructions в папке скрипта.

Задача пользователя: [ОПИШИ ЗАДАЧУ: получить/создать/обновить/удалить ...]</code></pre>
      </div>

      <div class="ai-warning">⚠️ <strong>Безопасность:</strong> ключ даёт доступ к данным сайта — передавайте его агенту только в защищённом канале, используйте минимально необходимый тип ключа и не публикуйте промпт с реальным ключом. Для тестовых отправок используйте <strong>Dry run</strong> в веб-интерфейсе.</div>
    </details>
    </div>
  </details>

  <div class="panel">
    <h3><span data-i18n="connected_sites">🔗 Подключенные сайты</span> <span data-i18n="domains_label">(домены)</span></h3>
    <?php if (empty($allDomains)): ?>
      <p class="muted" data-i18n="no_sites">Нет настроенных сайтов</p>
    <?php else: ?>
    <div class="sites-grid">
      <?php foreach ($allDomains as $siteDomain): $siteDomain = (string)$siteDomain; ?>
      <div class="site-group" style="--accent:#00d4ff">
        <h4 style="justify-content:space-between;flex-wrap:wrap;gap:8px">
          <span>🌐 <a class="domain" href="index.php?site=<?= urlencode($siteDomain) ?>" style="font-size:13px"><?= e($siteDomain) ?></a></span>
          <span style="display:inline-flex;gap:6px;align-items:center">
            <button type="button" class="btn btn-sm" data-global-key-site="<?= e($siteDomain) ?>" title="Указать единый ключ полного доступа для всех разделов сайта" style="padding:3px 8px;font-size:11px">🔑 Единый ключ</button>
            <form method="post" action="index.php" style="display:inline">
              <input type="hidden" name="delete_domain" value="<?= e($siteDomain) ?>">
              <button type="submit" class="key-delete" data-confirm-delete title="Удалить">✕</button>
            </form>
          </span>
        </h4>
        <ul class="site-list">
          <?php foreach ($modules as $key => $desc):
            $sites = $moduleSites[$key] ?? [];
            if (!isset($sites[$siteDomain])) continue;
            $cfg = $sites[$siteDomain];
          ?>
          <li>
            <a class="domain" href="system/<?= e($desc['route']) ?>?site=<?= urlencode($siteDomain) ?>" style="font-family:inherit;display:inline-flex;align-items:center;gap:6px;word-break:normal"><?= e($desc['icon'] ?? '') ?> <span data-i18n="mod_<?= e($key) ?>_title"><?= e($key) ?></span></a>
            <span class="key-status <?= empty($cfg['key']) ? 'missing' : 'ok' ?>">
              <?= empty($cfg['key']) ? '<span data-i18n="no_key">✕ нет ключа</span>' : '<span data-i18n="has_key">✓ ключ есть</span>' ?>
            </span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="panel" style="text-align:center">
    <h3>➕ <span data-i18n="add_site">Добавить сайт</span></h3>
    <form method="post" action="index.php" class="add-site-form">
      <input type="text" name="new_domain" placeholder="site.com или https://site.com" required>
      <input type="text" name="new_domain_key" placeholder="API-ключ полного доступа (необязательно)" autocomplete="off">
      <button type="submit" class="btn btn-primary">➕ <span data-i18n="add_site">Добавить сайт</span></button>
    </form>
  </div>

  <div class="site-footer">
    <strong>Boostore.pro</strong> AI Manager v2.0 &nbsp;|&nbsp; <?= date('Y-m-d H:i:s') ?>
    &nbsp;|&nbsp; <a href="https://boostore.pro/ru/docs/api-integration/#hotengine-CommerceAPI" target="_blank" data-i18n="api_docs">API Docs</a>
  </div>
</div>
<script>
document.querySelectorAll('[data-global-key-site]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var domain = btn.getAttribute('data-global-key-site');
    var key = prompt('Введите API-ключ полного доступа для сайта ' + domain);
    if (!key) return;
    var form = document.createElement('form');
    form.method = 'post';
    form.action = 'index.php';
    [['global_key_action', '1'], ['global_site', domain], ['global_key', key.trim()]].forEach(function (pair) {
      var inp = document.createElement('input');
      inp.type = 'hidden';
      inp.name = pair[0];
      inp.value = pair[1];
      form.appendChild(inp);
    });
    document.body.appendChild(form);
    form.submit();
  });
});
</script>
<script>
window.BS_I18N = <?= $i18nJson ?>;
window.BS_MODULE_LABELS = {};
window.BS_SITE = '';
</script>
<script src="system/assets/js/app.js"></script>
</body>
</html>