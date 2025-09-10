<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Report Incident - CSIRT Portal</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --csirt-primary: #2c3e50;
            --csirt-secondary: #e74c3c;
            --csirt-accent: #3498db;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .incident-form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--csirt-accent);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--csirt-accent), #2980b9);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(52, 152, 219, 0.3);
        }
        
        .step-indicator {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .step {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--csirt-accent);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }
        
        .step.completed .step-number {
            background: #27ae60;
        }
        
        .priority-card {
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .priority-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .priority-card.selected {
            border-color: var(--csirt-accent);
            background: rgba(52, 152, 219, 0.1);
        }
        
        .incident-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .incident-type-card {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .incident-type-card:hover {
            border-color: var(--csirt-accent);
            transform: translateY(-3px);
        }
        
        .incident-type-card.selected {
            border-color: var(--csirt-accent);
            background: rgba(52, 152, 219, 0.1);
        }
        
        .floating-help {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .help-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--csirt-secondary);
            color: white;
            border: none;
            box-shadow: 0 5px 20px rgba(231, 76, 60, 0.3);
            transition: all 0.3s ease;
        }
        
        .help-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 30px rgba(231, 76, 60, 0.4);
        }
        
        @media (max-width: 768px) {
            .incident-type-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="fas fa-shield-alt me-2"></i>CSIRT Portal
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Home</a>
                <a class="nav-link" href="/contact">Contact</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Header Section -->
                <div class="text-center text-white mb-5">
                    <h1 class="display-4 fw-bold mb-3">
                        <i class="fas fa-exclamation-triangle me-3"></i>
                        Report Security Incident
                    </h1>
                    <p class="lead">Help us protect our digital infrastructure by reporting security incidents promptly and accurately.</p>
                </div>

                <!-- Progress Steps -->
                <div class="step-indicator">
                    <div class="step completed" id="step1">
                        <div class="step-number">1</div>
                        <div>
                            <strong>Incident Type</strong>
                            <div class="text-muted small">Select the type of security incident</div>
                        </div>
                    </div>
                    <div class="step" id="step2">
                        <div class="step-number">2</div>
                        <div>
                            <strong>Incident Details</strong>
                            <div class="text-muted small">Provide detailed information</div>
                        </div>
                    </div>
                    <div class="step" id="step3">
                        <div class="step-number">3</div>
                        <div>
                            <strong>Contact Information</strong>
                            <div class="text-muted small">Your contact details</div>
                        </div>
                    </div>
                </div>

                <!-- Main Form -->
                <div class="incident-form-container p-4 p-lg-5">
                    <form action="{{ route('public.tickets.store') }}" method="POST" enctype="multipart/form-data" id="incidentForm">
                        @csrf
                        
                        <!-- Step 1: Incident Type -->
                        <div class="form-step active" id="formStep1">
                            <h3 class="mb-4">
                                <i class="fas fa-list text-primary me-2"></i>
                                What type of incident are you reporting?
                            </h3>
                            
                            <div class="incident-type-grid">
                                @if(isset($categories))
                                    @foreach($categories as $category)
                                        <div class="incident-type-card" data-category="{{ $category->id }}">
                                            <div class="mb-3">
                                                <i class="{{ $category->icon }} fa-3x" style="color: {{ $category->color }}"></i>
                                            </div>
                                            <h5>{{ $category->name }}</h5>
                                            <p class="text-muted small">{{ $category->description }}</p>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            
                            <input type="hidden" name="category_id" id="selectedCategory" required>
                            
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-primary btn-lg" onclick="nextStep(2)" id="step1Next" disabled>
                                    Continue <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Incident Details -->
                        <div class="form-step" id="formStep2" style="display: none;">
                            <h3 class="mb-4">
                                <i class="fas fa-info-circle text-primary me-2"></i>
                                Tell us about the incident
                            </h3>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <!-- Title -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Incident Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-lg" name="title" 
                                               placeholder="Brief summary of the incident" required>
                                    </div>

                                    <!-- Description -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Detailed Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="description" rows="5" 
                                                  placeholder="Describe what happened, when it occurred, and any symptoms you noticed..." required></textarea>
                                    </div>

                                    <!-- Technical Details -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Technical Details</label>
                                        <textarea class="form-control" name="incident_details" rows="4" 
                                                  placeholder="Error messages, logs, IP addresses, URLs, or any technical information..."></textarea>
                                    </div>

                                    <!-- Affected Systems -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Affected Systems</label>
                                        <input type="text" class="form-control" name="affected_systems" 
                                               placeholder="List affected systems, websites, or services (comma separated)">
                                    </div>

                                    <!-- Incident Date -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">When did this incident occur?</label>
                                        <input type="datetime-local" class="form-control" name="incident_date" 
                                               value="{{ date('Y-m-d\TH:i') }}">
                                    </div>

                                    <!-- Attachments -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Attachments</label>
                                        <input type="file" class="form-control" name="attachments[]" multiple
                                               accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.zip">
                                        <div class="form-text">
                                            Upload screenshots, logs, or other relevant files (Max 10MB per file)
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <!-- Priority Selection -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Priority Level</label>
                                        <div class="mt-3">
                                            <div class="priority-card card mb-3" data-priority="critical">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i>
                                                    <h6 class="text-danger">Critical</h6>
                                                    <small>Immediate threat to security</small>
                                                </div>
                                            </div>
                                            <div class="priority-card card mb-3" data-priority="high">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-arrow-up fa-2x text-warning mb-2"></i>
                                                    <h6 class="text-warning">High</h6>
                                                    <small>Significant security concern</small>
                                                </div>
                                            </div>
                                            <div class="priority-card card mb-3 selected" data-priority="medium">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-minus fa-2x text-info mb-2"></i>
                                                    <h6 class="text-info">Medium</h6>
                                                    <small>Moderate security issue</small>
                                                </div>
                                            </div>
                                            <div class="priority-card card" data-priority="low">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-arrow-down fa-2x text-success mb-2"></i>
                                                    <h6 class="text-success">Low</h6>
                                                    <small>Minor security concern</small>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="priority" id="selectedPriority" value="medium">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary btn-lg" onclick="prevStep(1)">
                                    <i class="fas fa-arrow-left me-2"></i> Back
                                </button>
                                <button type="button" class="btn btn-primary btn-lg" onclick="nextStep(3)">
                                    Continue <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Contact Information -->
                        <div class="form-step" id="formStep3" style="display: none;">
                            <h3 class="mb-4">
                                <i class="fas fa-user text-primary me-2"></i>
                                Your Contact Information
                            </h3>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="reporter_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="reporter_email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Phone Number</label>
                                        <input type="tel" class="form-control" name="reporter_phone">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Organization</label>
                                        <input type="text" class="form-control" name="reporter_organization">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Privacy Notice -->
                            <div class="alert alert-info">
                                <h6><i class="fas fa-shield-alt me-2"></i>Privacy Notice</h6>
                                <p class="mb-0 small">
                                    Your contact information will be used solely for incident response communications. 
                                    We respect your privacy and will not share your information with third parties 
                                    without your consent, except as required by law.
                                </p>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">
                                    I agree to the <a href="#" target="_blank">Terms of Service</a> and 
                                    <a href="#" target="_blank">Privacy Policy</a> <span class="text-danger">*</span>
                                </label>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary btn-lg" onclick="prevStep(2)">
                                    <i class="fas fa-arrow-left me-2"></i> Back
                                </button>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Report
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Help Button -->
    <div class="floating-help">
        <button class="help-btn" data-bs-toggle="modal" data-bs-target="#helpModal">
            <i class="fas fa-question"></i>
        </button>
    </div>

    <!-- Help Modal -->
    <div class="modal fade" id="helpModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-question-circle text-primary me-2"></i>
                        Need Help?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="accordion" id="helpAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#help1">
                                    What should I do if I suspect a security incident?
                                </button>
                            </h2>
                            <div id="help1" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
                                <div class="accordion-body">
                                    <ol>
                                        <li><strong>Don't panic</strong> - Stay calm and think clearly</li>
                                        <li><strong>Document everything</strong> - Take screenshots, note error messages</li>
                                        <li><strong>Don't try to fix it yourself</strong> - This might destroy evidence</li>
                                        <li><strong>Report immediately</strong> - Use this form to report the incident</li>
                                        <li><strong>Follow up</strong> - Respond to our team's communications promptly</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#help2">
                                    How do I choose the right priority level?
                                </button>
                            </h2>
                            <div id="help2" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                                <div class="accordion-body">
                                    <ul>
                                        <li><strong>Critical:</strong> Active attack, data breach, system compromise</li>
                                        <li><strong>High:</strong> Potential compromise, suspicious activity, vulnerability</li>
                                        <li><strong>Medium:</strong> Security policy violation, suspicious emails</li>
                                        <li><strong>Low:</strong> General security questions, minor issues</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#help3">
                                    What happens after I submit this report?
                                </button>
                            </h2>
                            <div id="help3" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                                <div class="accordion-body">
                                    <ol>
                                        <li>You'll receive a confirmation email with a ticket number</li>
                                        <li>Our CSIRT team will review your report within 1 hour</li>
                                        <li>We'll contact you for additional information if needed</li>
                                        <li>We'll provide regular updates on the investigation</li>
                                        <li>You'll be notified when the incident is resolved</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6><i class="fas fa-phone text-primary me-2"></i>Emergency Contact</h6>
                        <p class="mb-0">For critical security incidents, you can also call our emergency hotline:</p>
                        <p class="fw-bold text-primary mb-0">+1-800-CSIRT-24 (24/7)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        let currentStep = 1;
        
        // Category selection
        document.querySelectorAll('.incident-type-card').forEach(card => {
            card.addEventListener('click', function() {
                document.querySelectorAll('.incident-type-card').forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                document.getElementById('selectedCategory').value = this.dataset.category;
                document.getElementById('step1Next').disabled = false;
            });
        });
        
        // Priority selection
        document.querySelectorAll('.priority-card').forEach(card => {
            card.addEventListener('click', function() {
                document.querySelectorAll('.priority-card').forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                document.getElementById('selectedPriority').value = this.dataset.priority;
            });
        });
        
        function nextStep(step) {
            if (validateCurrentStep()) {
                document.getElementById(`formStep${currentStep}`).style.display = 'none';
                document.getElementById(`formStep${step}`).style.display = 'block';
                
                // Update step indicators
                document.getElementById(`step${currentStep}`).classList.add('completed');
                document.getElementById(`step${step}`).classList.add('completed');
                
                currentStep = step;
                
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
        
        function prevStep(step) {
            document.getElementById(`formStep${currentStep}`).style.display = 'none';
            document.getElementById(`formStep${step}`).style.display = 'block';
            
            // Update step indicators
            document.getElementById(`step${currentStep}`).classList.remove('completed');
            
            currentStep = step;
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        function validateCurrentStep() {
            switch(currentStep) {
                case 1:
                    return document.getElementById('selectedCategory').value !== '';
                case 2:
                    const title = document.querySelector('input[name="title"]').value;
                    const description = document.querySelector('textarea[name="description"]').value;
                    return title.trim() !== '' && description.trim() !== '';
                case 3:
                    const name = document.querySelector('input[name="reporter_name"]').value;
                    const email = document.querySelector('input[name="reporter_email"]').value;
                    const terms = document.getElementById('agreeTerms').checked;
                    return name.trim() !== '' && email.trim() !== '' && terms;
                default:
                    return true;
            }
        }
        
        // Form submission
        document.getElementById('incidentForm').addEventListener('submit', function(e) {
            if (!validateCurrentStep()) {
                e.preventDefault();
                alert('Please fill in all required fields before submitting.');
                return;
            }
            
            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Submitting...';
            submitBtn.disabled = true;
        });
        
        // Auto-save form data to localStorage
        function saveFormData() {
            const formData = new FormData(document.getElementById('incidentForm'));
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            localStorage.setItem('incidentFormData', JSON.stringify(data));
        }
        
        // Load saved form data
        function loadFormData() {
            const savedData = localStorage.getItem('incidentFormData');
            if (savedData) {
                const data = JSON.parse(savedData);
                Object.keys(data).forEach(key => {
                    const input = document.querySelector(`[name="${key}"]`);
                    if (input && input.type !== 'file') {
                        input.value = data[key];
                    }
                });
            }
        }
        
        // Save form data on input change
        document.getElementById('incidentForm').addEventListener('input', saveFormData);
        
        // Load form data on page load
        document.addEventListener('DOMContentLoaded', loadFormData);
        
        // Clear saved data on successful submission
        window.addEventListener('beforeunload', function() {
            if (document.getElementById('incidentForm').querySelector('button[type="submit"]').disabled) {
                localStorage.removeItem('incidentFormData');
            }
        });
    </script>
</body>
</html>
