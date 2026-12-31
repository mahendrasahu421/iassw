<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin Dashboard') | IASSW Admin</title>
  <!-- Google Font: Source Sans Pro (Official AdminLTE Font) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
  <!-- Font Awesome 6 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- AdminLTE 3.2 Theme Stylesheet -->
  <link href="{{ asset('css/admin.css') }}?v=3.2" rel="stylesheet">
  <!-- DataTables v2 Unified Stylesheet -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
  <style>
    /* Global Unified DataTables v2 Styling (Matches IASSW Standard) */
    .iassw-dt-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
      padding: 20px 22px;
    }
    table.iassw-dt {
      width: 100% !important;
      border-collapse: collapse;
      font-size: 0.9rem;
      color: #334155;
    }
    table.iassw-dt thead th,
    table.iassw-dt tfoot th {
      font-weight: 700;
      color: #1e293b;
      padding: 12px 12px;
      background: #ffffff;
      border-bottom: 1.5px solid #cbd5e1;
      white-space: nowrap;
    }
    table.iassw-dt tfoot th {
      border-top: 1.5px solid #cbd5e1;
      border-bottom: none;
    }
    table.iassw-dt tbody td {
      padding: 11px 12px;
      vertical-align: middle;
      border-bottom: 1px solid #eef2f6;
    }
    table.iassw-dt.stripe tbody tr.odd,
    table.iassw-dt.display tbody tr.odd {
      background-color: #f9fafb;
    }
    table.iassw-dt.hover tbody tr:hover,
    table.iassw-dt.display tbody tr:hover {
      background-color: #f0f9ff !important;
    }
    .dt-container .dt-length select {
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      padding: 4px 10px;
      margin-right: 6px;
      background: #ffffff;
      color: #0f172a;
    }
    .dt-container .dt-search input {
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      padding: 5px 10px;
      margin-left: 6px;
      background: #ffffff;
      min-width: 220px;
    }
    .dt-container .dt-search input:focus {
      outline: none;
      border-color: #0284c7;
      box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
    }
    .dt-container .dt-paging .dt-paging-button {
      border-radius: 5px !important;
      padding: 5px 11px !important;
      margin: 0 2px !important;
    }
    .dt-container .dt-paging .dt-paging-button.current {
      background: #f1f5f9 !important;
      border: 1px solid #94a3b8 !important;
      color: #0f172a !important;
      font-weight: 700 !important;
    }
    .dt-container .dt-info {
      font-size: 0.86rem;
      color: #475569;
    }
    .iassw-filter-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
      margin-bottom: 18px;
      overflow: hidden;
    }
    .iassw-filter-head {
      padding: 11px 18px;
      background: #f8fafc;
      border-bottom: 1px solid #e2e8f0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .iassw-filter-title {
      font-size: 0.88rem;
      font-weight: 700;
      color: #0f172a;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .iassw-filter-body {
      padding: 14px 18px;
    }
    .iassw-filter-label {
      display: block;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #64748b;
      margin-bottom: 5px;
    }
    .iassw-filter-body .form-select,
    .iassw-filter-body .form-control {
      font-size: 0.875rem;
      border-radius: 8px;
      border-color: #cbd5e1;
      height: 38px;
    }
    .iassw-filter-body .form-select:focus,
    .iassw-filter-body .form-control:focus {
      border-color: #0284c7;
      box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
    }
    @media (max-width: 767px) {
      .iassw-dt-card {
        padding: 14px;
      }
    }
  </style>
  @stack('styles')
  @include('partials.dialogs')
</head>
<body class="hold-transition sidebar-mini layout-fixed">

  <div class="wrapper">
    <!-- Navbar (AdminLTE .main-header) -->
    @include('backend.layouts.header')

    <!-- Main Sidebar Container (AdminLTE .main-sidebar) -->
    @include('backend.layouts.sidebar')

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <section class="content pt-3 pb-4 px-3">
        <div class="container-fluid">
          @yield('content')
        </div>
      </section>
    </div>

    <!-- Main Footer (AdminLTE .main-footer) -->
    @include('backend.layouts.footer')
  </div>

  <!-- Bootstrap 5 Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- AdminLTE Interactive Widgets JS (PushMenu, Treeview, Fullscreen, Card Tools) -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // 1. AdminLTE PushMenu Toggle (Sidebar Collapse / Open)
      const body = document.body;
      const overlay = document.getElementById('sidebarOverlay');
      if (window.innerWidth >= 992 && localStorage.getItem('lte_sidebar_collapsed') === '1') {
        body.classList.add('sidebar-collapse');
      }

      document.querySelectorAll('[data-widget="pushmenu"]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          if (window.innerWidth < 992) {
            body.classList.toggle('sidebar-open');
          } else {
            body.classList.toggle('sidebar-collapse');
            localStorage.setItem('lte_sidebar_collapsed', body.classList.contains('sidebar-collapse') ? '1' : '0');
          }
        });
      });

      if (overlay) {
        overlay.addEventListener('click', function () {
          body.classList.remove('sidebar-open');
        });
      }

      // 2. AdminLTE Treeview Accordion Menu
      document.querySelectorAll('.nav-sidebar .has-treeview > .nav-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          const parentItem = this.parentElement;
          parentItem.classList.toggle('menu-open');
        });
      });

      // 3. AdminLTE Fullscreen Widget
      document.querySelectorAll('[data-widget="fullscreen"]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          const icon = this.querySelector('i');
          if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(() => {});
            if (icon) { icon.classList.remove('fa-expand-arrows-alt'); icon.classList.add('fa-compress-arrows-alt'); }
          } else {
            document.exitFullscreen().catch(() => {});
            if (icon) { icon.classList.remove('fa-compress-arrows-alt'); icon.classList.add('fa-expand-arrows-alt'); }
          }
        });
      });

      // 4. AdminLTE Card Widgets (Collapse / Remove / Maximize)
      document.querySelectorAll('[data-card-widget="collapse"]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          const card = this.closest('.card');
          if (!card) return;
          const cardBody = card.querySelector('.card-body');
          const cardFooter = card.querySelector('.card-footer');
          const icon = this.querySelector('i');
          if (cardBody) {
            const isHidden = cardBody.style.display === 'none';
            cardBody.style.display = isHidden ? '' : 'none';
            if (cardFooter) cardFooter.style.display = isHidden ? '' : 'none';
            if (icon) {
              icon.classList.toggle('fa-minus', isHidden);
              icon.classList.toggle('fa-plus', !isHidden);
            }
          }
        });
      });

      document.querySelectorAll('[data-card-widget="maximize"]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          const card = this.closest('.card');
          if (!card) return;
          card.classList.toggle('maximized-card');
          const icon = this.querySelector('i');
          if (icon) {
            icon.classList.toggle('fa-expand');
            icon.classList.toggle('fa-compress');
          }
        });
      });
    });
  </script>

  <!-- CKEditor 4 WYSIWYG Full Package -->
  <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
  <style>
    .cke_notifications_area { display: none !important; }
    .cke_chrome {
      border-radius: 4px !important;
      border: 1px solid #ced4da !important;
      box-shadow: none !important;
    }
    .cke_top {
      background: #f8f9fa !important;
      border-bottom: 1px solid #dee2e6 !important;
    }
    .cke_bottom {
      background: #f8f9fa !important;
      border-top: 1px solid #dee2e6 !important;
    }
  </style>
  <script>
    if (typeof CKEDITOR !== 'undefined') {
      CKEDITOR.config.versionCheck = false;
      CKEDITOR.config.allowedContent = true;
      CKEDITOR.config.extraAllowedContent = '*(*);*{*}';
      CKEDITOR.config.enterMode = CKEDITOR.ENTER_P;
      CKEDITOR.config.shiftEnterMode = CKEDITOR.ENTER_BR;

      // Compact, clean paragraph & next-line spacing inside CKEditor
      CKEDITOR.addCss(
        'body { font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; line-height: 1.55; color: #1e293b; margin: 12px 14px; }' +
        'p { margin: 0 0 6px 0 !important; }' +
        'p:last-child { margin-bottom: 0 !important; }' +
        'h1, h2, h3, h4, h5, h6 { margin: 10px 0 6px 0 !important; line-height: 1.3; }' +
        'ul, ol { margin: 0 0 6px 0 !important; padding-left: 22px; }' +
        'li { margin: 0 0 3px 0 !important; }'
      );

      document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('textarea.ckeditor, textarea.editor').forEach(function(el) {
          var idOrName = el.id || el.name;
          if (idOrName && !CKEDITOR.instances[idOrName]) {
            var customHeight = el.getAttribute('data-height') || 340;
            CKEDITOR.replace(el, {
              versionCheck: false,
              allowedContent: true,
              height: customHeight,
              filebrowserUploadUrl: "{{ route('admin.news.editor-upload', ['_token' => csrf_token()]) }}",
              filebrowserImageUploadUrl: "{{ route('admin.news.editor-upload', ['_token' => csrf_token()]) }}",
              filebrowserUploadMethod: 'form'
            });
          }
        });

        document.querySelectorAll('form').forEach(function(form) {
          form.addEventListener('submit', function() {
            for (var instance in CKEDITOR.instances) {
              CKEDITOR.instances[instance].updateElement();
            }
          });
        });
      });
    }
  </script>
  <!-- jQuery & DataTables v2 Unified Scripts -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
  <script>
    window.iasswDtLanguage = {
      lengthMenu: '_MENU_ entries per page',
      search: 'Search:',
      processing: 'Loading records...',
      emptyTable: 'No records found matching your criteria.'
    };
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('table.js-iassw-dt').forEach(function (tbl) {
        if (tbl.dataset.dtInit) return;
        tbl.dataset.dtInit = '1';
        var noSortLast = tbl.dataset.noSortLast !== '0';
        var orderCol = tbl.dataset.orderCol !== undefined ? parseInt(tbl.dataset.orderCol, 10) : null;
        var orderDir = tbl.dataset.orderDir || 'asc';
        var opts = {
          pageLength: parseInt(tbl.dataset.pageLength || '10', 10),
          lengthMenu: [10, 25, 50, 100],
          pagingType: 'full_numbers',
          language: window.iasswDtLanguage
        };
        if (orderCol !== null && !isNaN(orderCol)) {
          opts.order = [[orderCol, orderDir]];
        } else {
          opts.order = [];
        }
        if (noSortLast) {
          opts.columnDefs = [{ orderable: false, targets: -1 }];
        }
        new DataTable(tbl, opts);
      });
    });
  </script>
  {{-- @include('partials.language-scripts') --}}
  @stack('scripts')
</body>
</html>
