<?php declare(strict_types=1);

namespace RatMD\BlogHub\Components;

use Illuminate\Pagination\LengthAwarePaginator;
use Redirect;
use RainLab\Blog\Components\Posts;
use RainLab\Blog\Models\Post;

class PostsByDate extends Posts
{
    /**
     * Post Date Archive array
     * @var array
     */
    public $date = [];

    /**
     * Post Date Archive Type 
     * @var ?string
     */
    public $dateType = null;

    /**
     * Formatted Date Archive String
     * @var string
     */
    public $dateFormat = '';

    /**
     * Describe the date archive in the CMS editor.
     * @return array
     */
    public function componentDetails()
    {
        return [
            'name'          => 'ratmd.bloghub::lang.components.date.label',
            'description'   => 'ratmd.bloghub::lang.components.date.comment'
        ];
    }

    /**
     * Define the date filter and archive options.
     * @return array
     */
    public function defineProperties()
    {
        $properties = parent::defineProperties();
        $properties['dateFilter'] = [
            'title'         => 'ratmd.bloghub::lang.components.date.filter',
            'description'   => 'ratmd.bloghub::lang.components.date.filter_comment',
            'type'          => 'string',
            'default'       => '{{ :date }}',
            'group'         => 'ratmd.bloghub::lang.components.bloghub_group',
        ];
        return $properties;
    }

    /**
     * Merge the date archive defaults with the layout settings.
     * @return array
     */
    protected function getBlogHubConfig()
    {
        /** @var \Cms\Classes\Controller $controller */
        $controller = $this->controller;
        $config = $controller->getLayout()?->getComponent('bloghubBase');
        if ($config) {
            $config = $config->getProperties();
        }

        return array_merge([
            'archiveAuthor' => 'blog/author',
            'archiveDate' => 'blog/date',
            'archiveTag' => 'blog/tag',
            'authorUseSlugOnly' =>'0',
            'date404OnInvalid' => '1',
            'date404OnEmpty' => '1',
            'tagAllowMultiple' => '0',
        ], $config ?? []);
    }

    /**
     * Load the date archive and handle invalid dates or page numbers.
     * @return \Symfony\Component\HttpFoundation\Response|null
     */
    public function onRun()
    {
        /** @var \Cms\Classes\Controller $controller */
        $controller = $this->controller;

        $this->prepareVars();
        $this->category = $this->page['category'] = $this->loadCategory();

        [$date, $type] = $this->loadDate();
        if (empty($date)) {
            if ($this->getBlogHubConfig()['date404OnInvalid'] === '1') {
                $this->setStatusCode(404);
                return $controller->run('404');
            }
        }

        // Set Page Properties
        $this->date = $this->page['date'] = $date;
        $this->dateType = $this->page['dateType'] = $type;
        if (!empty($date)) {
            $this->dateFormat = $this->page['dateFormat'] = $this->formatDate($this->date);
            $this->posts = $this->page['posts'] = $this->listPosts();
        } else {
            $this->dateFormat = $this->page['dateFormat'] = null;
            $this->posts = $this->page['posts'] = new LengthAwarePaginator(
                [], 0, max(1, (int) $this->property('postsPerPage')), 1
            );
            return null;
        }

        // Return 404 on empty date archives
        if ($this->posts->count() === 0) {
            if ($this->getBlogHubConfig()['date404OnEmpty'] === '1') {
                $this->setStatusCode(404);
                return $controller->run('404');
            }
        }

        // Set Latest Page Number
        if ($pageNumberParam = $this->paramName('pageNumber')) {
            $currentPage = $this->property('pageNumber');

            if ($currentPage > ($lastPage = $this->posts->lastPage()) && $currentPage > 1) {
                return Redirect::to($this->currentPageUrl([$pageNumberParam => $lastPage]));
            }
        }
    }

    /**
     * Paginate posts published during the selected period.
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    protected function listPosts()
    {
        $date = $this->date;
        // An unknown category must not broaden the archive to every category.
        if (!$this->category && trim((string) $this->property('categoryFilter')) !== '') {
            return new LengthAwarePaginator([], 0, max(1, (int) $this->property('postsPerPage')), 1);
        }

        $category = $this->category ? $this->category->id : null;
        $categorySlug = $this->category ? $this->category->slug : null;

        // Start and End Date
        if (isset($date['day'])) {
            $start_date = $date['year'] . '-' . substr('0' . $date['month'], -2) . '-' . substr('0' . $date['day'], -2) . ' 00:00:00';
            $end_date = $date['year'] . '-' . substr('0' . $date['month'], -2) . '-' . substr('0' . $date['day'], -2) . ' 23:59:59';
        } else if (isset($date['month'])) {
            $last_day = date('t', strtotime("{$date['year']}-{$date['month']}-01"));
            $start_date = $date['year'] . '-' . substr('0' . $date['month'], -2) . '-01 00:00:00';
            $end_date = $date['year'] . '-' . substr('0' . $date['month'], -2) . '-' . $last_day. ' 23:59:59';
        } else if (isset($date['week'])) {
            $datetime = new \DateTime();
            $datetime->setISODate($date['year'], $date['week']);

            $start_date = $datetime->format('Y-m-d') . ' 00:00:00';
            $datetime->modify('+6 days');
            $end_date = $datetime->format('Y-m-d') . ' 23:59:59';
        } else {
            $start_date = $date['year'] . '-01-01 00:00:00';
            $end_date = $date['year'] . '-12-31 23:59:59';
        }

        /*
         * List all the posts, eager load their categories
         */
        $isPublished = !parent::checkEditor();

        $posts = Post::with(['categories', 'featured_images', 'ratmd_bloghub_tags'])
            ->whereBetween('published_at', [$start_date, $end_date])
            ->listFrontEnd([
                'page'             => $this->property('pageNumber'),
                'sort'             => $this->property('sortOrder'),
                'perPage'          => $this->property('postsPerPage'),
                'search'           => trim(input('search') ?? ''),
                'category'         => $category,
                'published'        => $isPublished,
                'exceptPost'       => is_array($this->property('exceptPost'))
                    ? $this->property('exceptPost')
                    : preg_split('/,\s*/', $this->property('exceptPost'), -1, PREG_SPLIT_NO_EMPTY),
                'exceptCategories' => is_array($this->property('exceptCategories'))
                    ? $this->property('exceptCategories')
                    : preg_split('/,\s*/', $this->property('exceptCategories'), -1, PREG_SPLIT_NO_EMPTY),
            ]);

        /*
         * Add a "url" helper attribute for linking to each post and category
         */
        $posts->each(function($post) use ($categorySlug) {
            $post->setUrl($this->postPage, $this->controller, ['category' => $categorySlug]);

            $post->categories->each(function($category) {
                $category->setUrl($this->categoryPage, $this->controller);
            });
        });

        return $posts;
    }
    
    /**
     * Parse the archive date and identify the period it covers.
     * @return array{0: array|null, 1: string|null}
     */
    protected function loadDate()
    {
        $filter = (string) $this->property('dateFilter');
        if (!preg_match('/^(\d{4})(?:-(\d{2})(?:-(\d{2}))?|_(\d{1,2}))?$/D', $filter, $parts)) {
            return [null, null];
        }

        $year = (int) $parts[1];
        if ($year < 1970 || $year > (int) date('Y')) {
            return [null, null];
        }

        if (isset($parts[4])) {
            $week = (int) $parts[4];
            $lastWeek = (int) (new \DateTimeImmutable("$year-12-28"))->format('W');
            return $week > 0 && $week <= $lastWeek ? [compact('year', 'week'), 'week'] : [null, null];
        }

        if (!isset($parts[2])) {
            return [compact('year'), 'year'];
        }

        $month = (int) $parts[2];
        $day = (int) ($parts[3] ?? 1);
        if (!checkdate($month, $day, $year)) {
            return [null, null];
        }

        return isset($parts[3])
            ? [compact('year', 'month', 'day'), 'day']
            : [compact('year', 'month'), 'month'];
    }

    /**
     * Format a day, week, month or year for the archive heading.
     * @param array $date
     * @return string
     */
    protected function formatDate(array $date)
    {
        if (isset($date['day'])) {
            return date('F, d. Y', strtotime("{$date['year']}-{$date['month']}-{$date['day']} 00:00:00"));
        } else if (isset($date['month'])) {
            return date('F, Y', strtotime("{$date['year']}-{$date['month']}-01 00:00:00"));
        } else if (isset($date['week'])) {
            $datetime = new \DateTime();
            $datetime->setISODate($date['year'], $date['week']);
            return $datetime->format('\WW, o');
        } else {
            return $date['year'];
        }
    }
}
