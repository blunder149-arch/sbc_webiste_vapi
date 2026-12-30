<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- ApexCharts JS -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.41.0/dist/apexcharts.min.js"></script>

<!-- Sidebar Toggle & Auto-Dismiss Alerts Scripts -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('glrSidebar');
        let backdrop = document.getElementById('glrSidebarBackdrop');
        if (sidebar) {
            sidebar.classList.toggle('mobile-show');
            if (sidebar.classList.contains('mobile-show')) {
                if (!backdrop) {
                    backdrop = document.createElement('div');
                    backdrop.id = 'glrSidebarBackdrop';
                    backdrop.style.cssText = 'position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(19,56,36,0.6); z-index:1035; backdrop-filter:blur(3px); cursor:pointer;';
                    backdrop.onclick = toggleSidebar;
                    document.body.appendChild(backdrop);
                }
                backdrop.style.display = 'block';
            } else if (backdrop) {
                backdrop.style.display = 'none';
            }
        }
    }

    // Auto-dismiss notification alert banners after 2.5 seconds & clean URL query parameters
    document.addEventListener("DOMContentLoaded", function () {
        if (window.history.replaceState && window.location.search && window.location.search.length > 1) {
            const params = new URLSearchParams(window.location.search);
            if (params.has('msg') || params.has('sec_err') || params.has('status') || params.has('action')) {
                const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                window.history.replaceState({ path: cleanUrl }, '', cleanUrl);
            }
        }

        setTimeout(function () {
            const alerts = document.querySelectorAll(".alert");
            alerts.forEach(function (alert) {
                alert.style.transition = "opacity 0.5s ease, transform 0.5s ease, margin 0.5s ease";
                alert.style.opacity = "0";
                alert.style.transform = "translateY(-10px)";
                setTimeout(function () {
                    if (alert && alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 500);
            });
        }, 2500);
    });

        // Sticky Viewport Floating Horizontal Scrollbar Helper
        document.addEventListener("DOMContentLoaded", function () {
            const tableContainers = document.querySelectorAll(".table-responsive");
            tableContainers.forEach(container => {
                const table = container.querySelector(".glr-table");
                if (!table) return;

                const stickyBar = document.createElement("div");
                stickyBar.className = "glr-sticky-scrollbar-bar";
                stickyBar.style.cssText = "position: fixed; bottom: 0; left: var(--glr-sidebar-width, 260px); right: 0; height: 14px; overflow-x: auto; overflow-y: hidden; z-index: 1050; background: rgba(226, 232, 240, 0.9); backdrop-filter: blur(4px); display: none; border-top: 1px solid #cbd5e1;";

                const dummy = document.createElement("div");
                dummy.style.height = "1px";
                stickyBar.appendChild(dummy);
                document.body.appendChild(stickyBar);

                function updateScrollbar() {
                    const rect = container.getBoundingClientRect();
                    const windowHeight = window.innerHeight;
                    const isTableOverflowing = table.offsetWidth > container.clientWidth;
                    const isTableBottomOffscreen = rect.bottom > windowHeight && rect.top < windowHeight;

                    if (isTableOverflowing && isTableBottomOffscreen) {
                        stickyBar.style.display = "block";
                        dummy.style.width = table.offsetWidth + "px";
                        stickyBar.scrollLeft = container.scrollLeft;

                        if (window.innerWidth <= 991) {
                            stickyBar.style.left = "0";
                        } else {
                            stickyBar.style.left = "var(--glr-sidebar-width, 260px)";
                        }
                    } else {
                        stickyBar.style.display = "none";
                    }
                }

                let isSyncing = false;
                container.addEventListener("scroll", function () {
                    if (!isSyncing) {
                        isSyncing = true;
                        stickyBar.scrollLeft = container.scrollLeft;
                        isSyncing = false;
                    }
                });

                stickyBar.addEventListener("scroll", function () {
                    if (!isSyncing) {
                        isSyncing = true;
                        container.scrollLeft = stickyBar.scrollLeft;
                        isSyncing = false;
                    }
                });

                window.addEventListener("scroll", updateScrollbar);
                window.addEventListener("resize", updateScrollbar);
                updateScrollbar();
            });
        });

        // User Activity Heartbeat Ping (Refreshes session last_activity max once every 3 minutes when user is active)
        (function() {
            let lastPingTime = Date.now();
            function sendUserActivityPing() {
                const now = Date.now();
                if (now - lastPingTime > 180000) { // 3 minutes throttle
                    lastPingTime = now;
                    fetch('ping-activity.php')
                        .then(response => {
                            if (response.status === 401) {
                                window.location.href = 'login?sec_err=timeout';
                            }
                        })
                        .catch(() => {});
                }
            }
            ['mousemove', 'keydown', 'click', 'scroll'].forEach(function(evt) {
                window.addEventListener(evt, sendUserActivityPing, { passive: true });
            });
        })();
</script>
<script src="../js/protect.js"></script>
</body>

</html>