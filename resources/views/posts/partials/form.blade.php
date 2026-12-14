{{-- The form fields shared by the "create" and "edit" pages.
     $post only exists on the edit page, so "?? ''" gives an empty value on the create page. --}}

<div class="mb-3">
    <label for="title" class="form-label fw-bold small">Title</label>
    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $post->title ?? '') }}" placeholder="e.g. Getting Started with Git and GitHub">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="category_id" class="form-label fw-bold small">Category</label>
    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
        <option value="">Choose a category...</option>
        @foreach ($categories as $category)
            {{-- @selected marks this option as chosen when the condition is true --}}
            <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="body" class="form-label fw-bold small">Content</label>
    <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="12" placeholder="Share what you know...">{{ old('body', $post->body ?? '') }}</textarea>
    @error('body')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
