<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Services\EconomicDataService;
use Illuminate\Console\Command;

class SyncWorldBankEconomicData extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'economic:sync-worldbank {--country= : ISO2 code of a specific country} {--force : Force refetch even if data exists}';

    /**
     * The console command description.
     */
    protected $description = 'Synchronize country GDP, GDP per capita, and PPP from Open Source Economic API (World Bank Open Data CC-BY 4.0)';

    /**
     * Execute the console command.
     */
    public function handle(EconomicDataService $service): int
    {
        $countryCode = $this->option('country');

        if ($countryCode) {
            $countries = Country::where('iso2', strtoupper($countryCode))->get();
            if ($countries->isEmpty()) {
                $this->error("Country with ISO code [{$countryCode}] not found!");
                return 1;
            }
        } else {
            $countries = Country::where('is_active', true)->get();
        }

        $this->info("Starting Open Source GDP Economic Sync for " . $countries->count() . " countries...");
        $bar = $this->output->createProgressBar($countries->count());
        $bar->start();

        $successCount = 0;

        foreach ($countries as $country) {
            $synced = $service->syncCountryFromOpenApi($country);
            if ($synced) {
                $successCount++;
            }
            $bar->advance();
            // Respect public rate limits
            usleep(150000); // 150ms delay
        }

        $bar->finish();
        $this->newLine();
        $this->info("Completed! Successfully synchronized {$successCount} countries using Open Source Economic API.");

        return 0;
    }
}
