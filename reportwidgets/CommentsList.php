<?php declare(strict_types=1);

namespace RatMD\BlogHub\ReportWidgets;

use AjaxException;
use BackendAuth;
use Lang;
use Backend\Classes\ReportWidgetBase;
use Cms\Classes\Controller;
use Cms\Classes\Page;
use Cms\Classes\Theme;
use RatMD\BlogHub\Models\Comment;

class CommentsList extends ReportWidgetBase
{
    /**
     * Initialize the comments widget without additional setup.
     * @return void
     */
    public function init()
    {
    }

    /**
     * Define settings for the comment moderation widget.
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
            'defaultTab' => [
                'title'         => 'ratmd.bloghub::lang.components.comments_list.default_tab',
                'description'   => 'ratmd.bloghub::lang.components.comments_list.default_tab_comment',
                'type'          => 'dropdown',
                'default'       => 'pending',
                'options'       => [
                    'pending'   => Lang::get('ratmd.bloghub::lang.model.comments.statusPending'),
                    'approved'  => Lang::get('ratmd.bloghub::lang.model.comments.statusApproved'),
                    'rejected'  => Lang::get('ratmd.bloghub::lang.model.comments.statusRejected'),
                    'spam'      => Lang::get('ratmd.bloghub::lang.model.comments.statusSpam')
                ]
            ],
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
     * Load the shared BlogHub dashboard styles.
     * @return void
     */
    protected function loadAssets()
    {
        $this->addCss('/plugins/ratmd/bloghub/assets/css/dashboard.css');
    }

    /**
     * Render the comment moderation widget.
     * @return string
     */
    public function render()
    {
        $defaultTab = $this->property('defaultTab', 'pending');
        if ($defaultTab === 'accepted') {
            $defaultTab = 'approved';
        }
        if (!in_array($defaultTab, ['pending', 'approved', 'rejected', 'spam'], true)) {
            $defaultTab = 'pending';
        }

        $comments = Comment::with('post')->where('status', $defaultTab)->orderByDesc('created_at')->orderByDesc('id')->limit(6)->get();
        if ($comments->count() === 0) {
            $comment = null;
        } else {
            if (!empty($postPage = $this->property('postPage'))) {
                $comments->each(fn ($item) => $item->post->setUrl($postPage, new Controller(Theme::getActiveTheme())));
            }
            $comment = $comments->shift();
        }

        return $this->makePartial('widget', [
            'status' => $defaultTab,
            'counts' => [
                'pending' => Comment::where('status', 'pending')->count(),
                'approved' => Comment::where('status', 'approved')->count(),
                'rejected' => Comment::where('status', 'rejected')->count(),
                'spam' => Comment::where('status', 'spam')->count(),
            ],

            'comment' => $comment,
            'commentPartial' => $this->makePartial('comment', [
                'comment' => $comment
            ]),

            'list' => $comments,
            'listPartial' => $this->makePartial('list', [
                'list' => $comments
            ])
        ]);
    }

    /**
     * Refresh the comment list for the selected moderation tab.
     * @return array
     */
    public function onChangeTab()
    {
        $tab = input('tab');
        if (!in_array($tab, ['pending', 'approved', 'rejected', 'spam'], true)) {
            $tab = 'pending';
        }

        // Load Comments
        $comments = Comment::with('post')->where('status', $tab)->orderByDesc('created_at')->orderByDesc('id')->limit(6)->get();
        if ($comments->count() === 0) {
            $comment = null;
        } else {
            if (!empty($postPage = $this->property('postPage'))) {
                $comments->each(fn ($item) => $item->post->setUrl($postPage, new Controller(Theme::getActiveTheme())));
            }
            $comment = $comments->shift();
        }

        // Return Response
        return [
            'tab' => $tab,
            '#' . $this->getId('commentPartial') => $this->makePartial('comment', [
                'comment' => $comment
            ]),
            '#' . $this->getId('listPartial') => $this->makePartial('list', [
                'list' => $comments
            ])
        ];
    }

    /**
     * Display the selected comment and refresh the list.
     * @return array
     */
    public function onChangeComment()
    {
        $commentId = intval(input('comment_id'));

        // Load Single Comment
        $comment = Comment::where('id', $commentId)->first();
        if ($comment) {
            if (!empty($postPage = $this->property('postPage'))) {
                $comment->post->setUrl($postPage, new Controller(Theme::getActiveTheme()));
            }
        }

        // Load Comments
        $comments = Comment::with('post')->where('status', empty($comment) ? 'unknown' : $comment->status)
            ->where('id', '!=', $commentId)
            ->orderByDesc('created_at')->orderByDesc('id')
            ->limit(5)->get();

        // Return Response
        return [
            '#' . $this->getId('commentPartial') => $this->makePartial('comment', [
                'comment' => $comment
            ]),
            '#' . $this->getId('listPartial') => $this->makePartial('list', [
                'list' => $comments
            ])
        ];
    }

    /**
     * Change the moderation status and refresh the widget.
     * @return array
     * @throws AjaxException If the status change is invalid, denied or unsuccessful.
     */
    public function onChangeStatus()
    {
        $status = input('status');
        $comment_id = input('comment_id');

        // Check if user has Permission
        if(!(BackendAuth::check() && BackendAuth::getUser()->hasAccess('ratmd.bloghub.comments.moderate_comments'))) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.moderate_permission'));
        }

        // Validate Status
        if (!in_array($status, ['approve', 'reject', 'spam'], true)) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.invalid_status'));
        }

        // Validate Comment ID
        if (empty($comment = Comment::where('status', 'pending')->where('id', $comment_id)->first())) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_status'));
        }

        // Update Status
        if (($status = $comment->{$status}()) === false) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_error'));
        }

        // Rebuild Comments List
        $comments = Comment::with('post')->where('status', 'pending')->orderByDesc('created_at')->orderByDesc('id')->limit(6)->get();
        if ($comments->count() === 0) {
            $comment = null;
        } else {
            if (!empty($postPage = $this->property('postPage'))) {
                $comments->each(fn ($item) => $item->post->setUrl($postPage, new Controller(Theme::getActiveTheme())));
            }
            $comment = $comments->shift();
        }

        // Return Response
        return [
            'status' => Lang::get('ratmd.bloghub::lang.frontend.success.update_status'),
            'counts' => [
                'pending' => Comment::where('status', 'pending')->count(),
                'approved' => Comment::where('status', 'approved')->count(),
                'rejected' => Comment::where('status', 'rejected')->count(),
                'spam' => Comment::where('status', 'spam')->count(),
            ],
            '#' . $this->getId('commentPartial') => $this->makePartial('comment', [
                'comment' => $comment
            ]),
            '#' . $this->getId('listPartial') => $this->makePartial('list', [
                'list' => $comments
            ])
        ];
    }
}
