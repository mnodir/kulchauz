<?php

namespace App\Console\Commands;

use App\Services\SiteBackup;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('kulcha:backup {--if-stale : Bugungi zaxira bo‘lsa, qayta yaratmaydi}')]
#[Description('Buyurtmalar bazasi va sayt fayllarining zaxira nusxasini oladi')]
class BackupSiteCommand extends Command
{
    public function handle(SiteBackup $backup): int
    {
        $name = $this->option('if-stale')
            ? $backup->createIfStale()
            : $backup->create();

        if ($name === null) {
            $this->info('Bugungi zaxira allaqachon bor.');

            return self::SUCCESS;
        }

        $this->info('Zaxira saqlandi: '.$name);

        return self::SUCCESS;
    }
}
