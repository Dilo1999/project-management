<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectStatusChange;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Sample data for local testing only. Not called by DatabaseSeeder.
 * Run with: php artisan db:seed --class=TestDataSeeder
 */
class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $dev = $this->user('Dev Tester', 'developer@test.com', User::ROLE_DEVELOPER);
        $designer = $this->user('Design Tester', 'designer@test.com', User::ROLE_DESIGNER);
        $this->user('Pending User', 'pending@test.com', User::ROLE_NORMAL, approved: false);

        $today = Carbon::today();

        // [owner, assignee, name, start offset, end offset, status history (oldest first, with days ago)]
        $projects = [
            [$admin, $admin, 'Company Website Redesign', -20, 10, [['New', 20], ['On', 18]]],
            [$admin, $admin, 'Internal HR Portal', -15, 15, [['New', 15], ['On', 12], ['Pause', 5]]],
            [$admin, $admin, 'Q4 Marketing Landing Page', 2, 20, [['New', 0]]],
            [$dev, $dev, 'Booking API Integration', -25, 5, [['New', 25], ['On', 22]]],
            [$dev, $dev, 'Payment Gateway Upgrade', -40, -5, [['New', 40], ['On', 38], ['Waiting For Approval', 6]]],
            [$dev, $dev, 'Legacy Data Migration', -60, -20, [['New', 60], ['On', 58], ['Waiting For Approval', 25], ['Completed', 21]]],
            [$designer, $designer, 'Mobile App UI Kit', -10, 20, [['New', 10], ['On', 8]]],
            [$designer, $designer, 'Brand Guidelines Refresh', -30, -2, [['New', 30], ['On', 28], ['Ticked Task', 3]]],
        ];

        $created = [];
        foreach ($projects as [$owner, $assignee, $name, $startOffset, $endOffset, $history]) {
            [$status, $daysAgo] = end($history);
            $previous = count($history) > 1 ? $history[count($history) - 2][0] : null;

            $project = Project::create([
                'user_id' => $owner->id,
                'name' => $name,
                'assigned_to' => $assignee->name,
                'start_date' => $today->copy()->addDays($startOffset),
                'end_date' => $today->copy()->addDays($endOffset),
                'status' => $status,
                'status_changed_at' => $today->copy()->subDays($daysAgo)->setTime(9, 0),
                'status_before_pause' => $status === 'Pause' ? $previous : null,
                'description' => "Test project: {$name}.",
            ]);

            for ($i = 1; $i < count($history); $i++) {
                ProjectStatusChange::create([
                    'project_id' => $project->id,
                    'from_status' => $history[$i - 1][0],
                    'to_status' => $history[$i][0],
                    'changed_at' => $today->copy()->subDays($history[$i][1])->setTime(9, 0),
                ]);
            }

            $created[$name] = $project;
        }

        $tickets = [
            [$dev, $admin, 'Company Website Redesign', 'Fix broken contact form validation', 'open', null],
            [$designer, $admin, 'Company Website Redesign', 'Design new hero banner', 'accepted', null],
            [$dev, $admin, 'Booking API Integration', 'Add retry logic for timeouts', 'done', 'Added exponential backoff.'],
            [$admin, $dev, 'Booking API Integration', 'Review API credentials setup', 'open', null],
            [$designer, $dev, 'Mobile App UI Kit', 'Export icons as SVG', 'rejected', 'Already exported last sprint.'],
            [$dev, $designer, 'Brand Guidelines Refresh', 'Update CSS colour variables', 'done', 'Variables updated.'],
        ];

        foreach ($tickets as [$to, $by, $projectName, $description, $status, $note]) {
            Ticket::create([
                'assigned_to_user_id' => $to->id,
                'assigned_by_user_id' => $by->id,
                'project_id' => $created[$projectName]->id,
                'description' => $description,
                'status' => $status,
                'note' => $note,
                'done_at' => $status === 'done' ? now()->subDay() : null,
            ]);
        }
    }

    private function user(string $name, string $email, string $role, bool $approved = true): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => 'password',
                'role' => $role,
                'approved_at' => $approved ? now() : null,
            ]
        );
    }
}
