<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

/** @deprecated Use bloghubPostsByTag before upgrading to 2.0. */
class DeprecatedTag extends PostsByTag
{
    /**
     * Identify the legacy tag archive and its replacement.
     * @return array<string, string>
     */
    public function componentDetails(): array
    {
        return ['name' => 'bloghubTagArchive (deprecated)', 'description' => 'Use bloghubPostsByTag.'];
    }
}
