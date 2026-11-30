@php
    $labels = $data['moduleLabels'];
    $selectedLabel = old('module_label');
    $newLabel = old('new_module_label', '');
    $creatingLabel = $labels === [] || ($selectedLabel === null && session()->hasOldInput('new_module_label'));
    $fieldClass = $tailwind
        ? 'w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300'
        : 'form-select';
    $labelClass = $tailwind ? 'block text-sm font-medium mb-1' : 'form-label';
@endphp
<label for="module_label" class="{{ $labelClass }}">Module Label</label>
<select id="module_label" name="module_label" class="{{ $fieldClass }}" aria-describedby="module-label-error">
    <option value="" disabled @selected(!$creatingLabel && $selectedLabel === null)>Select a module</option>
    @foreach ($labels as $label)
        <option value="{{ $label }}" @selected($selectedLabel === $label)>{{ $label }}</option>
    @endforeach
    <option value="" data-create-module @selected($creatingLabel)>Create New Module</option>
</select>
<div class="mt-2" id="new-module-field" @if (!$creatingLabel) hidden @endif>
    <label for="new_module_label" class="{{ $labelClass }}">New Module Label</label>
    <input type="text" id="new_module_label" name="new_module_label" maxlength="255"
        value="{{ is_string($newLabel) ? $newLabel : '' }}"
        class="{{ $tailwind ? $fieldClass : 'form-control' }}"
        aria-describedby="module-label-error" @disabled(!$creatingLabel) @required($creatingLabel)>
</div>
@error('module_label')
    <p id="module-label-error" class="{{ $tailwind ? 'text-red-500 text-xs mt-1' : 'text-danger small mt-1' }}">{{ $message }}</p>
@enderror

@push('scripts')
<script>
    (() => {
        const picker = document.getElementById('module_label');
        const field = document.getElementById('new-module-field');
        const input = document.getElementById('new_module_label');

        function syncModuleLabel() {
            const creating = picker.selectedOptions[0]?.hasAttribute('data-create-module') ?? false;
            field.hidden = !creating;
            input.disabled = !creating;
            input.required = creating;
        }

        picker.addEventListener('change', () => {
            syncModuleLabel();
            if (!input.disabled) input.focus();
        });
        syncModuleLabel();
    })();
</script>
@endpush
