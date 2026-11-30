<x-layouts::student>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card unavailable-card shadow-sm">
                <div class="card-body p-4 p-md-5 text-center">

                    

                    <h1 class="h3 mb-2">This course is temporarily unavailable</h1>

                    @isset($course)
                        <p class="fw-semibold mb-2">{{ $course->title }}</p>
                    @endisset

                    <p class="text-muted mb-4">
                        This course has been temporarily deactivated, so lessons and
                        materials can't be accessed for now.
                    </p>

                    <div class="alert alert-light border text-start small mb-4" role="alert">
                        <div class="fw-semibold mb-1">What can you do?</div>
                        This is a temporary issue and the course should be available again soon.
                        Your enrollment stays on your account. In the meantime, you can browse
                        other courses, or contact the admin for the issue.
                    </div>

                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <a href="{{ url('/') }}" class="btn btn-primary px-4">Browse courses</a>
                        <a href="mailto:{{ config('mail.from.address', 'admin@example.com') }}?subject={{ rawurlencode('Course unavailable' . (isset($course) ? ': ' . $course->title : '')) }}"
                            class="btn btn-outline-secondary px-4">
                            Contact admin for the issue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::student>
