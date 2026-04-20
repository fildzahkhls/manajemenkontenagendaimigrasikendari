(function () {
  const sidebar = document.getElementById('sidebar');
  const toggle = document.getElementById('sidebarToggle');

  if (!sidebar || !toggle) return;

  toggle.addEventListener('click', (e) => {
    e.stopPropagation();     
    sidebar.classList.toggle('collapsed');
  });

  document.addEventListener('click', (e) => {
    const clickedInsideSidebar = sidebar.contains(e.target);
    const clickedToggle = toggle.contains(e.target);

    if (!clickedInsideSidebar && !clickedToggle && window.innerWidth < 900) {
      sidebar.classList.add('collapsed');
    }
  });
})();
