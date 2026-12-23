<?php declare(strict_types=1);

namespace RatMD\BlogHub\Models;

use Lang;
use Markdown;
use Model;
use RatMD\BlogHub\Models\Visitor;

/**
 * Comment Model
 */
class Comment extends Model
{
    use \October\Rain\Database\Traits\SimpleTree;
    use \October\Rain\Database\Traits\Validation;

    /**
     * Table associated with this Model
     * @var string
     */
    public $table = 'ratmd_bloghub_comments';

    /**
     * Enable Modal Timestamps
     * @var boolean
     */
    public $timestamps = true;

    /**
     * Guarded Model attributes
     * @var array
     */
    protected $guarded = [
        '*'
    ];

    /**
     * Fillable Model attributes
     * @var array
     */
    protected $fillable = [
        "status",
        "title",
        "content",
        "favorite",
        "author",
        "author_email",
        "author_subscription",
        "parent_id",
        "author_id"
    ];

    /**
     * @var array rules for validation
     */
    public $rules = [
        'author' => 'nullable|string|min:3',
        'author_email' => 'nullable|email',
        'status' => 'required|in:pending,approved,rejected,spam',
        'title' => 'nullable|string|max:128',
        'content' => 'required|string|min:3'
    ];

    /**
     * @var array appends attributes to the API representation of the model (ex. toArray())
     */
    protected $appends = [];

    /**
     * @var array hidden attributes removed from the API representation of the model (ex. toArray())
     */
    protected $hidden = [];

    /**
     * Mutable Date Attributes
     * 
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'approved_at',
        'rejected_at',
    ];

    /**
     * Define Belongs-To Relationships
     * 
     * @var array
     */
    public $belongsTo = [
        'post' => \RainLab\Blog\Models\Post::class,
        'parent' => Comment::class,
    ];

    /**
     * Define Has-Many Relationships
     * 
     * @var array
     */
    public $hasMany = [
        'children' => [
            Comment::class,
        ]
    ];

    /**
     * Define Morph-To Relationships
     * 
     * @var array
     */
    public $morphTo = [
        'authorable' => [
            'id' => 'author_id',
            'type' => 'author_table'
        ]
    ];

    /**
     * List the available moderation statuses.
     * @return array
     */
    public function getStatusOptions()
    {
        return [
            'pending'   => Lang::get('ratmd.bloghub::lang.model.comments.statusPending'),
            'approved'  => Lang::get('ratmd.bloghub::lang.model.comments.statusApproved'),
            'rejected'  => Lang::get('ratmd.bloghub::lang.model.comments.statusRejected'),
            'spam'      => Lang::get('ratmd.bloghub::lang.model.comments.statusSpam')
        ];
    }

    /**
     * Synchronize moderation timestamps with the comment status.
     * @return void
     */
    public function beforeSave()
    {
        if ($this->status === 'approved') {
            if (empty($this->approved_at)) {
                $this->approved_at = date('Y-m-d H:i:s');
            }
            if (!empty($this->rejected_at)) {
                $this->rejected_at = null;
            }
        }

        if ($this->status === 'rejected' || $this->status === 'spam') {
            if (empty($this->rejected_at)) {
                $this->rejected_at = date('Y-m-d H:i:s');
            }
            if (!empty($this->approved_at)) {
                $this->approved_at = null;
            }
        }
    }

    /**
     * Store the original comment and its sanitized HTML.
     * @param string $content
     * @return void
     */
    public function setContentAttribute(string $content)
    {
        $this->attributes['content'] = $content;
        $this->attributes['content_html'] = Markdown::parseClean(preg_replace('/(\S|^)\n(\S|$)/', '$1<br />$2', trim($content)));
    }

    /**
     * Render the comment according to the Markdown setting.
     * @return string
     */
    public function getCommentContentAttribute(): string
    {
        if ((bool) BlogHubSettings::get('form_comment_markdown', BlogHubSettings::defaultValue('form_comment_markdown'))) {
            return Markdown::parseClean($this->content_html);
        } else {
            return nl2br(e($this->content));
        }
    }

    /**
     * Return the rendered comment for legacy templates.
     * @deprecated Use comment_content before upgrading to BlogHub 2.0.
     * @return string
     */
    public function getRenderContentAttribute(): string
    {
        return $this->getCommentContentAttribute();
    }

    /**
     * Build the avatar URL for a registered or guest author.
     * @param int $size
     * @return string
     */
    public function getAvatarAttribute($size = 80)
    {
        if (!empty($this->author_email)) {
            $email = md5(strtolower($this->author_email ?? 'none'));
        } else if ($this->author_id) {
            if ($this->author_table === 'Backend\Models\User') {
                return $this->authorable->getAvatarThumb($size);
            } else {
                $email = md5(strtolower($this->authorable->email ?? 'none'));
            }
        } else {
            $email = md5('none');
        }

        return 'https://www.gravatar.com/avatar/' . $email . '?s='. $size .'&d=mp';
    }

    /**
     * Resolve the name of the comment author or the guest label.
     * @return string
     */
    public function getDisplayNameAttribute(): string
    {
        if (!empty($this->author)) {
            return $this->author;
        } else if ($this->author_id) {
            if ($this->author_table === 'Backend\Models\User') {
                return $this->authorable->bloghub->getDisplay();
            } else {
                return $this->authorable->username;
            }
        } else {
            return trans('ratmd.bloghub::lang.model.comments.guest');
        }
    }

    /**
     * Format the comment timestamp as a relative or absolute date.
     * @return string
     */
    public function getPublishedAgoAttribute(): string
    {
        $seconds = (time() - $this->created_at->getTimestamp());

        if ($seconds >= 2419200) {
            return date('F, j. Y - H:i', $this->created_at->getTimestamp());
        } elseif ($seconds >= 86400) {
            $amount = intval($seconds / 86400);
            $format = 'days';
        } elseif ($seconds >= 3600) {
            $amount = intval($seconds / 3600);
            $format = 'hours';
        } elseif ($seconds >= 60) {
            $amount = intval($seconds / 60);
            $format = 'minutes';
        } else {
            return trans('ratmd.bloghub::lang.model.comments.seconds_ago');
        }

        return trans('ratmd.bloghub::lang.model.comments.x_ago', [
            'amount' => $amount,
            'format' => trans('ratmd.bloghub::lang.model.post.published_format_' . $format)
        ]);
    }

    /**
     * Check whether the current visitor likes this comment.
     * @return bool
     */
    public function getCurrentLikesAttribute(): bool
    {
        $visitor = Visitor::currentUser();
        return $visitor->getCommentVote($this->id) === 'like';
    }

    /**
     * Check whether the current visitor dislikes this comment.
     * @return bool
     */
    public function getCurrentDislikesAttribute(): bool
    {
        $visitor = Visitor::currentUser();
        return $visitor->getCommentVote($this->id) === 'dislike';
    }

    /**
     * Record a like and remove any previous dislike by this visitor.
     * @return bool
     */
    public function like(): bool
    {
        $visitor = Visitor::currentUser();

        $vote = $visitor->getCommentVote($this->id);
        if ($vote === 'like') {
            return true;
        } else if ($vote === 'dislike') {
            if (!$visitor->removeCommentDislike($this->id)) {
                return false;
            }
            $this->dislikes = $this->dislikes - 1;
        }

        if ($visitor->addCommentLike($this->id)) {
            $this->likes = $this->likes + 1;
            return $this->save();
        } else {
            return false;
        }
    }

    /**
     * Record a dislike and remove any previous like by this visitor.
     * @return bool
     */
    public function dislike()
    {
        $visitor = Visitor::currentUser();

        $vote = $visitor->getCommentVote($this->id);
        if ($vote === 'dislike') {
            return true;
        } else if ($vote === 'like') {
            if (!$visitor->removeCommentLike($this->id)) {
                return false;
            }
            $this->likes = $this->likes - 1;
        }

        if ($visitor->addCommentDislike($this->id)) {
            $this->dislikes = $this->dislikes + 1;
            return $this->save();
        } else {
            return false;
        }
    }

    /**
     * Save the requested moderation status.
     * @param string $status
     * @return bool
     */
    public function changeStatus(string $status): bool
    {
        $this->status = $status;
        $this->approved_at = $status === 'approved' ? date("Y-m-d H:i:s") : null;
        $this->rejected_at = $status !== 'approved' ? date("Y-m-d H:i:s") : null;
        return $this->save();
    }

    /**
     * Approve the comment.
     * @return bool
     */
    public function approve(): bool
    {
        return $this->changeStatus('approved');
    }
    
    /**
     * Reject the comment.
     * @return bool
     */
    public function reject(): bool
    {
        return $this->changeStatus('rejected');
    }

    /**
     * Mark the comment as spam.
     * @return bool
     */
    public function spam(): bool
    {
        return $this->changeStatus('spam');
    }
}
