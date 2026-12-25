<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-3 px-5 py-3 a2blue-bg text-white rounded-10 poppins-semibold text-sm hover:brightness-90 focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[var(--a2blue)] disabled:opacity-50 transition']) }}>
    {{ $slot }}
</button>
