<?php

namespace Database\Seeders\Content;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Laravel and WordPress articles (content lives in blog-articles.json next to this file).
 */
class BlogArticleSeeder extends Seeder
{
    /**
     * Seed (or refresh) the articles.
     */
    public function run(): void
    {
        foreach ($this->rows() as $row) {
            Post::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }
    }

    /**
     * Add articles that do not exist yet, without overwriting edits made in the admin panel.
     */
    public function insertMissing(): void
    {
        foreach ($this->rows() as $row) {
            Post::query()->firstOrCreate(['slug' => $row['slug']], $row);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function rows(): array
    {
        $fields = array_flip(['title', 'slug', 'kind', 'date_label', 'read_time', 'image', 'excerpt', 'meta_title', 'meta_description', 'meta_keywords', 'body', 'status', 'published_at']);

        return array_map(
            fn (array $article) => array_intersect_key($article, $fields),
            json_decode(File::get(__DIR__.'/blog-articles.json'), true, flags: JSON_THROW_ON_ERROR),
        );
    }
}
