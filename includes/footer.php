    </main>
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Site Touristique du Burundi. Tous droits réservés.</p>
            <p>Découvrez la beauté du Burundi. </p>
             <p>DevBkvg</p>
        </div>
    </footer>
    
    <?php
    $depth = isset($page_depth) ? $page_depth : 0;
    $base_path = str_repeat('../', $depth);
    ?>
    
    <script src="<?php echo $base_path; ?>js/main.js"></script>
    <script src="<?php echo $base_path; ?>js/validation.js"></script>
</body>
</html>
