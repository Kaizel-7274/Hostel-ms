@extends('layouts.student')

@section('title', 'File a Complaint')

@push('styles')
<style>
    :root {
        --s-accent:#0d9488; --s-accent-light:#ccfbf1; --s-accent-dark:#0f766e;
        --s-text:#1e293b; --s-muted:#64748b; --s-border:#e2e8f0;
        --s-bg:#f8fafc; --s-radius:0.75rem; --s-shadow:0 1px 4px rgba(0,0,0,0.06);
    }
    .sp-header { background:linear-gradient(135deg,#0f2027 0%,#203a43 50%,#2c5364 100%); border-radius:var(--s-radius); padding:1.5rem 2rem; margin-bottom:1.75rem; color:white; display:flex; justify-content:space-between; align-items:center; }
    .sp-header h1 { font-size:1.5rem; font-weight:700; margin:0 0 0.2rem; }
    .sp-header p  { margin:0; opacity:0.6; font-size:0.85rem; }
    .sp-btn-back  { background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.25); color:white; padding:0.5rem 1.15rem; border-radius:0.55rem; font-size:0.85rem; font-weight:500; text-decoration:none; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.4rem; }
    .sp-btn-back:hover { background:rgba(255,255,255,0.25); color:white; }

    .sp-card { background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow); overflow:hidden; margin-bottom:1.5rem; }
    .sp-card-header { padding:1rem 1.5rem; background:var(--s-bg); border-bottom:1px solid var(--s-border); }
    .sp-card-header h5 { margin:0; font-weight:600; color:var(--s-text); font-size:0.95rem; }
    .sp-card-body { padding:1.5rem; }
    .sp-card-footer { padding:1rem 1.5rem; background:var(--s-bg); border-top:1px solid var(--s-border); display:flex; justify-content:flex-end; gap:0.5rem; }

    .sp-label { font-size:0.82rem; font-weight:600; color:var(--s-text); margin-bottom:0.35rem; display:block; }
    .sp-required { color:#ef4444; }
    .sp-form-control { border:1px solid var(--s-border); border-radius:0.5rem; font-size:0.875rem; padding:0.55rem 0.9rem; color:var(--s-text); background:var(--s-bg); width:100%; transition:all 0.2s; outline:none; font-family:inherit; }
    .sp-form-control:focus { background:white; border-color:var(--s-accent); box-shadow:0 0 0 3px rgba(13,148,136,0.12); }
    .sp-form-control.is-invalid { border-color:#ef4444; }
    .invalid-feedback { font-size:0.78rem; color:#ef4444; margin-top:0.25rem; }
    .sp-mb { margin-bottom:1rem; }

    .sp-check { display:flex; align-items:flex-start; gap:0.6rem; }
    .sp-check input[type=checkbox] { margin-top:0.15rem; accent-color:var(--s-accent); width:16px; height:16px; flex-shrink:0; }
    .sp-check-label { font-size:0.875rem; color:var(--s-text); }
    .sp-check-hint  { font-size:0.78rem; color:var(--s-muted); margin-top:0.15rem; }

    .step-item { display:flex; align-items:flex-start; gap:0.75rem; margin-bottom:1rem; }
    .step-item:last-child { margin-bottom:0; }
    .step-num { width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:700; flex-shrink:0; }
    .step-num-1 { background:#eff6ff; color:#1d4ed8; }
    .step-num-2 { background:#e0f2fe; color:#0369a1; }
    .step-num-3 { background:#fef9c3; color:#a16207; }
    .step-num-4 { background:#dcfce7; color:#15803d; }
    .step-title { font-size:0.85rem; font-weight:600; color:var(--s-text); margin-bottom:0.15rem; }
    .step-desc  { font-size:0.78rem; color:var(--s-muted); }

    .warn-card { background:#fffbeb; border:1px solid #fcd34d; border-radius:var(--s-radius); overflow:hidden; margin-bottom:1.5rem; }
    .warn-card-header { padding:0.75rem 1.25rem; background:#fef9c3; border-bottom:1px solid #fcd34d; }
    .warn-card-header h6 { margin:0; font-weight:600; color:#92400e; font-size:0.88rem; }
    .warn-card-body { padding:1rem 1.25rem; }
    .warn-item { display:flex; align-items:flex-start; gap:0.5rem; font-size:0.82rem; color:#92400e; margin-bottom:0.5rem; }
    .warn-item:last-child { margin-bottom:0; }
    .warn-item i { color:#f59e0b; margin-top:0.1rem; flex-shrink:0; }
</style>
@endpush

@section('content')

<div class="sp-header">
    <div>
        <h1><i class="fas fa-comment-dots me-2"></i>File a Complaint</h1>
        <p>Report an issue or concern to management</p>
    </div>
    <a href="{{ route('student.complaints') }}" class="sp-btn-back">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-7">
        <form method="POST" action="{{ route('student.complaints.store') }}">
            @csrf
            <div class="sp-card">
                <div class="sp-card-header">
                    <h5><i class="fas fa-edit me-2" style="color:var(--s-accent);"></i>Complaint Details</h5>
                </div>
                <div class="sp-card-body">

                    <div class="sp-mb">
                        <label class="sp-label">Category <span class="sp-required">*</span></label>
                        <select name="category" class="sp-form-control @error('category') is-invalid @enderror">
                            <option value="">Select Category</option>
                            <option value="noise"       {{ old('category')=='noise'       ?'selected':'' }}>🔊 Noise Disturbance</option>
                            <option value="cleanliness" {{ old('category')=='cleanliness' ?'selected':'' }}>🧹 Cleanliness / Hygiene</option>
                            <option value="facilities"  {{ old('category')=='facilities'  ?'selected':'' }}>🏗️ Facilities / Infrastructure</option>
                            <option value="safety"      {{ old('category')=='safety'      ?'selected':'' }}>🔒 Safety / Security</option>
                            <option value="harassment"  {{ old('category')=='harassment'  ?'selected':'' }}>🚫 Harassment / Misconduct</option>
                            <option value="staff"       {{ old('category')=='staff'       ?'selected':'' }}>👤 Staff Behaviour</option>
                            <option value="other"       {{ old('category')=='other'       ?'selected':'' }}>📝 Other</option>
                        </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="sp-mb">
                        <label class="sp-label">Subject <span class="sp-required">*</span></label>
                        <input type="text" name="title"
                               class="sp-form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Brief summary of your complaint">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="sp-mb">
                        <label class="sp-label">Date of Incident <span class="sp-required">*</span></label>
                        <input type="date" name="complaint_date"
                               class="sp-form-control @error('complaint_date') is-invalid @enderror"
                               value="{{ old('complaint_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}">
                        @error('complaint_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="sp-mb">
                        <label class="sp-label">Full Description <span class="sp-required">*</span></label>
                        <textarea name="description" rows="6"
                                  class="sp-form-control @error('description') is-invalid @enderror"
                                  placeholder="What happened? Where? Who was involved? How has it affected you?">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="sp-mb">
                        <label class="sp-label">Desired Resolution</label>
                        <textarea name="desired_resolution" rows="3"
                                  class="sp-form-control"
                                  placeholder="What outcome would you like from this complaint?">{{ old('desired_resolution') }}</textarea>
                    </div>

                    <div class="sp-check">
                        <input type="checkbox" name="is_anonymous" id="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }}>
                        <div>
                            <label class="sp-check-label" for="is_anonymous">Submit anonymously</label>
                            <div class="sp-check-hint">Your name will not be disclosed to involved parties</div>
                        </div>
                    </div>

                </div>
                <div class="sp-card-footer">
                    <a href="{{ route('student.complaints') }}" class="btn btn-secondary btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-paper-plane me-1"></i> Submit Complaint
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-md-5">
        <div class="sp-card">
            <div class="sp-card-header"><h5><i class="fas fa-info-circle me-2" style="color:var(--s-accent);"></i>What Happens Next?</h5></div>
            <div class="sp-card-body">
                <div class="step-item">
                    <div class="step-num step-num-1">1</div>
                    <div><div class="step-title">Submission</div><div class="step-desc">Your complaint is received and assigned a reference number.</div></div>
                </div>
                <div class="step-item">
                    <div class="step-num step-num-2">2</div>
                    <div><div class="step-title">Review</div><div class="step-desc">Management reviews your complaint within 1–2 working days.</div></div>
                </div>
                <div class="step-item">
                    <div class="step-num step-num-3">3</div>
                    <div><div class="step-title">Response</div><div class="step-desc">You will receive a response and action plan.</div></div>
                </div>
                <div class="step-item">
                    <div class="step-num step-num-4">4</div>
                    <div><div class="step-title">Resolution</div><div class="step-desc">Complaint is marked resolved once the issue is addressed.</div></div>
                </div>
            </div>
        </div>

        <div class="warn-card">
            <div class="warn-card-header">
                <h6><i class="fas fa-exclamation-triangle me-2"></i>Important</h6>
            </div>
            <div class="warn-card-body">
                <div class="warn-item"><i class="fas fa-times-circle"></i>False or malicious complaints may result in disciplinary action.</div>
                <div class="warn-item"><i class="fas fa-phone"></i>For urgent safety issues, contact staff immediately.</div>
                <div class="warn-item"><i class="fas fa-eye-slash"></i>Harassment complaints are treated with strict confidentiality.</div>
                <div class="warn-item"><i class="fas fa-search"></i>Track your complaint status from the complaints page.</div>
            </div>
        </div>
    </div>
</div>
@endsection