<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class PortfolioCatalog
{
    private const PAGE_SIZE = 6;

    public function categories(): array
    {
        return array_values(array_unique(array_column(config('portfolio.projects'), 'category')));
    }

    public function listing(string $query, string $category, int $page): array
    {
        $matches = [];
        foreach (config('portfolio.projects') as $slug => $record) {
            if ($category && $record['category'] !== $category) {
                continue;
            }
            $names = [__("projects.$slug.name", [], 'ar'), __("projects.$slug.name", [], 'en'), str_replace('-', ' ', $slug)];
            // Retain Arabic searches for names used before the terminology review.
            $names[] = config("portfolio.search_aliases.$slug", '');
            if ($query !== '' && ! Str::contains(str_replace('²', '2', implode(' ', $names)), str_replace('²', '2', $query), ignoreCase: true)) {
                continue;
            }
            $matches[] = $slug;
        }
        $total = count($matches);
        $pages = max(1, (int) ceil($total / self::PAGE_SIZE));
        abort_unless($page >= 1 && $page <= $pages, 404);
        $projects = array_map($this->card(...), array_slice($matches, ($page - 1) * self::PAGE_SIZE, self::PAGE_SIZE));

        return compact('projects', 'page', 'pages', 'total', 'query', 'category');
    }

    public function featured(): array
    {
        return $this->cards(array_slice(config('portfolio.featured'), 0, 3));
    }

    public function cards(array $slugs): array
    {
        return array_map($this->card(...), $slugs);
    }

    public function detail(string $slug): array
    {
        $record = config('portfolio.projects')[$slug] ?? abort(404);
        $text = __("projects.$slug");

        $gallery = $this->approvedImages($slug);

        return $this->card($slug, $gallery) + Arr::only($text, ['overview', 'challenge', 'solution', 'features']) + [
            'technologies' => $record['technologies'],
            'gallery' => $gallery,
        ];
    }

    public function related(string $slug): array
    {
        $all = config('portfolio.projects');
        $current = $all[$slug];
        $ranked = [];
        foreach ($all as $other => $item) {
            if ($slug === $other) {
                continue;
            }
            if (in_array($other, $current['related'] ?? [], true) || in_array($slug, $item['related'] ?? [], true)) {
                $ranked[$other] = 1;
            } elseif (isset($current['group']) && $current['group'] === ($item['group'] ?? null)) {
                $ranked[$other] = 0;
            } elseif ($item['category'] === $current['category']) {
                $ranked[$other] = 1;
            } elseif (__("projects.$slug.platform") === __("projects.$other.platform")) {
                $ranked[$other] = 2;
            }
        }
        asort($ranked);

        return array_map($this->card(...), array_slice(array_keys($ranked), 0, 3));
    }

    private function card(string $slug, ?array $gallery = null): array
    {
        $category = config('portfolio.projects')[$slug]['category'];

        $cover = ($gallery ?? $this->approvedImages($slug))[0] ?? null;

        return compact('slug', 'category', 'cover') + Arr::only(__("projects.$slug"), ['name', 'summary', 'platform', 'industry']);
    }

    private function approvedImages(string $slug): array
    {
        $images = [];
        $review = config('portfolio.review')[$slug] ?? null;
        $base = $review ? "/_review/$slug" : "/images/portfolio/$slug";
        foreach ($review ?? config('portfolio.galleries')[$slug] ?? [] as $image) {
            if ((! $review && ($image['approved'] ?? false) !== true) || empty($image['alt']['en']) || empty($image['alt']['ar'])) {
                continue;
            }
            $file = $image['file'] ?? '';
            if (! preg_match('/^[a-z0-9-]+\.(webp|avif|jpg|png)$/D', $file)) {
                continue;
            }
            $path = "$base/$file";
            $size = $this->imageSize($path);
            if (! $size) {
                continue;
            }

            $entry = [
                'src' => $path,
                'alt' => $image['alt'][app()->getLocale()],
                'width' => $size[0],
                'height' => $size[1],
                'frame' => in_array($image['frame'] ?? '', ['phone', 'web', 'desktop'], true) ? $image['frame'] : 'art',
            ];
            if (isset($image['small']) && preg_match('/^[a-z0-9-]+\.(webp|avif)$/D', $image['small'])) {
                $small = "$base/".$image['small'];
                $dimensions = $this->imageSize($small);
                if ($dimensions && $dimensions[0] < $size[0] && abs($dimensions[1] - $dimensions[0] * $size[1] / $size[0]) <= 1) {
                    $entry['srcset'] = $small.' '.$dimensions[0].'w, '.$path.' '.$size[0].'w';
                }
            }
            $images[] = $entry;
        }

        return $images;
    }

    private function imageSize(string $path): ?array
    {
        $file = str_starts_with($path, '/_review/')
            ? storage_path('app/private/portfolio/'.substr($path, strlen('/_review/')))
            : public_path($path);
        if (! is_file($file) || is_link($file) || ! is_readable($file)) {
            return null;
        }

        $size = @getimagesize($file);

        return $size && in_array($size[2], [IMAGETYPE_WEBP, IMAGETYPE_AVIF, IMAGETYPE_JPEG, IMAGETYPE_PNG], true) ? $size : null;
    }
}
