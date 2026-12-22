<?php
// Boostore.pro AI Manager v2 — product producers module

class ProducersModule extends TaxonomyModule
{
    public static function settingsDefinitions(): array
    {
        return self::taxonomySettingsDefinitions(self::taxonomyFlagDefs());
    }

    public function prefix(): string { return 'producer'; }
    public function collectionKey(): string { return 'producers'; }
}
