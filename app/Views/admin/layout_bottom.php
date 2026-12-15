    </main>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) window.lucide.createIcons();

    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');
    const openBtn = document.getElementById('admin-sidebar-open');
    const closeBtn = document.getElementById('admin-sidebar-close');

    function toggleSidebar(show) {
      if (!sidebar || !backdrop) return;
      if (show) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      }
    }

    openBtn?.addEventListener('click', () => toggleSidebar(true));
    closeBtn?.addEventListener('click', () => toggleSidebar(false));
    backdrop?.addEventListener('click', () => toggleSidebar(false));

    // SweetAlert2 Delete Confirmation for any form with .confirm-delete-form
    document.querySelectorAll('.confirm-delete-form').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const itemLabel = form.getAttribute('data-confirm-label') || 'this item';
        Swal.fire({
          title: 'Confirm Deletion',
          text: `Are you sure you want to delete ${itemLabel}? This action cannot be undone.`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#DC2626',
          cancelButtonColor: '#64748B',
          confirmButtonText: 'Yes, Delete'
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      });
    });

    if (window.flatpickr) {
      flatpickr('.js-datepicker', { dateFormat: 'Y-m-d', allowInput: true });
    }
  });
</script>
</body>
</html>
