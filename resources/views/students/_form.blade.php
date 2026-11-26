<div>
    <label>Name</label>
    <input type="text" name="name"
           value="{{ old('name', $student->name ?? '') }}" required>
</div>

<div>
    <label>Email</label>
    <input type="email" name="email"
           value="{{ old('email', $student->email ?? '') }}" required>
</div>

<div>
    <label>Phone</label>
    <input type="text" name="phone"
           value="{{ old('phone', $student->phone ?? '') }}" required>
</div>

<div>
    <label>Address</label>
    <textarea name="address" required>{{ old('address', $student->address ?? '') }}</textarea>
</div>

<div>
    <label>Date of Birth</label>
    <input type="date" name="date_of_birth"
           value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}"
           required>
</div>

<button type="submit">Save Student</button>