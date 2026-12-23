<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

use Cms\Classes\ComponentBase;
use Cms\Classes\Page;

class Base extends ComponentBase
{
    /**
     * Describe the BlogHub settings component in the CMS editor.
     * @return array
     */
    public function componentDetails()
    {
        return [
            'name'          => 'ratmd.bloghub::lang.components.base.label',
            'description'   => 'ratmd.bloghub::lang.components.base.comment'
        ];
    }

    /**
     * Define archive page settings and behavior for the layout.
     * @return array
     */
    public function defineProperties()
    {
        return [
            'archiveAuthor' => [
                'title'         => 'ratmd.bloghub::lang.components.base.archive_author',
                'description'   => 'ratmd.bloghub::lang.components.base.archive_author_comment',
                'type'          => 'dropdown',
                'default'       => 'blog/author'
            ],
            'archiveDate' => [
                'title'         => 'ratmd.bloghub::lang.components.base.archive_date',
                'description'   => 'ratmd.bloghub::lang.components.base.archive_date_comment',
                'type'          => 'dropdown',
                'default'       => 'blog/date'
            ],
            'archiveTag' => [
                'title'         => 'ratmd.bloghub::lang.components.base.archive_tag',
                'description'   => 'ratmd.bloghub::lang.components.base.archive_tag_comment',
                'type'          => 'dropdown',
                'default'       => 'blog/tag'
            ],
            'authorUseSlugOnly' => [
                'title'         => 'ratmd.bloghub::lang.components.base.author_slug',
                'description'   => 'ratmd.bloghub::lang.components.base.author_slug_comment',
                'type'          => 'checkbox',
                'default'       => '0'
            ],
            'date404OnInvalid' => [
                'title'         => 'ratmd.bloghub::lang.components.base.date_invalid',
                'description'   => 'ratmd.bloghub::lang.components.base.date_invalid_comment',
                'type'          => 'checkbox',
                'default'       => '1'
            ],
            'date404OnEmpty' => [
                'title'         => 'ratmd.bloghub::lang.components.base.date_empty',
                'description'   => 'ratmd.bloghub::lang.components.base.date_empty_comment',
                'type'          => 'checkbox',
                'default'       => '1'
            ],
            'tagAllowMultiple' => [
                'title'         => 'ratmd.bloghub::lang.components.base.tag_multiple',
                'description'   => 'ratmd.bloghub::lang.components.base.tag_multiple_comment',
                'type'          => 'checkbox',
                'default'       => '0'
            ],
        ];
    }

    /**
     * List CMS pages available for author archives.
     * @return array
     */
    public function getArchiveAuthorOptions()
    {
        return Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    /**
     * List CMS pages available for date archives.
     * @return array
     */
    public function getArchiveDateOptions()
    {
        return Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    /**
     * List CMS pages available for tag archives.
     * @return array
     */
    public function getArchiveTagOptions()
    {
        return Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    /**
     * Expose the layout settings to BlogHub components and templates.
     * @return void
     */
    public function init()
    {
        $this->page['bloghub_config'] = $this->getProperties();
    }
}
