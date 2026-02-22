<nav class="admin-nav">
    <div class="admin-nav-container">
        <div class="admin-brand">Admin Panel - Antzhvfn</div>
        <ul class="admin-menu">
            <li><a href="<?php echo url('admin'); ?>" class="<?php echo $page === 'admin-dashboard' ? 'active' : ''; ?>">Dashboard</a></li>
            <li><a href="<?php echo url('admin/writings'); ?>" class="<?php echo in_array($page, ['admin-writings', 'admin-writing-form']) ? 'active' : ''; ?>">Writings</a></li>
            <li><a href="<?php echo url('admin/gallery'); ?>" class="<?php echo $page === 'admin-gallery' ? 'active' : ''; ?>">Gallery</a></li>
            <li><a href="<?php echo url('admin/about'); ?>" class="<?php echo $page === 'admin-about' ? 'active' : ''; ?>">About</a></li>
            <li>
                <form action="<?php echo url('admin/logout'); ?>" method="POST" style="display: inline;">
                    <input type="hidden" name="_token" value="<?php echo $_SESSION['_token']; ?>">
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>
