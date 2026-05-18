<?php
$baseUrlForHref = isset($baseUrl) ? (string)$baseUrl : '';
$username = $_SESSION['user'] ?? null;
?>
<div class="col-md-3">
    <div class="list-group">
        <a class="list-group-item list-group-item-action" href="<?php echo $baseUrlForHref; ?>index.php?page=home">Home</a>
        <a class="list-group-item list-group-item-action" href="<?php echo $baseUrlForHref; ?>index.php?page=about">About Me</a>
        <a class="list-group-item list-group-item-action" href="<?php echo $baseUrlForHref; ?>index.php?page=contact">Contact Me</a>

        <div class="list-group-item">
            <div class="fw-bold mb-1">My Studies</div>
            <div class="list-group">
                <?php if ($username !== null): ?>
                    <a class="list-group-item list-group-item-action border-0 px-3 py-2" href="<?php echo $baseUrlForHref; ?>studies/level/index.php">Jenjang</a>
                <?php endif; ?>
                <a class="list-group-item list-group-item-action border-0 px-3 py-2" href="<?php echo $baseUrlForHref; ?>studies/studies/index.php">Studies</a>
            </div>
        </div>
    </div>
</div>

