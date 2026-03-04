export default function initNavbar() {
    // Navbar
    // Dropdown functionality
    const dropdownToggle = document.getElementById('dropdown-toggle');
    const dropdownMenu = document.getElementById('dropdown-menu');

    // Toggle dropdown
    dropdownToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdownMenu.classList.toggle('hidden');
        const isExpanded = !dropdownMenu.classList.contains('hidden');
        dropdownToggle.setAttribute('aria-expanded', isExpanded);
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!document.getElementById('user-dropdown').contains(e.target)) {
            dropdownMenu.classList.add('hidden');
            dropdownToggle.setAttribute('aria-expanded', 'false');
        }
    });
}