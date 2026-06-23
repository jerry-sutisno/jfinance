document.addEventListener('DOMContentLoaded', () => {
    // Dropdown Logic Generator
    function setupDropdown(btnId, dropId) {
        const btn = document.getElementById(btnId);
        const drop = document.getElementById(dropId);

        if (!btn || !drop) return;

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            
            // Close other dropdowns
            const allDrops = [document.getElementById('notifDropdown'), document.getElementById('profileDropdown')];
            allDrops.forEach(d => {
                if(d && d !== drop && !d.classList.contains('hidden')) {
                    d.classList.remove('opacity-100', 'scale-100');
                    d.classList.add('opacity-0', 'scale-95');
                    setTimeout(() => d.classList.add('hidden'), 300);
                }
            });

            if (drop.classList.contains('hidden')) {
                drop.classList.remove('hidden');
                // slight delay for transition to trigger
                setTimeout(() => {
                    drop.classList.remove('opacity-0', 'scale-95');
                    drop.classList.add('opacity-100', 'scale-100');
                }, 10);
            } else {
                drop.classList.remove('opacity-100', 'scale-100');
                drop.classList.add('opacity-0', 'scale-95');
                setTimeout(() => drop.classList.add('hidden'), 300); // match duration-300
            }
        });

        // Close on click outside
        document.addEventListener('click', (e) => {
            if (!drop.contains(e.target) && !btn.contains(e.target)) {
                if (!drop.classList.contains('hidden')) {
                    drop.classList.remove('opacity-100', 'scale-100');
                    drop.classList.add('opacity-0', 'scale-95');
                    setTimeout(() => drop.classList.add('hidden'), 300);
                }
            }
        });
    }

    setupDropdown('notifButton', 'notifDropdown');
    setupDropdown('profileButton', 'profileDropdown');

    // Mark All Read Logic
    const markReadBtn = document.getElementById('markAllReadBtn');
    if (markReadBtn) {
        markReadBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation(); // keep dropdown open if wanted, or close it. we keep it open to show state change
            
            const badge = document.getElementById('notifBadge');
            const counter = document.getElementById('notifCounter');
            const notifItems = document.querySelectorAll('#notifDropdown a.block.p-4');
            
            if (badge) badge.style.opacity = '0';
            if (counter) counter.style.opacity = '0';
            
            notifItems.forEach(item => {
                item.classList.remove('hover:bg-slate-50');
                item.classList.add('opacity-50', 'transition-opacity', 'duration-300');
            });
            
            markReadBtn.textContent = 'Tidak ada notifikasi baru';
            markReadBtn.classList.remove('text-brand-600', 'hover:text-brand-700');
            markReadBtn.classList.add('text-slate-400');
            markReadBtn.disabled = true;
        });
    }
});
