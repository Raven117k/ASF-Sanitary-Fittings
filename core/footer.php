
<br>
<div class="col">

</div>
<br>
<div class="py-6 px-6 text-center">
  <p class="mb-0 fs-4">Design and Developed by <a href="https://instagram.com/haseeb_anwer16"
      class="pe-1 text-primary text-decoration-underline" target="blank">Haseeb_anwer16</a>
</div>


        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (mobileToggle && sidebar) {
            mobileToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('mobile-open');
                console.log('Mobile toggle clicked - sidebar open:', sidebar.classList.contains('mobile-open'));
            });

            // Close sidebar when clicking on overlay
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function() {
                    sidebar.classList.remove('mobile-open');
                });
            }

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 992 && 
                    sidebar.classList.contains('mobile-open') &&
                    !sidebar.contains(event.target) && 
                    !mobileToggle.contains(event.target)) {
                    sidebar.classList.remove('mobile-open');
                }
            });
        }

        // Desktop sidebar collapse/expand
        const toggleSidebar = document.getElementById('toggleSidebar');
        
        if (toggleSidebar) {
            toggleSidebar.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                
                // Rotate the chevron icon
                const icon = this.querySelector('i');
                if (icon.classList.contains('fa-chevron-left')) {
                    icon.classList.replace('fa-chevron-left', 'fa-chevron-right');
                } else {
                    icon.classList.replace('fa-chevron-right', 'fa-chevron-left');
                }
            });
        }

        // Close sidebar on window resize if it becomes desktop view
        window.addEventListener('resize', function() {
            if (window.innerWidth > 992 && sidebar) {
                sidebar.classList.remove('mobile-open');
            }
        });

        // Check if Font Awesome loaded properly
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded - checking Font Awesome');
            
            // Test if Font Awesome is working
            const testIcon = document.createElement('i');
            testIcon.className = 'fas fa-bars';
            document.body.appendChild(testIcon);
            
            setTimeout(() => {
                const computedStyle = window.getComputedStyle(testIcon, ':before');
                const content = computedStyle.content;
                console.log('Font Awesome test - content:', content);
                
                if (content === 'none' || content === '""') {
                    console.log('Font Awesome not loaded, using fallback');
                } else {
                    console.log('Font Awesome loaded successfully');
                }
                
                document.body.removeChild(testIcon);
            }, 100);
        });
    </script>
</body>
</html>