<?php declare(strict_types=1);

namespace RatMD\BlogHub\Classes;

use Backend\Models\User;
use Cms\Classes\Controller;
use October\Contracts\Twig\CallsAnyMethod;
use RainLab\Blog\Models\Post;

class BlogHubBackendUser implements CallsAnyMethod
{
    /**
     * User Model
     * @var User
     */
    protected User $model;

    /**
     * Wrap a backend user for access to public author details.
     * @param User $model
     * @return void
     */
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    /**
     * Resolve a dynamic author method to its getter.
     * @param string $method
     * @param array $arguments
     * @return mixed
     */
    public function __call($method, $arguments = [])
    {
        $methodName = str_replace('_', '', 'get' . ucwords($method, '_'));

        if (method_exists($this, $methodName)) {
            return $this->{$methodName}(...$arguments);
        } else {
            return null;
        }
    }

    /**
     * Return the active CMS controller, if available.
     * @return Controller|null
     */
    protected function getController(): ?Controller
    {
        return Controller::getController();
    }

    /**
     * Build the author archive URL when a CMS layout is active.
     * @return string|null
     */
    public function getUrl(): ?string
    {
        $ctrl = $this->getController();
        if ($ctrl instanceof Controller && !empty($ctrl->getLayout())) {
            $layout = $ctrl->getLayout();
            $page = $layout->getComponent('bloghubBase')?->property('archiveAuthor')
                ?: ($layout->getViewBag()->getProperties()['bloghubAuthorPage'] ?? 'blog/author');

            return $ctrl->pageUrl($page, [
                'id'   => $this->model->id,
                'slug' => $this->getSlug(),
            ]);
        } else {
            return null;
        }
    }

    /**
     * Return the public author slug or fall back to the login name.
     * @return string
     */
    public function getSlug()
    {
        if (empty($this->model->ratmd_bloghub_author_slug)) {
            return $this->model->login;
        } else {
            return $this->model->ratmd_bloghub_author_slug;
        }
    }

    /**
     * Resolve the display name from the author profile, full name or login.
     * @return string
     */
    public function getDisplayName()
    {
        if (!empty($this->model->ratmd_bloghub_display_name)) {
            return $this->model->ratmd_bloghub_display_name;
        }
        
        $name = '';
        if ($this->model->first_name) {
            $name = $this->model->first_name;
        }
        if ($this->model->last_name) {
            $name = trim($name . ' ' . $this->model->last_name);
        }
        return empty($name)? ucfirst($this->model->login): $name;
    }

    /**
     * Return the author display name.
     * @return string
     */
    public function getDisplay()
    {
        return $this->getDisplayName();
    }

    /**
     * Return the author biography.
     * @return string|null
     */
    public function getAboutMe()
    {
        return $this->model->ratmd_bloghub_about_me;
    }

    /**
     * Return the author biography through the short alias.
     * @return string|null
     */
    public function getAbout()
    {
        return $this->getAboutMe();
    }

    /**
     * Count posts assigned to this author.
     * @return int
     */
    public function getCount()
    {
        return Post::where('user_id', $this->model->id)->count();
    }
}
