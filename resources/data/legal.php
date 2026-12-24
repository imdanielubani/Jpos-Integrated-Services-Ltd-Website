<?php

/*
| Starting text for the legal pages, imported into the database once and
| edited from the dashboard afterwards. Text uses the article format
| (blank lines between paragraphs, "- " for bullet points) plus **bold**.
| Placeholders such as {company} and {email} are filled from the settings
| when the page is shown, so contact details stay in one place.
*/

return [
    'privacy' => [
        'who' => ['Who we are', "{company} (\"Jpos\", \"we\", \"us\") is the data controller for personal data collected through this website. We are based in {city}.\n\nIf you have any question about this policy or your data, contact us at {email} or on {phone}."],
        'collect' => ['What we collect', "We only collect what you choose to give us, and a small amount of technical information needed to run the website:\n\n- **Enquiry details**: your name, email, phone number and anything you write in a trade enquiry, property enquiry, property listing or contact form.\n- **Business details** for trade forms: business name, type, city, registration number and order details.\n- **Technical data**: server logs such as IP address, browser type and pages requested, kept for security and troubleshooting.\n\nWe do not ask for payment card details, government identity numbers or documents on this website."],
        'use' => ['How we use it', "- To respond to your request and provide the service you ask for, such as confirming a stay, preparing a trade quote or arranging a property viewing.\n- To keep the website secure, prevent spam and abuse, and fix problems.\n- To meet legal and regulatory obligations, including age restrictions for our spirits pages.\n\nWe do not sell your personal data and we do not use it for advertising profiles."],
        'basis' => ['Lawful basis', 'Under the Nigeria Data Protection Act 2023 we rely on your consent, which you give when you submit a form; on taking steps at your request before entering into a contract; on our legitimate interest in running a secure website; and on legal obligation where it applies.'],
        'cookies' => ['Cookies', "We use a small number of cookies that the website needs to work. We do not use advertising or tracking cookies.\n\n- **Session and security cookies** keep forms working and protect them against cross site request forgery.\n- **jpos_age_verified** remembers that you confirmed you are {minimum_age} or over, for {age_cookie_days} days.\n- **jpos_cookie_consent** remembers your cookie choice."],
        'sharing' => ['Sharing', "We share personal data only where needed to deliver what you asked for: with our own team, with trusted service providers who host and maintain this website, and with {partner} for spirits trade enquiries. Each is required to protect your data.\n\nIf you choose to contact us on WhatsApp, your messages are also handled under WhatsApp’s own terms and privacy policy."],
        'retention' => ['How long we keep it', 'We keep enquiry details only for as long as needed to deal with your request and any follow up, and longer only where the law requires it, for example for tax or accounting records of completed stays and orders.'],
        'rights' => ['Your rights', "You have the right to:\n\n- ask for a copy of the personal data we hold about you;\n- ask us to correct or delete it;\n- object to or restrict how we use it;\n- withdraw your consent at any time;\n- receive your data in a portable format;\n- complain to the Nigeria Data Protection Commission.\n\nTo use any of these rights, write to {email}. We may ask you to confirm your identity first."],
        'security' => ['Security', 'The website is served over an encrypted connection, forms are protected against common attacks and access to enquiry data is limited to the people who need it. No system is completely secure, so please do not send sensitive documents through website forms.'],
        'children' => ['Children', 'This website is not intended for children. Our spirits pages are restricted to visitors aged {minimum_age} and over.'],
        'changes' => ['Changes to this policy', 'We will update this page when our practices change. The date at the top shows when it was last revised.'],
    ],
    'terms' => [
        'about' => ['About these terms', 'These terms apply when you use this website, operated by {company}. By using the website you agree to them. If you do not agree, please do not use the website.'],
        'apartments' => ['Serviced apartment bookings', "- A booking request sent by WhatsApp, phone or message is not a confirmed booking. A stay is confirmed only when our team confirms it to you directly and any payment we ask for has been received.\n- Prices shown on the website are estimates. The final rate, any caution deposit and payment details are confirmed by our team before you pay.\n- No payment is taken on this website.\n- Guests must follow the house rules shown for each apartment. Valid identification may be required on arrival."],
        'spirits' => ['Premium spirits', "- Our spirits portfolio is supplied only to registered businesses. We do not sell or deliver to individual consumers.\n- The spirits pages are for visitors aged {minimum_age} and over.\n- Product information is based on details published by each producer and may change. Pricing, availability and supply terms are agreed directly with each trade customer."],
        'property' => ['Real estate', "- Property information on this website is provided in good faith for general guidance and does not form an offer or contract.\n- Buyers and tenants should inspect each property, review title documents with their own lawyer and carry out their own checks before making any payment.\n- Owners who submit a property confirm that they have the right to offer it for sale or rent."],
        'use' => ['Using the website', "- Please provide accurate information in any form you send.\n- Do not misuse the website, attempt to gain unauthorised access to it or interfere with its operation.\n- Links to other websites are provided for convenience; we are not responsible for their content."],
        'content' => ['Content and trademarks', 'The Jpos name, logo, text and photographs of our apartments belong to us. Product names and bottle images belong to their producers and are shown to present the brands we supply. Please do not copy content from this website without permission.'],
        'liability' => ['Liability', 'We work to keep the website accurate and available, but it is provided as it is. To the extent the law allows, we are not liable for losses arising from reliance on website content or from the website being unavailable. Nothing in these terms limits liability that cannot be limited by law.'],
        'law' => ['Governing law', 'These terms are governed by the laws of the Federal Republic of Nigeria.'],
        'contact' => ['Contact', 'Questions about these terms can be sent to {email}.'],
    ],
];
