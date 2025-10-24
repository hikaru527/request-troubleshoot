<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        body {
            position: relative;
            overflow-x: hidden;
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            animation: float 10s linear infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0);
                opacity: 0.7;
            }

            50% {
                transform: translateY(-100px) translateX(50px);
                opacity: 0.3;
            }

            100% {
                transform: translateY(-200px) translateX(0);
                opacity: 0.7;
            }
        }

        .neon-hover:hover {
            box-shadow: 0 0 8px rgba(128, 0, 255, 0.6), 0 0 16px rgba(128, 0, 255, 0.4);
        }
    </style>
</head>

<body class="bg-gradient-to-r from-purple-100 via-pink-100 to-yellow-100 min-h-screen flex items-center justify-center">

    <!-- Particle background -->
    @for ($i = 0; $i < 30; $i++)
        <div class="particle"
            style="width:{{ rand(5, 15) }}px; height:{{ rand(5, 15) }}px; top:{{ rand(0, 100) }}%; left:{{ rand(0, 100) }}%; animation-delay:{{ rand(0, 10) }}s;">
        </div>
    @endfor

    <main class="w-full max-w-2xl p-6">
        @yield('content')
    </main>


    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                },
                showClass: {
                    popup: 'animate_animated animate_fadeInDown'
                },
                hideClass: {
                    popup: 'animate_animated animate_fadeOutUp'
                }
            });
        @endif

        @if (session('error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                showClass: {
                    popup: 'animate_animated animate_shakeX'
                },
                hideClass: {
                    popup: 'animate_animated animate_fadeOutUp'
                }
            });
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: "{{ $error }}",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    showClass: {
                        popup: 'animate_animated animate_shakeX'
                    },
                    hideClass: {
                        popup: 'animate_animated animate_fadeOutUp'
                    }
                });
            @endforeach
        @endif
    </script>
</body>

</html>
