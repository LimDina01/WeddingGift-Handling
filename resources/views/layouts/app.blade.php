<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wedding-Gift App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    @stack('head')
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('gifts.index') }}">Wedding Gift WebApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('gifts.index') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('gifts.create') }}">Add Gift</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .money-hidden { filter: blur(6px); }
        .money-toggle { cursor: pointer; }
    </style>
    <script>
    (function(){
        function key(group){ return 'hideMoney:' + group; }
        function isHidden(group){ return localStorage.getItem(key(group)) === '1'; }
        function setHidden(group, hide){ localStorage.setItem(key(group), hide ? '1' : '0'); }
        function applyGroup(group){
            const hide = isHidden(group);
            document.querySelectorAll('[data-money-group="'+group+'"]').forEach(el => {
                if (hide) el.classList.add('money-hidden');
                else el.classList.remove('money-hidden');
            });
            document.querySelectorAll('[data-money-toggle="'+group+'"]')
                .forEach(btn => btn.innerText = hide ? 'Show' : 'Hide');
        }
        window.toggleMoneyGroup = function(group){ setHidden(group, !isHidden(group)); applyGroup(group); }
        window.applyAllMoneyGroups = function(){
            const groups = new Set();
            document.querySelectorAll('[data-money-group]').forEach(el => groups.add(el.getAttribute('data-money-group')));
            document.querySelectorAll('[data-money-toggle]').forEach(el => groups.add(el.getAttribute('data-money-toggle')));
            groups.forEach(applyGroup);
        }
        document.addEventListener('DOMContentLoaded', window.applyAllMoneyGroups);
    })();
    </script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 800,
            timerProgressBar: true
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    </script>
    @endif

    @stack('scripts')
  </body>
</html>


