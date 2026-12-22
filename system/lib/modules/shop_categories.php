<?php
// Boostore.pro AI Manager v2 — product categories module

class CategoriesModule extends TaxonomyModule
{
    public static function settingsDefinitions(): array
    {
        return self::taxonomySettingsDefinitions(self::taxonomyFlagDefs());
    }

    public function prefix(): string { return 'category'; }
    public function collectionKey(): string { return 'categories'; }
}
