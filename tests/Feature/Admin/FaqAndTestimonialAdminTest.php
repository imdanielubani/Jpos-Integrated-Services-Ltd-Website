<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FaqAndTestimonialAdminTest extends TestCase
{
    private function editor(): User
    {
        $user = User::factory()->create()->assignRole('Content Editor');
        $this->actingAs($user);

        return $user;
    }

    #[Test]
    public function a_new_question_appears_on_the_faq_page(): void
    {
        $this->editor();

        $this->post('/team-desk/content/faqs', [
            'topic' => 'Serviced apartments', 'question' => 'Do you allow early check in?', 'answer' => 'Ask on WhatsApp and we will check the calendar.', 'is_published' => '1',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/faq')->assertSee('Do you allow early check in?');
    }

    #[Test]
    public function hidden_questions_stay_off_the_page_and_order_is_saved(): void
    {
        $this->editor();
        $faq = Faq::orderBy('sort_order')->firstOrFail();

        $this->put("/team-desk/content/faqs/{$faq->id}", ['topic' => $faq->topic, 'question' => $faq->question, 'answer' => $faq->answer])->assertRedirect();
        $this->get('/faq')->assertDontSee($faq->question);

        $ids = Faq::orderBy('sort_order')->pluck('id')->reverse()->values()->all();
        $this->post('/team-desk/content/faqs/order', ['order' => $ids])->assertRedirect();
        $this->assertSame(1, Faq::find($ids[0])->sort_order);
        $this->assertTrue(AuditLog::where('action', 'reordered')->where('module', 'faqs')->exists());
    }

    #[Test]
    public function reviews_cannot_be_published_without_permission_from_the_person(): void
    {
        $this->editor();
        $review = ['quote' => 'A lovely, quiet stay.', 'name' => 'Amaka O.', 'source' => 'Google review', 'is_published' => '1'];

        $this->post('/team-desk/content/testimonials', $review)->assertSessionHasErrors('is_published');
        $this->assertSame(0, Testimonial::where('quote', 'A lovely, quiet stay.')->count());

        $this->post('/team-desk/content/testimonials', [...$review, 'consent_confirmed' => '1'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('A lovely, quiet stay.');
    }

    #[Test]
    public function managers_of_other_divisions_cannot_edit_content(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Spirits Manager'));

        $this->get('/team-desk/content/faqs')->assertForbidden();
        $this->get('/team-desk/content/testimonials')->assertForbidden();
    }
}
