<?php

namespace Tests\Feature;

use Tests\TestCase;

class NoindexAppPagesTest extends TestCase
{
    public function test_workflow_pages_are_noindex(): void
    {
        foreach (['/thank-you', '/goto?m=1&c=2', '/login', '/drawfence'] as $url) {
            $this->assertSame(
                'noindex, nofollow',
                $this->get($url)->headers->get('X-Robots-Tag'),
                $url
            );
        }
    }

    public function test_the_public_entry_page_stays_indexable(): void
    {
        $this->assertNull($this->get('/')->headers->get('X-Robots-Tag'));
    }

    public function test_robots_txt_does_not_block_crawling(): void
    {
        // Google has to be able to fetch the pages to see their noindex.
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringNotContainsString('Disallow: /', $robots);
    }
}
