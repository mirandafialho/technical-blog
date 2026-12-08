<?php

namespace App\Blog;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

final class Posts
{
    public function all(): array
    {
        return collect(File::glob(config('blog.posts_path').'/*.md'))
            ->map(function (string $path): ?array {
                if (! preg_match('/\A(\d{4}-\d{2}-\d{2})-([a-z0-9]+(?:-[a-z0-9]+)*)\.md\z/', basename($path), $name)) {
                    return null;
                }

                $date = $name[1];
                [$year, $month, $day] = array_map('intval', explode('-', $date));

                if (! checkdate($month, $day, $year) || $date > now()->toDateString()) {
                    return null;
                }

                $source = File::get($path);

                if (! preg_match('/\A# +([^\r\n]+)\R/', $source, $heading)) {
                    return null;
                }

                return [
                    'date' => $date,
                    'slug' => $name[2],
                    'title' => trim($heading[1]),
                    'markdown' => ltrim(substr($source, strlen($heading[0]))),
                ];
            })
            ->filter()
            ->sortByDesc('date')
            ->values()
            ->all();
    }

    public function listing(): array
    {
        return array_map(fn (array $post) => array_diff_key($post, ['markdown' => true]), $this->all());
    }

    public function find(string $slug): ?array
    {
        $post = collect($this->all())->firstWhere('slug', $slug);

        if ($post === null) {
            return null;
        }

        $post['html'] = Str::markdown($post['markdown'], [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
        unset($post['markdown']);

        return $post;
    }
}
