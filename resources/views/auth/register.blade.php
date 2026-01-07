<x-guest-layout>
    <div class="min-h-screen w-full grid grid-cols-1 md:grid-cols-2">

        {{-- LEFT PANEL REGISTER --}}
        <div class="hidden md:flex items-center justify-center relative bg-[#AEE8BB]">

            {{-- Pattern --}}
            <div class="absolute inset-0 opacity-35"
                style="background-image: url('/images/pattern.png');
                       background-size: cover;">
            </div>

            {{-- Curve --}}
            <div class="absolute right-[-60px] top-0 bottom-0">
                <svg width="180" height="100%" viewBox="0 0 180 800" preserveAspectRatio="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M0,0 C140,200 140,600 0,800 L180,800 L180,0 Z" fill="#FFFFFF"/>
                </svg>
            </div>

            {{-- NAV REGISTER --}}
            <div class="relative flex flex-col items-start ml-12">
                <a href="{{ route('login') }}"
                    class="text-xl font-semibold text-white opacity-70 hover:opacity-100 px-6 py-2">
                    LOGIN
                </a>

                <a class="text-xl font-bold text-white mb-4 bg-[#2E7D4F] px-6 py-2 rounded-full shadow">
                    REGISTER
                </a>
            </div>

        </div>

        {{-- RIGHT PANEL FORM --}}
        <div class="flex items-center justify-center p-8 bg-white">

            <div class="w-full max-w-sm text-center">

                {{-- LOGO --}}
                <div class="flex justify-center mb-4">
                    <img src="/images/logo.jpg" class="w-24 object-contain" alt="AFSAN Ideal">
                </div>

                <h2 class="text-3xl font-bold text-[#2E7D4F]">REGISTER</h2>

                <p class="text-gray-600 mb-6">
                    Create your account to start your health journey.
                </p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- NAME --}}
                    <div class="text-left mb-4">
                        <label class="text-sm font-semibold">Full Name</label>
                        <input type="text" name="name"
                            class="mt-2 w-full bg-gray-100 rounded-lg px-4 py-3 focus:outline-none"
                            placeholder="Your name" required>
                    </div>

                    {{-- EMAIL --}}
                    <div class="text-left mb-4">
                        <label class="text-sm font-semibold">Email</label>
                        <input type="email" name="email"
                            class="mt-2 w-full bg-gray-100 rounded-lg px-4 py-3 focus:outline-none"
                            placeholder="Your email" required>
                    </div>

                    {{-- GENDER (NEW) --}}
                    <div class="text-left mb-4">
                        <label class="text-sm font-semibold">Gender</label>
                        <select name="gender"
                            class="mt-2 w-full bg-gray-100 rounded-lg px-4 py-3 focus:outline-none">
                            <option value="">Select gender</option>
                            <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    {{-- AGE (NEW) --}}
                    <div class="text-left mb-4">
                        <label class="text-sm font-semibold">Age</label>
                        <input type="number" name="age"
                            class="mt-2 w-full bg-gray-100 rounded-lg px-4 py-3 focus:outline-none"
                            placeholder="Your age" value="{{ old('age') }}">
                    </div>

                    {{-- PASSWORD --}}
                    <div class="text-left mb-4 relative">
                        <label class="text-sm font-semibold">Password</label>

                        <input
                            id="register-password"
                            type="password"
                            name="password"
                            class="mt-2 w-full bg-gray-100 rounded-lg px-4 py-3 pr-12 focus:outline-none"
                            placeholder="Create a password"
                            required
                        >

                        <button
                            type="button"
                            onclick="togglePassword('register-password', this)"
                            class="absolute right-3 top-[42px] text-gray-500 hover:text-[#2E7D4F]"
                            aria-label="Show password"
                        >
                            <i data-feather="eye"></i>
                        </button>
                    </div>
                    {{-- CONFIRM --}}
                    <div class="text-left mb-6 relative">
                        <label class="text-sm font-semibold">Confirm Password</label>

                        <input
                            id="register-password-confirm"
                            type="password"
                            name="password_confirmation"
                            class="mt-2 w-full bg-gray-100 rounded-lg px-4 py-3 pr-12 focus:outline-none"
                            placeholder="Confirm password"
                            required
                        >

                        <button
                            type="button"
                            onclick="togglePassword('register-password-confirm', this)"
                            class="absolute right-3 top-[42px] text-gray-500 hover:text-[#2E7D4F]"
                            aria-label="Show password"
                        >
                            <i data-feather="eye"></i>
                        </button>
                    </div>
                    {{-- BUTTON --}}
                    <button
                        class="w-full bg-[#2E7D4F] text-white font-bold py-3 rounded-full text-lg shadow hover:bg-[#256C42] transition">
                        REGISTER
                    </button>

                    <p class="mt-6 text-sm">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-[#2E7D4F] underline font-bold">Login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
