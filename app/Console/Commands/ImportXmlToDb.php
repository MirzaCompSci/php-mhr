<?php

namespace App\Console\Commands;

use App\Services\SiteContentParser;
use App\Services\SiteContentRepository;
use Illuminate\Console\Command;

class ImportXmlToDb extends Command
{
    protected $signature   = 'import:xml-to-db
                                {--path= : Absolute path to site-content.xml (defaults to public/data/site-content.xml)}
                                {--force : Skip confirmation prompt}';

    protected $description = 'One-time import: parse site-content.xml and write all content into the database.';

    public function handle(SiteContentParser $parser, SiteContentRepository $repository): int
    {
        $xmlPath = $this->option('path') ?: public_path('data/site-content.xml');

        if (!file_exists($xmlPath)) {
            $this->error("XML file not found: {$xmlPath}");
            return self::FAILURE;
        }

        if (!$this->option('force') && !$this->confirm("Import \"{$xmlPath}\" into the database? This will overwrite all existing content.")) {
            $this->info('Import cancelled.');
            return self::SUCCESS;
        }

        $this->info('Parsing XML…');
        $content = $parser->parse($xmlPath);

        $pageCount    = count($content['pages'] ?? []);
        $sectionCount = array_sum(array_map(
            fn (array $p): int => count($p['sections'] ?? []),
            $content['pages'] ?? []
        ));

        $this->info("Saving {$pageCount} pages and {$sectionCount} sections to the database…");
        $repository->save($content);

        $this->info('Import complete.');
        $this->line("  Pages:    {$pageCount}");
        $this->line("  Sections: {$sectionCount}");

        return self::SUCCESS;
    }
}
