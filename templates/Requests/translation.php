<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Request $request
 */
?>
<?= $this->Html->script('requests/translation') ?>
<script>
    // Make blocked dates available to the external JS file
    var blockedDatesArray = <?= json_encode($blockTimeArr ?? []); ?>;
</script>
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
                                'type' => 'tel',
                                'onkeypress' => 'return (event.charCode >= 48 && event.charCode <= 57)',
                                'oninput' => 'this.value = this.value.replace(/[^0-9]/g, ""); if(this.value.length > 10) this.value = this.value.slice(0,10);'
                            ]) ?>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <?= $this->Form->control('date', [
                                'label' => 'Deadline (Preferred Completion Date)',
                                'type' => 'date',
                                'class' => 'form-control date-time-picker',
                                'placeholder' => 'Select a deadline',
                                'id' => 'date-picker',
                                'min' => date('Y-m-d', strtotime('+15 days')),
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
                            <?= $this->Form->control('attachments[]', [
                                'type' => 'file',
                                'multiple' => true,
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
