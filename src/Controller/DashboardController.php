<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\I18n\DateTime;
use Cake\I18n\FrozenTime;
use Cake\Utility\Text;
use Cake\ORM\TableRegistry;

class DashboardController extends AppController
{
    public function index()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
        $userId = $this->request->getSession()->read('Admin.User.id');

        $this->viewBuilder()->setLayout('default');

        $jobsTable = $this->fetchTable('Jobs');
        $clientsTable = $this->fetchTable('Clients');
        $targetsTable = $this->fetchTable('Target');

        $clients = $clientsTable->find('list', keyField: 'id', valueField: 'name')->where(['user_id' => $userId])->toArray();

        //$now = new DateTime('2025-04-01');

        $now = DateTime::now();

        $startOfDay = (clone $now)->setTime(0, 0, 0);
        $endOfDay = (clone $now)->setTime(23, 59, 59);

        $today = $now->format('Y-m-d');

        $dailyTargetEntity = $targetsTable->find()
            ->where(['user_id' => $userId])
            ->where(['month' => $today, 'type' => 'daily'])
            ->first();

        $dailyTarget = $dailyTargetEntity->target ?? 1000;


        $dailyEarned = $jobsTable->find()
            ->select(['total' => 'SUM(rate * duration)'])
            ->where(['user_id' => $userId])
            ->where([
                'OR' => [['status IS' => null], ['status !=' => 'Completed']],
                'dateStartTime >=' => $startOfDay,
                'dateStartTime <=' => $endOfDay
            ])
            ->first()
            ->total ?? 0;

        $dailyProgress = $dailyTarget > 0 ? ($dailyEarned / $dailyTarget) * 100 : 0;
        $dailyProgress = min($dailyProgress, 100);


        $startOfMonth = (clone $now)->modify('first day of this month')->setTime(0, 0, 0);
        $endOfMonth = (clone $now)->modify('last day of this month')->setTime(23, 59, 59);

        $targetEntity = $targetsTable->find()
            ->where(['user_id' => $userId])
            ->where(['month' => $startOfMonth->format('Y-m-d')])
            ->first();

        $targetIncome = $targetEntity->target ?? 2000;

        $totalEarned = $jobsTable->find()
            ->select(['total' => 'SUM(rate * duration)'])
            ->where(['user_id' => $userId])
            ->where([
                'OR' => [['status IS' => null], ['status !=' => 'Completed']],
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->first()
            ->total ?? 0;

        $startOfWeek = (clone $now)->modify('monday this week')->setTime(0, 0, 0);
        $endOfWeek = (clone $now)->modify('sunday this week')->setTime(23, 59, 59);

        $upcomingJobsCount = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where([
                'dateStartTime >=' => $startOfWeek,
                'dateStartTime <=' => $endOfWeek,
                'OR' => [
                    ['status IS' => null],
                    ['status !=' => 'Completed']
                ]
            ])
            ->count();



        $progress = $targetIncome > 0 ? ($totalEarned / $targetIncome) * 100 : 0;
        $progress = min($progress, 100);

        if ($progress >= 100) {
            $session = $this->request->getSession();
            $monthKey = 'targetPopupCount_' . $now->format('Y-m');

            $count = $session->read($monthKey) ?? 0;
            if ($count < 2) {
                $this->set('showTargetPopup', true);
                $session->write($monthKey, $count + 1);
            } else {
                $this->set('showTargetPopup', false);
            }
        } else {
            $this->set('showTargetPopup', false);
        }

        if ($dailyProgress >= 100) {
            $session = $this->request->getSession();
            $dailyKey = 'dailyTargetPopupCount_' . $now->format('Y-m-d');

            $dailyCount = $session->read($dailyKey) ?? 0;
            if ($dailyCount < 2) {
                $this->set('showDailyTargetPopup', true);
                $session->write($dailyKey, $dailyCount + 1);
            } else {
                $this->set('showDailyTargetPopup', false);
            }
        } else {
            $this->set('showDailyTargetPopup', false);
        }

        $pendingCount = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where([
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth,
                'OR' => [
                    ['status !=' => 'Completed']
                ]
            ])
            ->count();



        $completedCount = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where(['status' => 'Completed',
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->count();

        $latestPendingJobs = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where(['status IS NULL OR status !=' => 'Completed',
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();

        $latestCompletedJobs = $jobsTable->find()
            ->where(['user_id' => $userId])
            ->where(['status' => 'Completed',
                'dateStartTime >=' => $startOfMonth,
                'dateStartTime <=' => $endOfMonth
            ])
            ->order(['created' => 'DESC'])
            ->limit(5)
            ->all();


        $user = $this->request->getSession()->read('Admin.User.name');
        $userEmail = $this->request->getSession()->read('Admin.User.email');

        $hour = (int)(new DateTime())->format('H');
        if ($hour >= 5 && $hour < 12) {
            $greeting = 'Good morning';
        } elseif ($hour >= 12 && $hour < 17) {
            $greeting = 'Good afternoon';
        } elseif ($hour >= 17 && $hour < 21) {
            $greeting = 'Good evening';
        } else {
            $greeting = 'Hello';
        }

        $jobsToday = $jobsTable->find()
            ->where([
                'user_id' => $userId,
                'dateStartTime >=' => $startOfDay,
                'dateStartTime <=' => $endOfDay,
                'OR' => [
                    ['status IS' => null],
                    ['status !=' => 'Completed']
                ]
            ])
            ->orderBy(['dateStartTime' => 'ASC'])
            ->all();


        $this->set(compact(
            'pendingCount',
            'completedCount',
            'latestPendingJobs',
            'latestCompletedJobs',
            'totalEarned',
            'targetIncome',
            'progress',
            'clients',
            'dailyTarget',
            'dailyEarned',
            'dailyProgress',
            'now',
            'upcomingJobsCount',
            'user',
            'userEmail',
            'greeting',
            'jobsToday'
        ));

        $now        = FrozenTime::now();
        $weekday    = (int)$now->format('N');
        $startWeek  = $now->subDays($weekday-1)->startOfDay();
        $endWeek    = (clone $startWeek)->addDays(6)->endOfDay();

        $weekJobs = $jobsTable->find()
            ->contain(['Clients'])
            ->where([
                'Jobs.user_id'           => $userId,
                'Jobs.dateStartTime <='  => $endWeek,
                'OR' => [
                    ['Jobs.dateEndTime >=' => $startWeek],
                    ['Jobs.dateEndTime IS' => null]
                ]
            ])
            ->order(['Jobs.dateStartTime' => 'ASC'])
            ->all();

        $this->set(compact('weekJobs'));

        $blockedTable = $this->fetchTable('BlockedDays');
        $blockedRecords = $blockedTable->find()
            ->select(['blocked_on'])
            ->where(['user_id' => $userId])
            ->all()
            ->extract('blocked_on')
            ->toList();

        // normalize to Y-m-d strings for easy lookup in the template
        $blockedDays = array_map(
            fn($d) => $d->format('Y-m-d'),
            $blockedRecords
        );

        $this->set(compact('weekJobs', 'blockedDays'));

    }

    public function setTarget()
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $this->request->allowMethod(['post']);
        $targetValue = $this->request->getData('target');

        $month = DateTime::now()->modify('first day of this month')->format('Y-m-d');
        $type = 'monthly';

        if (!is_numeric($targetValue) || $targetValue < 0) {
            $this->Flash->error('Please enter a valid target value.');
            return $this->redirect(['action' => 'index']);
        }

        $userId = $this->request->getSession()->read('Admin.User.id');
        $targetTable = $this->fetchTable('Target');

        $existing = $targetTable->find()
            ->where(['user_id' => $userId, 'month' => $month, 'type' => $type])
            ->first();

        if ($existing) {
            $target = $targetTable->patchEntity($existing, [
                'target' => $targetValue
            ]);
        } else {
            $target = $targetTable->newEntity([
                'user_id' => $userId,
                'month' => $month,
                'target' => $targetValue,
                'type' => $type
            ]);
        }

        if ($targetTable->save($target)) {
            $this->Flash->success("Monthly target has been saved.");
        } else {
            $this->Flash->error("Failed to save monthly target.");
        }

        return $this->redirect(['action' => 'index']);
    }

    public function setDailyTarget()
    {
        $this->request->allowMethod(['post']);
        $targetsTable = $this->fetchTable('Target');
        $userId = $this->request->getSession()->read('Admin.User.id');
        $today = DateTime::now()->format('Y-m-d');
        $newTarget = $this->request->getData('dailyTarget');

        $targetEntity = $targetsTable->find()
            ->where(['user_id' => $userId])
            ->where(['month' => $today, 'type' => 'daily'])
            ->first();

        if (!$targetEntity) {
            $targetEntity = $targetsTable->newEntity([
                'month' => $today,
            ]);
        }


        $targetEntity->user_id = $userId;
        $targetEntity->type = 'daily';
        $targetEntity->target = $newTarget;

        if ($targetsTable->save($targetEntity)) {
            $this->Flash->success(__('Daily target saved.'));
        } else {
            $this->Flash->error(__('Unable to save daily target.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function toggleBlock(string $date)
    {
        $this->request->allowMethod(['post']);
        $userId = $this->request->getSession()->read('Admin.User.id');
        // grab your BlockedDays table
        $blockedTable = $this->fetchTable('BlockedDays');

        // see if this day is already blocked
        $exists = $blockedTable
            ->find()
            ->where([
               'user_id'    => $userId,
               'blocked_on' => $date,
            ])
            ->first();

        if ($exists) {
            $blockedTable->delete($exists);
            $this->Flash->success("{$date} Marked as available");
        } else {
            $block = $blockedTable->newEntity([
                'user_id'    => $userId,
                'blocked_on' => $date
            ]);
            $blockedTable->save($block);
            $this->Flash->success("{$date} Marked as unavailable");
        }

        // redirect back to the dashboard index (this-week view)
        return $this->redirect(['action' => 'index']);
    }

    public function exportIcs(int $id)
    {
        $this->request->allowMethod(['get']);
        $jobsTable = $this->fetchTable('Jobs');
        $job       = $jobsTable->get(
            $id,
            ['contain' => ['Clients']]
        );

        // compute start & end as you already have…
        $start = new FrozenTime($job->dateStartTime);
        if ($job->dateEndTime) {
            $end = new FrozenTime($job->dateEndTime);
        } else {
            $total = (float)$job->duration;
            $hrs   = (int)floor($total);
            $mins  = (int)round(($total - $hrs) * 60);
            $end   = $start->addHours($hrs)->addMinutes($mins);
        }

        // build VEVENT
        $uid         = Text::uuid() . '@yourapp.example';
        $dtstamp     = gmdate('Ymd\THis\Z');
        $dtstart     = $start->format('Ymd\THis\Z');
        $dtend       = $end->format('Ymd\THis\Z');
        $summary     = preg_replace('/[\r\n,]+/', ' ', $job->title);
        $location    = preg_replace('/[\r\n,]+/', ' ', $job->location);
        $description = 'Client: ' . ($job->client->name ?? '—');

        $ics = <<<ICS
    BEGIN:VCALENDAR
    VERSION:2.0
    PRODID:-//YourApp//EN
    BEGIN:VEVENT
    UID:{$uid}
    DTSTAMP:{$dtstamp}
    DTSTART:{$dtstart}
    DTEND:{$dtend}
    SUMMARY:{$summary}
    LOCATION:{$location}
    DESCRIPTION:{$description}
    END:VEVENT
    END:VCALENDAR
    ICS;

        return $this->response
            ->withType('text/calendar')
            ->withStringBody($ics);
    }

    public function calendarFeed(?string $token = null)
    {
        // 1) Authenticate: either via session or token
        if ($token) {
            $user = $jobsTable->Users->findByCalendarToken($token)->firstOrFail();
            $userId = $user->id;
        } else {
            $this->request->getSession()->read('Admin.User') ||
                $this->redirect(['controller'=>'Users','action'=>'login']);
            $userId = $this->request->getSession()->read('Admin.User.id');
        }

        // 2) Pull *future* jobs only
        $now = FrozenTime::now();
        $jobs = $jobsTable->find()
            ->contain(['Clients'])
            ->where([
                'Jobs.user_id' => $userId,
                'Jobs.dateStartTime >=' => $now
            ])
            ->order(['Jobs.dateStartTime' => 'ASC'])
            ->all();

        // 3) Build the ICS body
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//YourApp//EN',
        ];
        foreach ($jobs as $job) {
            $start = new FrozenTime($job->dateStartTime);
            if ($job->dateEndTime) {
                $end = new FrozenTime($job->dateEndTime);
            } else {
                $dur   = (float)$job->duration;
                $h = (int)floor($dur);
                $m = (int)round(($dur - $h) * 60);
                $end = $start->addHours($h)->addMinutes($m);
            }
            $uid   = Text::uuid() . '@thelanguagedesk.com.au';
            $dtstart = $start->format('Ymd\THis\Z');
            $dtend   = $end->format('Ymd\THis\Z');
            $summary = preg_replace("/[\r\n,]+/", ' ', $job->title);
            $loc     = preg_replace("/[\r\n,]+/", ' ', $job->location);
            $desc    = 'Client: ' . ($job->client->name ?? '—');

            $lines[] = 'BEGIN:VEVENT';
            $lines[] = "UID:{$uid}";
            $lines[] = "DTSTAMP:" . gmdate('Ymd\THis\Z');
            $lines[] = "DTSTART:{$dtstart}";
            $lines[] = "DTEND:{$dtend}";
            $lines[] = "SUMMARY:{$summary}";
            $lines[] = "LOCATION:{$loc}";
            $lines[] = "DESCRIPTION:{$desc}";
            $lines[] = 'END:VEVENT';
        }
        $lines[] = 'END:VCALENDAR';
        $ics = implode("\r\n", $lines) . "\r\n";

        $filename = 'my-jobs-feed.ics';

        // 4) Send as calendar mime‐type
        return $this->response
            ->withHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->withType('text/calendar')
            ->withStringBody($ics);
    }

    /**
     * Edit method
     *
     * @param string|null $id Job id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        if (!$this->request->getSession()->read('Admin.User')) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        if ($id === null) {
            $id = $this->request->getData('id');
        }
        if ($id === null) {
            $this->Flash->error(__('Invalid job ID.'));
            return $this->redirect(['action' => 'index']);
        }

        $jobsTable = $this->fetchTable('Jobs');
        $job = $jobsTable->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            $isTranslation = isset($data['title']) && $data['title'] === 'Translation';

            if (!$isTranslation) {
                $hours = isset($data['duration_hours']) ? (int)$data['duration_hours'] : 0;
                $minutes = isset($data['duration_minutes']) ? (int)$data['duration_minutes'] : 0;
                $totalDuration = $hours + ($minutes / 60);

                if ($totalDuration <= 0) {
                    $this->Flash->error(__('Please enter a valid job duration.'));
                    return $this->redirect($this->referer());
                }

                if (empty($data['rate'])) {
                    $this->Flash->error(__('Please enter an hourly rate.'));
                    return $this->redirect($this->referer());
                }

                $data['duration'] = $totalDuration;
                $data['estimate'] = $data['rate'] * $totalDuration;
            } else {
                if (empty($data['estimate']) || $data['estimate'] <= 0) {
                    $this->Flash->error(__('Please enter a valid job value for a translation job.'));
                    return $this->redirect($this->referer());
                }

                $data['duration'] = 0;
                $data['rate'] = null;
            }

            unset($data['duration_hours'], $data['duration_minutes']);

            $job = $jobsTable->patchEntity($job, $data);

            if ($jobsTable->save($job)) {
                $this->Flash->success(__('The job has been updated.'));
                return $this->redirect($this->referer() ?: ['action' => 'index']);
            }

            $errors = $job->getErrors();
            if (!empty($errors['dateStartTime']['notOnBlockedDay'])) {
                $this->Flash->error($errors['dateStartTime']['notOnBlockedDay']);
                return $this->redirect(['action' => 'index']);
            }

        $this->Flash->error(__('The job could not be saved. Please, try again.'));
        }

        $clients = $jobsTable->Clients->find('list')->toArray();
        $this->set(compact('job', 'clients'));
    }

}
