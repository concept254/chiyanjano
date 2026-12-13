<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransferData extends Command
{
    protected $signature = 'app:transfer {action : export or import} {--file=storage/app/transfer.json : path inside the project}';

    protected $description = 'Export the site content to a JSON file, or import it into another copy of the site (replaces those tables)';

    /** Content and accounts only. Service requests, messages and logs are not moved: they are private and encrypted with the APP_KEY. */
    private const TABLES = [
        'users', 'settings', 'slides', 'focus_areas', 'programmes', 'services', 'products',
        'pages', 'posts', 'faqs', 'team_members', 'helplines', 'branches', 'subscribers',
    ];

    public function handle(): int
    {
        $file = base_path($this->option('file'));

        return match ($this->argument('action')) {
            'export' => $this->export($file),
            'import' => $this->import($file),
            default => $this->bad('Use "export" or "import".'),
        };
    }

    private function export(string $file): int
    {
        $data = [];
        foreach (self::TABLES as $table) {
            $data[$table] = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
            $this->line(str_pad($table, 14).count($data[$table]).' rows');
        }
        file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
        $this->info("Saved to {$file}. It contains password hashes: do not commit or share it.");

        return self::SUCCESS;
    }

    private function import(string $file): int
    {
        if (! is_file($file)) {
            return $this->bad("File not found: {$file}");
        }
        $data = json_decode(file_get_contents($file), true);
        if (! is_array($data)) {
            return $this->bad('That file is not valid JSON.');
        }
        if (! $this->confirm('This replaces the existing content in these tables on THIS site. Continue?')) {
            return self::FAILURE;
        }

        Schema::disableForeignKeyConstraints();
        try {
            DB::transaction(function () use ($data) {
                foreach (self::TABLES as $table) {
                    DB::table($table)->delete();
                    foreach (array_chunk($data[$table] ?? [], 100) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }
                    $this->line(str_pad($table, 14).count($data[$table] ?? []).' rows');
                }
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
        // Files exported before page kinds existed carry no "kind": restore the legal pages.
        if (Schema::hasColumn('pages', 'kind')) {
            DB::table('pages')->whereIn('slug', ['privacy', 'terms', 'safeguarding'])->update(['kind' => 'legal']);
        }
        $this->info('Imported. Run "php artisan db:seed --force" to restore any missing main pages, then delete the JSON file from the server.');

        return self::SUCCESS;
    }

    private function bad(string $message): int
    {
        $this->error($message);

        return self::FAILURE;
    }
}
