<?php declare(strict_types=1);

namespace RatMD\BlogHub\Models;

use Lang;
use Cms\Classes\Page;
use Cms\Classes\Theme;
use October\Rain\Database\Model;
use RainLab\Pages\Classes\Page as RainLabPage;
use RainLab\Pages\Classes\PageList as RainLabPageList;
use System\Classes\PluginManager;

class BlogHubSettings extends Model
{
    /**
     * Look up the default value for a BlogHub setting.
     * @param string $key
     * @return string|null
     */
    public static function defaultValue(string $key): ?string
    {
        return [
            "author_favorites" => '1',
            "like_comment" => '1',
            "dislike_comment" => '1',
            "restrict_to_users" => '0',
            "guest_comments" => '1',
            "moderate_guest_comments" => '1',
            "moderate_user_comments" => '0',
            "form_comment_title" => '0',
            "form_comment_markdown" => '1',
            "form_comment_honeypot" => '1',
            "form_comment_captcha" => '0',
            "form_tos_checkbox" => '0',
            "form_tos_hide_on_user" => '1',
            "form_tos_label" => Lang::get('ratmd.bloghub::lang.settings.comments.form_tos_label.default'),
            "form_tos_type" => 'cms_page',
            "form_tos_cms_page" => '',
            "form_tos_static_page" => '',
        ][$key] ?? null;
    }

    /**
     * Implement Interfaces
     * @var array
     */
    public $implement = ['System.Behaviors.SettingsModel'];

    /**
     * Settings Mode
     * @var string
     */
    public $settingsCode = 'ratmd_bloghub_core_settings';

    /**
     * Settings Fields
     * @var string
     */
    public $settingsFields = 'fields.yaml';

    /**
     * Check whether the active site can use static pages.
     * @return bool
     */
    protected function hasStaticPages(): bool
    {
        $plugins = PluginManager::instance();
        return $plugins->hasPlugin('RainLab.Pages') && !$plugins->isDisabled('RainLab.Pages');
    }

    /**
     * Hide unused page selectors when the terms checkbox changes.
     * @param \October\Rain\Element\ElementHolder $fields
     * @return void
     */
    public function filterFields(\October\Rain\Element\ElementHolder $fields): void
    {
        $enabled = (bool) $this->form_tos_checkbox;
        if (isset($fields->form_tos_cms_page)) {
            $fields->form_tos_cms_page->hidden = !$enabled;
        }
        if (isset($fields->form_tos_static_page)) {
            $fields->form_tos_static_page->hidden = !$enabled || !$this->hasStaticPages();
        }
    }

    /**
     * List the available sources for the terms of service page.
     * @return array
     */
    public function getFormTosTypeOptions(): array
    {
        $options = [
            'cms_page' => Lang::get('ratmd.bloghub::lang.settings.comments.form_tos_type.cms_page')
        ];

        if ($this->hasStaticPages()) {
            $options['static_page'] = Lang::get('ratmd.bloghub::lang.settings.comments.form_tos_type.static_page');
        }

        return $options;
    }

    /**
     * List CMS pages available for the terms of service link.
     * @return array
     */
    public function getFormTosCmsPageOptions(): array
    {
        return Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    /**
     * List static pages available for the terms of service link.
     * @return array
     */
    public function getFormTosStaticPageOptions(): array
    {
        if (!$this->hasStaticPages()) {
            return [];
        }

        $list = new RainLabPageList(Theme::getActiveTheme());
        return $list->listPages()->sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    /**
     * Link the bracketed text in the terms of service label to the selected page.
     * @return string
     */
    public function getTermsOfServiceLabel(): string
    {
        $label = trim((string) $this->get('form_tos_label'));
        if ($label === '' || $label === 'ratmd.bloghub::lang.settings.comments.form_tos_label.default') {
            $label = self::defaultValue('form_tos_label');
        }
        if (!preg_match('/\[([^\[\]]+)\]/', $label, $match, PREG_OFFSET_CAPTURE)) {
            return e($label);
        }

        $type = $this->get('form_tos_type') ?: 'cms_page';
        $url = null;
        if ($type === 'cms_page' && ($page = $this->get('form_tos_cms_page'))) {
            if (in_array($page, $this->getFormTosCmsPageOptions(), true)) {
                $url = Page::url($page);
            }
        } elseif ($type === 'static_page' && $this->hasStaticPages() && ($page = $this->get('form_tos_static_page'))) {
            if (in_array($page, $this->getFormTosStaticPageOptions(), true)) {
                $url = RainLabPage::url($page);
            }
        }

        $brackets = $match[0][0];
        $offset = (int) $match[0][1];
        $text = e($match[1][0]);
        if ($url && preg_match('~^(?:https?://|/(?!/))~i', $url)) {
            $text = '<a href="' . e($url) . '">' . $text . '</a>';
        }

        return e(substr($label, 0, $offset)) . $text . e(substr($label, $offset + strlen($brackets)));
    }
}
