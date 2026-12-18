<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    public function test_homepage_exposes_composer_metadata_and_person_schema(): void
    {
        $response = $this->get('/');

        $jsonLdMatchCount = preg_match(
            '/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s',
            $response->getContent(),
            $jsonLdMatches,
        );
        $this->assertSame(1, $jsonLdMatchCount);

        $personSchema = json_decode($jsonLdMatches[1], true, flags: JSON_THROW_ON_ERROR);

        $response->assertOk()
            ->assertSee('<title>James Myhill | Composer &amp; Film Composer</title>', false)
            ->assertSee('name="description"', false)
            ->assertSee('name="robots" content="index, follow"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false);

        $this->assertSame('https://schema.org', $personSchema['@context']);
        $this->assertSame('Person', $personSchema['@type']);
        $this->assertSame('Composer and Film Composer', $personSchema['jobTitle']);

        $response
            ->assertSee('Composer &amp; Film Composer', false);
    }

    public function test_playlists_page_has_a_distinct_title_and_description(): void
    {
        $response = $this->get('/playlists');

        $response->assertOk()
            ->assertSee('<title>Curated Playlists | James Myhill Composer</title>', false)
            ->assertSee('name="description" content="Explore James Myhill’s curated playlists', false)
            ->assertSee('<h1>Curated Playlists</h1>', false);
    }
}
