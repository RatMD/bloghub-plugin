<?php declare(strict_types=1);

namespace RatMD\BlogHub\Classes;

use Cms\Classes\Controller;
use Illuminate\Support\Collection;
use October\Contracts\Twig\CallsAnyMethod;
use RainLab\Blog\Models\Post;
use RatMD\BlogHub\Models\Visitor;

class BlogHubPost implements CallsAnyMethod
{
    /**
     * Post Model
     * @var Post
     */
    protected Post $model;

    /**
     * Post Meta Collection
     * @var ?Collection
     */
    protected ?Collection $metaCollection;

    /**
     * Post Tag Collection
     * @var ?Collection
     */
    protected ?Collection $tagCollection;

    /**
     * Post Promoted Tag Collection
     * @var ?Collection
     */
    protected ?Collection $promotedTagCollection;

    /**
     * Prepare a post and its archive links for the active layout.
     * @param Post $model
     * @return void
     */
    public function __construct(Post $model)
    {
        $this->model = $model;

        $ctrl = $this->getController();
        if ($ctrl && ($layout = $ctrl->getLayout()) !== null) {
            if(($posts = $layout->getComponent('blogPosts')) !== null) {
                $props = $posts->getProperties();
                $model->setUrl($props['postPage'], $ctrl);
                $model->categories->each(fn($cat) => $cat->setUrl($props['categoryPage'], $ctrl));
            }

            // Check BlogHub Base settings
            if (empty($props = $layout->getComponent('bloghubBase'))) {
                $viewBag = $layout->getViewBag()->getProperties();
                $props = [
                    'archiveAuthor' => $viewBag['bloghubAuthorPage'] ?? 'blog/author',
                    'archiveDate' => $viewBag['bloghubDatePage'] ?? 'blog/date',
                    'archiveTag' => $viewBag['bloghubTagPage'] ?? 'blog/tag',
                ];
            } else {
                $props = $props->getProperties();
            }
            $model->ratmd_bloghub_tags->each(fn($tag) => $tag->setUrl($props['archiveTag'], $ctrl));
        }
    }

    /**
     * Resolve a dynamic post method to its getter.
     * @param string $method
     * @param array $arguments
     * @return mixed
     */
    public function __call($method, $arguments = [])
    {
        $methodName = str_replace('_', '', 'get' . ucwords($method, '_'));

        if (method_exists($this, $methodName)) {
            return $this->{$methodName}(...$arguments);
        } else {
            return null;
        }
    }

    /**
     * Return the active CMS controller, if available.
     * @return Controller|null
     */
    protected function getController(): ?Controller
    {
        return Controller::getController();
    }

    /**
     * Return the SEO title or fall back to the post title.
     * @return string
     */
    public function getDetailMetaTitle(): string
    {
        if (!empty($this->model->ratmd_bloghub_meta_title)) {
            return $this->model->ratmd_bloghub_meta_title;
        } else {
            return $this->model->title;
        }
    }

    /**
     * Return the SEO description or plain text from the excerpt or summary.
     * @return string
     */
    public function getDetailMetaDescription(): string
    {
        if (!empty($this->model->ratmd_bloghub_meta_description)) {
            return $this->model->ratmd_bloghub_meta_description;
        } else if(!empty($this->model->excerpt)) {
            return strip_tags($this->model->excerpt);
        } else {
            return strip_tags($this->model->summary);
        }
    }

    /**
     * Estimate reading time at 200 words per minute.
     * @param bool $string Set to false to return minutes and seconds separately.
     * @return string|array{minutes: int, seconds: int}
     */
    public function getDetailReadTime($string = true)
    {
        $content = strip_tags($this->model->content_html);
        $count = str_word_count($content);

        $amount = $count / 200;
        $minutes = intval($amount);
        $seconds = intval(($minutes > 0? $amount - $minutes: $amount) * 0.60 * 100); 

        if (!$string) {
            return [
                'minutes' => $minutes,
                'seconds' => $seconds,
            ];
        } else {
            if ($minutes === 0) {
                return trans('ratmd.bloghub::lang.model.post.read_time_sec', [
                    'sec' => $seconds
                ]);
            } else {
                return trans('ratmd.bloghub::lang.model.post.read_time', [
                    'min' => $minutes,
                    'sec' => $seconds
                ]);
            }
        }
    }

    /**
     * Format the publication time relative to the present.
     * @param bool $long Reserved for compatibility. Currently ignored.
     * @param mixed $until Reserved for compatibility. Currently ignored.
     * @return string
     */
    public function getDetailPublishedAgo($long = false, $until = null): string
    {
        return $this->model->published_at->diffForHumans();
    }

    /**
     * Return all comments associated with this post.
     * @return Collection
     */
    public function getComments()
    { 
        return $this->model->ratmd_bloghub_comments;
    }

    /**
     * Count comments associated with this post.
     * @return int
     */
    public function getCommentsCount()
    { 
        return $this->model->ratmd_bloghub_comments->count();
    }

    /**
     * Return post metadata indexed by field name.
     * @return array<string, mixed>
     */
    public function getMeta(): array
    { 
        if (empty($this->metaCollection)) {
            $this->metaCollection = $this->model->ratmd_bloghub_meta
                ->mapWithKeys(fn ($item, $key) => [$item['name'] => $item['value']]);
        }
        return $this->metaCollection->all();
    }

    /**
     * Return the post tags with archive links when available.
     * @return Collection
     */
    public function getTags()
    {
        if (empty($this->tagCollection)) {
            $this->tagCollection = $this->model->ratmd_bloghub_tags;

            if (($ctrl = $this->getController()) !== null) {
                $viewBag = $ctrl->getLayout()->getViewBag()->getProperties();
                if (isset($viewBag['bloghubTagPage'])) {
                    $this->tagCollection->each(
                        fn ($tag) => $tag->setUrl($viewBag['bloghubTagPage'], $ctrl)
                    );
                }
            }
        }
        return $this->tagCollection;
    }

    /**
     * Return promoted tags with archive links when available.
     * @return Collection
     */
    public function getPromotedTags()
    { 
        if (empty($this->promotedTagCollection)) {
            $this->promotedTagCollection = $this->model->ratmd_bloghub_tags->where('promote', '1');

            if (($ctrl = $this->getController()) !== null) {
                $viewBag = $ctrl->getLayout()->getViewBag()->getProperties();
                if (isset($viewBag['bloghubTagPage'])) {
                    $this->promotedTagCollection->each(
                        fn ($tag) => $tag->setUrl($viewBag['bloghubTagPage'], $ctrl)
                    );
                }
            }
        }
        return $this->promotedTagCollection;
    }

    /**
     * Return the total number of post views.
     * @return int
     */
    public function getViews()
    {
        if (!empty($this->model->ratmd_bloghub_views)) {
            return intval($this->model->ratmd_bloghub_views);
        } else {
            return 0;
        }
    }

    /**
     * Return the number of unique post views.
     * @return int
     */
    public function getUniqueViews()
    {
        if (!empty($this->model->ratmd_bloghub_unique_views)) {
            return intval($this->model->ratmd_bloghub_unique_views);
        } else {
            return 0;
        }
    }

    /**
     * Placeholder for visitor details. This method currently does nothing.
     * @return void
     */
    public function getVisitors()
    {

    }

    /**
     * Check whether the current visitor has seen this post.
     * @return bool
     */
    public function getHasSeen()
    {
        $visitor = Visitor::currentUser();
        return $visitor->hasSeen($this->model);
    }

    /**
     * Return the backend user who wrote the post.
     * @return \Backend\Models\User|null
     */
    public function getAuthor()
    {
        return $this->model->user;
    }

    /**
     * Find the next post or a collection of subsequent posts.
     * @param int $limit
     * @param bool $sameCategories
     * @return Post|Collection|null
     */
    public function getNext($limit = 1, $sameCategories = false)
    {
        $query = $this->model->applySibling()
            ->with('categories');

        if ($sameCategories) {
            $categories = $this->model->categories->map(fn($item) => $item->id)->all();

            $query->whereHas('categories', function($query) use ($categories) {
                return $query->whereIn('rainlab_blog_categories.id', $categories);
            });
        }

        if ($limit > 1) {
            $query->limit($limit);
        }
            
        return $limit > 1? $query->get(): $query->first();
    }

    /**
     * Find the previous post or a collection of earlier posts.
     * @param int $limit
     * @param bool $sameCategories
     * @return Post|Collection|null
     */
    public function getPrevious($limit = 1, $sameCategories = false)
    {
        $query = $this->model->applySibling(-1)
            ->with('categories');

        if ($sameCategories) {
            $categories = $this->model->categories->map(fn($item) => $item->id)->all();

            $query->whereHas('categories', function($query) use ($categories) {
                return $query->whereIn('rainlab_blog_categories.id', $categories);
            });
        }

        if ($limit > 1) {
            $query->limit($limit);
        }
            
        return $limit > 1? $query->get(): $query->first();
    }

    /**
     * Delegate to the previous-post lookup.
     * @param int $limit
     * @param bool $sameCategories
     * @return Post|Collection|null
     */
    public function getPrev($limit = 1, $sameCategories = false)
    {
        return $this->getPrevious($limit, $sameCategories);
    }

    /**
     * Find published posts that share categories and tags with this post.
     * @param int $limit
     * @param int|int[]|null $exclude
     * @return Post[]
     */
    public function getRelated($limit = 5, $exclude = [])
    {
        $tags = $this->model->ratmd_bloghub_tags->map(fn ($item) => $item->id)->all();
        $categories = $this->model->categories->map(fn ($item) => $item->id)->all();

        // Exclude
        $excludes = [];
        if (!empty($exclude)) {
            $excludes = is_array($exclude)? $exclude: [$exclude];
            $excludes = array_map('intval', $excludes);
        }
        $excludes[] = $this->model->id;

        // Query
        $query = Post::isPublished()->whereNotIn('id', $excludes)
            ->with(['categories', 'featured_images', 'ratmd_bloghub_tags'])
            ->whereHas('categories', function($query) use ($categories) {
                return $query->whereIn('rainlab_blog_categories.id', $categories);
            })
            ->whereHas('ratmd_bloghub_tags', function($query) use ($tags) {
                return $query->whereIn('ratmd_bloghub_tags.id', $tags);
            })
            ->limit($limit);
        
        // Return Result
        return $query->get()->all();
    }

    /**
     * Select random published posts other than the current post.
     * @param int $limit
     * @param int|int[]|null $exclude
     * @return Post[]
     */
    public function getRandom($limit = 5, $exclude = [])
    {
        // Exclude
        $excludes = [];
        if (!empty($exclude)) {
            $excludes = is_array($exclude)? $exclude: [$exclude];
            $excludes = array_map('intval', $excludes);
        }
        $excludes[] = $this->model->id;

        // Query
        $query = Post::isPublished()->whereNotIn('id', $excludes)
            ->with(['categories', 'featured_images', 'ratmd_bloghub_tags'])->inRandomOrder()->limit($limit);

        // Return Result
        return $query->get()->all();
    }
}
