<?php
// Boostore.pro AI Manager v2 — shared page footer
/** @var BaseModule $module */
$moduleLabels = $module->labels();
$i18nJson = json_encode(bs_i18n_data($moduleLabels), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
$labelsJson = json_encode($moduleLabels, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
?>
  </div>
  <div class="site-footer">
    <strong>Boostore.pro</strong> AI Manager v2.0 &nbsp;|&nbsp; <?= date('Y-m-d H:i:s') ?>
    &nbsp;|&nbsp; <a href="https://boostore.pro/ru/docs/api-integration/#hotengine-CommerceAPI" target="_blank" data-i18n="api_docs">API Docs</a>
    &nbsp;|&nbsp; <a href="../index.php" data-i18n="home">🏠 Главная</a>
  </div>
</div>
<script>
window.BS_I18N = <?= $i18nJson ?>;
window.BS_MODULE_LABELS = <?= $labelsJson ?>;
window.BS_SITE = <?= json_encode($module->site(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
window.BS_BASE_DIR = <?= json_encode($module->store()->relativePath($module->store()->baseDir) ?: $module->store()->baseDir, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>
<script src="assets/js/app.js"></script>
</body>
</html>
