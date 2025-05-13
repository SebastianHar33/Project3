<table style="font-family: Arial, sans-serif; width: 100%; max-width: 600px; margin: 0 auto; border-collapse: collapse;">
    <tr>
        <td style="padding: 20px; background-color: #f8f9fa; border-bottom: 1px solid #dee2e6;">
            <h2 style="margin: 0; font-size: 20px; color: #dc3545;">Job Cancellation Notice</h2>
        </td>
    </tr>
    <tr>
        <td style="padding: 20px; background-color: #ffffff;">
            <p style="margin-bottom: 1rem;">Dear <?= h($job->client->name ?? 'Client') ?>,</p>

            <p style="margin-bottom: 1rem;">We regret to inform you that the following job has been cancelled:</p>

            <table style="width: 100%; margin-bottom: 1rem;">
                <tr>
                    <td style="padding: 6px 0;"><strong>Job Title:</strong></td>
                    <td><?= h($job->title) ?></td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Scheduled Time:</strong></td>
                    <td><?= h($job->dateStartTime->format('d/m/Y h:i A')) ?></td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Location:</strong></td>
                    <td><?= h($job->location) ?></td>
                </tr>
            </table>

            <p style="margin-bottom: 0.5rem;"><strong>Reason for Cancellation:</strong></p>
            <blockquote style="margin: 0; padding: 10px 15px; background-color: #f1f1f1; border-left: 4px solid #dc3545; color: #333;">
                <?= nl2br(h($reason)) ?>
            </blockquote>

            <p style="margin-top: 1.5rem;">We sincerely apologize for any inconvenience this may have caused.</p>

            <p>Kind regards,<br><strong>Tania</strong></p>
        </td>
    </tr>
    <tr>
        <td style="padding: 15px; background-color: #f8f9fa; text-align: center; font-size: 12px; color: #6c757d;">
            <em>This is an automated message from The Language Desk. Please contact us if you have any questions.</em>
        </td>
    </tr>
</table>
