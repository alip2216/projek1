<x-guest-layout>
    <div class="min-h-screen w-full grid grid-cols-1 md:grid-cols-2">

        {{-- LEFT PANEL --}}
        <div class="hidden md:flex items-center justify-center relative bg-[#AEE8BB]">

            {{-- Pattern Background --}}
            <div class="absolute inset-0 opacity-35"
                style="background-image: url('/images/pattern.png');
                       background-size: cover;">
            </div>

            {{-- Curve Shape --}}
            <div class="absolute right-[-60px] top-0 bottom-0">
                <svg width="180" height="100%" viewBox="0 0 180 800" preserveAspectRatio="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M0,0 C140,200 140,600 0,800 L180,800 L180,0 Z" fill="#FFFFFF"/>
                </svg>
            </div>

            {{-- NAVIGATION LEFT --}}
            <div class="relative flex flex-col items-start ml-12">
                <a class="text-xl font-bold text-white mb-4 bg-[#2E7D4F] px-6 py-2 rounded-full shadow">
                    LOGIN
                </a>

                <a href="{{ route('register') }}"
                    class="text-xl font-semibold text-white opacity-70 hover:opacity-100 px-6 py-2">
                    REGISTER
                </a>
            </div>

        </div>

        {{-- RIGHT PANEL --}}
        <div class="flex items-center justify-center p-8 bg-white">

            <div class="w-full max-w-sm text-center">
                {{-- LOGO --}}
                <div class="flex justify-center mb-4">
                    <img src="{{ asset('images/logo.jpg') }}" class="w-24 object-contain" alt="AFSAN Ideal">
                </div>

                <h2 class="text-3xl font-bold text-[#2E7D4F]">LOGIN</h2>
                <p class="text-gray-600 mb-6">
                    Welcome back! Continue your journey toward your ideal body weight.
                </p>

                {{-- FORM --}}
                @if(session('success'))
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                        Swal.fire({
                            title: "Account Created!",
                            text: "{{ session('success') }}",
                            icon: "success",
                            confirmButtonText: "OK",
                            confirmButtonColor: "#2E7D4F", // warna brand kamu
                            background: "#ffffff",
                            iconColor: "#2E7D4F",
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                        });
                    </script>
                @endif
                <form id="loginForm" method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- EMAIL --}}
                    <div class="text-left mb-4">
                        <label class="text-sm font-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="mt-2 w-full bg-gray-100 rounded-lg px-4 py-3 focus:outline-none"
                            placeholder="Enter your email" required>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="text-left mb-4 relative">
                        <label class="text-sm font-semibold">Password</label>

                        <input
                            id="login-password"
                            type="password"
                            name="password"
                            class="mt-2 w-full bg-gray-100 rounded-lg px-4 py-3 pr-12 focus:outline-none"
                            placeholder="Enter your password"
                            required
                        >

                        <button
                            type="button"
                            onclick="togglePassword('login-password', this)"
                            class="absolute right-3 top-[42px] text-gray-500 hover:text-[#2E7D4F]"
                        >
                            <i data-feather="eye"></i>
                        </button>
                    </div>
                        
                    {{-- FORGOT PASSWORD --}}
                    <div class="text-right mb-4">
                        <a href="{{ route('password.request') }}"
                        class="text-sm text-[#2E7D4F] underline">
                            Forgot Password?
                        </a>
                    </div>

                    {{-- ERROR --}}
                    <div id="loginError" class="text-red-600 text-sm mb-4"></div>

                    {{-- BUTTON --}}
                    <button id="loginBtn"
                        class="w-full bg-[#2E7D4F] text-white font-bold py-3 rounded-full text-lg shadow hover:bg-[#256C42] transition">
                        LOGIN
                    </button>

                    <p class="mt-6 text-sm">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-[#2E7D4F] underline font-bold">Register</a>
                    </p>

                </form>

                <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
                <script>
                $("#loginForm").submit(function(e){
                    e.preventDefault();

                    $("#loginBtn").text("Processing...").prop("disabled", true);

                    $.ajax({
                        url: "{{ route('login') }}",
                        type: "POST",
                        data: $(this).serialize(),
                        success: function(res){
                            if(res.redirect) {
                                window.location.href = res.redirect;
                            }
                        },
                        error: function(xhr){
                            $("#loginBtn").text("LOGIN").prop("disabled", false);

                            if(xhr.status === 422){
                                let errors = xhr.responseJSON.errors;
                                let message = "";

                                $.each(errors, function(key, value){
                                    message += value + "<br>";
                                });

                                $("#loginError").html(message);
                            } else {
                                $("#loginError").html("Login gagal. Periksa kembali email & password.");
                            }
                        }
                    });
                });
                document.addEventListener("DOMContentLoaded", function () {
                    if (window.feather) {
                        feather.replace();
                    }
                });

                function togglePassword(inputId, el) {
                    const input = document.getElementById(inputId);
                    const icon = el.querySelector("svg");

                    if (!input || !icon) return;

                    if (input.type === "password") {
                        input.type = "text";
                        icon.setAttribute("data-feather", "eye-off");
                    } else {
                        input.type = "password";
                        icon.setAttribute("data-feather", "eye");
                    }

                    feather.replace();
                }
                </script>
            </div>
        </div>
    </div>
</x-guest-layout>
