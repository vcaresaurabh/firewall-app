@extends('layout')

@section('content')
<div class="w-full h-screen bg-gradient-to-br from-slate-50 to-white flex items-center justify-center relative overflow-hidden animate-fadeOut">
    <!-- Fading background effect -->
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="absolute w-96 h-96 bg-slate-300 rounded-full blur-3xl -top-20 -left-20"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 text-center">
        <div class="mb-8 animate-pulse">
            <div class="w-20 h-20 mx-auto rounded-full border-4 border-slate-200 border-t-slate-400 animate-spin"></div>
        </div>

        <h1 class="text-4xl md:text-5xl font-bold text-slate-400 mb-3 tracking-wide">
            NETWORK OFFLINE
        </h1>

        <p class="text-slate-500 text-base md:text-lg mb-8">
            Application closed
        </p>

        <!-- Restart link -->
        <div class="mt-8">
            <button 
                onclick="window.location.href = '{{ route('firewall.index') }}'"
                class="px-8 py-3 border-2 border-slate-300 text-slate-500 hover:text-slate-900 hover:border-slate-500 rounded-lg text-sm sm:text-base transition-all duration-300 font-semibold hover:bg-slate-50"
            >
                RESTART APPLICATION
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .animate-fadeOut {
        animation: fadeIn 0.6s ease-out, fadeOut 0.6s ease-out 2.4s forwards;
    }
</style>
@endsection
