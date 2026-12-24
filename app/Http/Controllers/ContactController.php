<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Leads\LeadIntake;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $topic = $request->query('topic');

        return view('pages.contact.index', [
            'seo' => new Seo(
                title: 'Contact Jpos Integrated Services',
                description: 'Call, WhatsApp or email Jpos Integrated Services about serviced apartments, premium spirits trade supply or real estate in Abuja.',
                canonical: route('contact'),
            ),
            'topic' => array_key_exists((string) $topic, ContactRequest::TOPICS) ? $topic : null,
            'outcome' => session('contact_outcome'),
        ]);
    }

    public function store(ContactRequest $request, LeadIntake $intake): RedirectResponse
    {
        $details = $request->details();
        $topic = ContactRequest::TOPICS[$details['topic']];
        $lead = $intake->contact($details, $topic, route('contact'));

        return to_route('contact')
            ->with('contact_outcome', [
                'reference' => $lead->reference,
                'summary' => ['Topic' => $topic, 'Name' => $details['name']],
                'whatsapp' => "Hello Jpos Integrated, my reference is {$lead->reference}. I have a question about {$topic}.",
            ])
            ->withFragment('form');
    }
}
