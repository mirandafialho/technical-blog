<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BlogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['blog.posts_path' => base_path('tests/Fixtures/Posts')]);
    }

    public function test_home_lists_the_sample_post(): void
    {
        $this->withoutVite()->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('posts', 1)
            ->where('posts.0.slug', 'sample-post')
            ->missing('posts.0.markdown'));
    }

    public function test_published_post_renders_markdown(): void
    {
        $this->withoutVite()->get('/artigos/sample-post')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Post')
            ->where('post.title', 'Artigo de demonstração')
            ->where('post.html', fn ($html) => str_contains($html, '<code class="language-php">')));
    }

    public function test_missing_posts_and_drafts_are_not_public(): void
    {
        $this->withoutVite()->get('/artigos/inexistente')->assertNotFound();
        $this->get('/artigos/como-construi-meu-blog')->assertNotFound();
    }

    public function test_about_page_loads(): void
    {
        $this->withoutVite()->get('/sobre')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('About'));
    }
}
