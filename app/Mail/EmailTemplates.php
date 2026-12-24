<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\EmailTemplate;

/** Imports the standard emails and gives back the shipped wording of one. */
final class EmailTemplates
{
    /** @return list<array<string, mixed>> */
    public static function defaults(): array
    {
        return require resource_path('data/email-templates.php');
    }

    /** @return array<string, mixed>|null */
    public static function default(string $key): ?array
    {
        return collect(self::defaults())->firstWhere('key', $key);
    }

    /** Creates missing templates; edited ones are left alone. Variables always follow the code. */
    public static function sync(): void
    {
        foreach (self::defaults() as $template) {
            $existing = EmailTemplate::where('key', $template['key'])->first();
            if ($existing) {
                $existing->variables === $template['variables'] || $existing->update(['variables' => $template['variables']]);
                $existing->banner || $existing->update(['banner' => $template['key']]);

                continue;
            }
            EmailTemplate::create([...$template, 'banner' => $template['key'], 'is_enabled' => true]);
        }
    }
}
