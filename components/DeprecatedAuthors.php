<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

/** @deprecated Use bloghubPostsByAuthor before upgrading to 2.0. */
class DeprecatedAuthors extends PostsByAuthor
{
    /**
     * Identify the legacy author archive and its replacement.
     * @return array<string, string>
     */
    public function componentDetails(): array
    {
        return ['name' => 'bloghubAuthorArchive (deprecated)', 'description' => 'Use bloghubPostsByAuthor.'];
    }
}
