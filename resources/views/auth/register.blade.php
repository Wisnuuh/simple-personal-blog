<x-authlayout>
    {{-- @if ($errors->any())
        {{ dd($errors->all()) }}
    @endif --}}
    <x-slot:title>
        Register
    </x-slot:title>
    <div class="flex justify-center items-center h-screen">        
        <div>
            <form method="POST" action="/register">
                @csrf
                <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">
                    <legend class="fieldset-legend">
                        Register
                    </legend>

                    <label class="label">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="input"
                        placeholder="John Doe"
                        value="{{ old('name') }}"
                        @error('name') input-error @enderror
                        required
                    />
                    @error('name')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror

                    <label class="label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="input"
                        placeholder="example@email.com"
                        value="{{ old('email') }}"
                        @error('email') input-error @enderror
                        required                        
                    />
                    @error('email')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror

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

                    <label class="label">Confirm password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="input"
                        placeholder="••••••••"
                        required
                    />

                    <button type="submit" class="btn btn-neutral mt-4">Register</button>
                    <a href="/login" class="btn btn-ghost mt-2">Login</a>
                </fieldset>
            </form>
        </div>
    </div>
</x-authlayout>