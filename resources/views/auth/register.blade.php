<x-layouts.app title="Register">
    <div class="mx-auto flex w-full max-w-md items-center">
        <div class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                @foreach ([
                    'name' => ['label' => 'Name', 'type' => 'text', 'autofocus' => true],
                    'email' => ['label' => 'Email', 'type' => 'email', 'autofocus' => false],
                    'password' => ['label' => 'Password', 'type' => 'password', 'autofocus' => false],
                ] as $name => $field)
                    <div class="mb-4">
                        <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $field['label'] }}</label>
                        <input
                            type="{{ $field['type'] }}"
                            id="{{ $name }}"
                            name="{{ $name }}"
                            @if ($name !== 'password') value="{{ old($name) }}" @endif
                            required
                            @if ($field['autofocus']) autofocus @endif
                            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                        @error($name)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <div class="mb-4">
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 sm:w-auto">Register</button>
            </form>

            <p class="mt-5 text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">Login</a>
            </p>
        </div>
    </div>
</x-layouts.app>