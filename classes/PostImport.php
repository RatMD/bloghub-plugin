<?php declare(strict_types=1);

namespace RatMD\BlogHub\Classes;

use ApplicationException;
use Exception;
use RainLab\Blog\Models\Post;
use RainLab\Blog\Models\PostImport as RainLabPostImport;

class PostImport extends RainLabPostImport
{
    /**
     * 
     * @var null|string
     */
    private ?string $seedMedia = null;

    /**
     * Resolve the theme media directory before importing a post file.
     * @param string $filePath
     * @param array $options
     * @return mixed
     * @throws ApplicationException If the theme's seeds/media directory is missing.
     */
    public function importFile(mixed $filePath, mixed $options = []): mixed
    {
        if ($this->theme_seed) {
            $media = realpath(dirname($filePath, 2).'/media');
            if (!$media || !is_dir($media)) {
                throw new ApplicationException('Missing seeds/media directory.');
            }
            $this->seedMedia = $media;
        }
        try {
            return parent::importFile($filePath, $options);
        } finally {
            $this->seedMedia = null;
        }
    }

    /**
     * Import posts, authors, categories, featured images and theme metadata.
     * @param array $results
     * @param string|null $sessionKey
     * @return void
     * @throws ApplicationException If the category mapping or a seed image is invalid.
     * @throws Exception If a row fails during a theme import.
     */
    public function importData(mixed $results, mixed $sessionKey = null): void
    {
        if (!$results) {
            return;
        }
        $firstRow = reset($results);

        //  Validation
        if ($this->auto_create_categories && !array_key_exists('categories', $firstRow)) {
            throw new ApplicationException('Please specify a match for the Categories column.');
        }

        // Import
        foreach ($results as $row => $data) {
            try {
                if (empty(array_get($data, 'title'))) {
                    $this->logSkipped($row, 'Missing post title');
                    continue;
                }

                if ($this->seedMedia !== null && Post::where('slug', $data['slug'])->exists()) {
                    $this->logSkipped($row, 'Existing post slug.');
                    continue;
                }

                // Find or create
                $post = Post::make();
                if ($this->update_existing) {
                    $post = $this->findDuplicatePost($data) ?: $post;
                }
                $postExists = $post->exists;

                // Set attributes
                $except = ['id', 'categories', 'author_email', 'bloghub_meta'];

                foreach (array_except($data, $except) as $attribute => $value) {
                    if (in_array($attribute, $post->getDates()) && empty($value)) {
                        continue;
                    }
                    if ($attribute == 'featured_image_urls') {
                        $value = is_array($value) ? $value : [$value];
                        $files = [];
                        foreach ($value AS $image) {
                            if (!$image) {
                                continue;
                            }
                            $root = $this->seedMedia ?? realpath(storage_path('app/media'));
                            $path = $this->seedMedia ? basename($image) : ltrim($image, '/');
                            $filePath = $root ? realpath($root.DIRECTORY_SEPARATOR.$path) : false;
                            if (!$filePath || !str_starts_with($filePath, $root.DIRECTORY_SEPARATOR) || !is_file($filePath)) {
                                throw new ApplicationException('Invalid or missing featured image: '.basename($image));
                            }

                            $files[] = (new \System\Models\File)->fromFile(
                                $filePath,
                                basename($image)
                            );
                        }
                        if (!empty($files)) {
                            $post->featured_images = $files;
                        }
                    } else {
                        $post->{$attribute} = isset($value) ? $value : null;
                    }
                }

                if ($author = $this->findAuthorFromEmail($data + ['email' => $data['author_email'] ?? $this->default_author])) {
                    $post->user_id = $author->id;
                }
                $post->forceSave();

                if ($this->seedMedia !== null) {
                    foreach ($data['bloghub_meta'] ?? [] as $name => $value) {
                        $post->ratmd_bloghub_meta()->create(['name' => $name, 'value' => $value]);
                    }
                }

                if ($categoryIds = $this->getCategoryIdsForPost($data)) {
                    $post->categories()->sync($categoryIds, false);
                }

                // Log results
                if ($postExists) {
                    $this->logUpdated();
                } else {
                    $this->logCreated();
                }
            } catch (Exception $ex) {
                if ($this->seedMedia !== null) {
                    throw $ex;
                }
                $this->logError($row, $ex->getMessage());
            }
        }
    }
}
