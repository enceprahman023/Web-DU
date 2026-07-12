<!-- Header -->
<header class="bg-white shadow-sm py-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="mb-0">@yield('title', 'Dashboard Admin')</h4>
            </div>
            <div class="col-auto">
                <span class="text-muted me-3">
                    <i class="fas fa-user-circle me-1"></i> 
                    {{ auth()->user()->name }}
                </span>
            </div>
        </div>
    </div>
</header>