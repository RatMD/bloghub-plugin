<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

use Cms\Classes\Page;
use Cms\Classes\ComponentBase;
use RatMD\BlogHub\Models\Tag as TagModel;

class Tags extends ComponentBase
{
    /**
     * A collection of tags to display
     * @var Collection
     */
    public $tags;

    /**
     * 
     * @var string Reference to the page name for linking to categories.
     */
    public $tagPage;

    /**
     * Describe the tag list in the CMS editor.
     * @return array
     */
    public function componentDetails()
    {
        return [
            'name'          => 'ratmd.bloghub::lang.components.tags.label',
            'description'   => 'ratmd.bloghub::lang.components.tags.comment'
        ];
    }

    /**
     * Define tag list options and archive links.
     * @return array
     */
    public function defineProperties()
    {
        return [
            'tagPage' => [
                'title'             => 'ratmd.bloghub::lang.components.tags.tags_page',
                'description'       => 'ratmd.bloghub::lang.components.tags.tags_page_comment',
                'type'              => 'dropdown',
                'default'           => 'blog/tag',
                'group'             => 'rainlab.blog::lang.settings.group_links',
            ],
            'onlyPromoted' => [
                'title'             => 'ratmd.bloghub::lang.components.tags.only_promoted',
                'description'       => 'ratmd.bloghub::lang.components.tags.only_promoted_comment',
                'type'              => 'checkbox',
                'default'           => '0'
            ],
            'amount' => [
                'title'             => 'ratmd.bloghub::lang.components.tags.amount',
                'description'       => 'ratmd.bloghub::lang.components.tags.amount_description',
                'type'              => 'string',
                'validationPattern' => '^[0-9]+$',
                'validationMessage' => 'ratmd.bloghub::lang.components.tags.amount_validation',
                'default'           => '5',
            ]
        ];
    }

    /**
     * List CMS pages available for tag archives.
     * @return array
     */
    public function getTagPageOptions()
    {
        return Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    /**
     * Expose the tags and their destination page to the template.
     * @return void
     */
    public function onRun()
    {
        $this->tagPage = $this->page['tagPage'] = $this->property('tagPage');
        $this->tags = $this->page['tags'] = $this->listTags();
    }

    /**
     * Rank tags by published posts and link each tag to its archive.
     * @return \Illuminate\Support\Collection
     */
    protected function listTags()
    {
        $published = static fn ($query) => $query->isPublished();
        $query = TagModel::whereHas('posts', $published)
            ->withCount(['posts as posts_count_count' => $published])
            ->orderByDesc('posts_count_count')
            ->orderBy('slug')
            ->limit(max(0, (int) $this->property('amount', 5)));

        if ($this->property('onlyPromoted') === '1') {
            $query->where('promote', '1');
        }

        return $query->get()->each(fn ($tag) => $tag->setUrl($this->tagPage, $this->controller));
    }
}
