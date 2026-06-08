@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-brand-orange dark:focus:border-brand-orange focus:ring-brand-orange dark:focus:ring-brand-orange rounded-md shadow-sm']) }}>
