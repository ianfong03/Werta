<div class="form-check-row form-check-row--pdpa">
    <input
        type="checkbox"
        id="pdpa_consent"
        name="pdpa_consent"
        required
        class="{{ $errors->has('pdpa_consent') ? 'is-invalid' : '' }}"
    >
    <label for="pdpa_consent">
        {{ __('auth.pdpa_prefix') }}
        <a href="#" data-bs-toggle="modal" data-bs-target="#pdpaModal">{{ __('auth.pdpa_link') }}</a>.
    </label>
</div>
@error('pdpa_consent')
    <span class="field-error">{{ $message }}</span>
@enderror

<div class="modal fade" id="pdpaModal" tabindex="-1" aria-labelledby="pdpaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pdpaModalLabel">{{ __('auth.pdpa_link') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="font-size: 0.9rem; line-height: 1.7;">
                <p>Werta collects and processes your personal data (name, email, assessment responses, session records) solely to provide counseling matching, booking, and reporting services under this platform.</p>
                <p>In accordance with the Personal Data Protection Act 2010 (Malaysia), you have the right to access, correct, and request deletion of your personal data at any time by contacting our support team.</p>
                <p>Your data will not be shared with third parties outside of your assigned counselor and platform administrators, except where required by law or with your explicit consent.</p>
                <p>For minors, a parent or guardian must provide consent on the user's behalf.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
