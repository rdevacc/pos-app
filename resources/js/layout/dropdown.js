export default function initDropdown() {
    // Dropdown
    const dropdownButtons = document.querySelectorAll("[data-dropdown]");
    const sidebar = document.getElementById('sidebar');
    const toggleButton = document.getElementById('btn-toggle-sidebar');

    dropdownButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const collapsed = sidebar.getAttribute('data-collapsed') === 'true';

            if (collapsed) {
                // buka sidebar dulu
                toggleButton.click();
                // delay supaya animasi sidebar selesai
                setTimeout(() => {
                    toggleDropdown(button);
                }, 160);
            } else {
                toggleDropdown(button);
            }

             function toggleDropdown(button) {
                const targetId = button.getAttribute("data-dropdown");
                const submenu = document.getElementById(targetId);
                const icon = button.querySelector(".dropdown-icon");

                submenu.classList.toggle("hidden");
                if (icon) {
                    icon.classList.toggle("rotate-180");
                }
            }
        });
    });
}