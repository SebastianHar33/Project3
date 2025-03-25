<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $contentBlocksGrouped
 */

$this->setLayout('default');
$this->assign('title', 'Content Blocks');
$this->Html->css('ContentBlocks.content-blocks', ['block' => true]);

$slugify = function($text) {
    return preg_replace('/[^A-Za-z0-9-]+/', '-', $text);
};
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-primary">Content Blocks</h2>

    </div>

    <div class="mb-4">
        <small class="text-muted">Quick links:</small>
        <?php foreach(array_keys($contentBlocksGrouped) as $parent): ?>
            <a href="#<?= $slugify($parent) ?>" class="badge badge-light border ml-2"><?= $parent ?></a>
        <?php endforeach; ?>
    </div>

    <?php foreach($contentBlocksGrouped as $parent => $contentBlocks): ?>
        <div class="mb-5">
            <h5 class="mb-3 border-bottom pb-2" id="<?= $slugify($parent) ?>">
                <?= $parent ?>
            </h5>

            <ul class="list-group shadow-sm">
                <?php foreach($contentBlocks as $contentBlock): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div>
                            <div class="font-weight-bold text-dark mb-1">
                                <?= $contentBlock['label'] ?>
                            </div>
                            <div class="text-muted small">
                                <?= $contentBlock['description'] ?>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $contentBlock->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?php if (!empty($contentBlock->previous_value)): ?>
                                <?= $this->Form->postLink(__('Restore'), ['action' => 'restore', $contentBlock->id], [
                                    'class' => 'btn btn-sm btn-outline-warning ml-2',
                                    'confirm' => __(
                                        "Are you sure you want to restore the previous version for this item?\n{0}/{1}\nNote: You cannot cancel this action!",
                                        $contentBlock->parent,
                                        $contentBlock->slug
                                    )
                                ]) ?>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</div>
