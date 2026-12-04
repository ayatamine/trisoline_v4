import Alpine from 'alpinejs';

if (!window.Livewire && !document.querySelector('script[data-update-uri]')) {
    window.Alpine = Alpine;
    Alpine.start();
}
