<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    public function test_portfolio_page_contains_selected_compositions_credits_and_audio_visual_work(): void
    {
        $response = $this->get('/portfolio');

        $response->assertOk()
            ->assertSee('<title>Film Composer Portfolio | James Myhill</title>', false)
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('href="'.asset('favicon.svg').'"', false)
            ->assertSee('Portfolio / Selected Compositions')
            ->assertSee('Selected Compositions')
            ->assertSee('Portfolio / Credits')
            ->assertSee('Audio-Visual Sync Work (Non-commercial)')
            ->assertSee('href="'.route('portfolio').'"', false)
            ->assertSee('class="text-white">A composition to short film', false)
            ->assertSee('class="text-white">A visual interpretation soundtrack', false)
            ->assertSee('class="text-white">Entry for "The Composer\'s Journey"', false)
            ->assertSee('WCB5TaUnfyc')
            ->assertSee('NiIBd2tlkMs')
            ->assertSee('l53qlNy6ZD4')
            ->assertSee("reflect the composer's frustration", false)
            ->assertSeeTextInOrder(['Portfolio / Credits', 'Audio-Visual Sync Work']);
    }

    public function test_home_page_no_longer_contains_portfolio_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertDontSee('id="selected-compositions"', false)
            ->assertDontSee('Portfolio / Credits')
            ->assertSee('Portfolio / Selected Compositions')
            ->assertSee('>Main</a>', false)
            ->assertDontSee('>Intro</a>', false)
            ->assertDontSee('>Latest</a>', false);
    }
}
