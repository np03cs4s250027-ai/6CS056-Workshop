<div class="space-y-5">

    <div>
        <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
            Course Name
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $course->name ?? '') }}"
            required
            class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
        >
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
            Description
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
        >{{ old('description', $course->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="duration" class="mb-2 block text-sm font-medium text-gray-700">
            Duration (Weeks)
        </label>
        <input
            type="number"
            id="duration"
            name="duration"
            value="{{ old('duration', $course->duration ?? '') }}"
            min="1"
            required
            class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
        >
    </div>

    <div>
        <label for="fee" class="mb-2 block text-sm font-medium text-gray-700">
            Fee
        </label>
        <input
            type="number"
            id="fee"
            name="fee"
            value="{{ old('fee', $course->fee ?? '') }}"
            step="0.01"
            min="0"
            required
            class="block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
        >
    </div>

    <div>
        <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">
            Difficulty
        </label>
        <select
            id="difficulty"
            name="difficulty"
            required
            class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
        >
            <option value="">Select difficulty</option>

            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}"
                    @selected(old('difficulty', $course->difficulty ?? '') == $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
    </div>

    <button
        type="submit"
        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
    >
        Save Course
    </button>

</div>
