<div>
    <label>Course Name</label>
    <input type="text" name="name"
           value="{{ old('name', $course->name ?? '') }}" required>
</div>

<div>
    <label>Description</label>
    <textarea name="description">{{ old('description', $course->description ?? '') }}</textarea>
</div>

<div>
    <label>Duration (Weeks)</label>
    <input type="number" name="duration"
           value="{{ old('duration', $course->duration ?? '') }}" min="1" required>
</div>

<div>
    <label>Fee</label>
    <input type="number" step="0.01" name="fee"
           value="{{ old('fee', $course->fee ?? '') }}" min="0" required>
</div>

<div>
    <label>Difficulty</label>
    <select name="difficulty" required>
        <option value="">Select difficulty</option>
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty ?? '') == $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
</div>

<button type="submit">Save Course</button>