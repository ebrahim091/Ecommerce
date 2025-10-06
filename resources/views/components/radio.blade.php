<div class="form-check">
    <input type="radio" 
           name="{{ $name }}" 
           value="{{ $value }}" 
           id="{{ $id ?? $value }}"
           {{ $attributes->merge(['class' => 'form-check-input']) }}>

    <label for="{{ $id ?? $value }}" class="form-check-label">
        {{ $slot }}
    </label>
</div>
