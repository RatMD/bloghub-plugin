<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

use RainLab\Blog\Components\Posts;
use RainLab\Blog\Models\Post;
use RatMD\BlogHub\Models\Tag;

class PostsByTag extends Posts
{
    /**
     * The post list filtered by this tag model.
     * @var Tag|array
     */
    public $tag = null;

    /**
     * The multiple tags mode.
     * @var ?string
     */
    public $tagsMode = null;

    /**
     * Describe the tag archive in the CMS editor.
     * @return array
     */
    public function componentDetails()
    {
        return [
            'name'          => 'ratmd.bloghub::lang.components.tag.label',
            'description'   => 'ratmd.bloghub::lang.components.tag.comment'
        ];
    }

    /**
     * Define the tag filter and archive options.
     * @return array
     */
    public function defineProperties()
    {
        $properties = parent::defineProperties();
        $properties['tagFilter'] = [
            'title'         => 'ratmd.bloghub::lang.components.tag.filter',
            'description'   => 'ratmd.bloghub::lang.components.tag.filter_comment',
            'type'          => 'string',
            'default'       => '{{ :slug }}',
            'group'         => 'ratmd.bloghub::lang.components.bloghub_group',
        ];
        return $properties;
    }

    /**
     * Merge the tag archive defaults with the layout settings.
     * @return array
     */
    protected function getBlogHubConfig()
    {
        /** @var \Cms\Classes\Controller $controller */
        $controller = $this->controller;
        $config = $controller->getLayout()?->getComponent('bloghubBase');
        if ($config) {
            $config = $config->getProperties();
        }

        return array_merge([
            'archiveAuthor' => 'blog/author',
            'archiveDate' => 'blog/date',
            'archiveTag' => 'blog/tag',
            'authorUseSlugOnly' =>'0',
            'date404OnInvalid' => '1',
            'date404OnEmpty' => '1',
            'tagAllowMultiple' => '0',
        ], $config ?? []);
    }

    /**
     * Resolve the tag filter and load the matching archive.
     * @return \Symfony\Component\HttpFoundation\Response|null
     */
    public function onRun()
    {
        /** @var \Cms\Classes\Controller $controller */
        $controller = $this->controller;

        $this->tag = $this->loadTag();

        if (is_array($this->tag)) {
            $this->page['tags'] = $this->tag;
        } else {
            $this->page['tag'] = $this->tag;
        }

        if (empty($this->tag)) {
            $this->setStatusCode(404);
            return $controller->run('404');
        }

        return parent::onRun();
    }

    /**
     * Paginate posts matching the selected tags.
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    protected function listPosts()
    {
        $tags = $this->tag;
        $tagsMode = $this->tagsMode;
        $category = $this->category ? $this->category->id : null;
        $categorySlug = $this->category ? $this->category->slug : null;

        /*
         * List all the posts, eager load their categories
         */
        $isPublished = !parent::checkEditor();

        // Prepare Query
        $query = Post::with(['categories', 'featured_images', 'ratmd_bloghub_tags']);
        $ids = is_array($tags) ? array_column($tags, 'id') : [$tags->id];
        $required = $tagsMode === 'and' ? count($ids) : 1;
        $query->whereHas('ratmd_bloghub_tags', static function ($query) use ($ids): void {
            $query->whereIn('ratmd_bloghub_tags.id', $ids);
        }, '>=', $required);

        // Execute query
        $posts = $query->listFrontEnd([
            'page'             => $this->property('pageNumber'),
            'sort'             => $this->property('sortOrder'),
            'perPage'          => $this->property('postsPerPage'),
            'search'           => trim(input('search') ?? ''),
            'category'         => $category,
            'published'        => $isPublished,
            'exceptPost'       => is_array($this->property('exceptPost'))
                ? $this->property('exceptPost')
                : preg_split('/,\s*/', $this->property('exceptPost'), -1, PREG_SPLIT_NO_EMPTY),
            'exceptCategories' => is_array($this->property('exceptCategories'))
                ? $this->property('exceptCategories')
                : preg_split('/,\s*/', $this->property('exceptCategories'), -1, PREG_SPLIT_NO_EMPTY),
        ]);

        /*
         * Add a "url" helper attribute for linking to each post and category
         */
        $posts->each(function($post) use ($categorySlug) {
            $post->setUrl($this->postPage, $this->controller, ['category' => $categorySlug]);

            $post->categories->each(function($category) {
                $category->setUrl($this->categoryPage, $this->controller);
            });
        });

        return $posts;
    }
    
    /**
     * Resolve tag slugs and select how multiple tags are combined.
     * @return Tag|Tag[]|null
     */
    protected function loadTag()
    {
        if (!$slug = $this->property('tagFilter')) {
            return null;
        }

        // A plus requires every distinct slug. A comma accepts any known slug.
        if ($this->getBlogHubConfig()['tagAllowMultiple'] === '1' && strpbrk($slug, '+,') !== false) {
            $this->tagsMode = str_contains($slug, '+') ? 'and' : 'or';
            $slugs = array_unique(explode($this->tagsMode === 'and' ? '+' : ',', $slug));
            $tags = Tag::whereIn('slug', $slugs)->get()->all();

            if ($this->tagsMode === 'and' && count($tags) !== count($slugs)) {
                return null;
            }

            return $tags;
        }

        // Single Tag Archive
        $tag = new Tag;

        $tag = $tag->isClassExtendedWith('RainLab.Translate.Behaviors.TranslatableModel')
            ? $tag->transWhere('slug', $slug)
            : $tag->where('slug', $slug);

        $tag = $tag->first();
        return $tag ?: null;
    }
}
