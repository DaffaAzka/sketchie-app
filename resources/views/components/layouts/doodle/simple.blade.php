<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-neutral-100 antialiased  dark:bg-neutral-950">
    <div class="bg-background flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
        <div class="flex w-full max-w-2xl lg:min-w-xl flex-col gap-2">
            {{ $slot }}
        </div>
    </div>
    @fluxScripts
</body>

</html>
