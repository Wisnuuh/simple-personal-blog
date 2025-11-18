<x-authlayout>
    <x-slot:title>
        Login
    </x-slot:title>
    <div class="flex justify-center items-center h-screen">
        <div>
            <form method="POST" action="/login">
                @csrf
                <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">
                    <legend class="fieldset-legend">                    
                        Login
                    </legend>

                    {{-- Email --}}
                    <label class="label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="input"
                        placeholder="example@email.com"
                        value="{{ old('email') }}"
                        @error('email') input-error @enderror
                        required
                        autofocus
                    />
                    @error('email')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror

                    {{-- Password --}}
                    <label class="label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="input"
                        placeholder="••••••••"
                        required
                    />
                    @error('password')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror

                    {{-- Remember Me --}}
                    <div class="form-control mt-2">
                        <label class="label cursor-pointer justify-start">
                            <input type="checkbox"
                                    name="remember"
                                    class="checkbox">
                            <span class="label-text ml-2">Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-neutral mt-4">Login</button>
                    <a href="/register" class="btn btn-ghost mt-2">Register</a>
                </fieldset>
            </form>            
        </div>
    </div>    
</x-authlayout>