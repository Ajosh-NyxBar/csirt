

<?php $__env->startSection('container'); ?>
<!-- Header Section -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div class="d-flex align-items-center">
        <div class="bg-warning bg-gradient rounded-circle p-2 me-3">
            <i class="bi bi-pencil text-white"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 text-warning fw-bold">Edit Laporan Dinas</h1>
            <p class="text-muted mb-0"><?php echo e($dinasReport->report_number); ?></p>
        </div>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('dinas-reports.index')); ?>" class="text-decoration-none">Laporan Dinas</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('dinas-reports.show', $dinasReport)); ?>" class="text-decoration-none"><?php echo e($dinasReport->report_number); ?></a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <form action="<?php echo e(route('dinas-reports.update', $dinasReport)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <!-- Report Summary Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-info-circle text-primary me-2"></i>Ringkasan Laporan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted fw-semibold">Judul</label>
                            <p class="mb-0 fw-bold"><?php echo e($dinasReport->title); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-semibold">Dinas</label>
                            <p class="mb-0"><?php echo e($dinasReport->dinas_name); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-semibold">Bidang</label>
                            <p class="mb-0"><?php echo e($dinasReport->field_type_display); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-semibold">Prioritas</label>
                            <span class="badge bg-<?php echo e($dinasReport->priority_color); ?>">
                                <?php echo e(ucfirst($dinasReport->priority)); ?>

                            </span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-semibold">Tanggal Laporan</label>
                            <p class="mb-0"><?php echo e($dinasReport->created_at->format('d F Y, H:i')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Update Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-gear text-primary me-2"></i>Update Status
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">
                                    Status Laporan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="open" <?php echo e($dinasReport->status == 'open' ? 'selected' : ''); ?>>
                                        Baru (Belum Ditangani)
                                    </option>
                                    <option value="in_progress" <?php echo e($dinasReport->status == 'in_progress' ? 'selected' : ''); ?>>
                                        Sedang Diproses
                                    </option>
                                    <option value="investigating" <?php echo e($dinasReport->status == 'investigating' ? 'selected' : ''); ?>>
                                        Sedang Dianalisis - Mengidentifikasi masalah
                                    </option>
                                    <option value="coordinating" <?php echo e($dinasReport->status == 'coordinating' ? 'selected' : ''); ?>>
                                        Sedang Koordinasi - Menghubungi pihak terkait
                                    </option>
                                    <option value="implementing" <?php echo e($dinasReport->status == 'implementing' ? 'selected' : ''); ?>>
                                        Sedang Implementasi - Menjalankan solusi
                                    </option>
                                    <option value="testing" <?php echo e($dinasReport->status == 'testing' ? 'selected' : ''); ?>>
                                        Sedang Pengujian - Memverifikasi solusi
                                    </option>
                                    <option value="resolved" <?php echo e($dinasReport->status == 'resolved' ? 'selected' : ''); ?>>
                                        Selesai
                                    </option>
                                    <option value="closed" <?php echo e($dinasReport->status == 'closed' ? 'selected' : ''); ?>>
                                        Ditutup
                                    </option>
                                </select>
                                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <div class="form-text">
                                    <small class="text-muted">
                                        Ubah status sesuai dengan perkembangan penanganan laporan
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="admin_notes" class="form-label fw-semibold">
                                    Catatan Admin
                                </label>
                                <textarea class="form-control <?php $__errorArgs = ['admin_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          id="admin_notes" 
                                          name="admin_notes" 
                                          rows="5" 
                                          placeholder="Tambahkan catatan, update progress, atau instruksi..."><?php echo e(old('admin_notes', $dinasReport->admin_notes)); ?></textarea>
                                <?php $__errorArgs = ['admin_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <div class="form-text">
                                    <small class="text-muted">
                                        Catatan ini akan terlihat oleh pelapor dan dapat membantu memberikan informasi tentang perkembangan penanganan
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Information Display -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-file-earmark-text text-primary me-2"></i>Deskripsi Masalah
                    </h6>
                </div>
                <div class="card-body">
                    <div class="p-3 bg-light rounded">
                        <?php echo nl2br(e($dinasReport->description)); ?>

                    </div>
                </div>
            </div>

            <!-- Incident Response Tracking -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-shield-check text-primary me-2"></i>Incident Response Tracking
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Identification Section -->
                    <div class="border rounded p-3 mb-4" style="border-color: #28a745 !important;">
                        <h6 class="fw-bold text-success mb-3">
                            <i class="bi bi-search me-2"></i>Identification
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="incident_date" class="form-label fw-semibold">Tanggal Insiden</label>
                                <input type="date" 
                                       class="form-control <?php $__errorArgs = ['incident_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="incident_date" 
                                       name="incident_date" 
                                       value="<?php echo e(old('incident_date', $dinasReport->incident_date ? $dinasReport->incident_date->format('Y-m-d') : '')); ?>">
                                <?php $__errorArgs = ['incident_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="receiver_name" class="form-label fw-semibold">Penerima Laporan</label>
                                <input type="text" 
                                       class="form-control <?php $__errorArgs = ['receiver_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="receiver_name" 
                                       name="receiver_name" 
                                       value="<?php echo e(old('receiver_name', $dinasReport->receiver_name ?? 'Admin CSIRT')); ?>">
                                <?php $__errorArgs = ['receiver_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Containment Section -->
                    <div class="border rounded p-3 mb-4" style="border-color: #ffc107 !important;">
                        <h6 class="fw-bold text-warning mb-3">
                            <i class="bi bi-shield-slash me-2"></i>Containment
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cause_analysis" class="form-label fw-semibold">Analisis Penyebab</label>
                                <textarea class="form-control <?php $__errorArgs = ['cause_analysis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          id="cause_analysis" 
                                          name="cause_analysis" 
                                          rows="3" 
                                          placeholder="Analisis penyebab masalah..."><?php echo e(old('cause_analysis', $dinasReport->cause_analysis)); ?></textarea>
                                <?php $__errorArgs = ['cause_analysis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="impact_analysis" class="form-label fw-semibold">Dampak Insiden</label>
                                <textarea class="form-control <?php $__errorArgs = ['impact_analysis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          id="impact_analysis" 
                                          name="impact_analysis" 
                                          rows="3" 
                                          placeholder="Analisis dampak yang terjadi..."><?php echo e(old('impact_analysis', $dinasReport->impact_analysis)); ?></textarea>
                                <?php $__errorArgs = ['impact_analysis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Eradication Section -->
                    <div class="border rounded p-3 mb-4" style="border-color: #fd7e14 !important;">
                        <h6 class="fw-bold text-warning mb-3">
                            <i class="bi bi-tools me-2"></i>Eradication
                        </h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="incident_category" class="form-label fw-semibold">Kategori Insiden</label>
                                <select class="form-select <?php $__errorArgs = ['incident_category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="incident_category" 
                                        name="incident_category">
                                    <option value="">Pilih Kategori</option>
                                    <option value="Jaringan" <?php echo e(old('incident_category', $dinasReport->incident_category) == 'Jaringan' ? 'selected' : ''); ?>>Jaringan</option>
                                    <option value="Keamanan Siber" <?php echo e(old('incident_category', $dinasReport->incident_category) == 'Keamanan Siber' ? 'selected' : ''); ?>>Keamanan Siber</option>
                                    <option value="Aplikasi" <?php echo e(old('incident_category', $dinasReport->incident_category) == 'Aplikasi' ? 'selected' : ''); ?>>Aplikasi</option>
                                    <option value="Hardware" <?php echo e(old('incident_category', $dinasReport->incident_category) == 'Hardware' ? 'selected' : ''); ?>>Hardware</option>
                                    <option value="Software" <?php echo e(old('incident_category', $dinasReport->incident_category) == 'Software' ? 'selected' : ''); ?>>Software</option>
                                </select>
                                <?php $__errorArgs = ['incident_category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="corrective_action" class="form-label fw-semibold">Tindakan Koreksi</label>
                                <textarea class="form-control <?php $__errorArgs = ['corrective_action'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          id="corrective_action" 
                                          name="corrective_action" 
                                          rows="3" 
                                          placeholder="Tindakan yang diambil untuk mengatasi masalah..."><?php echo e(old('corrective_action', $dinasReport->corrective_action)); ?></textarea>
                                <?php $__errorArgs = ['corrective_action'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="control_date" class="form-label fw-semibold">Tanggal Pengendalian</label>
                                <input type="date" 
                                       class="form-control <?php $__errorArgs = ['control_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="control_date" 
                                       name="control_date" 
                                       value="<?php echo e(old('control_date', $dinasReport->control_date ? $dinasReport->control_date->format('Y-m-d') : '')); ?>">
                                <?php $__errorArgs = ['control_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Recovery Section -->
                    <div class="border rounded p-3 mb-4" style="border-color: #6f42c1 !important;">
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-arrow-repeat me-2"></i>Recovery
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="root_cause" class="form-label fw-semibold">Root Cause</label>
                                <textarea class="form-control <?php $__errorArgs = ['root_cause'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          id="root_cause" 
                                          name="root_cause" 
                                          rows="3" 
                                          placeholder="Akar permasalahan utama..."><?php echo e(old('root_cause', $dinasReport->root_cause)); ?></textarea>
                                <?php $__errorArgs = ['root_cause'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="corrective_measures" class="form-label fw-semibold">Tindakan Korektif</label>
                                <textarea class="form-control <?php $__errorArgs = ['corrective_measures'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          id="corrective_measures" 
                                          name="corrective_measures" 
                                          rows="3" 
                                          placeholder="Tindakan perbaikan dan pencegahan..."><?php echo e(old('corrective_measures', $dinasReport->corrective_measures)); ?></textarea>
                                <?php $__errorArgs = ['corrective_measures'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="corrective_completion_date" class="form-label fw-semibold">Tanggal Selesai Korektif</label>
                                <input type="date" 
                                       class="form-control <?php $__errorArgs = ['corrective_completion_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="corrective_completion_date" 
                                       name="corrective_completion_date" 
                                       value="<?php echo e(old('corrective_completion_date', $dinasReport->corrective_completion_date ? $dinasReport->corrective_completion_date->format('Y-m-d') : '')); ?>">
                                <?php $__errorArgs = ['corrective_completion_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="pic_name" class="form-label fw-semibold">Nama PIC Perbaikan</label>
                                <input type="text" 
                                       class="form-control <?php $__errorArgs = ['pic_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="pic_name" 
                                       name="pic_name" 
                                       value="<?php echo e(old('pic_name', $dinasReport->pic_name)); ?>" 
                                       placeholder="Person In Charge untuk perbaikan">
                                <?php $__errorArgs = ['pic_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="lesson_learned" class="form-label fw-semibold">Lesson Learned</label>
                                <textarea class="form-control <?php $__errorArgs = ['lesson_learned'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          id="lesson_learned" 
                                          name="lesson_learned" 
                                          rows="3" 
                                          placeholder="Pelajaran yang diperoleh dari insiden..."><?php echo e(old('lesson_learned', $dinasReport->lesson_learned)); ?></textarea>
                                <?php $__errorArgs = ['lesson_learned'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if($dinasReport->attachments && count($dinasReport->attachments) > 0): ?>
            <!-- Attachments Display -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-paperclip text-primary me-2"></i>Lampiran
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php $__currentLoopData = $dinasReport->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="me-3">
                                    <?php if(str_contains($attachment['mime_type'], 'image')): ?>
                                        <i class="bi bi-image text-primary fs-4"></i>
                                    <?php elseif(str_contains($attachment['mime_type'], 'pdf')): ?>
                                        <i class="bi bi-filetype-pdf text-danger fs-4"></i>
                                    <?php else: ?>
                                        <i class="bi bi-file-earmark text-info fs-4"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-1 fw-semibold"><?php echo e($attachment['original_name']); ?></p>
                                    <small class="text-muted"><?php echo e(number_format($attachment['size'] / 1024, 2)); ?> KB</small>
                                </div>
                                <div>
                                    <a href="<?php echo e(Storage::url($attachment['path'])); ?>" 
                                       class="btn btn-sm btn-outline-primary"
                                       target="_blank">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Form Actions -->
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo e(route('dinas-reports.show', $dinasReport)); ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-2"></i>Update Status
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('dashboard.layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Magang\Magang Unsika\csirt\resources\views/dashboard/dinas-reports/edit.blade.php ENDPATH**/ ?>