<?php declare(strict_types=1);

namespace RatMD\BlogHub\Behaviors;

use Backend\Models\User;
use October\Rain\Extension\ExtensionBase;
use RatMD\BlogHub\Classes\BlogHubBackendUser;

class BlogHubBackendUserModel extends ExtensionBase
{
    /**
     * Parent Post Model
     * @var User
     */
    protected User $model;

    /**
     * BlogHub Post Model DataSet
     * @var ?BlogHubBackendUser
     */
    protected ?BlogHubBackendUser $bloghubSet;

    /**
     * Attach BlogHub author helpers to a backend user.
     * @param User $model
     * @return void
     */
    public function __construct(User $model)
    {
        $this->model = $model;
        $this->registerLegacyMethods($model);
    }

    /**
     * Register the legacy author name and slug methods.
     * @deprecated Since 1.5. Use user.bloghub.display and user.bloghub.slug before 2.0.
     * @param User $model
     * @return void
     */
    private function registerLegacyMethods(User $model): void
    {
        $model->addDynamicMethod('bloghub_display', fn (): string =>
            (string) $this->getBloghubAttribute()->getDisplay());
        $model->addDynamicMethod('bloghub_slug', fn (): string =>
            (string) $this->getBloghubAttribute()->getSlug());
    }

    /**
     * Return the cached BlogHub profile for this author.
     * @return BlogHubBackendUser
     */
    public function getBloghubAttribute(): BlogHubBackendUser
    {
        if (empty($this->bloghubSet)) {
            $this->bloghubSet = new BlogHubBackendUser($this->model);
        }
        return $this->bloghubSet;
    }
}
