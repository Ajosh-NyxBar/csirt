<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UpdateExistingReportsStatusTimestamps extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $reports = \App\Models\DinasReport::all();
        
        foreach ($reports as $report) {
            $updateData = [];
            
            // Set timestamp for current status
            switch ($report->status) {
                case 'open':
                    $updateData['opened_at'] = $report->created_at;
                    break;
                case 'in_progress':
                    $updateData['in_progress_at'] = $report->updated_at;
                    break;
                case 'investigating':
                    $updateData['investigating_at'] = $report->updated_at;
                    break;
                case 'coordinating':
                    $updateData['coordinating_at'] = $report->updated_at;
                    break;
                case 'implementing':
                    $updateData['implementing_at'] = $report->updated_at;
                    break;
                case 'testing':
                    $updateData['testing_at'] = $report->updated_at;
                    break;
                case 'resolved':
                    // Keep existing resolved_at if exists
                    if (!$report->resolved_at) {
                        $updateData['resolved_at'] = $report->updated_at;
                    }
                    break;
                case 'closed':
                    $updateData['closed_at'] = $report->updated_at;
                    break;
            }
            
            if (!empty($updateData)) {
                $report->update($updateData);
            }
        }
        
        $this->command->info('Updated status timestamps for ' . $reports->count() . ' reports.');
    }
}
