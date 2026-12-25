<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-10 text-sm text-gray-700 poppins-semibold shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[var(--a2blue)] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
