<script>
document.addEventListener('DOMContentLoaded', function () {
    // Flash messages => SweetAlert
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: @json(session('success')),
        confirmButtonColor: '#3085d6'
    });
    @endif

    @if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: @json(session('error')),
        confirmButtonColor: '#3085d6'
    });
    @endif

    @if(session('warning'))
    Swal.fire({
        icon: 'warning',
        title: 'Warning',
        text: @json(session('warning')),
        confirmButtonColor: '#3085d6'
    });
    @endif

    @if(session('info'))
    Swal.fire({
        icon: 'info',
        title: 'Info',
        text: @json(session('info')),
        confirmButtonColor: '#3085d6'
    });
    @endif

    @if ($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        confirmButtonColor: '#3085d6'
    });
    @endif

    // Global confirm helper for delete/critical actions
    window.confirmAndSubmit = function (el) {
        const message = el.getAttribute('data-confirm') || 'Are you sure?';
        Swal.fire({
            title: 'Are you sure?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
        }).then((result) => {
            if (result.isConfirmed) {
                const targetSelector = el.getAttribute('data-target-form');
                if (targetSelector) {
                    const targetForm = document.querySelector(targetSelector);
                    if (targetForm) targetForm.submit();
                    return;
                }
                const form = el.closest('form');
                if (form) form.submit();
            }
        });
    };

    // Auto-bind any element with data-confirm on click
    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-confirm]');
        if (trigger) {
            e.preventDefault();
            window.confirmAndSubmit(trigger);
        }
    });
});
</script>


