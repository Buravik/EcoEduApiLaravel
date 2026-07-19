<?php

namespace Tests\Feature;

use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Database\Factories\SectionTranslationFactory;

class SectionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sections_list_returns_ok(): void
    {
        Section::factory()->count(3)->create();
        $response = $this->apiGet('sections');
        $response->assertOk();
    }

    public function test_sections_list_returns_nested_children(): void
    {
        $section1 = Section::factory()->withChildren(1)->create();
        $section1->translations()->where('locale', 'ru')->update(['title' => 'Parent Section']);

        $child = $section1->children->first();
        $child->translations()->where('locale', 'ru')->update(['title' => 'Child Section']);

        $response = $this->apiGet('sections?lang=ru');

        $response->assertOk();
        $response->assertJsonFragment(['title' => 'Parent Section']);
        $response->assertJsonFragment(['title' => 'Child Section']);
    }

}
