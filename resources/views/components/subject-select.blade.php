<div class="mb-3">
    <label class="form-label">
        Matérias
        <small class="text-secondary">(pode marcar mais de uma)</small>
    </label>
    <div class="input-group">
        <span class="input-group-text text-danger">
            <i class="fa-solid fa-book"></i>
        </span>
        <div class="form-control h-auto">
            @forelse ($subjects as $subject)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="subject_ids[]"
                           value="{{ $subject->id }}" id="subject_{{ $subject->id }}"
                           {{ in_array($subject->id, old('subject_ids', $selected)) ? 'checked' : '' }}>
                    <label class="form-check-label" for="subject_{{ $subject->id }}">
                        {{ $subject->name }}
                    </label>
                </div>
            @empty
                <span class="text-secondary">Nenhuma matéria cadastrada.</span>
            @endforelse
        </div>
    </div>
    @error('subject_ids.*')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
