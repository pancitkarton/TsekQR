<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => 'J-CARES | Account access']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title' => 'J-CARES | Account access']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#5b1725">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <title><?php echo e($title); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        :root {
            color-scheme: light;
            --maroon: #5b1725;
            --red: #800000;
            --deep: #35101a;
            --gold: #d9b451;
            --cream: #fbf8f1;
        }

        .auth-background {
            background: linear-gradient(145deg, var(--maroon), var(--deep));
        }

        .auth-enter {
            animation: auth-enter .7s cubic-bezier(.2,.75,.25,1) both;
        }

        .auth-enter-delay {
            animation: auth-enter .7s cubic-bezier(.2,.75,.25,1) .12s both;
        }

        @keyframes auth-enter {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#fbf8f1] text-[#241a1d] antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.02fr_.98fr]">
        <section class="auth-background relative hidden min-h-screen overflow-hidden px-12 py-10 lg:flex lg:flex-col xl:px-20">
            <div class="auth-enter flex w-full flex-1 items-center justify-center py-12">
                <img src="<?php echo e(asset('images/j-cares.png')); ?>" alt="Logo" class="max-h-120 w-auto object-contain">
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-8 lg:px-12">
            <div class="w-full max-w-[480px]">
                <a href="/" class="auth-enter mb-10 inline-flex items-center gap-2 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#5b1725] text-xs font-black text-[#f4df9c]">TQ</span>
                    <span class="text-lg font-bold text-[#5b1725]">J-CARES</span>
                </a>

                <div class="auth-enter">
                    <?php echo e($slot); ?>

                </div>

            </div>
        </section>
    </main>
</body>
</html>
<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/components/layouts/auth.blade.php ENDPATH**/ ?>