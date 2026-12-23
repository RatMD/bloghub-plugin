<?php declare(strict_types=1);

namespace RatMD\BlogHub\Behaviors;

use Cms\Classes\Controller;
use October\Rain\Database\Scopes\NestedTreeScope;
use October\Rain\Extension\ExtensionBase;
use RainLab\Blog\Models\Post;
use RatMD\BlogHub\Classes\BlogHubPost;
use RatMD\BlogHub\Models\Comment;
use RatMD\BlogHub\Models\Meta;
use RatMD\BlogHub\Models\Tag;

class BlogHubPostModel extends ExtensionBase
{
    /**
     * Parent Post Model
     * @var Post
     */
    protected Post $model;

    /** @var array<string, string> Field types attached by the post editor. */
    private array $postFieldTypes = [];

    /**
     * Remember which editor inputs mask their stored value.
     * @param array $types
     * @return void
     */
    public function setPostFieldTypes(array $types): void
    {
        $this->postFieldTypes = $types;
    }

    /**
     * BlogHub Post Model DataSet
     * @var ?BlogHubPost
     */
    protected ?BlogHubPost $bloghubSet;

    /**
     * Register post relations, tag filtering and legacy helpers.
     * @param Post $model
     * @return void
     */
    public function __construct(Post $model)
    {
        $this->model = $model;
        $this->registerLegacyMethods($model);

        // Add Blog Comments
        $model->hasMany['ratmd_bloghub_comments'] = [
            Comment::class
        ];

        $model->hasMany['ratmd_bloghub_comments_count'] = [
            Comment::class,
            'count' => true
        ];

        // Add Blog Meta
        $model->morphMany['ratmd_bloghub_meta'] = [
            Meta::class,
            'table' => 'ratmd_bloghub_meta',
            'name' => 'metable',
        ];

        // Add Blog Tags
        $model->belongsToMany['ratmd_bloghub_tags'] = [
            Tag::class,
            'table' => 'ratmd_bloghub_tags_posts',
            'order' => 'slug'
        ];

        // Add Temporary Form JSONable
        $model->addJsonable('ratmd_bloghub_meta_temp');
        
        // Handle Backend Form Submits
        $model->bindEvent('model.beforeSave', fn() => $this->beforeSave());
        
        // Register Tags Scope
        $model->addDynamicMethod('scopeFilterTags', function ($query, $tags) {
            return $query->whereHas('ratmd_bloghub_tags', function($q) use ($tags) {
                $q->withoutGlobalScope(NestedTreeScope::class)->whereIn('id', $tags);
            });
        });
    }

    /**
     * Register the legacy post metadata, navigation and recommendation methods.
     * @deprecated Since 1.5. Use the post.bloghub accessor before upgrading to 2.0.
     * @param Post $model
     * @return void
     */
    private function registerLegacyMethods(Post $model): void
    {
        $model->addDynamicMethod('ratmd_bloghub_meta_data', fn (): array =>
            $this->getBloghubAttribute()->getMeta());
        $model->addDynamicMethod('bloghub_similar_posts', fn (int $limit = 3, mixed $exclude = null): array =>
            $this->getBloghubAttribute()->getRelated($limit, $exclude));
        $model->addDynamicMethod('bloghub_random_posts', fn (int $limit = 3, mixed $exclude = null): array =>
            $this->getBloghubAttribute()->getRandom($limit, $exclude));
        $model->addDynamicMethod('bloghub_next_post', fn (): ?Post =>
            $this->getBloghubAttribute()->getNext());
        $model->addDynamicMethod('bloghub_prev_post', fn (): ?Post =>
            $this->getBloghubAttribute()->getPrevious());
        $model->addDynamicMethod('bloghub_next_post_in_category', fn (): ?Post =>
            $this->getBloghubAttribute()->getNext(1, true));
        $model->addDynamicMethod('bloghub_prev_post_in_category', fn (): ?Post =>
            $this->getBloghubAttribute()->getPrevious(1, true));
    }

    /**
     * Return the cached BlogHub helpers for this post.
     * @return BlogHubPost
     */
    public function getBloghubAttribute(): BlogHubPost
    {
        if (empty($this->bloghubSet)) {
            $this->bloghubSet = new BlogHubPost($this->model);
        }
        return $this->bloghubSet;
    }

    /**
     * Save post metadata or defer it until the new post exists.
     * @return void
     */
    protected function beforeSave()
    {
        $metaset = $this->model->ratmd_bloghub_meta_temp;
        unset($this->model->attributes['ratmd_bloghub_meta_temp']);
        if (!is_array($metaset)) {
            return;
        }

        // October always renders password inputs blank, even when a value exists.
        foreach ($this->postFieldTypes as $key => $type) {
            if ($type === 'password' && in_array($metaset[$key] ?? null, [null, ''], true)) {
                unset($metaset[$key]);
            }
        }
        if (!$metaset) {
            return;
        }

        // Find Meta or Create a new one
        $existing = $this->model->ratmd_bloghub_meta;

        foreach ($metaset AS $name => &$value) {
            $meta = $existing->where('name', '=', $name);
            if ($meta->count() === 1) {
                $meta = $meta->first();
                $meta->value = $value;
            } else {
                $meta = new Meta([
                    'name' => $name, 
                    'value' => $value
                ]);
                $meta->metable_type = get_class($this->model);
                $meta->save();
            }

            $value = $meta;
        }

        // Store Metaset
        if ($this->model->exists) {
            $this->model->ratmd_bloghub_meta()->saveMany($metaset);
        } else {
            $model = $this->model;
            $sessionKey = uniqid('session_key', true);

            $this->model->sessionKey = $sessionKey;
            array_walk($metaset, function($meta) use ($model, $sessionKey) {
                $model->ratmd_bloghub_meta()->add($meta, $sessionKey);
            });
        }
    }

    /**
     * Set tag archive URLs using the active layout.
     * @return void
     */
    protected function afterFetch()
    {
        $tags = $this->model->ratmd_bloghub_tags;
        if ($tags->count() === 0) {
            return;
        }

        /** @var Controller|null */
        $ctrl = Controller::getController();
        if ($ctrl instanceof Controller && !empty($ctrl->getLayout())) {
            $viewBag = $ctrl->getLayout()->getViewBag()->getProperties();
            
            // Set Tag URL
            if (isset($viewBag['bloghubTagPage'])) {
                $tags->each(fn ($tag) => $tag->setUrl($viewBag['bloghubTagPage'], $ctrl));
            }
        }
    }
}
