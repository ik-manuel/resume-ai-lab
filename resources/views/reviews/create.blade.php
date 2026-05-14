@extends('layouts.app')
@section('title', 'New Review — Resume AI Lab')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">New Resume Review</h1>

        {{-- Usage indicator --}}
        <div class="text-sm text-gray-500">
            @if($unlimited)
                <span class="text-purple-600 font-medium">Unlimited reviews ({{ $plan }})</span>
            @else
                <span class="{{ $remaining <= 1 ? 'text-red-600' : 'text-gray-600' }}">
                    {{ $remaining }} review{{ $remaining === 1 ? '' : 's' }} remaining
                    this month
                </span>
                <span class="text-gray-400 ml-1">({{ $plan }} plan)</span>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        <form method="POST"
              action="{{ route('reviews.store') }}"
              enctype="multipart/form-data">
            @csrf

            {{-- Job title --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Job Title
                    <span class="text-gray-400 font-normal">(optional)</span>
                </label>
                <input type="text"
                       name="job_title"
                       value="{{ old('job_title') }}"
                       placeholder="e.g. Senior Backend Engineer"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2
                              text-sm focus:outline-none focus:ring-2
                              focus:ring-indigo-500
                              @error('job_title') border-red-400 @enderror"/>
                @error('job_title')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Job description --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Job Description
                    <span class="text-red-500">*</span>
                </label>
                <textarea name="job_description"
                          rows="8"
                          placeholder="Paste the full job description here..."
                          class="w-full border border-gray-300 rounded-lg px-4 py-2
                                 text-sm focus:outline-none focus:ring-2
                                 focus:ring-indigo-500
                                 @error('job_description') border-red-400 @enderror"
                          required>{{ old('job_description') }}</textarea>
                @error('job_description')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-400 mt-1">Minimum 50 characters</p>
            </div>

            {{-- Resume upload --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Resume (PDF)
                    <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg
                            p-6 text-center hover:border-indigo-400 transition
                            @error('resume') border-red-400 @enderror">
                    <input type="file"
                           name="resume"
                           id="resume-input"
                           accept=".pdf"
                           class="hidden"
                           required/>
                    <label for="resume-input" class="cursor-pointer">
                        <div class="text-3xl mb-2">📄</div>
                        <p class="text-sm text-gray-600">
                            <span class="text-indigo-600 font-medium">
                                Click to upload
                            </span>
                            or drag and drop
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            PDF only · Max 5MB
                        </p>
                    </label>
                    <p id="file-name"
                       class="text-sm text-indigo-600 font-medium mt-2 hidden">
                    </p>
                </div>
                @error('resume')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Warning if no reviews remaining --}}
            @if(!$unlimited && $remaining <= 0)
                <div class="bg-red-50 border border-red-200 
                           rounded-lg p-3 mb-5 text-sm text-red-700">
                    ❌ You've used all your reviews for this month.
                    Upgrade your plan to make a new submission.
                </div>

            {{-- Warning if running very low (1 remaining) --}}
            @elseif(!$unlimited && $remaining === 1)
                <div class="bg-amber-50 border border-amber-200 
                            rounded-lg p-3 mb-5 text-sm text-amber-700">
                    ⚠️ You have only 1 review left this month.
                    This submission will use your final review.
                </div>

            {{-- Warning if running low (2-3 remaining) --}}
            @elseif(!$unlimited && $remaining <= 3)
                <div class="bg-blue-50 border border-blue-200 
                            rounded-lg p-3 mb-5 text-sm text-blue-700">
                    ℹ️ You have {{ $remaining }} reviews left this month.
                </div>
            @endif

            <button type="submit"
                    class="w-full py-3 bg-indigo-600 text-white font-semibold
                           rounded-xl hover:bg-indigo-700 transition text-sm">
                Analyze My Resume →
            </button>

            <p class="text-center text-xs text-gray-400 mt-3">
                Analysis runs in the background — usually takes 10–20 seconds
            </p>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('resume-input').addEventListener('change', function () {
    const name = this.files[0]?.name;
    const el   = document.getElementById('file-name');
    if (name) {
        el.textContent = '✅ ' + name;
        el.classList.remove('hidden');
    }
});
</script>
@endpush

@endsection