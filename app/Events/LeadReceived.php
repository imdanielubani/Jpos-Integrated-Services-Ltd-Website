<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Lead;
use Illuminate\Foundation\Events\Dispatchable;

/** A visitor's form has been saved to the lead inbox. */
final class LeadReceived
{
    use Dispatchable;

    public function __construct(public readonly Lead $lead) {}
}
