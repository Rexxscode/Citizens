<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;

class GamificationService
{
    public function rewardTaskProgress(User $worker, Task $task, int $oldProgress, int $newProgress): int
    {
        $progressDelta = max(0, $newProgress - $oldProgress);

        $xp = $progressDelta * 2;

        if ($newProgress >= 100 && $task->status === 'completed') {
            $xp += 150;
        }

        if ($xp > 0) {
            $worker->gainXp($xp);
            $this->unlockMilestoneAchievements($worker);
        }

        return $xp;
    }

    private function unlockMilestoneAchievements(User $worker): void
    {
        $milestones = [
            ['code' => 'rookie_builder', 'xp' => 200],
            ['code' => 'architect_prime', 'xp' => 1000],
            ['code' => 'diamond_engineer', 'xp' => 3000],
        ];

        foreach ($milestones as $milestone) {
            if ($worker->xp < $milestone['xp']) {
                continue;
            }

            /** @var Achievement|null $achievement */
            $achievement = Achievement::query()->where('code', $milestone['code'])->first();

            if (!$achievement) {
                continue;
            }

            if (!$worker->achievements()->where('achievements.id', $achievement->id)->exists()) {
                $worker->achievements()->attach($achievement->id, ['unlocked_at' => Carbon::now()]);
                $worker->increment('achievement_points', 10);
            }
        }
    }
}
