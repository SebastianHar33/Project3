<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */
?>
<div class="booking-page section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-heading text-center mb-5">
                    <h6>| Book a Job</h6>
                    <h2>Interpreter Booking Request</h2>
                    <p>Please fill in the details and we'll get back to you.</p>
                </div>

                <div class="contact form content shadow-sm p-5 bg-white rounded">
                    <?= $this->Form->create($request, ['type' => 'file', 'id' => 'request-form']) ?>
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('name', [
                                'label' => 'Full Name',
                                'class' => 'form-control',
                                'placeholder' => 'Your Full Name',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('email', [
                                'label' => 'Email Address',
                                'type' => 'email',
                                'class' => 'form-control',
                                'placeholder' => 'Your Email Address',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('phone', [
                                'label'       => 'Phone Number',
                                'type'        => 'tel',
                                'id'          => 'phone',
                                'class'       => 'form-control',
                                'placeholder' => '04XXXXXXXX',
                                'required'    => true,
                                'maxlength'   => 10,
                                'minlength'   => 8,
                                'pattern'     => '[0-9]{8,10}',
                                'title'       => 'Enter 8–10 digits only',
                                'inputmode'   => 'numeric',
                                'onkeypress'  => 'if (event.charCode < 48 || event.charCode > 57) event.preventDefault();',
                                'oninput'     => 'this.value = this.value.replace(/[^0-9]/g, \"\").slice(0,10);',
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('mode', [
                                'label' => 'Mode of Appointment',
                                'type' => 'select',
                                'options' => [
                                    'Phone' => 'Phone',
                                    'Video' => 'Video',
                                    'On-site' => 'On Site'
                                ],
                                'empty' => 'Select a mode...',
                                'class' => 'form-control',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('date', [
                                'label' => 'Booking Date & Time',
                                'type' => 'datetime-local',
                                'class' => 'form-control',
                                'min' => date('Y-m-d\TH:i', strtotime('+15 days')),
                                'id' => 'appointment-date',
                                'required' => true
                            ]) ?>
                            <div id="date-error" class="text-danger" style="display: none;"></div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('duration', [
                                'label'       => 'Duration (in hours)',
                                'type'        => 'number',
                                'class'       => 'form-control',
                                'placeholder' => 'e.g. 1.5',
                                'required'    => true,
                                'min'         => 0.5,
                                'step'        => 0.5,
                                'title'       => 'Enter a number, e.g. 1 or 1.5'
                            ]) ?>
                        </div>

                        <div class="col-12 mb-4">
                            <?= $this->Form->control('notes', [
                                'label' => 'Additional Notes',
                                'type' => 'textarea',
                                'rows' => 5,
                                'class' => 'form-control',
                                'placeholder' => 'Any special requests or instructions...'
                            ]) ?>
                        </div>
                        <div class="col-12 mb-4">
                            <?= $this->Form->control('attachments[]', [
                                'type' => 'file',
                                'multiple' => true,
                                'label' => 'Upload Supporting Document (optional)',
                                'class' => 'form-control'
                            ]) ?>
                        </div>
                        <?= $this->Form->hidden('status', ['value' => 'pending']) ?>

                        <div class="col-12 text-center mt-3">
                            <?= $this->Form->button('Submit Booking', ['class' => 'btn btn-primary btn-lg px-5']) ?>
                        </div>
                    </div>
                    <?= $this->Form->end() ?>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 获取表单元素
    const form = document.getElementById('request-form');
    const dateInput = document.getElementById('appointment-date');
    const durationInput = document.getElementById('appointment-duration');
    const dateError = document.getElementById('date-error');

    // 获取阻塞时间段
    const blockedTimes = <?= json_encode($blockTimeArr ?? []); ?>;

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

    // 检查时间段是否重叠
    function isTimeOverlapping(startTime, endTime) {
        // 遍历所有阻塞时间段
        for (const blockedTime of blockedTimes) {
            const blockedStart = new Date(blockedTime.start);
            const blockedEnd = new Date(blockedTime.end);

            // 检查是否有重叠
            // 重叠情况：
            // 1. 开始时间落在阻塞区间内
            // 2. 结束时间落在阻塞区间内
            // 3. 开始时间早于阻塞开始，结束时间晚于阻塞结束（包含了阻塞区间）
            if (
                (startTime >= blockedStart && startTime < blockedEnd) ||
                (endTime > blockedStart && endTime <= blockedEnd) ||
                (startTime <= blockedStart && endTime >= blockedEnd)
            ) {
                return true;
            }
        }

        return false;
    }

    // 验证日期和时间
    function validateDateTime() {
        // 获取选择的日期时间和持续时间
        const selectedDateTime = new Date(dateInput.value);
        const durationHours = parseFloat(durationInput.value) || 0;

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

        if (selectedDateTime < now) {
            dateError.textContent = 'Cannot select a time before current time';
            dateError.style.display = 'block';
            return false;
        }


        if (durationHours <= 0) {
            dateError.textContent = 'Please enter a valid duration';
            dateError.style.display = 'block';
            return false;
        }

        // 计算结束时间
        const endDateTime = new Date(selectedDateTime);
        endDateTime.setTime(endDateTime.getTime() + (durationHours * 60 * 60 * 1000));

        // 检查时间段是否重叠
        if (isTimeOverlapping(selectedDateTime, endDateTime)) {
            dateError.textContent = 'This time slot overlaps with existing appointments. Please select another time';
            dateError.style.display = 'block';
            return false;
        }

        dateError.style.display = 'none';
        return true;
    }

    // 监听日期变化事件
    dateInput.addEventListener('change', validateDateTime);

    // 监听持续时间变化事件
    durationInput.addEventListener('change', validateDateTime);

    // 表单提交前验证
    form.addEventListener('submit', function(e) {
        if (!validateDateTime()) {
            e.preventDefault();
        }
    });


});
</script>
