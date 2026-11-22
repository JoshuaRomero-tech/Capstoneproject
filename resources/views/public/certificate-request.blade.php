@extends('layouts.public')
@section('title', 'Request Certificate - CiviTrack')

@section('content')
<div class="page-banner">
    <div class="container">
        <h2><i class="bi bi-file-earmark-text-fill me-2"></i>Request a Certificate</h2>
        <p>Submit your certificate request online for faster processing</p>
    </div>
</div>

<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('public.services') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Services
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-2"></i>Certificate Request Form
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('public.certificate-request.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Resident Name <span class="text-danger">*</span></label>
                            <input type="text" name="resident_name" class="form-control @error('resident_name') is-invalid @enderror"
                                   value="{{ old('resident_name') }}" required placeholder="Enter your full name">
                            @error('resident_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter your registered name exactly as it appears in the barangay records.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Certificate Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="">-- Select certificate type --</option>
                                <option value="Barangay Clearance" {{ old('type') == 'Barangay Clearance' ? 'selected' : '' }}>Barangay Clearance</option>
                                <option value="Certificate of Residency" {{ old('type') == 'Certificate of Residency' ? 'selected' : '' }}>Certificate of Residency</option>
                                <option value="Certificate of Indigency" {{ old('type') == 'Certificate of Indigency' ? 'selected' : '' }}>Certificate of Indigency</option>
                                <option value="Business Clearance" {{ old('type') == 'Business Clearance' ? 'selected' : '' }}>Business Clearance</option>
                                <option value="Barangay ID" {{ old('type') == 'Barangay ID' ? 'selected' : '' }}>Barangay ID</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Purpose <span class="text-danger">*</span></label>
                            <select name="purpose" class="form-select @error('purpose') is-invalid @enderror" required>
                                <option value="">-- Select purpose --</option>
                                <option value="Barangay Certificate" {{ old('purpose') == 'Barangay Certificate' ? 'selected' : '' }}>Barangay Certificate</option>
                                <option value="Barangay Clearance" {{ old('purpose') == 'Barangay Clearance' ? 'selected' : '' }}>Barangay Clearance</option>
                                <option value="Special Certification" {{ old('purpose') == 'Special Certification' ? 'selected' : '' }}>Special Certification</option>
                                <option value="Barangay Attestation" {{ old('purpose') == 'Barangay Attestation' ? 'selected' : '' }}>Barangay Attestation</option>
                                <option value="Others" {{ old('purpose') == 'Others' ? 'selected' : '' }}>Others</option>
                            </select>
                            @error('purpose')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="other-purpose-wrapper" class="mt-3" style="{{ old('purpose') == 'Others' ? '' : 'display: none;' }}">
                                <label class="form-label">Specify Other Purpose <span class="text-danger">*</span></label>
                                <input type="text" name="other_purpose" class="form-control @error('other_purpose') is-invalid @enderror"
                                       value="{{ old('other_purpose') }}" maxlength="255" placeholder="Enter the purpose">
                                @error('other_purpose')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info py-2 mb-4">
                            <small>
                                <i class="bi bi-info-circle me-1"></i>
                                <strong>Note:</strong> After submitting, please visit the barangay hall to pay the processing fee and claim your certificate. Bring a valid ID for verification.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-send me-1"></i> Submit Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    const purposeSelect = document.querySelector('[name="purpose"]');
    const otherPurposeWrapper = document.getElementById('other-purpose-wrapper');
    const otherPurposeInput = document.querySelector('[name="other_purpose"]');

    function toggleOtherPurpose() {
        const isOther = purposeSelect.value === 'Others';
        otherPurposeWrapper.style.display = isOther ? '' : 'none';
        otherPurposeInput.required = isOther;
        if (!isOther) {
            otherPurposeInput.value = '';
        }
    }

    purposeSelect.addEventListener('change', toggleOtherPurpose);
    toggleOtherPurpose();
</script>
@endpush
@endsection
