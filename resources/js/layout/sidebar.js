export default function initSidebar() {
    // Sidebar Toggle Script
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('main-content');
    const toggleButton = document.getElementById('btn-toggle-sidebar');
    const title = document.getElementById('sidebar-title');
    const menuList = sidebar.querySelector('ul');
    const menuLinks = sidebar.querySelectorAll('ul li a');

    toggleButton.addEventListener('click', () => {
        const collapsed = sidebar.getAttribute('data-collapsed') === 'true';

        if(collapsed) {
            // Expand sidebar
            sidebar.classList.remove('w-16');
            sidebar.classList.add('w-60');
            main.classList.remove('pl-22');
            main.classList.add('ml-60');
            menuList.classList.remove('pl-6');
            
            // Kembalikan alignment menu ke flex-start
            menuLinks.forEach(link => {
                link.classList.remove('justify-center');
            });
            
            // Smooth transition untuk text dengan delay
            setTimeout(() => {
                title.classList.remove('opacity-0');
                title.classList.add('opacity-100');
                sidebar.querySelectorAll('.sidebar-text').forEach(el => {
                    el.classList.remove('hidden', 'opacity-0');
                    el.classList.add('opacity-100');
                });
                menuList.classList.remove('gap-4');
                menuList.classList.add('gap-3');
            }, 150);
            
            sidebar.setAttribute('data-collapsed', 'false');
        } else {
            // Collapse sidebar - fade out text dulu
            title.classList.remove('opacity-100');
            title.classList.add('opacity-0');
            
            sidebar.querySelectorAll('.sidebar-text').forEach(el => {
                el.classList.remove('opacity-100');
                el.classList.add('opacity-0');
            });

            menuList.querySelectorAll('.iconify').forEach(el => {
                el.classList.remove('opacity-100');
                el.classList.add('opacity-0');
            });
            
            
            // Tunggu fade out selesai, baru resize sidebar dan center icon
            setTimeout(() => {
                sidebar.classList.remove('w-60');
                sidebar.classList.add('w-16');
                main.classList.remove('ml-60');
                main.classList.add('pl-22');
                menuList.classList.add('pl-6');
                menuList.classList.remove('gap-3');
                
                sidebar.querySelectorAll('.sidebar-text').forEach(el => {
                    el.classList.add('hidden');
                });
            }, 150);
            
            setTimeout(()=>{
                menuList.classList.add('gap-4');
                menuList.querySelectorAll('.iconify').forEach(el => {
                    el.classList.remove('opacity-0');
                    el.classList.add('opacity-100');
                });
            }, 200);

            // Tutup semua dropdown saat sidebar collapse
            document.querySelectorAll("[data-dropdown]").forEach(button => {
                const targetId = button.getAttribute("data-dropdown");
                const submenu = document.getElementById(targetId);
                const icon = button.querySelector(".dropdown-icon");

                if (submenu) {
                    submenu.classList.add("hidden");
                }

                if (icon) {
                    icon.classList.remove("rotate-180");
                }
            });
            
            sidebar.setAttribute('data-collapsed', 'true');
        }
    });
}