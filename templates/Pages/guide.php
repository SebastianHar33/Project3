<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-end">
            <div class="col-sm">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item">
                            <?= $this->Html->link(__('Dashboard'), ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'breadcrumb-link']) ?>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= __('User Guide') ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="container p-4 rounded">
<div class="container bg-white shadow p-4 rounded">
        <h1 class="text-center mb-4">EasyWorks User Guide</h1>
        <div class="accordion" id="userGuideAccordion">
            <div class="card">
                <div class="card-header" id="headingJobManagement">
                    <h2 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseJobManagement" aria-expanded="true" aria-controls="collapseJobManagement">
                            🔨 Job Management
                        </button>
                    </h2>
                </div>
                <div id="collapseJobManagement" class="collapse show" aria-labelledby="headingJobManagement" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h4>Upcoming Jobs</h4>
                        <h5>Steps to View Upcoming Jobs:</h5>
                        <ol>
                            <li>Click on <strong>Upcoming Jobs</strong> in the left-hand menu.</li>
                            <li>The page displays a list of scheduled jobs.</li>
                            <li>Use the top filters to sort by:
                                <ul>
                                    <li>Job Mode: Phone, Onsite, Video, Translation</li>
                                    <li>Job Type: Agency or Private</li>
                                    <li>Client Name</li>
                                    <li>Month</li>
                                    <li>Duration</li>
                                    <li>Job Value</li>
                                </ul>
                            </li>
                            <li>Click the blue “i” icon to view job details and add to Google/iCalendar.</li>
                            <li>Click the red “x” icon to cancel the job. Choose a method and reason. An email will be sent.</li>
                        </ol>

                        <h5>Steps to Add a New Job:</h5>
                        <ol>
                            <li>Click <strong>Upcoming Jobs</strong>.</li>
                            <li>Click the green <strong>+</strong> button in the bottom-right.</li>
                            <li>Fill out:
                                <ul>
                                    <li>Client Name</li>
                                    <li>Scheduled Date & Time</li>
                                    <li>Job Type</li>
                                    <li>Special instructions (if any)</li>
                                </ul>
                            </li>
                            <li>Click <strong>Submit</strong> to add the job.</li>
                            <li>It will appear in the Upcoming Jobs list.</li>
                        </ol>

                        <h5>Steps to Mark a Job as Completed:</h5>
                        <ol>
                            <li>Find the job in the list.</li>
                            <li>Click <strong>Mark as Completed</strong> (green tick).</li>
                            <li>The job moves to Job History.</li>
                        </ol>

                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Add the client before creating the job.</li>
                            <li>Use filters to locate jobs efficiently.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Forget to click Submit — the job won’t save.</li>
                            <li>Forget to clear filters if jobs are missing.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingCompletedJobs">
                    <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseCompletedJobs" aria-expanded="false" aria-controls="collapseCompletedJobs">
                            ✅ Job History - Completed Jobs
                        </button>
                    </h2>
                </div>
                <div id="collapseCompletedJobs" class="collapse" aria-labelledby="headingCompletedJobs" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h5>Steps to View Completed Jobs:</h5>
                        <ol>
                            <li>Click <strong>Job History</strong> in the menu.</li>
                            <li>View completed jobs by Job Mode, Client, Job Value, and Status.</li>
                            <li>Click <strong>View</strong> to see job details.</li>
                            <li>Click <strong>Revert</strong> to move the job back to Upcoming.</li>
                        </ol>

                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Review completed jobs regularly for accuracy.</li>
                            <li>Use search to locate completed jobs quickly.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Leave jobs unverified in the completed list.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingCancelledJobs">
                    <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseCancelledJobs" aria-expanded="false" aria-controls="collapseCancelledJobs">
                            ❌ Job History - Cancelled Jobs
                        </button>
                    </h2>
                </div>
                <div id="collapseCancelledJobs" class="collapse" aria-labelledby="headingCancelledJobs" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h5>Steps to View Cancelled Jobs:</h5>
                        <ol>
                            <li>Click <strong>Show Cancelled Jobs</strong> from the Job History page.</li>
                            <li>Review jobs listed with Job Mode, Client, Value, and Status.</li>
                            <li>Click <strong>View</strong> for job details.</li>
                        </ol>

                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Check cancelled jobs regularly.</li>
                            <li>Document cancellations properly.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Ignore cancelled jobs — ensure your records are accurate.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingCalendar">
                    <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseCalendar" aria-expanded="false" aria-controls="collapseCalendar">
                            📆 Calendar & Scheduling
                        </button>
                    </h2>
                </div>
                <div id="collapseCalendar" class="collapse" aria-labelledby="headingCalendar" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h5>Steps:</h5>
                        <ol>
                            <li>Go to the <strong>Dashboard</strong> for weekly view.</li>
                            <li>Click <strong>Schedule</strong> for monthly view.</li>
                            <li>Click a job tile to see its details.</li>
                            <li>Use the month selector to navigate.</li>
                            <li>Click the “x” at the bottom-right of a day to mark it unavailable.</li>
                        </ol>

                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Regularly check your calendar.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Forget to update availability.</li>
                            <li>Leave jobs scheduled without confirming.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingPayments">
                    <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapsePayments" aria-expanded="false" aria-controls="collapsePayments">
                            💰 Payment Management
                        </button>
                    </h2>
                </div>
                <div id="collapsePayments" class="collapse" aria-labelledby="headingPayments" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h5>Steps:</h5>
                        <ol>
                            <li>Go to the <strong>Payments</strong> page.</li>
                            <li>Select a month using <strong>Filter by Month</strong>.</li>
                            <li>Review total earnings and job count.</li>
                            <li>Use <strong>Set Target</strong> to adjust your goal.</li>
                        </ol>

                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Set and monitor your income target.</li>
                            <li>Review breakdowns regularly.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Ignore target updates if your goal changes.</li>
                            <li>Skip checking visual summaries.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingEnquiries">
                    <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseEnquiries" aria-expanded="false" aria-controls="collapseEnquiries">
                            📩 Enquiry Management
                        </button>
                    </h2>
                </div>
                <div id="collapseEnquiries" class="collapse" aria-labelledby="headingEnquiries" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h5>Steps:</h5>
                        <ol>
                            <li>Select <strong>Enquiry List</strong> from the sidebar.</li>
                            <li>Click <strong>View</strong> to open an enquiry.</li>
                            <li>Respond, then click <strong>Mark as Sent</strong>.</li>
                            <li>Use filters to sort by status or client.</li>
                        </ol>

                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Respond promptly to maintain good relationships.</li>
                            <li>Archive finished enquiries to stay organized.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Let enquiries pile up.</li>
                            <li>Forget to archive completed ones.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingRequests">
                    <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseRequests" aria-expanded="false" aria-controls="collapseRequests">
                            📥 Job Request Management
                        </button>
                    </h2>
                </div>
                <div id="collapseRequests" class="collapse" aria-labelledby="headingRequests" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h5>Steps:</h5>
                        <ol>
                            <li>Go to the <strong>Job Request List</strong>.</li>
                            <li>Click <strong>View</strong> on a request.</li>
                            <li>Click <strong>Accept</strong> or <strong>Reject</strong>.</li>
                            <li>Client will receive a confirmation email automatically.</li>
                        </ol>

                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Act promptly on new requests.</li>
                            <li>Double-check client info before accepting.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Leave requests sitting too long.</li>
                            <li>Reject without reading all details.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingClients">
                    <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseClients" aria-expanded="false" aria-controls="collapseClients">
                            👤 Client Management
                        </button>
                    </h2>
                </div>
                <div id="collapseClients" class="collapse" aria-labelledby="headingClients" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h5>Steps:</h5>
                        <ol>
                            <li>Go to the <strong>Clients</strong> section.</li>
                            <li>Click <strong>New Client</strong>.</li>
                            <li>Fill in:
                                <ul>
                                    <li>Client Name</li>
                                    <li>Email</li>
                                    <li>Phone</li>
                                    <li>Type (Private or Agency)</li>
                                </ul>
                            </li>
                            <li>Click <strong>Submit</strong>.</li>
                        </ol>

                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Check for duplicates before adding.</li>
                            <li>Ensure all required fields are filled.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Add incomplete client profiles.</li>
                            <li>Delete clients with existing jobs.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingBestPractices">
                    <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseBestPractices" aria-expanded="false" aria-controls="collapseBestPractices">
                            🔁 General System Best Practices
                        </button>
                    </h2>
                </div>
                <div id="collapseBestPractices" class="collapse" aria-labelledby="headingBestPractices" data-parent="#userGuideAccordion">
                    <div class="card-body">
                        <h5>✅ Do:</h5>
                        <ul>
                            <li>Use a desktop browser for full functionality.</li>
                            <li>Check your dashboard regularly.</li>
                            <li>Use the correct login links.</li>
                            <li>Confirm job details early.</li>
                        </ul>

                        <h5>❌ Don’t:</h5>
                        <ul>
                            <li>Keep multiple EasyWorks tabs open — it may cause issues.</li>
                            <li>Ignore important emails from EasyWorks.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
