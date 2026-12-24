<?php

declare(strict_types=1);

namespace App\Admin;

use App\Audit\Audit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Saves a new order for a list of records from the up and down buttons
 * on a dashboard list, then records it in the audit trail.
 */
final class Reorder
{
    /** @param class-string<Model> $model */
    public static function apply(Request $request, string $model, string $module, string $description): void
    {
        $ids = $request->validate([
            'order' => ['required', 'array', 'max:500'],
            'order.*' => ['integer', 'distinct', Rule::exists($model, 'id')],
        ])['order'];

        DB::transaction(function () use ($model, $ids): void {
            foreach (array_values($ids) as $position => $id) {
                // Saving each model keeps the content cache in step.
                $record = $model::query()->find($id);
                if ($record && $record->getAttribute('sort_order') !== $position + 1) {
                    $record->setAttribute('sort_order', $position + 1)->save();
                }
            }
        });

        Audit::record('reordered', $module, null, $description, new: ['order' => array_values($ids)]);
    }
}
