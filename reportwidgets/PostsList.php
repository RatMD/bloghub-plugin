<?php declare(strict_types=1);

namespace RatMD\BlogHub\ReportWidgets;

use Backend\Classes\ReportWidgetBase;
use Cms\Classes\Controller;
use Cms\Classes\Page;
use Cms\Classes\Theme;
use Lang;
use RainLab\Blog\Models\Post;

class PostsList extends ReportWidgetBase
{
    /**
     * Initialize the post list widget without additional setup.
     * @return void
     */
    public function init()
    {
    }

    /**
     * Define the post list settings and default sort order.
     * @return array
     */
    public function defineProperties()
    {
        return [
            'postPage' => [
                'title'         => 'rainlab.blog::lang.settings.posts_post',
                'description'   => 'rainlab.blog::lang.settings.posts_post_description',
                'type'          => 'dropdown',
                'default'       => 'blog/post',
            ],
            'defaultOrder' => [
                'title'         => 'ratmd.bloghub::lang.components.post.default_order',
                'description'   => 'ratmd.bloghub::lang.components.post.default_order_comment',
                'type'          => 'dropdown',
                'default'       => 'blog/post',
            ]
        ];
    }

    /**
     * List CMS pages available for individual posts.
     * @return array
     */
    public function getPostPageOptions()
    {
        return Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    /**
     * List the available post sorting options.
     * @return array
     */
    public function getDefaultOrderOptions()
    {
        return [
            'by_published' => Lang::get('ratmd.bloghub::lang.components.post.by_published'),
            'by_views' => Lang::get('ratmd.bloghub::lang.components.post.by_views'),
            'by_visitors' => Lang::get('ratmd.bloghub::lang.components.post.by_visitors')
        ];
    }

    /**
     * Use the default dashboard assets for the post list.
     * @return void
     */
    protected function loadAssets()
    {
        // Nothing to do here...
    }

    /**
     * Load up to ten posts in the requested order and set their links.
     * @param string $order
     * @return \Illuminate\Support\Collection
     */
    protected function getPosts($order)
    {
        $query = Post::limit(10);
        if ($order === 'by_published') {
            $posts = $query
                ->where('published', '1')
                ->orderBy('published_at', 'DESC')
                ->get();
        } else if ($order === 'by_views') {
            $posts = $query
                ->where('published', '1')
                ->orderBy('ratmd_bloghub_views', 'DESC')
                ->orderBy('published_at', 'DESC')
                ->get();
        } else if ($order === 'by_visitors') {
            $posts = $query
                ->where('published', '1')
                ->orderBy('ratmd_bloghub_unique_views', 'DESC')
                ->orderBy('published_at', 'DESC')
                ->get();
        } else {
            $posts = $query->get();
        }

        if (!empty($postPage = $this->property('postPage'))) {
            $posts->each(fn ($item) => $item->setUrl($postPage, new Controller(Theme::getActiveTheme())));
        }
        return $posts;
    }

    /**
     * Render the post list widget.
     * @return string
     */
    public function render()
    {
        $order = $this->property('defaultOrder', 'by_published');
        if (!array_key_exists($order, $this->getDefaultOrderOptions())) {
            $order = 'by_published';
        }
        
        $posts = $this->getPosts($order);
        return $this->makePartial('widget', [
            'order' => $order,
            'posts' => $posts,
            'postsPartial' => $this->makePartial('posts', [
                'posts' => $posts
            ]),
            'counts' => [
                'total' => Post::count(),
                'published' => Post::where('published', 1)->where('published_at', '<=', date('Y-m-d H:i:s'))->count(),
                'scheduled' => Post::where('published', 1)->where('published_at', '>', date('Y-m-d H:i:s'))->count(),
                'draft' => Post::where('published', 0)->count(),
            ]
        ]);
    }

    /**
     * Refresh the post list after a sort order change.
     * @return array
     */
    public function onChangePostList()
    {
        $order = input('order');
        if (!array_key_exists($order, $this->getDefaultOrderOptions())) {
            $order = 'by_published';
        }

        $posts = $this->getPosts($order);
        return [
            'order' => $order,
            '#postsList' => $this->makePartial('posts', [
                'posts' => $posts
            ])
        ];
    }
}
