<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\BookingEnquiry;
use Illuminate\Foundation\Events\Dispatchable;

/** A visitor opened WhatsApp to book an apartment. */
final class BookingEnquiryReceived
{
    use Dispatchable;

    public function __construct(public readonly BookingEnquiry $enquiry) {}
}
