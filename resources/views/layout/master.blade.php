<!doctype html>
<html lang="en" data-bs-theme="light" data-lte-color-mode="off">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Cressindo Affiliate Circle | Dashboard </title>

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes"/>
    <meta name="color-scheme" content="light"/>
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)"/>
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{ asset('adminLTE/dist/css/adminlte.css') }}" />
    <!--end::Required Plugin(AdminLTE)-->

    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />

    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      @include('layout._navbar')
      <!--end::Header-->
      <!--begin::Sidebar-->
      @include('layout._sidebar')
      <!--end::Sidebar-->
      <!--begin::App Main-->
      @yield('content')
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <strong>
          Copyright &copy; 2026&nbsp; Cressindo Affiliate Circle
        </strong>
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

    <!--begin::Script-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ asset('adminLTE/dist/js/adminlte.js') }}"></script>
    <!--end::Required Plugin(AdminLTE)-->

    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!-- OPTIONAL SCRIPTS -->
    <script
      src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
      crossorigin="anonymous"
    ></script>
    <script>
      const connectedSortable = document.querySelector('.connectedSortable');
      if (connectedSortable) {
        new Sortable(connectedSortable, {
          group: 'shared',
          handle: '.card-header',
        });

        const cardHeaders = connectedSortable.querySelectorAll('.card-header');
        cardHeaders.forEach((cardHeader) => {
          cardHeader.style.cursor = 'move';
        });
      }
    </script>

    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>
    <script>
      const revenueChartEl = document.querySelector('#revenue-chart');
      if (revenueChartEl) {
        const sales_chart_options = {
          series: [
            {
              name: 'Digital Goods',
              data: [28, 48, 40, 19, 86, 27, 90],
            },
            {
              name: 'Electronics',
              data: [65, 59, 80, 81, 56, 55, 40],
            },
          ],
          chart: {
            id: 'revenue-chart',
            height: 300,
            type: 'area',
            toolbar: {
              show: false,
            },
          },
          legend: {
            show: false,
          },
          colors: ['#0d6efd', '#20c997'],
          dataLabels: {
            enabled: false,
          },
          stroke: {
            curve: 'smooth',
          },
          xaxis: {
            type: 'datetime',
            categories: [
              '2023-01-01',
              '2023-02-01',
              '2023-03-01',
              '2023-04-01',
              '2023-05-01',
              '2023-06-01',
              '2023-07-01',
            ],
          },
          tooltip: {
            x: {
              format: 'MMMM yyyy',
            },
          },
        };

        const sales_chart = new ApexCharts(revenueChartEl, sales_chart_options);
        sales_chart.render();
      }
    </script>

    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
      integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y="
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
      integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY="
      crossorigin="anonymous"
    ></script>
    <script>
      const worldMapEl = document.querySelector('#world-map');
      if (worldMapEl) {
        new jsVectorMap({
          selector: '#world-map',
          map: 'world',
        });
      }

      const sparkline1El = document.querySelector('#sparkline-1');
      if (sparkline1El) {
        new ApexCharts(sparkline1El, {
          series: [{ data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021] }],
          chart: { id: 'sparkline-1', type: 'area', height: 50, sparkline: { enabled: true } },
          stroke: { curve: 'straight' },
          fill: { opacity: 0.3 },
          yaxis: { min: 0 },
          colors: ['#DCE6EC'],
        }).render();
      }

      const sparkline2El = document.querySelector('#sparkline-2');
      if (sparkline2El) {
        new ApexCharts(sparkline2El, {
          series: [{ data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921] }],
          chart: { id: 'sparkline-2', type: 'area', height: 50, sparkline: { enabled: true } },
          stroke: { curve: 'straight' },
          fill: { opacity: 0.3 },
          yaxis: { min: 0 },
          colors: ['#DCE6EC'],
        }).render();
      }

      const sparkline3El = document.querySelector('#sparkline-3');
      if (sparkline3El) {
        new ApexCharts(sparkline3El, {
          series: [{ data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21] }],
          chart: { id: 'sparkline-3', type: 'area', height: 50, sparkline: { enabled: true } },
          stroke: { curve: 'straight' },
          fill: { opacity: 0.3 },
          yaxis: { min: 0 },
          colors: ['#DCE6EC'],
        }).render();
      }
    </script>

    <!-- Fallback toggle sidebar (anti double toggle) -->
    <script>
      document.addEventListener('click', function (e) {
        const toggleBtn = e.target.closest?.('[data-lte-toggle="sidebar"]');
        if (!toggleBtn) return;

        e.preventDefault();
        const hadCollapse = document.body.classList.contains('sidebar-collapse');
        const hadOpen = document.body.classList.contains('sidebar-open');

        setTimeout(function () {
          const nowCollapse = document.body.classList.contains('sidebar-collapse');
          const nowOpen = document.body.classList.contains('sidebar-open');

          if (nowCollapse !== hadCollapse || nowOpen !== hadOpen) return;

          if (window.innerWidth >= 992) {
            document.body.classList.toggle('sidebar-collapse');
            document.body.classList.remove('sidebar-open');
          } else {
            const isOpen = document.body.classList.toggle('sidebar-open');
            document.body.classList.remove('sidebar-collapse');
            const wrapper = document.querySelector('.app-wrapper');
            let overlay = document.querySelector('.sidebar-overlay');
            if (isOpen && wrapper && !overlay) {
              overlay = document.createElement('div');
              overlay.className = 'sidebar-overlay';
              overlay.dataset.fallbackOverlay = '1';
              wrapper.appendChild(overlay);
            } else if (!isOpen && overlay && overlay.dataset.fallbackOverlay) {
              overlay.remove();
            }
          }
        }, 0);
      }, true);

      document.addEventListener('click', function (e) {
        if (e.target.classList?.contains('sidebar-overlay')) {
          document.body.classList.remove('sidebar-open');
          if (e.target.dataset.fallbackOverlay) e.target.remove();
        }
      });
    </script>

    @yield('js')
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>