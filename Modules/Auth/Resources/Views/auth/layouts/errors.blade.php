@session('error')
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mt-3 animate__animated animate__fadeInDown" role="alert" style="font-size: 0.95rem;">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="ti ti-x"></i></button>
    </div>
@endsession