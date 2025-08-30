@php ($cancerType = request()->segment(2)) @endphp

@push('scripts')
<script type="text/javascript">

    $(function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        
        // Toggle sidebar when button is clicked
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            sidebarOverlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
        });
        
        // Close sidebar when a link is clicked (on mobile)
        const sidebarLinks = sidebar.querySelectorAll('a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 992) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.style.display = 'none';
                }
            });
        });
    });

</script>
@endpush

<div class="sidebar-overlay" id="sidebar-overlay"></div>
<aside class="sidebar" id="sidebar">
    <ul class="list-unstyled">
        @foreach(__('sidebar.items') AS $key => $val)
        <li>
            <a href="{{ route('cancer.'. $cancerType .'.' . $key) }}" class="{{ request()->segment(3) == $key ? 'active' : '' }}"><i class="fas fa-home"></i> <span>{{ $val }}</span></a>
        </li>
        @endforeach
    </ul>
</aside>

<button class="sidebar-toggle" id="sidebar-toggle">
    <i class="fas fa-list"></i>
</button>