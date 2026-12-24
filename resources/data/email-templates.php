<?php

/*
| The standard emails, imported once and edited from the dashboard. Text in
| braces is replaced when the email is sent; every value is escaped. Body
| text uses blank lines between paragraphs and "- " for bullet points.
| Customer emails confirm receipt only: they never promise a price, a
| booking, an approval or a reply time.
*/

$lead = ['reference', 'name', 'email', 'phone', 'business', 'subject', 'message', 'link'];
$company = ['company', 'company_email', 'company_phone'];

$team = fn (string $key, string $name, string $subject, string $heading, string $body): array => [
    'key' => $key, 'name' => $name, 'audience' => 'team', 'subject' => $subject, 'heading' => $heading,
    'intro' => 'A new enquiry has arrived on the website.', 'body' => $body,
    'button_label' => 'Open in the dashboard', 'button_url' => '{link}', 'footer' => 'Contact details are in the dashboard only.',
    'variables' => [...$lead, ...$company],
];

$customer = fn (string $key, string $name, string $subject, string $heading, string $body): array => [
    'key' => $key, 'name' => $name, 'audience' => 'customer', 'subject' => $subject, 'heading' => $heading,
    'intro' => 'Hello {name},', 'body' => $body, 'button_label' => null, 'button_url' => null,
    'footer' => "You are receiving this because you contacted {company} through our website. Your reference is {reference}.",
    'variables' => [...$lead, ...$company],
];

return [
    $team('team_contact', 'New contact message', 'New message {reference}: {subject}', 'New contact message', "**Topic:** {subject}\n\n{message}"),
    $team('team_quote', 'New trade quote request', 'Trade quote {reference} from {business}', 'New trade quote request', "**Business:** {business}\n\n{subject}\n\n{message}"),
    $team('team_distributor', 'New distributor application', 'Distributor application {reference} from {business}', 'New distributor application', "**Business:** {business}\n\n{subject}\n\n{message}"),
    $team('team_trade_account', 'New trade account application', 'Trade account application {reference}: {business}', 'New trade account application', "**Business:** {business}\n\nReview the registration details before approving.\n\n{message}"),
    $team('team_property_enquiry', 'New property enquiry', 'Property enquiry {reference}: {subject}', 'New property enquiry', "{subject}\n\n{message}"),
    $team('team_property_submission', 'New property from an owner', 'Owner submission {reference}: {subject}', 'An owner offered a property', "{subject}\n\n{message}\n\nCheck the title documents with the owner before listing."),
    [
        'key' => 'team_booking', 'name' => 'WhatsApp booking tap', 'audience' => 'team',
        'subject' => 'Booking enquiry {reference}: {apartment}', 'heading' => 'Someone opened WhatsApp to book',
        'intro' => 'A visitor tapped Book on WhatsApp. Their message should arrive in the WhatsApp inbox.',
        'body' => "**Apartment:** {apartment}\n\n**Dates:** {dates}\n\n**Guests:** {guests}\n\nThis is not a confirmed booking. Record the outcome in the dashboard once you have spoken to the guest.",
        'button_label' => 'Open in the dashboard', 'button_url' => '{link}', 'footer' => null,
        'variables' => ['reference', 'apartment', 'dates', 'guests', 'link', ...$company],
    ],
    $customer('customer_contact', 'Message received', 'We have your message ({reference})', 'Thank you for contacting us', "Your message has reached the {company} team. We will reply using the details you gave us.\n\nIf your question is urgent you can also call us on {company_phone}."),
    $customer('customer_quote', 'Quote request received', 'Your trade quote request {reference}', 'Your quote request has reached our team', "Thank you for asking about our spirits portfolio. Our trade team will review your request and contact you with prices and availability.\n\nPrices are shared with registered businesses only and are confirmed in writing."),
    $customer('customer_distributor', 'Distributor application received', 'Your distributor application {reference}', 'Thank you for your application', "Our team will review the details you sent and contact you about the next steps."),
    $customer('customer_trade_account', 'Trade account application received', 'Your trade account application {reference}', 'Your application has reached our team', "We check every trade account application before it is opened. We will contact you once the review is complete.\n\nPlease keep your business registration details to hand in case we need to confirm them."),
    [
        'key' => 'customer_trade_approved', 'name' => 'Trade account approved', 'audience' => 'customer',
        'subject' => 'Your trade account with {company} is open', 'heading' => 'Your trade account is approved',
        'intro' => 'Hello {name},', 'body' => "Good news: the trade account for {business} has been approved. You can now request quotes for any brand in our portfolio.\n\n{note}",
        'button_label' => 'Request a quote', 'button_url' => '{quote_link}', 'footer' => 'Reference {reference}.',
        'variables' => ['reference', 'name', 'business', 'note', 'quote_link', ...$company],
    ],
    [
        'key' => 'customer_trade_rejected', 'name' => 'Trade account not approved', 'audience' => 'customer',
        'subject' => 'Your trade account application {reference}', 'heading' => 'About your trade account application',
        'intro' => 'Hello {name},', 'body' => "Thank you for applying for a trade account for {business}. We are not able to open the account at this time.\n\n{note}\n\nIf you have questions you can reply to this email or call {company_phone}.",
        'button_label' => null, 'button_url' => null, 'footer' => 'Reference {reference}.',
        'variables' => ['reference', 'name', 'business', 'note', ...$company],
    ],
    $customer('customer_property_enquiry', 'Property enquiry received', 'Your property enquiry {reference}', 'Thank you for your enquiry', "Your enquiry about {subject} has reached our real estate team. We will contact you to answer your questions or arrange a viewing.\n\nPlease do not make any payment for a property before you have inspected it and checked the title documents."),
    $customer('customer_property_submission', 'Property submission received', 'We have your property details ({reference})', 'Thank you for listing with us', "Our team will review the details of your property and contact you about the documents we need before it can be listed.\n\nNothing is published until you and our team have agreed the listing."),
    [
        'key' => 'customer_reply', 'name' => 'Reply to an enquiry', 'audience' => 'customer',
        'subject' => '{reply_subject}', 'heading' => 'A reply about your enquiry',
        'intro' => 'Hello {name},', 'body' => '{reply}',
        'button_label' => null, 'button_url' => null,
        'footer' => 'You are receiving this because you contacted {company} through our website. Your reference is {reference}. Reply to this email to continue the conversation.',
        'variables' => ['reference', 'name', 'reply_subject', 'reply', ...$company],
    ],
    [
        'key' => 'account_invitation', 'name' => 'Dashboard invitation', 'audience' => 'account',
        'subject' => 'Your invitation to the {company} dashboard', 'heading' => 'You have been invited',
        'intro' => 'Hello {name},', 'body' => "{inviter} has invited you to the {company} dashboard as {role}.\n\nChoose your own password with the button below. Nobody else will see it. The link works once and expires after {expires} minutes.",
        'button_label' => 'Choose your password', 'button_url' => '{link}', 'footer' => 'If you were not expecting this invitation you can ignore this email.',
        'variables' => ['name', 'inviter', 'role', 'link', 'expires', ...$company],
    ],
];
