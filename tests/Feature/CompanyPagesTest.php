<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CompanyPagesTest extends TestCase
{
    /** @return array<string, array{string, string}> */
    public static function pages(): array
    {
        return [
            'about' => ['/about', 'Your comfort, our priority.'],
            'contact' => ['/contact', 'Talk to the Jpos team.'],
            'faq' => ['/faq', 'Frequently asked questions.'],
            'insights' => ['/insights', 'Notes on staying, pouring and building well.'],
            'article' => ['/insights/questions-to-ask-before-buying-land', 'Questions to ask before you buy land or property'],
            'privacy' => ['/privacy-policy', 'Nigeria Data Protection Act 2023'],
            'terms' => ['/terms', 'Federal Republic of Nigeria'],
        ];
    }

    #[Test]
    #[DataProvider('pages')]
    public function each_page_renders(string $path, string $text): void
    {
        $this->get($path)->assertOk()->assertSee($text);
    }

    #[Test]
    public function insights_list_every_guide_and_articles_suggest_three_more(): void
    {
        $this->get('/insights')->assertOk()->assertSee('Making a long stay feel like home');

        $this->get('/insights/making-a-long-stay-feel-like-home')
            ->assertOk()
            ->assertViewHas('related', fn ($related) => $related->count() === 3
                && $related->doesntContain('slug', 'making-a-long-stay-feel-like-home'));
    }

    #[Test]
    public function old_journal_links_redirect_to_insights(): void
    {
        $this->get('/journal')->assertRedirect('/insights');
        $this->get('/journal/questions-to-ask-before-buying-land')
            ->assertStatus(301)
            ->assertRedirect(route('blog.show', 'questions-to-ask-before-buying-land'));
    }

    #[Test]
    public function the_faq_publishes_faq_schema(): void
    {
        $this->get('/faq')->assertSee('"@type":"FAQPage"', false)->assertSee('Can I buy a bottle for myself?');
    }

    #[Test]
    public function articles_publish_article_schema(): void
    {
        $this->get('/insights/building-a-spirits-list-for-your-venue')->assertSee('"@type":"Article"', false);
    }

    #[Test]
    public function the_contact_topic_can_be_preselected(): void
    {
        $this->get('/contact?topic=property')->assertSee('<option value="property" selected', false);
    }

    #[Test]
    public function the_contact_form_validates_and_reports_honestly(): void
    {
        $this->post('/contact', [])->assertSessionHasErrors(['topic', 'name', 'email', 'message', 'consent']);

        $this->followingRedirects()->post('/contact', [
            'topic' => 'general', 'name' => 'Test Visitor', 'email' => 'visitor@example.com', 'message' => 'A test message for the team.', 'consent' => '1',
        ])->assertOk()->assertSee('has reached our team');
    }

    #[Test]
    public function the_privacy_policy_lists_the_real_cookies(): void
    {
        $this->get('/privacy-policy')->assertSee('jpos_age_verified')->assertSee('jpos_cookie_consent');
    }

    #[Test]
    public function missing_pages_show_the_branded_404(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('This page has checked out.')->assertSee('noindex', false);
    }
}
