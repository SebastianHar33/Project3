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
                    <h6>| Book a Translation</h6>
                    <h2>Translation Service Request</h2>
                    <p>Please upload the documents you need translated and specify any deadlines.</p>
                </div>

                <div class="contact form content shadow-sm p-5 bg-white rounded">
                    <?= $this->Form->create($request, ['type' => 'file']) ?>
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
                                'class' => 'form-control',
                                'placeholder' => 'Your Email Address',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('phone', [
                                'label' => 'Phone Number',
                                'class' => 'form-control',
                                'placeholder' => 'Contact Phone Number',
                                'maxlength' => 10,
                                'type' => 'number',
                                'pattern' => '[0-9]{10}',
                                'title' => 'Please enter a valid 10 digit phone number'
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('date', [
                                'label' => 'Deadline (Preferred Completion Date)',
                                'type' => 'date',
                                'class' => 'form-control date-time-picker',
                                'placeholder' => 'Select a deadline',
                                'id' => 'date-picker',
                                'min' => date('Y-m-d'),
                                'max' => date('Y-m-d', strtotime('+14 days')),
                                'required' => true
                            ]) ?>
                            <div id="date-error" class="text-danger" style="display: none;"></div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('mode', [
                                'label' => 'Mode',
                                'class' => 'form-control',
                                'placeholder' => 'Default: Translation',
                                'value' => 'Translation',
                                'readonly' => true
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('attachment', [
                                'type' => 'file',
                                'label' => 'Upload Supporting Document (optional)',
                                'class' => 'form-control',
                                'accept' => 'application/pdf, image/*, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                            ]) ?>
                        </div>

                        <div class="col-12 mb-4">
                            <?= $this->Form->control('notes', [
                                'label' => 'Message / Instructions',
                                'type' => 'textarea',
                                'rows' => 5,
                                'class' => 'form-control',
                                'placeholder' => 'Any Additional Message / Instructions...'
                            ]) ?>
                        </div>

                        <?= $this->Form->hidden('status', ['value' => 'pending']) ?>

                        <div class="col-12 text-center">
                            <?= $this->Form->button('Submit Translation Request', ['class' => 'btn btn-primary btn-lg']) ?>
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
    // 获取日期控件
    const dateInput = document.getElementById('date-picker');
    const dateError = document.getElementById('date-error');
    const form = document.querySelector('form');
    
    // 设置当前日期和两周后日期
    const now = new Date();
    now.setHours(0, 0, 0, 0); // 将时间设为当天的0点
    
    const twoWeeksLater = new Date();
    twoWeeksLater.setDate(now.getDate() + 14);
    twoWeeksLater.setHours(0, 0, 0, 0);
    
    // 格式化为yyyy-mm-dd格式的日期（用于日期输入控件）
    function formatDateForInput(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        
        return `${year}-${month}-${day}`;
    }
    
    // 禁止选择的日期数组
    const blockedDates = <?= json_encode($blockTimeArr ?? []); ?>;
    
    // 检查日期是否在禁止日期列表中
    function isDateBlocked(date) {
        const formattedDate = formatDateForInput(date);
        return blockedDates.includes(formattedDate);
    }
    
    // 检查日期是否有效
    function isDateValid(date) {
        // 将时间部分重置为零点以便只比较日期部分
        const selectedDate = new Date(date);
        selectedDate.setHours(0, 0, 0, 0);
        
        // 检查是否是有效日期
        if (isNaN(selectedDate.getTime())) {
            return false;
        }
        
        // 检查是否在允许范围内
        if (selectedDate < now || selectedDate > twoWeeksLater) {
            return false;
        }
        
        // 检查是否在禁止日期列表中
        if (isDateBlocked(selectedDate)) {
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
        if (!dateInput.value) {
            dateError.textContent = 'Please select a date';
            dateError.style.display = 'block';
            return false;
        }
        
        const selectedDate = new Date(dateInput.value);
        selectedDate.setHours(0, 0, 0, 0); // 将时间设为当天的0点
        
        if (isNaN(selectedDate.getTime())) {
            dateError.textContent = 'Please select a valid date';
            dateError.style.display = 'block';
            return false;
        }
        
        if (selectedDate < now) {
            dateError.textContent = 'Cannot select a date before today';
            dateError.style.display = 'block';
            return false;
        }
        
        if (selectedDate > twoWeeksLater) {
            dateError.textContent = 'Cannot select a date more than two weeks in the future';
            dateError.style.display = 'block';
            return false;
        }
        
        if (isDateBlocked(selectedDate)) {
            dateError.textContent = 'This date is unavailable, please select another date';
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
