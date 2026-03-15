<nav class="navbar">
    <div class="nav-container">
        <?php
        $depth = isset($page_depth) ? $page_depth : 0;
        $base_path = str_repeat('../', $depth);
        ?>
        
        <a href="<?php echo $base_path; ?>index.php" class="nav-logo">
            <img src="<?php echo $base_path; ?>images/sites/burundi-flag.jpg" alt="Burundi" class="logo-img">
            <span>Burundi Tourisme</span>
        </a>
        <button class="menu-toggle" id="menuToggle">☰</button>
        <ul class="nav-menu" id="navMenu">
            <li><a href="<?php echo $base_path; ?>index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Accueil</a></li>
            <li><a href="<?php echo $base_path; ?>pages/sites.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'sites.php' ? 'active' : ''; ?>">Sites Touristiques</a></li>
            <li><a href="<?php echo $base_path; ?>pages/contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
            <?php if (is_logged_in()): ?>
                <?php if (is_admin()): ?>
                    <li><a href="<?php echo $base_path; ?>pages/admin/dashboard.php">Administration</a></li>
                <?php endif; ?>
                <li><a href="<?php echo $base_path; ?>deconnexion.php">Déconnexion (<?php echo escape_html($_SESSION['username']); ?>)</a></li>
            <?php else: ?>
                <li><a href="<?php echo $base_path; ?>connexion.php">Connexion</a></li>
                <li><a href="<?php echo $base_path; ?>inscription.php">Inscription</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
