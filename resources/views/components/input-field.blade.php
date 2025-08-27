<div class="mb-3 {{ $cols ?? '' }}">
    <label for="{{ $extraId ?: $name }}" class="form-label">
        {{ $label }} @if($required ?? false)<span class="text-danger">*</span>@endif
    </label>

    @if($type == 'textarea')
        <textarea
            name="{{ $name }}"
            id="{{ $extraId ?: $name }}"
            rows="{{ $rows }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass ?? '' }}"
            placeholder="{{ $placeholder ?? '' }}"
            {{ $required ? 'required' : '' }}
        >{{ old($name, $value) }}</textarea>
        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif

        @elseif($type == 'select')
            <select
                name="{{ $name }}"
                id="{{ $extraId ?: $name }}"
                class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass ?? '' }}"
                {{ $required ? 'required' : '' }}
            >
                
                @foreach($options as $optionValue => $label)
                    <option value="{{ $optionValue }}" {{ (string) old($name, $value) === (string) $optionValue ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @if($error)
                <div class="invalid-feedback">{{ $error }}</div>
            @endif

    @elseif($type == 'file')
        <input
            type="file"
            name="{{ $name }}"
            id="{{ $extraId ?: $name }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass ?? '' }}"
            {{ $required ? 'required' : '' }}
            @if($preview ?? false)
                onchange="document.querySelector('.preview').src = window.URL.createObjectURL(this.files[0]);"
            @endif
            accept="{{ $accept ?? '' }}"
        >
        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif

    @elseif($type == 'checkbox' || $type == 'radio')
        @foreach($options as $optionValue => $label)
            <div class="form-check {{ $inline ? 'form-check-inline' : '' }}">
                <input
                    type="{{ $type }}"
                    name="{{ $type == 'checkbox' && count($options) > 1 ? $name . '[]' : $name }}"
                    id="{{ ($extraId ?: $name) . '-' . $optionValue }}"
                    class="form-check-input {{ $error ? 'is-invalid' : '' }} {{ $extraClass ?? '' }}"
                    value="{{ $optionValue }}"
                    {{ $type == 'checkbox' ? (in_array($optionValue, old($name, (array) $value)) ? 'checked' : '') : (old($name, $value) == $optionValue ? 'checked' : '') }}
                    {{ $required ? 'required' : '' }}
                >
                <label class="form-check-label" for="{{ ($extraId ?: $name) . '-' . $optionValue }}">{{ $label }}</label>
            </div>
        @endforeach
        @if($error)
            <div class="invalid-feedback d-block">{{ $error }}</div>
        @endif

    @elseif($type == 'date' || $type == 'time')
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $extraId ?: $name }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass ?? '' }}"
            placeholder="{{ $placeholder ?? '' }}"
            value="{{ old($name, $value) }}"
            {{ $required ? 'required' : '' }}
        >
        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif

    @else
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $extraId ?: $name }}"
            class="form-control {{ $error ? 'is-invalid' : '' }} {{ $extraClass ?? '' }}"
            placeholder="{{ $placeholder ?? '' }}"
            value="{{ old($name, $value) }}"
            {{ $required ? 'required' : '' }}
        >
        @if($error)
            <div class="invalid-feedback">{{ $error }}</div>
        @endif
    @endif
</div>