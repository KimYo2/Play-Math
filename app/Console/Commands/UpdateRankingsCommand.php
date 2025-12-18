<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RankingService;

class UpdateRankingsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ranking:update {--all : Update all ranking types} {--all-time : Update all-time rankings only} {--weekly : Update weekly rankings only} {--monthly : Update monthly rankings only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update user rankings (all-time, weekly, monthly)';

    /**
     * Execute the console command.
     */
    public function handle(RankingService $rankingService)
    {
        $all = $this->option('all');
        $allTime = $this->option('all-time');
        $weekly = $this->option('weekly');
        $monthly = $this->option('monthly');

        // If no specific option is provided, update all
        if (!$all && !$allTime && !$weekly && !$monthly) {
            $all = true;
        }

        try {
            if ($all || $allTime) {
                $this->info('Updating all-time rankings...');
                $rankingService->updateAllTimeRankings();
                $this->info('✓ All-time rankings updated successfully');
            }

            if ($all || $weekly) {
                $this->info('Updating weekly rankings...');
                $rankingService->updateWeeklyRankings();
                $this->info('✓ Weekly rankings updated successfully');
            }

            if ($all || $monthly) {
                $this->info('Updating monthly rankings...');
                $rankingService->updateMonthlyRankings();
                $this->info('✓ Monthly rankings updated successfully');
            }

            $this->info('All rankings updated successfully!');
        } catch (\Exception $e) {
            $this->error('Error updating rankings: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
