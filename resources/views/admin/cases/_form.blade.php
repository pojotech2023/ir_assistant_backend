@php($case = $case ?? null)

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="ira-label">Title</label>
        <input type="text" name="title" value="{{ old('title', $case?->title) }}" class="ira-input" required>
        @error('title') <p class="field-error text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="ira-label">Case No.</label>
        <input type="text" name="case_no" value="{{ old('case_no', $case?->case_no) }}" class="ira-input">
    </div>
    <div>
        <label class="ira-label">Court</label>
        <input type="text" name="court" value="{{ old('court', $case?->court) }}" class="ira-input">
    </div>
    <div>
        <label class="ira-label">Award Date</label>
        <input type="date" name="award_date" value="{{ old('award_date', $case?->award_date?->format('Y-m-d')) }}" class="ira-input">
    </div>
    <div>
        <label class="ira-label">Industry</label>
        <input type="text" name="industry" value="{{ old('industry', $case?->industry) }}" class="ira-input">
    </div>
    <div>
        <label class="ira-label">Employment Type</label>
        <input type="text" name="employment_type" value="{{ old('employment_type', $case?->employment_type) }}" class="ira-input">
    </div>
    <div>
        <label class="ira-label">Outcome</label>
        <input type="text" name="outcome" value="{{ old('outcome', $case?->outcome) }}" class="ira-input">
    </div>
    <div>
        <label class="ira-label">Topics</label>
        <select name="topics[]" multiple class="ira-input h-auto">
            @foreach ($topics as $topic)
                <option value="{{ $topic->id }}" @selected(in_array($topic->id, old('topics', $case?->topics->pluck('id')->all() ?? [])))>{{ $topic->title }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="mt-4 space-y-4">
    <div>
        <label class="ira-label">Summary</label>
        <textarea name="summary" rows="3" class="ira-input">{{ old('summary', $case?->summary) }}</textarea>
    </div>
    <div>
        <label class="ira-label">Facts</label>
        <textarea name="facts" rows="3" class="ira-input">{{ old('facts', $case?->facts) }}</textarea>
    </div>
    <div>
        <label class="ira-label">Issues</label>
        <textarea name="issues" rows="3" class="ira-input">{{ old('issues', $case?->issues) }}</textarea>
    </div>
    <div>
        <label class="ira-label">Decision</label>
        <textarea name="decision" rows="3" class="ira-input">{{ old('decision', $case?->decision) }}</textarea>
    </div>
    <div>
        <label class="ira-label">Key Principles</label>
        <textarea name="principles" rows="3" class="ira-input">{{ old('principles', $case?->principles) }}</textarea>
    </div>
</div>
