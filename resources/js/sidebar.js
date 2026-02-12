function scrollToActiveSidebarItem() {
    setTimeout(() => {
        const activeItem = document.querySelector('.fi-sidebar .fi-active');

        if (activeItem) {
            activeItem.scrollIntoView({
                behavior: 'auto',
                block: 'center',
            });
        }
    }, 50); // petit délai pour laisser Livewire finir le render
}

document.addEventListener('livewire:navigated', scrollToActiveSidebarItem);
document.addEventListener('DOMContentLoaded', scrollToActiveSidebarItem);