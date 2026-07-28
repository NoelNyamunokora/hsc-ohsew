<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Details - <?php echo e($incident->incident_number); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            padding: 1.5rem;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Header with Back to Home */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .back-home-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.7rem;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            padding: 0.3rem 0.7rem;
            border-radius: 6px;
            background: #f1f5f9;
            transition: background 0.2s;
        }

        .back-home-link:hover {
            background: #e2e8f0;
            text-decoration: none;
        }

        .back-home-link i {
            font-size: 0.65rem;
        }

        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            margin-bottom: 1rem;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .card-header {
            background: #0d7a3d;
            color: white;
            padding: 1rem 1.5rem;
        }

        .case-number {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .case-status {
            display: inline-block;
            padding: 0.2rem 0.8rem;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .card-body {
            padding: 1.25rem;
        }

        .alert {
            padding: 0.7rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
            font-size: 0.85rem;
            line-height: 1.4;
            border-left: 4px solid transparent;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left-color: #17a2b8;
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left-color: #ffc107;
        }

        .section-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .detail-item {
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .detail-label {
            font-size: 0.6rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.1rem;
        }

        .detail-value {
            font-size: 0.85rem;
            color: #0f172a;
            font-weight: 500;
        }

        .status-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-submitted { background: #cce5ff; color: #004085; }
        .status-awaiting { background: #fff3cd; color: #856404; }
        .status-pending { background: #f8d7da; color: #721c24; }
        .status-approved { background: #d4edda; color: #155724; }

        .upload-section {
            background: #f8fafc;
            border: 2px dashed #0d7a3d;
            border-radius: 8px;
            padding: 1.25rem;
            text-align: center;
            margin: 1rem 0;
        }

        .upload-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .upload-section h3 {
            font-size: 0.95rem;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }

        .upload-section p {
            color: #64748b;
            font-size: 0.8rem;
            margin-bottom: 0.75rem;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            cursor: pointer;
            width: 100%;
        }

        .file-input {
            display: none;
        }

        .file-input-label {
            display: inline-block;
            padding: 0.5rem 1.2rem;
            background: #0d7a3d;
            color: white;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .file-input-label:hover {
            background: #0b6b34;
        }

        .selected-files {
            margin-top: 0.75rem;
            text-align: left;
        }

        .file-item {
            background: white;
            padding: 0.5rem 0.7rem;
            border-radius: 4px;
            margin-bottom: 0.3rem;
            display: flex;
            justify-content: space-between;
            border: 1px solid #e2e8f0;
            font-size: 0.8rem;
        }

        .file-name {
            color: #0f172a;
        }

        .file-size {
            color: #94a3b8;
            font-size: 0.65rem;
        }

        .btn {
            display: inline-block;
            padding: 0.5rem 1.2rem;
            background: #0d7a3d;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 0.8rem;
            text-align: center;
        }

        .btn:hover {
            background: #0b6b34;
        }

        .btn-secondary {
            background: #94a3b8;
        }

        .btn-secondary:hover {
            background: #64748b;
        }

        .btn-group {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 1rem;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -1.3rem;
            top: 0.2rem;
            width: 0.6rem;
            height: 0.6rem;
            border-radius: 50%;
            background: #0d7a3d;
            border: 2px solid white;
            box-shadow: 0 0 0 1px #0d7a3d;
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            left: -1rem;
            top: 0.8rem;
            bottom: -0.2rem;
            width: 1px;
            background: #e2e8f0;
        }

        .timeline-item:last-child::after {
            display: none;
        }

        .timeline-date {
            font-size: 0.6rem;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
        }

        .timeline-content {
            font-size: 0.8rem;
            color: #0f172a;
            margin-top: 0.1rem;
        }

        .uploaded-files-list {
            margin-top: 0.75rem;
        }

        .uploaded-file {
            background: #f8fafc;
            padding: 0.5rem 0.7rem;
            border-radius: 4px;
            margin-bottom: 0.3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #e2e8f0;
        }

        .uploaded-file-name {
            font-size: 0.8rem;
            color: #0f172a;
            font-weight: 500;
        }

        .uploaded-file .file-size {
            font-size: 0.6rem;
        }

        .download-btn {
            padding: 0.2rem 0.6rem;
            background: #0d7a3d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.65rem;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            body { padding: 0.75rem; }
            .detail-grid { grid-template-columns: 1fr; }
            .btn-group { flex-direction: column; }
            .btn { width: 100%; }
            .card-header { padding: 0.75rem 1rem; }
            .card-body { padding: 1rem; }
            .upload-section { padding: 1rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header with Back to Home -->
        <div class="page-header">
            <div></div>
            <a href="http://127.0.0.1:8000/national/dashboard" class="back-home-link">
                <i class="fa-solid fa-home"></i> Home
            </a>
        </div>

        <!-- Case Header -->
        <div class="card">
            <div class="card-header">
                <div class="case-number"><?php echo e($incident->incident_number); ?></div>
                <div class="case-status">
                    <?php echo e(str_replace('_', ' ', strtoupper($incident->status))); ?>

                </div>
            </div>
        </div>

        <!-- Success/Info Messages -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="alert alert-success">
                <span style="font-size: 1.2rem;">✓</span>
                <div><?php echo e(session('success')); ?></div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Status-Based Actions -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->status === 'awaiting_medical_report'): ?>
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-info">
                        <span style="font-size: 1.2rem;">📋</span>
                        <div>
                            <strong>Action Required:</strong> Your supervisor has referred you for a medical assessment. 
                            After visiting the doctor, please upload your medical report here.
                        </div>
                    </div>

                    <div class="upload-section">
                        <div class="upload-icon">📤</div>
                        <h3>Upload Medical Report</h3>
                        <p>Please upload your medical report, certificate, or any documents from your doctor visit</p>

                        <form action="<?php echo e(route('incidents.worker-upload-medical', $incident->incident_number)); ?>" method="POST" enctype="multipart/form-data" id="uploadForm">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="worker_phone" value="<?php echo e($incident->worker_phone); ?>">

                            <div class="file-input-wrapper">
                                <input 
                                    type="file" 
                                    name="medical_report_files[]" 
                                    id="medical_report_files" 
                                    class="file-input"
                                    multiple
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    required
                                    onchange="displaySelectedFiles()"
                                >
                                <label for="medical_report_files" class="file-input-label">
                                    📎 Choose Files (PDF, JPG, PNG)
                                </label>
                            </div>

                            <div id="selectedFiles" class="selected-files" style="display: none;"></div>

                            <button type="submit" class="btn" style="margin-top: 1rem; width: 100%;">
                                Upload Medical Report
                            </button>
                        </form>

                        <p style="margin-top: 0.75rem; font-size: 0.7rem; color: #94a3b8;">
                            Maximum file size: 10MB per file. You can upload multiple files.
                        </p>
                    </div>

                    <div class="alert alert-warning">
                        <span style="font-size: 1.2rem;">💡</span>
                        <div>
                            <strong>Can't upload?</strong> No problem! Bring your physical documents to your supervisor who can upload them on your behalf.
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif($incident->status === 'awaiting_additional_documents'): ?>
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-warning">
                        <span style="font-size: 1.2rem;">📄</span>
                        <div>
                            <strong>Additional Documents Requested:</strong> HR has requested additional documents for your case. 
                            Please upload the required documents below.
                        </div>
                    </div>

                    <div style="background: #fff3cd; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; border: 1px solid #ffc107;">
                        <h4 style="font-size: 0.85rem; font-weight: 700; margin-bottom: 0.25rem;">Required Documents:</h4>
                        <p style="font-size: 0.8rem; color: #856404; white-space: pre-line;"><?php echo e($incident->missing_documents_list); ?></p>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->documents_request_notes): ?>
                            <h4 style="font-size: 0.85rem; font-weight: 700; margin-top: 0.75rem; margin-bottom: 0.25rem;">Additional Instructions:</h4>
                            <p style="font-size: 0.8rem; color: #856404; white-space: pre-line;"><?php echo e($incident->documents_request_notes); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        
                        <p style="font-size: 0.6rem; color: #94a3b8; margin-top: 0.5rem;">
                            Requested: <?php echo e(optional($incident->documents_requested_at)->format('d M Y H:i')); ?>

                        </p>
                    </div>

                    <div class="upload-section">
                        <div class="upload-icon">📤</div>
                        <h3>Upload Required Documents</h3>
                        <p>Please upload the documents requested by HR</p>

                        <form action="<?php echo e(route('incidents.worker-upload-medical', $incident->incident_number)); ?>" method="POST" enctype="multipart/form-data" id="uploadFormAdditional">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="worker_phone" value="<?php echo e($incident->worker_phone); ?>">

                            <div class="file-input-wrapper">
                                <input 
                                    type="file" 
                                    name="medical_report_files[]" 
                                    id="additional_documents" 
                                    class="file-input"
                                    multiple
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    required
                                    onchange="displaySelectedFilesAdditional()"
                                >
                                <label for="additional_documents" class="file-input-label">
                                    📎 Choose Files (PDF, JPG, PNG)
                                </label>
                            </div>

                            <div id="selectedFilesAdditional" class="selected-files" style="display: none;"></div>

                            <button type="submit" class="btn" style="margin-top: 1rem; width: 100%;">
                                Upload Documents to HR
                            </button>
                        </form>

                        <p style="margin-top: 0.75rem; font-size: 0.7rem; color: #94a3b8;">
                            Maximum file size: 10MB per file. You can upload multiple files.
                        </p>
                    </div>
                </div>
            </div>
        <?php elseif($incident->status === 'pending_supervisor_approval'): ?>
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-success">
                        <span style="font-size: 1.2rem;">✓</span>
                        <div>
                            <strong>Medical report uploaded successfully!</strong> Your supervisor will review and forward it to HR for processing.
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Case Details -->
        <div class="card">
            <div class="card-body">
                <h2 class="section-title">
                    <span>📄</span>
                    Case Details
                </h2>

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Worker Name</div>
                        <div class="detail-value"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Employee ID</div>
                        <div class="detail-value"><?php echo e($incident->worker_employee_id ?? 'N/A'); ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Facility</div>
                        <div class="detail-value"><?php echo e($incident->facility->name ?? 'N/A'); ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Department</div>
                        <div class="detail-value"><?php echo e($incident->department->name ?? 'N/A'); ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Incident Date</div>
                        <div class="detail-value"><?php echo e($incident->incident_date->format('d M Y')); ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Injury Type</div>
                        <div class="detail-value"><?php echo e($incident->injury_type); ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Supervisor</div>
                        <div class="detail-value"><?php echo e($incident->supervisor_first_name); ?> <?php echo e($incident->supervisor_last_name); ?></div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Current Status</div>
                        <div class="detail-value">
                            <span class="status-badge status-<?php echo e(explode('_', $incident->status)[0]); ?>">
                                <?php echo e(str_replace('_', ' ', ucfirst($incident->status))); ?>

                            </span>
                        </div>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->medical_report_uploaded && $incident->medical_report_files): ?>
                    <h3 class="section-title" style="margin-top: 1rem;">
                        <span>📎</span>
                        Uploaded Medical Reports
                    </h3>

                    <div class="uploaded-files-list">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $incident->medical_report_files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="uploaded-file">
                                <div>
                                    <div class="uploaded-file-name"><?php echo e($file['original_name']); ?></div>
                                    <div class="file-size"><?php echo e(number_format($file['size'] / 1024, 2)); ?> KB • Uploaded <?php echo e(\Carbon\Carbon::parse($file['uploaded_at'])->format('d M Y H:i')); ?></div>
                                </div>
                                <a href="<?php echo e(route('incidents.download-medical', ['incidentNumber' => $incident->incident_number, 'fileIndex' => $index])); ?>?worker_phone=<?php echo e($incident->worker_phone); ?>" class="download-btn">
                                    Download
                                </a>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Timeline -->
        <div class="card">
            <div class="card-body">
                <h2 class="section-title">
                    <span>📅</span>
                    Case Timeline
                </h2>

                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-date"><?php echo e($incident->created_at->format('d M Y H:i')); ?></div>
                        <div class="timeline-content"><strong>Incident Reported</strong> by <?php echo e($incident->reporter_first_name); ?> <?php echo e($incident->reporter_last_name); ?></div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->verified_at): ?>
                        <div class="timeline-item">
                            <div class="timeline-date"><?php echo e($incident->verified_at->format('d M Y H:i')); ?></div>
                            <div class="timeline-content"><strong>Verified by Supervisor</strong> <?php echo e($incident->verifiedBy->first_name ?? ''); ?> <?php echo e($incident->verifiedBy->last_name ?? ''); ?></div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->medical_referral_required && $incident->medical_referral_date): ?>
                        <div class="timeline-item">
                            <div class="timeline-date"><?php echo e($incident->medical_referral_date->format('d M Y H:i')); ?></div>
                            <div class="timeline-content"><strong>Referred for Medical Assessment</strong></div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->medical_report_uploaded_at): ?>
                        <div class="timeline-item">
                            <div class="timeline-date"><?php echo e($incident->medical_report_uploaded_at->format('d M Y H:i')); ?></div>
                            <div class="timeline-content"><strong>Medical Report Uploaded</strong></div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->forwarded_to_hr_at): ?>
                        <div class="timeline-item">
                            <div class="timeline-date"><?php echo e($incident->forwarded_to_hr_at->format('d M Y H:i')); ?></div>
                            <div class="timeline-content"><strong>Forwarded to HR</strong></div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="btn-group">
            <a href="<?php echo e(route('incidents.track')); ?>" class="btn btn-secondary">
                ← Track Another Case
            </a>
            <button onclick="window.print()" class="btn">
                🖨️ Print Details
            </button>
        </div>
    </div>

    <script>
        function displaySelectedFiles() {
            const input = document.getElementById('medical_report_files');
            const container = document.getElementById('selectedFiles');
            
            if (input.files.length > 0) {
                container.style.display = 'block';
                container.innerHTML = '<h4 style="font-size: 0.8rem; color: #0f172a; margin-bottom: 0.3rem;">Selected Files:</h4>';
                
                for (let i = 0; i < input.files.length; i++) {
                    const file = input.files[i];
                    const fileSize = (file.size / 1024).toFixed(2);
                    
                    container.innerHTML += `
                        <div class="file-item">
                            <div>
                                <div class="file-name">${file.name}</div>
                                <div class="file-size">${fileSize} KB</div>
                            </div>
                        </div>
                    `;
                }
            } else {
                container.style.display = 'none';
            }
        }

        function displaySelectedFilesAdditional() {
            const input = document.getElementById('additional_documents');
            const container = document.getElementById('selectedFilesAdditional');
            
            if (input.files.length > 0) {
                container.style.display = 'block';
                container.innerHTML = '<h4 style="font-size: 0.8rem; color: #0f172a; margin-bottom: 0.3rem;">Selected Files:</h4>';
                
                for (let i = 0; i < input.files.length; i++) {
                    const file = input.files[i];
                    const fileSize = (file.size / 1024).toFixed(2);
                    
                    container.innerHTML += `
                        <div class="file-item">
                            <div>
                                <div class="file-name">${file.name}</div>
                                <div class="file-size">${fileSize} KB</div>
                            </div>
                        </div>
                    `;
                }
            } else {
                container.style.display = 'none';
            }
        }
    </script>
</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/track-details.blade.php ENDPATH**/ ?>