<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\SystemHealth;
use App\Audit\Audit;
use App\Backups\Backups;
use App\Content\ContentCache;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

final class SystemController extends Controller
{
    public function index(Backups $backups, SystemHealth $health): View
    {
        return view('admin.system.index', [
            'backups' => $backups->all(),
            'checks' => $health->checks(),
            'facts' => $health->facts(),
            'keep' => (int) config('jpos.backups.keep'),
        ]);
    }

    public function backup(Backups $backups): RedirectResponse
    {
        @set_time_limit(300);
        try {
            $name = $backups->create();
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'The backup could not be created. The error has been logged.');
        }
        Audit::record('created', 'backups', null, "Created the backup {$name}");

        return back()->with('success', "Backup {$name} created.");
    }

    public function download(Backups $backups, string $name): BinaryFileResponse
    {
        $path = $backups->path($name) ?? abort(404);
        Audit::record('downloaded', 'backups', null, "Downloaded the backup {$name}");

        return response()->download($path, $name, ['Content-Type' => 'application/zip']);
    }

    public function destroy(Backups $backups, string $name): RedirectResponse
    {
        abort_unless($backups->delete($name), 404);
        Audit::record('deleted', 'backups', null, "Deleted the backup {$name}");

        return back()->with('success', 'Backup deleted.');
    }

    /** Clears cached pages and content so the website reads everything fresh. */
    public function clearCache(): RedirectResponse
    {
        ContentCache::flushAll();
        Artisan::call('view:clear');
        Audit::record('cleared', 'system', null, 'Cleared the website cache');

        return back()->with('success', 'Website cache cleared.');
    }
}
