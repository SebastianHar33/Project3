<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Job $job
 * @var \Cake\Collection\CollectionInterface|string[] $agencies
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Jobs'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="jobs form content">
            <?= $this->Form->create($job) ?>
            <fieldset>
                <legend><?= __('Add Job') ?></legend>
                <?php
                    echo $this->Form->control('agency_id', ['options' => $agencies, 'empty' => true]);
                    echo $this->Form->control('title');
                    // Removed the "type" control here because the job's type is now derived from the associated client.
                    echo $this->Form->control('location');
                    echo $this->Form->control('dateStartTime', [
                        'type' => 'datetime-local',
                        'class' => 'form-control date-time-picker',
                        'id' => 'date-picker',
                        'required' => true,
                        'min' => date('Y-m-d\TH:i'),
                        'max' => date('Y-m-d\TH:i', strtotime('+2 weeks'))
                    ]);
                    echo '<div id="date-error" class="text-danger" style="display: none;"></div>';
                    echo $this->Form->control('dateEndTime', ['empty' => true]);
                    
                    // 将duration拆分为小时和分钟选择
                    echo '<div class="input duration">';
                    echo '<label for="duration">Duration</label>';
                    echo '<div class="duration-controls">';
                    echo $this->Form->control('duration_hours', [
                        'type' => 'number',
                        'label' => 'Hours',
                        'min' => 0,
                        'value' => 0
                    ]);
                    echo $this->Form->control('duration_minutes', [
                        'type' => 'number',
                        'label' => 'Minutes',
                        'min' => 0,
                        'max' => 59,
                        'value' => 0
                    ]);
                    echo '</div>';
                    echo '</div>';
                    
                    echo $this->Form->control('rate');
                    echo $this->Form->control('status');
                    echo $this->Form->control('estimate');
                    echo $this->Form->control('notes');
                    echo $this->Form->control('paymentStatus');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 获取日期控件
    const dateInput = document.getElementById('date-picker');
    const dateError = document.getElementById('date-error');
    const form = document.querySelector('form');
    
    // 设置当前日期和两周后日期
    const now = new Date();
    
    const twoWeeksLater = new Date();
    twoWeeksLater.setDate(now.getDate() + 14);
    
    // 格式化为HTML datetime-local所需的格式
    function formatDateForInput(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        
        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }
    
    // 禁止选择的时间段
    const blockedTimes = <?= json_encode($blockTimeArr ?? []); ?>;
    
    // 检查日期时间是否在阻塞时间段内
    function isTimeBlocked(dateTime) {
        const time = dateTime.getTime();
        
        for (const blockedTime of blockedTimes) {
            const blockStart = new Date(blockedTime.start).getTime();
            const blockEnd = new Date(blockedTime.end).getTime();
            
            if (time >= blockStart && time <= blockEnd) {
                return true;
            }
        }
        
        return false;
    }
    
    // 检查日期是否有效
    function isDateTimeValid(dateTime) {
        // 检查是否是有效日期
        if (isNaN(dateTime.getTime())) {
            return false;
        }
        
        // 检查是否在允许范围内
        const currentTime = new Date();
        if (dateTime < currentTime) {
            return false;
        }
        
        if (dateTime > twoWeeksLater) {
            return false;
        }
        
        // 检查是否在阻塞时间段内
        if (isTimeBlocked(dateTime)) {
            return false;
        }
        
        return true;
    }
    
    // 日期变更事件
    dateInput.addEventListener('change', function() {
        validateDate();
    });
    
    // 验证日期
    function validateDate() {
        const selectedDateTime = new Date(dateInput.value);
        
        if (!dateInput.value) {
            dateError.textContent = 'Please select a date and time';
            dateError.style.display = 'block';
            return false;
        }
        
        if (isNaN(selectedDateTime.getTime())) {
            dateError.textContent = 'Please select a valid date and time';
            dateError.style.display = 'block';
            return false;
        }
        
        const currentTime = new Date();
        if (selectedDateTime < currentTime) {
            dateError.textContent = 'Cannot select a time before the current time';
            dateError.style.display = 'block';
            return false;
        }
        
        if (selectedDateTime > twoWeeksLater) {
            dateError.textContent = 'Cannot select a time more than two weeks in the future';
            dateError.style.display = 'block';
            return false;
        }
        
        if (isTimeBlocked(selectedDateTime)) {
            dateError.textContent = 'This time slot is unavailable, please select another time';
            dateError.style.display = 'block';
            return false;
        }
        
        dateError.style.display = 'none';
        return true;
    }
    
    // 表单提交前验证
    form.addEventListener('submit', function(e) {
        if (!validateDate()) {
            e.preventDefault();
        }
    });
    
    // 初始验证
    validateDate();
});
</script>