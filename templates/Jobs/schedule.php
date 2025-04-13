<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Collection\CollectionInterface|\App\Model\Entity\Job[] $jobs
 * @var \Cake\I18n\DateTime $startOfWeek
 * @var \Cake\I18n\DateTime $endOfWeek
 * @var string $refDate
 */
use Cake\I18n\DateTime;
?>
<div class="container my-4">
    <h1 class="mb-4">Weekly Job Schedule</h1>
    
    <!-- Week Navigation and Date Search -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?php
            // Calculate previous and next week dates using clone and modify()
            $prevWeek = (clone $startOfWeek)->modify('-7 days')->format('Y-m-d');
            $nextWeek = (clone $startOfWeek)->modify('+7 days')->format('Y-m-d');
        ?>
        <?= $this->Html->link('<< Previous Week', ['action' => 'schedule', '?' => ['date' => $prevWeek]], ['class' => 'btn btn-outline-primary']) ?>

        <form method="get" class="d-inline-block">
            <div class="input-group">
                <input type="date" name="date" value="<?= h($refDate) ?>" class="form-control">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-outline-secondary">Go</button>
                </div>
            </div>
        </form>

        <?= $this->Html->link('Next Week >>', ['action' => 'schedule', '?' => ['date' => $nextWeek]], ['class' => 'btn btn-outline-primary']) ?>
    </div>

    <!-- Weekly Calendar Grid -->
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="thead-light">
                <tr>
                    <?php for ($i = 0; $i < 7; $i++): 
                        $currentDay = (clone $startOfWeek)->modify('+' . $i . ' days');
                    ?>
                        <th><?= $currentDay->format('D, M d') ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <tr style="height: 200px;">
                    <?php for ($i = 0; $i < 7; $i++): 
                        $day = (clone $startOfWeek)->modify('+' . $i . ' days');
                        $dayStr = $day->format('Y-m-d');
                    ?>
                        <td valign="top">
                            <?php foreach ($jobs as $job): 
                                // Create DateTime objects for job start and end.
                                $jobStart = new DateTime($job->dateStartTime);
                                $jobEnd = !empty($job->dateEndTime)
                                    ? new DateTime($job->dateEndTime)
                                    : (clone $jobStart)->modify('+' . $job->duration . ' hours');
                                
                                // Check if the job overlaps the current day.
                                if ($jobStart->format('Y-m-d') <= $dayStr && $jobEnd->format('Y-m-d') >= $dayStr): ?>
                                    <div class="p-2 mb-2 bg-info text-white rounded">
                                        <?= h($job->title) ?>
                                        <?php
                                        // OPTIONAL: Display the associated client type as a badge.
                                        if (isset($job->client->type) && !empty($job->client->type)) {
                                            echo '<span class="badge badge-light ml-1">' . h($job->client->type) . '</span>';
                                        }
                                        ?>
                                    </div>
                            <?php endif; endforeach; ?>
                        </td>
                    <?php endfor; ?>
                </tr>
            </tbody>
        </table>
    </div>
</div>
