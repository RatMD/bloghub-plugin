<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

use AjaxException;
use Lang;
use Config;
use Crypt;
use Request;
use Session;
use Backend\Facades\BackendAuth;
use Cms\Classes\ComponentBase;
use Illuminate\Pagination\LengthAwarePaginator;
use RainLab\Blog\Models\Post;
use RatMD\BlogHub\Models\BlogHubSettings;
use RatMD\BlogHub\Models\Comment;
use RatMD\BlogHub\Models\Visitor;
use System\Classes\PluginManager;
use System\Classes\VersionManager;

class CommentSection extends ComponentBase
{
    /**
     * Current Post
     * @var ?Post
     */
    protected $post = null;

    /**
     * BlogHub Settings
     * @var ?BlogHubSettings
     */
    protected $bloghubSettings = null;

    /**
     * Describe the comment section in the CMS editor.
     * @return array
     */
    public function componentDetails()
    {
        return [
            'name'        => 'ratmd.bloghub::lang.components.comments_section.label',
            'description' => 'ratmd.bloghub::lang.components.comments_section.comment'
        ];
    }

    /**
     * Define the post, pagination, sorting and reply settings.
     * @return array
     */
    public function defineProperties()
    {
        return [
            'postSlug' => [
                'title'             => 'ratmd.bloghub::lang.components.comments_section.post_slug',
                'description'       => 'ratmd.bloghub::lang.components.comments_section.post_slug_comment',
                'type'              => 'dropdown',
                'default'           => '',
            ],
            'commentsPerPage' => [
                'title'             => 'ratmd.bloghub::lang.components.comments_section.comments_per_page',
                'type'              => 'string',
                'validationPattern' => '^[0-9]+$',
                'validationMessage' => 'rainlab.blog::lang.settings.posts_per_page_validation',
                'default'           => '10',
            ],
            'pageNumber' => [
                'title'             => 'rainlab.blog::lang.settings.posts_pagination',
                'description'       => 'rainlab.blog::lang.settings.posts_pagination_description',
                'type'              => 'string',
                'default'           => '',
            ],
            'sortOrder' => [
                'title'             => 'ratmd.bloghub::lang.components.comments_section.comments_order',
                'description'       => 'ratmd.bloghub::lang.components.comments_section.comments_order_comment',
                'type'              => 'dropdown',
                'default'           => 'created_at DESC',
            ],
            'commentHierarchy' => [
                'title'             => 'ratmd.bloghub::lang.components.comments_section.comments_hierarchy',
                'description'       => 'ratmd.bloghub::lang.components.comments_section.comments_hierarchy_comment',
                'type'              => 'checkbox',
                'default'           => '1'
            ],
            'commentsAnchor' => [
                'title'             => 'ratmd.bloghub::lang.components.comments_section.comments_anchor',
                'description'       => 'ratmd.bloghub::lang.components.comments_section.comments_anchor_comment',
                'type'              => 'string',
                'default'           => 'comments'
            ],
            'pinFavorites' => [
                'title'             => 'ratmd.bloghub::lang.components.comments_section.pin_favorites',
                'description'       => 'ratmd.bloghub::lang.components.comments_section.pin_favorites_comment',
                'type'              => 'checkbox',
                'default'           => '0'
            ],
            'hideOnDislikes' => [
                'title'             => 'ratmd.bloghub::lang.components.comments_section.hide_on_dislike',
                'description'       => 'ratmd.bloghub::lang.components.comments_section.hide_on_dislike_comment',
                'type'              => 'string',
                'default'           => '0'
            ],
            'formPosition' => [
                'group'             => 'ratmd.bloghub::lang.components.comments_section.group_form',
                'title'             => 'ratmd.bloghub::lang.components.comments_section.form_position',
                'description'       => 'ratmd.bloghub::lang.components.comments_section.form_position_comment',
                'type'              => 'dropdown',
                'default'           => 'above',
                'useSearch'         => false,
                'options'           => [
                    'above'             => 'ratmd.bloghub::lang.components.comments_section.form_position_above',
                    'below'             => 'ratmd.bloghub::lang.components.comments_section.form_position_below',
                ]
            ],
            'disableForm' => [
                'group'             => 'ratmd.bloghub::lang.components.comments_section.group_form',
                'title'             => 'ratmd.bloghub::lang.components.comments_section.disable_form',
                'description'       => 'ratmd.bloghub::lang.components.comments_section.disable_form_comment',
                'type'              => 'checkbox',
                'default'           => '0'
            ],
        ];
    }

    /**
     * Read a comment setting or fall back to its default.
     * @param string $key
     * @return mixed
     */
    protected function config(string $key)
    {
        if (empty($this->bloghubSettings)) {
            $this->bloghubSettings = BlogHubSettings::instance();
        }
        return $this->bloghubSettings->{$key} ?? BlogHubSettings::defaultValue($key);
    }

    /**
     * List the available comment sorting options.
     * @return array
     */
    public function getSortOrderOptions()
    {
        return [
            'created_at DESC'   => Lang::get('ratmd.bloghub::lang.sorting.created_at_desc'),
            'created_at ASC'    => Lang::get('ratmd.bloghub::lang.sorting.created_at_asc'),
            'likes DESC'        => Lang::get('ratmd.bloghub::lang.sorting.likes_desc'),
            'likes ASC'         => Lang::get('ratmd.bloghub::lang.sorting.likes_asc'),
            'dislikes DESC'     => Lang::get('ratmd.bloghub::lang.sorting.dislikes_desc'),
            'dislikes ASC'      => Lang::get('ratmd.bloghub::lang.sorting.dislikes_asc'),
        ];
    }

    /**
     * Find the post identified by the configured slug.
     * @return Post|null
     */
    protected function getPost()
    {
        $slug = $this->property('postSlug');
        if (empty($slug)) {
            if (!empty($component = $this->controller->getPage()->getComponent('blogPost'))) {
                $slug = $component->getProperties()['slug'];

                if (($last = strpos($slug, '}}')) > 0) {
                    if (($index = strpos($slug, ':')) > 0) {
                        $slug = trim(substr($slug, $index+1, $last-4));
                        $slug = $this->param($slug);
                    } else {
                        $slug = null;
                    }
                }
            }

            if (empty($slug)) {
                if (empty($slug = $this->param('slug'))) {
                    return null;
                }
            }
        }

        return is_string($slug)
            ? Post::isPublished()->where('slug', $slug)->where('ratmd_bloghub_comment_visible', true)->first()
            : null;
    }

    /**
     * Paginate comments visible to the current visitor.
     * @return LengthAwarePaginator
     */
    protected function getComments()
    {
        $page = empty($this->property('pageNumber')) ? intval(get('cpage')) : intval($this->property('pageNumber'));
        $page = max(1, $page);
        $limit = max(1, (int) $this->property('commentsPerPage'));
        $offset = ($page - 1) * $limit;

        $order = $this->property('sortOrder');
        if (!array_key_exists($order, $this->getSortOrderOptions())) {
            $order = 'created_at DESC';
        }

        // Start Query
        $query = Comment::where('post_id', $this->post->id);
        
        // Check Permissions
        if ($this->page['currentUserCanModerate']) {
            $query->whereIn('status', ['approved', 'pending']);
        } else {
            $query->where(function($builder) {
                $builder->where('status', 'approved')->orWhere(function ($builder) {
                    $builder->where('status', 'pending')
                        ->where('author_id', Visitor::currentUser()->id)
                        ->where('author_table', 'RatMD\\BlogHub\\Models\\Visitor');
                });
            });
        }
        
        // Pin Favorites
        if ($this->property('pinFavorites') === '1') {
            $query->orderByDesc('favorite');
        }
        $orders = explode(' ', $order);
        $query->orderBy($orders[0], strtoupper($orders[1]) === 'DESC'? 'DESC': 'ASC');

        // Hide on Dislike
        if (($value = $this->property('hideOnDislikes')) !== '0') {
            if (strpos($value, ':') === 0 && is_numeric(substr($value, 1))) {
                $val = substr($value, 1);
                $query->whereRaw('(dislikes = 0 OR dislikes < likes * ?)', [(float) $val]);
            } else {
                $query->where('dislikes', '<', $value);
            }
        }

        // Finish Query
        $result = $query->get();
        if ($this->page['showCommentsHierarchical']) {
            $result = $result->toNested();
        }

        $pageName = $this->getPage()->getBaseFileName();
        return new LengthAwarePaginator(
            $result->slice($offset, $limit),
            $result->count(), 
            $limit, 
            $page,
            [
                'path' => $this->controller->pageUrl($pageName, ['slug' => $this->post->slug]), 
                'fragment' => $this->page['commentsAnchor'],
                'pageName' =>'cpage'
            ]
        );
    }

    /**
     * Resolve the signed-in user, preferring the backend session.
     * @return \Backend\Models\User|\RainLab\User\Models\User|null
     */
    protected function getCurrentUser()
    {
        if (($user = $this->getBackendUser()) !== null) {
            return $user;
        } else if (($user = $this->getFrontendUser()) !== null) {
            return $user;
        } else {
            return null;
        }
    }

    /**
     * Return the signed-in frontend user when RainLab.User is available.
     * @return \RainLab\User\Models\User|null
     */
    protected function getFrontendUser()
    {
        $versionManager = VersionManager::instance();

        if (PluginManager::instance()->hasPlugin('RainLab.User')) {
            $user = false;
            if (version_compare($versionManager->getLatestVersion('RainLab.User'), '3.0.0', '>=')) {
                $user = app()->resolved('auth') && \Auth::check() ? \Auth::user() : null;
            } else {
                $rainAuth = \RainLab\User\Classes\AuthManager::instance();
                $user = $rainAuth->check() ? $rainAuth->getUser() : null;
            }
            return $user;
        } else {
            return null;
        }
    }

    /**
     * Return the signed-in backend user, if any.
     * @return \Backend\Models\User|null
     */
    protected function getBackendUser()
    {
        if (BackendAuth::check()) {
            return BackendAuth::getUser();
        } else {
            return null;
        }
    }

    /**
     * Check whether a frontend or backend user is signed in.
     * @return bool
     */
    protected function isSomeoneLoggedIn()
    {
        return $this->getCurrentUser() !== null;
    }

    /**
     * Prepare the comment list, form and assets for the current post.
     * @return void
     */
    public function onRun()
    {
        $this->post = $post = $this->getPost();

        if (!$post) {
            $this->page['showComments'] = false;
            $this->page['showCommentsForm'] = false;
            $this->page['showCommentsHierarchical'] = $this->property('commentHierarchy') === '1';
            $this->page['comments'] = null;
            $this->page['commentsFormPosition'] = $this->property('formPosition');
            $this->page['commentsMode'] = 'closed';
            $this->page['currentUser'] = null;
            $this->page['currentUserIsGuest'] = true;
            $this->page['currentUserIsFrontend'] = false;
            $this->page['currentUserIsBackend'] = false;
            $this->page['isLoggedIn'] = false;
            $this->page['currentUserCanLike'] = false;
            $this->page['currentUserCanDislike'] = false;
            $this->page['currentUserCanFavorite'] = false;
            $this->page['currentUserCanComment'] = false;
            $this->page['currentUserCanModerate'] = false;
        } else {
            $this->prepareVars($post);

            if ($this->page['showCommentFormCaptcha']) {
                $builder = (new \Gregwar\Captcha\CaptchaBuilder)->build();
                Session::put('bloghubCaptchaPhrase', $builder->getPhrase());
                $this->page['captchaImage'] = $builder->inline();
            }

            $this->page['comments'] = $this->getComments();

            $this->addJs('/plugins/ratmd/bloghub/assets/js/comments.js');
            $this->addCss('/plugins/ratmd/bloghub/assets/css/comments.css');
        }
    }

    /**
     * Set comment visibility, voting and form options for this post.
     * @param Post $post
     * @return void
     */
    protected function prepareVars(Post $post)
    {
        $user = $this->getCurrentUser();
        $like = (bool) $this->config('like_comment');
        $dislike = (bool) $this->config('dislike_comment');
        $restrict = (bool) $this->config('restrict_to_users');
        $favorite = (bool) $this->config('author_favorites');

        // Show Comments List
        $this->page['showComments'] = true;
        $anchor = trim((string) $this->property('commentsAnchor'), " #\t\n\r");
        $this->page['commentsAnchor'] = $anchor !== '' ? $anchor : 'comments';
        $this->page['showCommentsHierarchical'] = $this->property('commentHierarchy') === '1';
        $this->page['commentsFormPosition'] = $this->property('formPosition');
        $this->page['showCommentsForm'] = (string) $this->property('disableForm') !== '1';

        $mode = $post->ratmd_bloghub_comment_mode;
        if ($mode === 'public') {
            $mode = 'open';
        }
        $this->page['commentsMode'] = $mode === 'open' && !$this->config('guest_comments')
            ? 'restricted'
            : $mode;

        // Set currentUserCanComment
        if ($this->page['commentsMode'] === 'open') {
            $this->page['currentUserCanComment'] = true;
        } else if ($this->page['commentsMode'] === 'restricted') {
            $this->page['currentUserCanComment'] = $this->isSomeoneLoggedIn();
        } else if ($this->page['commentsMode'] === 'private') {
            $this->page['currentUserCanComment'] = $this->getBackendUser() !== null;
        } else if ($this->page['commentsMode'] === 'closed') {
            $this->page['currentUserCanComment'] = false;
        } else {
            $this->page['showCommentsForm'] = false;
            $this->page['currentUserCanComment'] = false;
        }

        // Set current user
        $this->page['currentUser'] = $user;
        $this->page['currentUserIsGuest'] = !$this->isSomeoneLoggedIn();
        $this->page['currentUserIsFrontend'] = $this->getFrontendUser() !== null;
        $this->page['currentUserIsBackend'] = $this->getBackendUser() !== null;
        $this->page['isLoggedIn'] = $this->isSomeoneLoggedIn();

        $this->page['currentUserCanLike'] = $like && (!$restrict || $this->page['isLoggedIn']);
        $this->page['currentUserCanDislike'] = $dislike && (!$restrict || $this->page['isLoggedIn']);
        $this->page['currentUserCanFavorite'] = $favorite && $this->page['currentUserIsBackend'] && $user && intval($user->id) === intval($post->user_id);
        $this->page['currentUserCanModerate'] = $this->page['currentUserIsBackend'] && $user && $user->hasAccess('ratmd.bloghub.comments.moderate_comments');
        
        $this->page['showCommentFormTitle'] = (bool) $this->config('form_comment_title');
        $this->page['allowCommentFormMarkdown'] = (bool) $this->config('form_comment_markdown');
        $this->page['showCommentFormTos'] = $this->page['currentUserCanComment']
            && $this->config('form_tos_checkbox')
            && !($this->config('form_tos_hide_on_user') && $this->page['isLoggedIn']);
        $this->page['commentFormTosLabel'] = $this->page['showCommentFormTos']
            ? BlogHubSettings::instance()->getTermsOfServiceLabel()
            : '';
        $this->page['showCommentFormCaptcha'] = false;
        $this->page['showCommentFormHoneypot'] = false;
        if (!$this->page['currentUserCanComment']) {
            return;
        }

        // Comment Form Captcha
        if ((bool) $this->config('form_comment_captcha') && !$this->page['isLoggedIn']) {
            $hasCaptcha = true;
            $this->page['showCommentFormCaptcha'] = true;
        } else {
            $hasCaptcha = false;
            $this->page['showCommentFormCaptcha'] = false;
        }

        // Comment Form Honeypot
        if ((bool) $this->config('form_comment_honeypot')) {
            $hasHoneypot = true;
            $time = time();
            $hash = md5(strval($time));

            $this->page['showCommentFormHoneypot'] = true;
            $this->page['honeypotUser'] = 'comment_user' . $hash;
            $this->page['honeypotEmail'] = 'comment_email' . $hash;
            $this->page['honeypotTime'] = $time;
        } else {
            $hasHoneypot = false;
            $this->page['showCommentFormHoneypot'] = false;
        }

        // Validation fields
        $this->page['validationTime'] = $time ?? time();
        $this->page['validationHash'] = hash_hmac(
            'SHA256', 
            strval($this->page['validationTime']), 
            strval(0 + ($hasCaptcha ? 10 : 0) + ($hasHoneypot ? 5 : 0))
        );
    }

    /**
     * Check the request token against the current session.
     * @return bool
     */
    protected function verifyCsrfToken()
    {
        if (!Config::get('system.enable_csrf_protection', true)) {
            return true;
        }

        if (in_array(Request::method(), ['HEAD', 'GET', 'OPTIONS'])) {
            return true;
        }

        $token = Request::input('_token') ?: Request::header('X-CSRF-TOKEN');

        if (!$token && $header = Request::header('X-XSRF-TOKEN')) {
            $token = Crypt::decrypt($header, false);
        }

        if (!is_string($token) || $token === '' || !Session::token()) {
            return false;
        }

        return hash_equals(Session::token(), $token);
    }

    /**
     * Validate the form code and identify the required spam checks.
     * @param string $code
     * @param string $time
     * @param bool $hasCaptcha Set to true when CAPTCHA verification is required.
     * @param bool $hasHoneypot Set to true when the honeypot is required.
     * @return bool
     */
    protected function verifyValidationCode(string $code, string $time, bool &$hasCaptcha, bool &$hasHoneypot)
    {
        if (hash_equals(hash_hmac('SHA256', $time, '0'), $code)) {
            return true;
        }

        if (hash_equals(hash_hmac('SHA256', $time, '5'), $code)) {
            $hasHoneypot = true;
            return true;
        }

        if (hash_equals(hash_hmac('SHA256', $time, '10'), $code)) {
            $hasCaptcha = true;
            return true;
        }

        if (hash_equals(hash_hmac('SHA256', $time, '15'), $code)) {
            $hasCaptcha = true;
            $hasHoneypot = true;
            return true;
        }

        return false;
    }

    /**
     * Resolve the comment targeted by an AJAX request.
     * @return Comment
     * @throws AjaxException If the post or comment is missing or invalid.
     */
    protected function validateAjaxMethod()
    {
        if (empty($post = $this->getPost())) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_post'));
        }
        $this->prepareVars($post);

        // Check if Comment exists
        if (!($comment_id = filter_var(input('comment_id'), FILTER_VALIDATE_INT))) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.missing_comment_id'));
        }
        $comment = Comment::where('post_id', $post->id)->where('id', $comment_id)->first();
        if (!$comment || !in_array($comment->status, ['approved', 'pending'], true)) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.invalid_comment_id'));
        }

        // Return Comment
        return $comment;
    }

    /**
     * Apply a moderation action and return the updated comment markup.
     * @return array
     * @throws AjaxException If the action is invalid, denied or unsuccessful.
     */
    public function onChangeStatus()
    {
        $comment = $this->validateAjaxMethod();

        // Get new Status
        if (empty($status = input('status')) || !in_array($status, ['favorite', 'approve', 'reject', 'spam'], true)) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_error'));
        }

        // Favorite Comment
        if ($status === 'favorite') {

            // Check if Favorite is enabled
            if (!$this->config('author_favorites')) {
                throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.disabled_method'));
            }
    
            // Check if current user can favorite
            if ($comment->status !== 'approved' || !$this->page['currentUserCanFavorite']) {
                throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.not_allowed_to'));
            }

            // Set Data
            $comment->favorite = !$comment->favorite;
            $result = $comment->save();
        }

        // Moderate Comment
        else if ($status === 'approve' || $status === 'reject' || $status === 'spam') {

            // Check if current user is backend user
            if (!$this->page['currentUserIsBackend']) {
                throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.not_allowed_to'));
            }
    
            // Check if current user is allowed to moderatoe
            if (!$this->page['currentUserCanModerate']) {
                throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.no_permissions_for'));
            }

            // Check if State can be changed (Frontend Moderation is limited to pending comments)
            if ($comment->status !== 'pending') {
                throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_error'));
            }
            $result = $comment->{$status}();
        }

        // Return Result
        if (isset($result) && $result) {
            return [
                'status' => 'success',
                'comment' => in_array($status, ['reject', 'spam']) ? null : $this->renderPartial('@_single', [
                    'comment' => $comment
                ])
            ];
        } else {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_error'));
        }
    }

    /**
     * Record a vote and return the updated comment markup.
     * @return array
     * @throws AjaxException If voting is disabled, denied or unsuccessful.
     */
    public function onVote()
    {
        $comment = $this->validateAjaxMethod();

        // Get new Vote
        if (empty($vote = input('vote')) || !in_array($vote, ['like', 'dislike'], true)) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_error'));
        }

        // Check if Like or dislike is enabled
        if (!$this->config($vote . '_comment')) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.disabled_method'));
        }

        // Check if current user can Like or Dislike
        if ($comment->status !== 'approved' || !$this->page['currentUserCan' . ucfirst($vote)]) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.not_allowed_to'));
        }

        // Add Vote & Return
        if ($comment->{$vote}()) {
            return [
                'status' => 'success',
                'comment' => $this->renderPartial('@_single', [
                    'comment' => $comment
                ])
            ];
        } else {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_error'));
        }
    }

    /**
     * Prepare the reply form for the selected comment.
     * @return array
     * @throws AjaxException If replies are disabled or access is denied.
     */
    public function onCreateReply()
    {
        $comment = $this->validateAjaxMethod();

        // Check if form is disabled
        if ($comment->status !== 'approved' || !$this->page['showCommentsForm']) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.form_disabled'));
        }

        // Check if current user can comment
        if (!$this->page['currentUserCanComment']) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.not_allowed_to_comment'));
        }

        // Return Reply Partial and submit button text
        return [
            'status' => 'success',
            'reply' => $this->renderPartial('@_reply', [
                'comment' => $comment
            ]),
            'comment' => ['id' => $comment->id],
            'submitText' => Lang::get('ratmd.bloghub::lang.frontend.comments.submit_reply')
        ];
    }

    /**
     * Restore the submit button label after cancelling a reply.
     * @return array
     */
    public function onCancelReply()
    {
        return [
            'submitText' => Lang::get('ratmd.bloghub::lang.frontend.comments.submit_comment')
        ];
    }
    
    /**
     * Replace the guest CAPTCHA when the discussion requires one.
     * @return array
     * @throws AjaxException If the challenge is unavailable.
     */
    public function onReloadCaptcha(): array
    {
        if (!$this->config('form_comment_captcha') || $this->isSomeoneLoggedIn()) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.disabled_method'));
        }

        $builder = (new \Gregwar\Captcha\CaptchaBuilder)->build();
        Session::put('bloghubCaptchaPhrase', $builder->getPhrase());

        // Send new Image
        return [
            'captchaImage' => $builder->inline()
        ];
    }

    /**
     * Validate and save a comment or reply and refresh the comment section.
     * @return array
     * @throws AjaxException If validation fails or the comment cannot be saved.
     */
    public function onComment()
    {
        if (empty($post = $this->getPost())) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_post'));
        }
        $this->prepareVars($post);

        if (!$this->page['currentUserCanComment']) {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.not_allowed_to_comment'));
        }

        // Validate CSRF Token
        if (!$this->verifyCsrfToken()) {
            throw new AjaxException([
                'message' => Lang::get('ratmd.bloghub::lang.frontend.errors.invalid_csrf_token')
            ]);
        }

        // Validate Comment Validation Code
        $hasCaptcha = false;
        $hasHoneypot = false;
        $code = input('comment_validation');
        $time = input('comment_time');
        if (!is_string($code) || !is_string($time)
            || !$this->verifyValidationCode($code, $time, $hasCaptcha, $hasHoneypot)
            || $hasCaptcha !== $this->page['showCommentFormCaptcha']
            || $hasHoneypot !== $this->page['showCommentFormHoneypot']
        ) {
            throw new AjaxException([
                'message' => Lang::get('ratmd.bloghub::lang.frontend.errors.invalid_validation_code')
            ]);
        }

        // Validate Comment Captcha
        if ($hasCaptcha) {
            $phrase = Session::get('bloghubCaptchaPhrase');
            $answer = input('comment_captcha');
            if (!$phrase || !is_string($answer) || strcasecmp($phrase, $answer) !== 0) {
                $builder = (new \Gregwar\Captcha\CaptchaBuilder)->build();
                Session::put('bloghubCaptchaPhrase', $builder->getPhrase());

                throw new AjaxException([
                    'message' => Lang::get('ratmd.bloghub::lang.frontend.errors.invalid_captcha'),
                    'captchaImage' => $builder->inline()
                ]);
            }
        }

        // Validate Honeypot Field
        if ($hasHoneypot) {
            $honey = input('comment_honey');

            if (!is_string($honey) || $honey !== $time || !empty(input('comment_user')) || !empty(input('comment_email'))) {
                throw new AjaxException([
                    'message' => Lang::get('ratmd.bloghub::lang.frontend.errors.honeypot_filled')
                ]);
            }

            $honey = md5($honey);
        }

        // Validate Terms of Service
        if ($this->page['showCommentFormTos'] && input('comment_tos') !== '1') {
            throw new AjaxException([
                'message' => Lang::get('ratmd.bloghub::lang.frontend.errors.tos_not_accepted')
            ]);
        }

        // Validate Form Submission
        $comment = new Comment([
            'status' => 'pending',
            'content' => is_string(input('comment_comment')) ? input('comment_comment') : ''
        ]);

        if ($this->page['currentUser']) {
            $comment->authorable = $this->page['currentUser'];

            if (!$this->config('moderate_user_comments') || $this->getBackendUser() !== null) {
                $comment->status = 'approved';
            }
        } else {
            $comment->author = isset($honey) ? input('comment_user' . $honey) : input('comment_user');
            $comment->author_email = isset($honey) ? input('comment_email' . $honey) : input('comment_email');
            $comment->author_uid = sha1(request()->ip());
            $comment->authorable = Visitor::currentUser();

            if (!$this->config('moderate_guest_comments')) {
                $comment->status = 'approved';
            }
        }

        // Set Comment Title
        if ($this->config('form_comment_title')) {
            $comment->title = input('comment_title') ?? '';
        }

        // Set Related Post
        $comment->post = $post;
        
        // Validate Comment Parent
        $parentId = input('comment_parent');
        if (!empty($parentId)) {

            // Comment ID unknown
            if (!filter_var($parentId, FILTER_VALIDATE_INT) || empty($parent = Comment::where('status', 'approved')->where('id', $parentId)->first())) {
                throw new AjaxException([
                    'message' => Lang::get('ratmd.bloghub::lang.frontend.errors.parent_not_found')
                ]);
            }

            // Comment not on the same Post
            if (intval($parent->post_id) !== intval($post->id)) {
                throw new AjaxException([
                    'message' => Lang::get('ratmd.bloghub::lang.frontend.errors.parent_invalid')
                ]);
            }

            $comment->parent_id = $parent->id;
        }

        if ($comment->save()) {
            $this->post = $this->getPost();

            if ($this->page['showCommentFormCaptcha']) {
                $builder = (new \Gregwar\Captcha\CaptchaBuilder)->build();
                Session::put('bloghubCaptchaPhrase', $builder->getPhrase());
                $this->page['captchaImage'] = $builder->inline();
            }
            $this->page['comments'] = $this->getComments();

            return [
                'status' => 'success',
                'comments' => $this->renderPartial('@default')
            ];
        } else {
            throw new AjaxException(Lang::get('ratmd.bloghub::lang.frontend.errors.unknown_error'));
        }
    }
}
