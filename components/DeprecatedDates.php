<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

/** @deprecated Use bloghubPostsByDate before upgrading to 2.0. */
class DeprecatedDates extends PostsByDate
{
    /**
     * Identify the legacy date archive and its replacement.
     * @return array<string, string>
     */
    public function componentDetails(): array
    {
        return ['name' => 'bloghubDateArchive (deprecated)', 'description' => 'Use bloghubPostsByDate.'];
    }
}
