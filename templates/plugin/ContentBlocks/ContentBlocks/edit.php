<?php
/**
 * @var \App\View\AppView $this
 * @var \ContentBlocks\Model\Entity\ContentBlock $contentBlock
 */

$this->setLayout('default');
$this->assign('title', 'Edit Content Block - Content Blocks');

$this->Html->script('ContentBlocks.ckeditor/ckeditor', ['block' => true]);
$this->Html->css('ContentBlocks.content-blocks', ['block' => true]);
?>

<style>
    .ck-editor__editable_inline {
        min-height: 25rem;
    }
    .card {
        border: none;
        box-shadow: 0 0 0.75rem rgba(0, 0, 0, 0.05);
    }
</style>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Edit Content Block</h4>
                </div>
                <div class="card-body">
                    <h5 class="mb-3 text-secondary"><?= h($contentBlock->label) ?></h5>
                    <?php if ($contentBlock->description): ?>
                        <p class="text-muted mb-4"><?= h($contentBlock->description) ?></p>
                    <?php endif; ?>

                    <?= $this->Form->create($contentBlock, ['type' => 'file']) ?>

                    <?php
                    if ($contentBlock->type === 'text') {
                        echo $this->Form->control('value', [
                            'type' => 'text',
                            'value' => html_entity_decode($contentBlock->value),
                            'label' => 'Text Content',
                            'class' => 'form-control'
                        ]);
                    } elseif ($contentBlock->type === 'html') {
                        echo $this->Form->control('value', [
                            'type' => 'textarea',
                            'label' => false,
                            'id' => 'content-value-input',
                            'class' => 'form-control'
                        ]);
                        ?>
                        <script>
                            document.addEventListener("DOMContentLoaded", () => {
                                CKSource.Editor.create(document.getElementById('content-value-input'), {
                                    toolbar: [
                                        "heading", "|",
                                        "bold", "italic", "underline", "|",
                                        "bulletedList", "numberedList", "|",
                                        "alignment", "blockQuote", "|",
                                        "indent", "outdent", "|",
                                        "link", "|",
                                        "insertTable", "imageInsert", "mediaEmbed", "horizontalLine", "|",
                                        "removeFormat", "|",
                                        "sourceEditing", "|",
                                        "undo", "redo"
                                    ],
                                    simpleUpload: {
                                        uploadUrl: <?= json_encode($this->Url->build(['action' => 'upload'])) ?>,
                                        headers: {
                                            'X-CSRF-TOKEN': <?= json_encode($this->request->getAttribute('csrfToken')) ?>,
                                        }
                                    }
                                });
                            });
                        </script>
                        <?php
                    } elseif ($contentBlock->type === 'image') {
                        if ($contentBlock->value) {
                            echo '<div class="mb-3">' . $this->Html->image($contentBlock->value, [
                                    'class' => 'img-fluid rounded border',
                                    'alt' => 'Current Image Preview'
                                ]) . '</div>';
                        }

                        echo $this->Form->control('value', [
                            'type' => 'file',
                            'accept' => 'image/*',
                            'label' => 'Upload New Image',
                            'class' => 'form-control'
                        ]);
                    }
                    ?>

                    <div class="mt-4 d-flex justify-content-between">
                        <?= $this->Form->button(__('Save'), ['class' => 'btn btn-success']) ?>
                        <?= $this->Html->link('Cancel', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
