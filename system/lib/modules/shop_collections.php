<?php
// Boostore.pro AI Manager v2 — product collections module

class CollectionsModule extends TaxonomyModule
{
    public static function settingsDefinitions(): array
    {
        return self::taxonomySettingsDefinitions(self::taxonomyFlagDefs());
    }

    public function prefix(): string { return 'collection'; }
    public function collectionKey(): string { return 'collections'; }
}
