<?php declare(strict_types=1);

return [
    'plugin' => [
        'name' => 'BlogHub by rat.md',
        'description' => 'Adds comments, tags, custom fields, archives and statistics to RainLab.Blog.',
    ],

    'components' => [
        'bloghub_group' => 'BlogHub settings',

        'base' => [
            'label' => 'Base configuration',
            'comment' => 'Add this component to a shared layout to configure your archives.',
            'archive_author' => 'Author archive page',
            'archive_author_comment' => 'Choose the CMS page that lists posts by author.',
            'archive_date' => 'Date archive page',
            'archive_date_comment' => 'Choose the CMS page that lists posts by date.',
            'archive_tag' => 'Tag archive page',
            'archive_tag_comment' => 'Choose the CMS page that lists posts by tag.',
            'author_slug' => 'Use author slugs only',
            'author_slug_comment' => 'Look up authors by slug only, without falling back to their login name.',
            'date_invalid' => '404 for invalid dates',
            'date_invalid_comment' => 'Show the 404 page if the date is invalid.',
            'date_empty' => '404 for empty archives',
            'date_empty_comment' => 'Show the 404 page if the selected period has no posts.',
            'tag_multiple' => 'Allow multiple tags',
            'tag_multiple_comment' => 'Join tags with + to match all of them or a comma to match any of them.',
        ],
        'author' => [
            'label' => 'Posts by Author',
            'comment' => 'List posts by a single author.',
            'filter' => 'Author filter',
            'filter_comment' => 'Enter an author slug or a URL parameter.',
        ],
        'comment_count' => [
            'label' => 'Posts by Comment Count',
            'comment' => 'Show posts with the most comments first.'
        ],
        'comments_list' => [
            'label' => 'Comment List',
            'comment' => 'Show approved comments from published posts.',
            'exclude_posts' => 'Exclude posts',
            'exclude_posts_description' => 'Enter post IDs or slugs separated by commas.',
            'amount' => 'Number of comments',
            'amount_description' => 'Set the maximum number of comments to show.',
            'amount_validation' => 'Enter a valid number of comments.',
            'only_favorites' => 'Favourites only',
            'only_favorites_description' => 'Show only comments marked as favourites by post authors.',
            'default_tab' => 'Default tab',
            'default_tab_comment' => 'Choose the tab to open first.'
        ],
        'comments_section' => [
            'label' => 'Comment Section',
            'comment' => 'Add a discussion and a comment form to a post page.',
            'group_form' => 'Comment form',
            'post_slug' => 'Post filter',
            'post_slug_comment' => 'Enter a post slug or a URL parameter.',
            'comments_per_page' => 'Comments per page',
            'comments_order' => 'Comment order',
            'comments_order_comment' => 'Choose how to sort comments.',
            'comments_hierarchy' => 'Nest replies',
            'comments_hierarchy_comment' => 'Show replies below the original comment. Turn off for a flat list.',
            'comments_anchor' => 'Comment anchor',
            'comments_anchor_comment' => 'Enter the section ID without #. Pagination links use it to return to the comments.',
            'pin_favorites' => 'Pin favourites',
            'pin_favorites_comment' => 'Show the author’s favourite comments first.',
            'hide_on_dislike' => 'Hide disliked comments',
            'hide_on_dislike_comment' => 'Enter a dislike count, e.g. 5, or a ratio to likes, e.g. :0.5. Use 0 to disable the filter.',
            'form_position' => 'Form position',
            'form_position_comment' => 'Choose where the comment form appears.',
            'form_position_above' => 'Above the comments',
            'form_position_below' => 'Below the comments',
            'disable_form' => 'Hide comment form',
            'disable_form_comment' => 'Hide the form even on open posts. Close the discussion to prevent new comments.',
        ],
        'date' => [
            'label' => 'Posts by Date',
            'comment' => 'List posts published in a selected period.',
            'filter' => 'Date filter',
            'filter_comment' => 'Enter a date or a URL parameter.',
        ],
        'post' => [
            'date_range' => 'Default date range',
            'date_range_comment' => 'Choose the period shown when the charts first load.',
            '7days' => 'Last 7 days',
            '14days' => 'Last 14 days',
            '31days' => 'Last 31 days',
            '3months' => 'Last 3 months',
            '6months' => 'Last 6 months',
            '12months' => 'Last 12 months',
            'views_visitors' => 'Views / Visitors',
            'views' => 'Views',
            'visitors' => 'Visitors',
            'published_posts' => 'Published posts',
            'default_order' => 'Default order',
            'default_order_comment' => 'Choose how to sort posts when the list first loads.',
            'by_published' => 'By publication date',
            'by_views' => 'By views',
            'by_visitors' => 'By visitors',
            'total' => 'Total posts',
            'published' => 'Published',
            'scheduled' => 'Scheduled',
            'draft' => 'Draft',
            'posts_list' => 'Post list',
        ],
        'tag' => [
            'label' => 'Posts by Tag',
            'comment' => 'List posts that match the selected tags.',
            'filter' => 'Tag filter',
            'filter_comment' => 'Enter a tag slug or a URL parameter.',
        ],
        'tags' => [
            'label' => 'Tag List',
            'comment' => 'List tags by the number of published posts.',
            'tags_page' => 'Tag archive page',
            'tags_page_comment' => 'Choose the CMS page to open when a reader selects a tag.',
            'only_promoted' => 'Promoted tags only',
            'only_promoted_comment' => 'Show only tags marked as promoted.',
            'amount' => 'Number of tags',
            'amount_description' => 'Set the maximum number of tags to show.',
            'amount_validation' => 'Enter a valid number of tags.',
            'view' => 'Tag list layout',
            'view_comment' => 'Choose how to display the tags.'
        ]
    ],

    'frontend' => [
        'comments' => [
            'username' => 'Your name',
            'email' => 'Your email address',
            'title' => 'Comment title',
            'comment' => 'Your comment',
            'comment_markdown_hint' => 'You can format your comment with Markdown.',
            'captcha' => 'CAPTCHA code',
            'captcha_reload' => 'Reload CAPTCHA',
            'captcha_placeholder' => 'Enter the code shown in the image',
            'submit_comment' => 'Post comment',
            'cancel_reply' => 'Cancel reply',
            'submit_reply' => 'Post reply',
            'approve' => 'Approve',
            'approve_title' => 'Approve this comment',
            'reject' => 'Reject',
            'reject_title' => 'Reject this comment',
            'spam' => 'Mark as spam',
            'spam_title' => 'Mark this comment as spam',
            'like' => 'Like',
            'like_title' => 'Like this comment',
            'dislike' => 'Dislike',
            'dislike_title' => 'Dislike this comment',
            'favorite' => 'Favourite',
            'favorite_title' => 'Add this comment to favourites',
            'unfavorite' => 'Remove favourite',
            'unfavorite_title' => 'Remove this comment from favourites',
            'reply' => 'Reply',
            'reply_title' => 'Reply to this comment',
            'disabled_open' => 'You cannot comment on this post.',
            'disabled_restricted' => 'Sign in to comment on this post.',
            'disabled_private' => 'Only users signed in to the backend can comment on this post.',
            'disabled_closed' => 'Comments are closed on this post.',
            'awaiting_moderation' => 'Awaiting approval',
            'previous' => 'Previous',
            'next' => 'Next',
            'replyto' => 'Reply to :name',
            'comment_by' => 'Comment by',
            'reply_by' => 'Reply by',
            'by' => 'By',
            'on' => 'on',
            'on_post' => 'on',
        ],
        'errors' => [
            'unknown_post' => 'We could not find a post with this ID or slug.',
            'missing_form_id' => 'The component ID is missing or invalid.',
            'form_disabled' => 'The comment form is disabled for this post.',
            'not_allowed_to_comment' => 'You cannot post comments or replies here.',
            'invalid_csrf_token' => 'The CSRF token is invalid. Reload the page and try again.',
            'invalid_validation_code' => 'The validation code is invalid. Reload the page and try again.',
            'invalid_captcha' => 'The CAPTCHA code is incorrect. Please try again.',
            'honeypot_filled' => 'We could not submit your comment. Please try again later.',
            'tos_not_accepted' => 'Accept the terms of service before posting a comment.',
            'parent_not_found' => 'The comment you are replying to is no longer available.',
            'parent_invalid' => 'You can no longer reply to this comment here.',
            'not_allowed_to' => 'You cannot perform this action.',
            'moderate_permission' => 'You do not have permission to moderate comments.',
            'invalid_sttus' => 'The comment status is invalid.',
            'invalid_status' => 'The comment status is invalid.',
            'unknown_status' => 'This comment is no longer awaiting review.',
            'unknown_comment' => 'This comment is no longer available.',
            'disabled_method' => 'This feature is disabled.',
            'no_permissions_for' => 'You do not have permission to perform this action.',
            'missing_comment_id' => 'The comment ID is missing or invalid.',
            'invalid_comment_id' => 'No comment matches this ID.',
            'unknown_error' => 'Something went wrong. Please try again later.'
        ],
        'success' => [
            'update_status' => 'Comment status updated.'
        ]
    ],

    'model' => [
        'comments' => [
            'label' => 'Comments',
            'manage' => 'Manage comments',
            'recordName' => 'Comment',
            'status' => 'Comment status',
            'statusColumn' => 'Status',
            'statusComment' => 'Choose a status for this comment.',
            'statusPending' => 'Pending',
            'statusApproved' => 'Approved',
            'statusRejected' => 'Rejected',
            'statusSpam' => 'Spam',
            'title' => 'Comment title',
            'titleComment' => 'The optional title shown above the comment.',
            'content' => 'Comment text',
            'contentComment' => 'Enter the comment without HTML formatting.',
            'favorite' => 'Mark as favourite',
            'favoriteComment' => 'Favourites are highlighted and can be pinned to the top of the discussion.',
            'favoriteColumn' => 'Favourite',
            'likes' => 'Likes',
            'dislikes' => 'Dislikes',
            'author' => 'Guest name',
            'authorComment' => 'The name entered by the guest who wrote the comment.',
            'authorEmail' => 'Guest email address',
            'authorEmailComment' => 'The email address entered by the guest.',
            'post_visibility' => [
                'label' => 'Show comments',
                'comment' => 'Show the discussion below this post.'
            ],
            'post_mode' => [
                'label' => 'Comment mode',
                'comment' => 'Choose who can comment on this post.',
                'open' => 'Open (site settings apply)',
                'restricted' => 'Restricted (signed-in users only)',
                'private' => 'Private (backend users only)',
                'closed' => 'Closed (no new comments)'
            ],
            'guest' => 'Guest',
            'seconds_ago' => 'A few seconds ago',
            'x_ago' => ':amount :format ago',
            'no_comment' => 'No comments yet',
            'no_further_comments' => 'No more comments',
        ],
        'post' => [
            'read_time' => 'Reading time: :min min :sec sec',
            'read_time_sec' => 'Reading time: :sec sec',
            'published_seconds_ago' => 'Published a few seconds ago.',
            'published_ago' => 'Published :amount :format ago.',
            'published_format_years' => 'years',
            'published_format_months' => 'months',
            'published_format_days' => 'days',
            'published_format_hours' => 'hours',
            'published_format_minutes' => 'minutes',
            'statistics' => 'Post statistics',
        ],
        'tags' => [
            'label' => 'Tags',
            'manage' => 'Manage tags',
            'recordName' => 'Tag',
            'slug' => 'Slug',
            'slugComment' => 'The slug forms part of the tag archive URL.',
            'title' => 'Title',
            'titleComment' => 'Themes can display this title instead of the slug.',
            'description' => 'Description',
            'descriptionComment' => 'Themes can show this description in the tag archive.',
            'promote' => 'Promote tag',
            'promoteComment' => 'Themes can give promoted tags a more prominent position.',
            'color' => 'Colour',
            'colorComment' => 'Themes can use this colour to highlight the tag.',
            'posts' => 'Assigned posts',
            'postsComment' => 'Posts that use this tag.',
            'postsEmpty' => 'No posts available.',
            'postsNumber' => 'Number of posts'
        ],
        'users' => [
            'displayName' => 'Display name',
            'displayNameComment' => 'Themes can show this name on your posts.',
            'authorSlug' => 'Author slug',
            'authorSlugComment' => 'Use this slug in author archive URLs instead of your login name.',
            'aboutMe' => 'About me',
            'aboutMeDescription' => 'Write a short bio for your posts and author page.'
        ],
        'visitors' => [
            'views' => 'Views / Visitors'
        ]
    ],

    'permissions' => [
        'access_comments' => 'Manage blog comments',
        'access_comments_comment' => 'Access the comments menu for all posts.',
        'manage_post_settings' => 'Manage comment settings for individual posts',
        'moderate_comments' => 'Moderate blog comments',
        'delete_commpents' => 'Delete published comments',
        'access_tags' => 'Manage tags',
        'access_tags_comment' => 'Access the tags menu and assign tags to posts.',
        'promote_tags' => 'Promote tags',
    ],

    'sorting' => [
        'bloghub_views_asc' => 'Views (ascending)',
        'bloghub_views_desc' => 'Views (descending)',
        'bloghub_unique_views_asc' => 'Unique visitors (ascending)',
        'bloghub_unique_views_desc' => 'Unique visitors (descending)',
        'bloghub_comments_count_asc' => 'Comment count (ascending)',
        'bloghub_comments_count_desc' => 'Comment count (descending)',
        'created_at_desc' => 'Newest first',
        'created_at_asc' => 'Oldest first',
        'comments_count_desc' => 'Most comments first',
        'comments_count_asc' => 'Fewest comments first',
        'likes_desc' => 'Most likes first',
        'likes_asc' => 'Fewest likes first',
        'dislikes_desc' => 'Most dislikes first',
        'dislikes_asc' => 'Fewest dislikes first',
    ],

    'settings' => [
        'config' => [
            'label' => 'BlogHub',
            'description' => 'Manage comments and moderation.'
        ],

        'comments' => [
            'tab' => 'Comments',
            'general_section' => 'Reactions',
            'comment_form_section' => 'Comment form',

            'author_favorites' => [
                'label' => 'Favourites',
                'comment' => 'Authors can mark favourite comments on their posts.'
            ],
            'like_comment' => [
                'label' => 'Likes',
                'comment' => 'Show a Like button on comments.'
            ],
            'dislike_comment' => [
                'label' => 'Dislikes',
                'comment' => 'Show a Dislike button on comments.'
            ],
            'restrict_to_users' => [
                'label' => 'Members-only votes',
                'comment' => 'Require sign-in for likes and dislikes.'
            ],
            'guest_comments' => [
                'label' => 'Guest comments',
                'comment' => 'Let guests comment on open posts.'
            ],
            'moderate_guest_comments' => [
                'label' => 'Review guest comments',
                'comment' => 'Hold guest comments for approval.'
            ],
            'moderate_user_comments' => [
                'label' => 'Review member comments',
                'comment' => 'Hold member comments for approval. Backend users are exempt.'
            ],
            'form_comment_title' => [
                'label' => 'Comment title',
                'comment' => 'Show an optional title field.',
            ],
            'form_comment_markdown' => [
                'label' => 'Markdown',
                'comment' => 'Allow Markdown in comments.',
            ],
            'form_comment_honeypot' => [
                'label' => 'Honeypot',
                'comment' => 'Add a hidden field to catch bots.',
            ],
            'form_comment_captcha' => [
                'label' => 'CAPTCHA',
                'comment' => 'Ask guests to solve an image challenge.',
            ],
            'form_tos_checkbox' => [
                'label' => 'Require agreement',
                'comment' => 'Require acceptance of the terms before posting.',
            ],
            'form_tos_hide_on_user' => [
                'label' => 'Guests only',
                'comment' => 'Signed-in readers can skip the checkbox.',
            ],
            'form_tos_type' => [
                'label' => 'Page type',
                'cms_page' => 'CMS page',
                'static_page' => 'Static page'
            ],
            'form_tos_label' => [
                'label' => 'Checkbox text',
                'default' => 'I\'ve read and agree to the [Terms of Service]',
                'comment' => 'Link the text in [brackets] to the selected page.'
            ],
            'form_tos_page' => [
                'cmsLabel' => 'CMS page',
                'staticLabel' => 'Static page',
                'emptyOption' => 'No link',
                'comment' => 'Leave blank to display plain text.'
            ]
        ],

        'meta' => [
            'defaultTab' => 'Metadata',
            'invalid' => 'Check field :row. Enter a name, a type and a YAML mapping such as “label: Title”.',
            'label' => 'Custom Meta Fields',
            'description' => 'Manage custom fields for all blog posts.',
            'prompt' => 'Add a field',

            'hint' => [
                'label' => 'Use a unique name for each field',
                'comment' => 'If a field name is already in use, the theme overrides the global setting. Child theme fields take precedence.'
            ],
            'name' => [
                'label' => 'Field name',
                'comment' => 'Use this key to access the field in your templates.'
            ],
            'type' => [
                'label' => 'Field type',
                'comment' => 'Choose how editors enter the value.'
            ],
            'config' => [
                'label' => 'Field configuration',
                'comment' => 'Enter the field options in YAML. See the <a href="https://docs.rat.md/bloghub-plugin/reference/fields.html" target="_blank" rel="noopener">field reference</a> for examples.'
            ],
            'types' => [
                'text' => 'Text field',
                'number' => 'Number field',
                'password' => 'Password field (deprecated, unencrypted)',
                'email' => 'Email field',
                'textarea' => 'Text area',
                'dropdown' => 'Dropdown list',
                'radio' => 'Radio buttons',
                'balloon' => 'Balloon selector',
                'checkbox' => 'Checkbox',
                'checkboxlist' => 'Checkbox list',
                'switch' => 'Switch',
                'codeeditor' => 'Code editor',
                'colorpicker' => 'Colour picker',
                'datepicker' => 'Date and time picker',
                'fileupload' => 'File upload',
                'markdown' => 'Markdown editor',
                'mediafinder' => 'Media finder',
                'richeditor' => 'Rich text editor',
                'nestedform' => 'Nested form',
                'repeater' => 'Repeater',
                'taglist' => 'Tag list',
            ]
        ]
    ],

    'widgets' => [
        'comments_list' => [
            'label' => 'BlogHub – Comment list'
        ],
        'posts_list' => [
            'label' => 'BlogHub – Post list'
        ],
        'posts_statistics' => [
            'label' => 'BlogHub – Post statistics'
        ]
    ]
];
