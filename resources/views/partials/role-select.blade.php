<div class="form-group">
    <label>{{ __('auth.role_label') }}</label>
    <div class="role-select">
        <label class="role-option {{ old('role') === 'client' ? 'is-checked' : '' }}">
            <input type="radio" name="role" value="client" {{ old('role', 'client') === 'client' ? 'checked' : '' }} required>
            <span class="role-option-title"><i class="bi bi-person-heart"></i> {{ __('auth.role_client') }}</span>
            <span class="role-option-desc">{{ __('auth.role_client_desc') }}</span>
        </label>
        <label class="role-option {{ old('role') === 'counselor' ? 'is-checked' : '' }}">
            <input type="radio" name="role" value="counselor" {{ old('role') === 'counselor' ? 'checked' : '' }}>
            <span class="role-option-title"><i class="bi bi-briefcase"></i> {{ __('auth.role_counselor') }}</span>
            <span class="role-option-desc">{{ __('auth.role_counselor_desc') }}</span>
        </label>
    </div>
    @error('role')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

<script>
document.querySelectorAll('.role-option input[type="radio"]').forEach(function (input) {
    input.addEventListener('change', function () {
        document.querySelectorAll('.role-option').forEach(function (label) {
            label.classList.remove('is-checked');
        });
        this.closest('.role-option').classList.add('is-checked');
    });
});
</script>
