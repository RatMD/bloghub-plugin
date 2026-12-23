<?php declare(strict_types=1);

namespace RatMD\BlogHub\ReportWidgets;

use Backend\Classes\ReportWidgetBase;
use Carbon\CarbonImmutable;
use Lang;
use RainLab\Blog\Models\Post;

class PostsStatistics extends ReportWidgetBase
{
    /**
     * Initialize the statistics widget without additional setup.
     * @return void
     */
    public function init()
    {
    }

    /**
     * Define the settings for the post statistics widget.
     * @return array
     */
    public function defineProperties()
    {
        return [
            'defaultDateRange' => [
                'title'         => 'ratmd.bloghub::lang.components.post.date_range',
                'description'   => 'ratmd.bloghub::lang.components.post.date_range_comment',
                'type'          => 'dropdown',
                'default'       => '14 days',
            ],
        ];
    }

    /**
     * List the available reporting periods.
     * @return array
     */
    public function getDefaultDateRangeOptions(): array
    {
        return [
            '7 days'        => Lang::get('ratmd.bloghub::lang.components.post.7days'),
            '14 days'       => Lang::get('ratmd.bloghub::lang.components.post.14days'),
            '31 days'       => Lang::get('ratmd.bloghub::lang.components.post.31days'),
            '3 months'      => Lang::get('ratmd.bloghub::lang.components.post.3months'),
            '6 months'      => Lang::get('ratmd.bloghub::lang.components.post.6months'),
            '12 months'     => Lang::get('ratmd.bloghub::lang.components.post.12months')
        ];
    }

    /**
     * Load the shared BlogHub dashboard styles.
     * @return void
     */
    protected function loadAssets()
    {
        $this->addCss('/plugins/ratmd/bloghub/assets/css/dashboard.css');
    }

    /**
     * Group published articles and their lifetime counters into seven calendar intervals.
     * @param string $range
     * @return array
     */
    protected function statistics(string $range): array
    {
        $end = CarbonImmutable::tomorrow();
        $amount = (int) $range;
        $start = str_ends_with($range, 'days')
            ? $end->subDays($amount)
            : $end->subMonthsNoOverflow($amount);
        $days = (int) $start->diff($end)->days;
        $totals = Post::isPublished()
            ->where('published_at', '>=', $start)
            ->selectRaw('DATE(published_at) AS day, COUNT(*) AS posts,
                SUM(ratmd_bloghub_views) AS views, SUM(ratmd_bloghub_unique_views) AS visitors')
            ->groupByRaw('DATE(published_at)')
            ->get()
            ->keyBy('day');

        $result = ['posts' => [], 'views' => [], 'visitors' => []];
        for ($i = 0; $i < 7; $i++) {
            $from = $start->addDays(intdiv($i * $days, 7));
            $until = $start->addDays(intdiv(($i + 1) * $days, 7));
            $label = $from->format('j M');
            if ($days > 7) {
                $label .= ' – ' . $until->subDay()->format('j M');
            }

            $posts = $views = $visitors = 0;
            for ($day = $from; $day < $until; $day = $day->addDay()) {
                $daily = $totals->get($day->toDateString());
                $posts += (int) ($daily->posts ?? 0);
                $views += (int) ($daily->views ?? 0);
                $visitors += (int) ($daily->visitors ?? 0);
            }

            $result['posts'][$label] = $posts;
            $result['views'][] = [$from->getTimestamp() * 1000, $views];
            $result['visitors'][] = [$from->getTimestamp() * 1000, $visitors];
        }

        return $result;
    }

    /**
     * Render both charts from the same query.
     * @param string $range
     * @return array
     */
    protected function charts(string $range): array
    {
        $data = $this->statistics($range);

        return [
            'range' => $range,
            'publishedStatistics' => $this->makePartial('published-statistics', ['statistics' => $data['posts']]),
            'generalStatistics' => $this->makePartial('general-statistics', ['statistics' => $data]),
        ];
    }

    /**
     * Render the post statistics widget.
     * @return string
     */
    public function render(): string
    {
        $range = $this->property('defaultDateRange');
        return $this->makePartial('widget', $this->charts(
            is_string($range) && isset($this->getDefaultDateRangeOptions()[$range]) ? $range : '14 days'
        ));
    }

    /**
     * Refresh the charts for the selected period.
     * @return array
     */
    public function onChangeRange(): array
    {
        $range = input('range');
        $charts = $this->charts(
            is_string($range) && isset($this->getDefaultDateRangeOptions()[$range]) ? $range : '14 days'
        );

        return [
            'range' => $charts['range'],
            '#' . $this->getId('publishedStatistics') => $charts['publishedStatistics'],
            '#' . $this->getId('generalStatistics') => $charts['generalStatistics'],
        ];
    }
}
