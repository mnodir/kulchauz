<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;
use ZipArchive;

class SiteBackup
{
    private const KEEP = 5;

    public function directory(): string
    {
        return storage_path('app/backups');
    }

    /**
     * @return list<array{name: string, size: int, modified: int}>
     */
    public function all(): array
    {
        $directory = $this->directory();
        if (! is_dir($directory)) {
            return [];
        }

        $items = [];
        foreach (File::files($directory) as $file) {
            $name = $file->getFilename();
            if (! $this->isBackupName($name)) {
                continue;
            }
            $items[] = [
                'name' => $name,
                'size' => $file->getSize(),
                'modified' => $file->getMTime(),
            ];
        }

        usort($items, fn (array $left, array $right): int => strcmp($right['name'], $left['name']));

        return $items;
    }

    public function create(): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Zaxira uchun ZIP kerak.');
        }

        File::ensureDirectoryExists($this->directory());

        $stamp = now('Asia/Tashkent')->format('Y-m-d-His');
        $name = 'kulcha-backup-'.$stamp.'.zip';
        $zipPath = $this->directory().DIRECTORY_SEPARATOR.$name;
        $sqliteCopy = $this->directory().DIRECTORY_SEPARATOR.'database-'.$stamp.'.sqlite';

        $this->copyDatabase($sqliteCopy);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            File::delete($sqliteCopy);
            throw new RuntimeException('Zaxira faylini yaratib bo‘lmadi.');
        }

        $zip->addFile($sqliteCopy, 'database.sqlite');
        foreach ($this->settingFiles() as $file) {
            if (is_file($file)) {
                $zip->addFile($file, 'settings/'.basename($file));
            }
        }
        $this->addDirectory($zip, storage_path('app/public'), 'uploads');
        $zip->close();
        File::delete($sqliteCopy);

        $this->prune();

        return $name;
    }

    public function createIfStale(): ?string
    {
        $today = now('Asia/Tashkent')->toDateString();
        foreach ($this->all() as $backup) {
            if (str_starts_with($backup['name'], 'kulcha-backup-'.$today.'-')) {
                return null;
            }
        }

        return $this->create();
    }

    public function pathFor(string $name): ?string
    {
        if (! $this->isBackupName($name)) {
            return null;
        }

        $path = $this->directory().DIRECTORY_SEPARATOR.$name;

        return is_file($path) ? $path : null;
    }

    private function copyDatabase(string $target): void
    {
        if (config('database.default') !== 'sqlite') {
            throw new RuntimeException('Zaxira faqat SQLite bazasi uchun.');
        }

        File::delete($target);
        $pdo = DB::connection()->getPdo();

        try {
            $pdo->exec('VACUUM INTO '.$pdo->quote($target));
        } catch (\PDOException) {
            $this->exportSqlite($pdo, $target);
        }

        if (! is_file($target)) {
            throw new RuntimeException('Baza nusxasini olib bo‘lmadi.');
        }
    }

    private function exportSqlite(\PDO $source, string $target): void
    {
        File::delete($target);
        $destination = new \PDO('sqlite:'.$target);
        $destination->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $destination->exec('PRAGMA foreign_keys = OFF');
        $destination->beginTransaction();

        $objects = $source->query(
            "SELECT type, name, sql FROM sqlite_master WHERE sql IS NOT NULL AND name NOT LIKE 'sqlite_%' ORDER BY CASE type WHEN 'table' THEN 0 WHEN 'index' THEN 1 WHEN 'view' THEN 2 ELSE 3 END, name"
        )->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($objects as $object) {
            if ($object['type'] !== 'table') {
                continue;
            }

            $destination->exec($object['sql']);
            $table = str_replace('"', '""', $object['name']);
            $rows = $source->query('SELECT * FROM "'.$table.'"');
            $insert = null;

            while ($row = $rows->fetch(\PDO::FETCH_ASSOC)) {
                if ($insert === null) {
                    $columns = array_map(fn (string $column): string => '"'.str_replace('"', '""', $column).'"', array_keys($row));
                    $insert = $destination->prepare(
                        'INSERT INTO "'.$table.'" ('.implode(', ', $columns).') VALUES ('.implode(', ', array_fill(0, count($columns), '?')).')'
                    );
                }

                $insert->execute(array_values($row));
            }
        }

        foreach ($objects as $object) {
            if ($object['type'] === 'table') {
                continue;
            }

            $destination->exec($object['sql']);
        }

        $destination->commit();
    }

    /**
     * @return list<string>
     */
    private function settingFiles(): array
    {
        return [
            storage_path('app/site_settings.json'),
            storage_path('app/hero_slides.json'),
            storage_path('app/gallery_images.json'),
            storage_path('app/telegram_settings.json'),
            storage_path('app/telegram_subscribers.json'),
        ];
    }

    private function addDirectory(ZipArchive $zip, string $directory, string $prefix): void
    {
        if (! is_dir($directory)) {
            return;
        }

        $files = File::allFiles($directory);
        foreach ($files as $file) {
            $relative = $prefix.'/'.str_replace('\\', '/', $file->getRelativePathname());
            $zip->addFile($file->getPathname(), $relative);
        }
    }

    private function prune(): void
    {
        foreach (array_slice($this->all(), self::KEEP) as $backup) {
            File::delete($this->directory().DIRECTORY_SEPARATOR.$backup['name']);
        }
    }

    private function isBackupName(string $name): bool
    {
        return (bool) preg_match('/^kulcha-backup-\d{4}-\d{2}-\d{2}-\d{6}\.zip$/', $name);
    }
}
