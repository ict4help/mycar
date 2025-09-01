@extends('layouts.app')

@section('content')

<title>{{ __('general.Settings') }}</title>

@if(Auth::user()->role == 'Admin')
    @include('settings.edit_admin')
@else  
@endif

@stop


@section('javascript')

    <script type="text/javascript">
        $('#exampleUserTable').DataTable({
            layout: {
              topStart: {
                  buttons: ['copy', 'csv', 'excel', 'print']
              }
            },
            scrollX: true,
            responsive: true,
            //columnDefs: [{ width: '8%', targets: 0 }] //the width of an column (e.g. 1 is first one)

        });
    </script>

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('user.mass_destroy') }}';
    </script>

    <!-- <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.edit-user-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const email = btn.dataset.email;
                    const url = btn.dataset.url;

                    // We avoid deleting the default accounts
                    if (email === 'admin@admin.com' || email === 'user@admin.com') {
                        alert('Editing the main admin account is not allowed.');
                        return;
                    }

                    fetch(url)
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById('userModalContent').innerHTML = html;
                            new bootstrap.Modal(document.getElementById('userModalTable')).show();
                        });
                });
            });
        });
    </script> -->
    
    <!-- When your buttons (Edit / View / Delete) are hidden inside that child row, any directly bound JavaScript click event (like $('.edit-btn').click(...)) will not fire because those elements don’t exist in the DOM at page load — they’re dynamically created by DataTables. -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.addEventListener('click', function(e) {
                // Check if the clicked element has the class 'edit-user-btn'
                if (e.target && e.target.classList.contains('edit-user-btn')) {
                    const btn = e.target;
                    const email = btn.dataset.email;
                    const url = btn.dataset.url;

                    // Prevent editing the default accounts
                    if (email === 'admin@admin.com' || email === 'user@admin.com') {
                        alert('Editing the main admin account is not allowed.');
                        return;
                    }

                    fetch(url)
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById('userModalContent').innerHTML = html;
                            new bootstrap.Modal(document.getElementById('userModalTable')).show();
                        });
                }
            });
        });
    </script>

    <!-- Save only the changed data from sitebar -->
    <!-- Add a class on any other buttons ... to avoid been detected as no changed (class="no-change-detection") -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form:not(.no-change-detection)').forEach(form => { //We use no-change-detection class because the Java detect when something change in Setting and when the language is changed give error "no change detected", so this avoid checking the language change
            const initialValues = {};

            form.querySelectorAll('input, select, textarea').forEach(el => {
                if (el.name) {
                    initialValues[el.name] = el.value;
                }
            });

            form.addEventListener('submit', function (e) {
                let hasChanges = false;

                form.querySelectorAll('input, select, textarea').forEach(el => {
                    const name = el.name;
                    const value = el.value;

                    if (name && initialValues.hasOwnProperty(name)) {
                        if (initialValues[name] !== value) {
                            hasChanges = true;
                        } else if (!['_token', '_method'].includes(name)) {
                            el.disabled = true;
                        }
                    }
                });

                if (!hasChanges) {
                    e.preventDefault();
                    alert('No changes detected.');
                    form.querySelectorAll('[disabled]').forEach(el => el.disabled = false);
                }
            });
        });
    });
    </script>

    <!-- Check the License -->
    <script>
        const currentLocale = "{{ app()->getLocale() }}"; // Blade passes Laravel's current locale

        document.getElementById('check-license-btn').addEventListener('click', function () {
            fetch("{{ route('license.check') }}")
            // console.log(window.location.pathname)
                .then(res => res.json().then(data => ({ status: res.status, body: data })))
                .then(({ status, body }) => {
                    const el = document.getElementById('license-result');

                    // Format date if available
                    const formatDate = (dateStr) => {
                        try {
                            const date = new Date(dateStr);
                            return new Intl.DateTimeFormat(currentLocale, {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            }).format(date);
                        } catch (e) {
                            return dateStr;
                        }
                    };

                    if (status === 200 && body.status === 'Active') {
                        let message = `<span class="text-success">${body.message ?? '✅ {!! __('messages.license_active') !!}'}</span>`;

                        if (body.expired) {
                            message = `<span class="text-danger">{!! __('messages.license_expired') !!} ${formatDate(body.end_date)}</span>`;
                        } else if (body.expiring_soon) {
                            message += `<br><span class="text-warning">{!! __('messages.license_expire_soon') !!}: ${formatDate(body.end_date)}</span>`;
                        } else if (body.end_date) {
                            message += `<br>{!! __('messages.license_valid_until') !!}: ${formatDate(body.end_date)}`;
                        }

                        el.innerHTML = message;
                    } else if (status === 404 && body.status === 'Inactive') {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('messages.license_invalid') !!}'}</span>`;
                    } else {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('messages.license_server_error') !!}'}</span>`;
                    }
                })
                .catch(() => {
                    document.getElementById('license-result').innerHTML =
                        `<span class="text-danger">{!! __('messages.license_error') !!}</span>`;
                });
        });
    </script>

    <script>
      ['userEmail', 'userPassword', 'passwordConfirm'].forEach(function(id) {
        document.getElementById(id).addEventListener('keypress', function(e) {
          if (e.key === ' ') {
            e.preventDefault();
          }
        });
      });
    </script>

@endsection