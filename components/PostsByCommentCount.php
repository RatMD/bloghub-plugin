<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

use RainLab\Blog\Components\Posts;
use RainLab\Blog\Models\Post;

class PostsByCommentCount extends Posts
{
    /**
     * Describe the comment count ranking in the CMS editor.
     * @return array
     */
    public function componentDetails()
    {
        return [
            'name'          => 'ratmd.bloghub::lang.components.comment_count.label',
            'description'   => 'ratmd.bloghub::lang.components.comment_count.comment'
        ];
    }

    /**
     * Define the options for posts ranked by comment count.
     * @return array
     */
    public function defineProperties()
    {
        $properties = parent::defineProperties();
        unset($properties['sortOrder']);
        return $properties;
    }

    /**
     * Load posts ranked by comment count.
     * @return \Illuminate\Http\RedirectResponse|null
     */
    public function onRun()
    {
        return parent::onRun();
    }

    /**
     * Paginate posts in descending order of comment count.
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    protected function listPosts()
    {
        $category = $this->category ? $this->category->id : null;
        $categorySlug = $this->category ? $this->category->slug : null;

        /*
         * List all the posts, eager load their categories
         */
        $isPublished = !parent::checkEditor();

        $posts = Post::with(['categories', 'featured_images', 'ratmd_bloghub_tags', 'ratmd_bloghub_meta'])
            ->withCount('ratmd_bloghub_comments')
            ->listFrontEnd([
                'page'             => $this->property('pageNumber'),
                'sort'             => 'ratmd_bloghub_comments_count desc',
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
}
