<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\TradeAccount;
use Illuminate\Foundation\Events\Dispatchable;

/** A trade account application was approved or rejected. */
final class TradeAccountDecided
{
    use Dispatchable;

    public function __construct(public readonly TradeAccount $account) {}
}
