<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Models\SettingRevision;
use App\Settings\Settings;
use App\Settings\SettingsRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Settings screens built from SettingsRegistry. Each save is a revision
 * that can be put back. Secrets such as mail passwords are not settings
 * and never appear here.
 */
final class SettingsController extends Controller
{
    public function __construct(private readonly Settings $settings) {}

    public function index(Request $request): RedirectResponse
    {
        foreach (SettingsRegistry::groups() as $key => $group) {
            if ($request->user()->can($group['permission'])) {
                return to_route('admin.settings.edit', $key);
            }
        }
        foreach (['users.manage' => 'admin.users.index', 'audit.view' => 'admin.audit.index'] as $permission => $route) {
            if ($request->user()->can($permission) && Route::has($route)) {
                return to_route($route);
            }
        }

        abort(403);
    }

    public function edit(Request $request, string $group): View
    {
        $definition = $this->group($request, $group);

        return view('admin.settings.edit', [
            'key' => $group,
            'group' => $definition,
            'values' => collect($definition['fields'])->mapWithKeys(fn ($f, string $field): array => [$field => config("jpos.{$field}")])->all(),
            'revisions' => SettingRevision::with('user:id,name')->where('group', $group)->latest('id')->limit(8)->get(),
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        $definition = $this->group($request, $group);
        $rules = collect($definition['fields'])->mapWithKeys(fn (array $f, string $field): array => [$this->input($field) => $f['rules']])->all();
        $attributes = collect($definition['fields'])->mapWithKeys(fn (array $f, string $field): array => [$this->input($field) => strtolower($f['label'])])->all();
        $data = $request->validate($rules, [], $attributes);

        $values = collect($definition['fields'])->mapWithKeys(fn ($f, string $field): array => [$field => $data[$this->input($field)] ?? null])->all();
        $old = collect($values)->mapWithKeys(fn ($v, string $field): array => [$field => config("jpos.{$field}")])->all();
        $changed = array_filter($values, fn ($v, string $field): bool => (string) $v !== (string) $old[$field], ARRAY_FILTER_USE_BOTH);

        if ($changed === []) {
            return back()->with('success', 'Nothing changed.');
        }

        $this->settings->save($group, $values, $request->user(), 'Saved');
        Audit::record('updated', 'settings', null, "Changed the {$definition['label']} settings", old: array_intersect_key($old, $changed), new: $changed);

        return back()->with('success', 'Settings saved. The website uses them now.');
    }

    public function restore(Request $request, string $group, SettingRevision $revision): RedirectResponse
    {
        $definition = $this->group($request, $group);
        abort_unless($revision->group === $group, 404);
        $values = array_intersect_key($revision->values, $definition['fields']);

        $this->settings->save($group, $values, $request->user(), 'Restored from '.$revision->created_at->toDateTimeString());
        Audit::record('restored', 'settings', null, "Restored the {$definition['label']} settings from an earlier version", new: $values);

        return back()->with('success', 'Earlier settings restored.');
    }

    /** @return array{label: string, permission: string, fields: array<string, array<string, mixed>>} */
    private function group(Request $request, string $group): array
    {
        $definition = SettingsRegistry::groups()[$group] ?? abort(404);
        abort_unless($request->user()->can($definition['permission']), 403);

        return $definition;
    }

    /** Form field names cannot contain dots, which Laravel reads as nesting. */
    private function input(string $field): string
    {
        return str_replace('.', '__', $field);
    }
}
